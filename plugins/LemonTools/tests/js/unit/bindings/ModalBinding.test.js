import { afterEach, beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../helpers/loadBrowserScript.js';

describe('ModalBinding', () => {
  let ModalBinding;

  beforeEach(async () => {
    await loadBrowserScript('webroot/js/bindings/ModalBinding.js');
    ModalBinding = window.ModalBinding;

    document.body.innerHTML = '';
    document.head.querySelectorAll('meta[name="csrfToken"]').forEach((node) => node.remove());
  });

  test('does not intercept trigger click when modal shell is absent', async () => {
    document.body.innerHTML = `
      <a
        id="trigger"
        href="/language-dictionary/forms/1/representations/1/edit"
        data-sten-component="modal-trigger"
        data-sten-endpoint="/language-dictionary/forms/1/representations/1/edit"
      >Edit</a>
    `;

    const fetchSpy = vi.fn();
    const binding = new ModalBinding({ fetchImpl: fetchSpy, logger: console });
    const preventDefaultSpy = vi.fn();

    const result = await binding.handleModalTrigger(
      { preventDefault: preventDefaultSpy },
      document.querySelector('#trigger'),
    );

    expect(result).toBeNull();
    expect(preventDefaultSpy).not.toHaveBeenCalled();
    expect(fetchSpy).not.toHaveBeenCalled();
  });

  test('restores focus to payload target when modal closes after successful save', async () => {
    document.body.innerHTML = `
      <button
        id="trigger"
        data-sten-component="modal-trigger"
        data-sten-endpoint="/language-dictionary/forms/1/representations/1/edit"
        data-sten-allowed-targets="#dynamicModalBody,#summary"
        data-sten-modal-body-target="#dynamicModalBody"
      >Open</button>
      <div id="summary" tabindex="-1">Summary</div>

      <div class="modal" id="dynamicModal" aria-hidden="true">
        <h5 id="dynamicModalLabel"></h5>
        <div id="dynamicModalBody"></div>
      </div>
    `;

    const modalOpenedSpy = vi.fn();
    const modalSavedSpy = vi.fn();
    const modalClosedSpy = vi.fn();
    document.addEventListener('sten:modal:opened', modalOpenedSpy);
    document.addEventListener('sten:modal:saved', modalSavedSpy);
    document.addEventListener('sten:modal:closed', modalClosedSpy);

    const binding = new ModalBinding({
      fetchImpl: vi.fn(async () => ({
        status: 200,
        ok: true,
        headers: {
          get: () => 'text/html; charset=utf-8',
        },
        text: async () => '<form id="modal-form" data-sten-component="ajax-form"></form>',
      })),
      logger: console,
    });

    const trigger = document.querySelector('#trigger');
    await binding.handleModalTrigger(
      { preventDefault: () => {} },
      trigger,
    );

    const modalForm = document.querySelector('#modal-form');
    document.dispatchEvent(new CustomEvent('sten:request:success', {
      bubbles: true,
      detail: {
        form: modalForm,
        payload: {
          state: {
            closeModal: true,
            focusTarget: '#summary',
          },
        },
        status: 200,
      },
    }));

    document.querySelector('#dynamicModal').dispatchEvent(new Event('hidden.bs.modal'));

    expect(modalOpenedSpy).toHaveBeenCalledTimes(1);
    expect(modalSavedSpy).toHaveBeenCalledTimes(1);
    expect(modalClosedSpy).toHaveBeenCalledTimes(1);
    expect(document.activeElement?.id).toBe('summary');

    document.removeEventListener('sten:modal:opened', modalOpenedSpy);
    document.removeEventListener('sten:modal:saved', modalSavedSpy);
    document.removeEventListener('sten:modal:closed', modalClosedSpy);
  });

  test('normalizes canonical and legacy context aliases through static resolver', async () => {
    const canonicalOnly = document.createElement('button');
    canonicalOnly.dataset.context = 'canonical-context';
    canonicalOnly.dataset.contextDomain = 'legacy-context';

    expect(ModalBinding.resolveCompatibilityContextValue(canonicalOnly)).toEqual({
      context: 'canonical-context',
      usedLegacyAlias: false,
    });

    const legacyOnly = document.createElement('button');
    legacyOnly.dataset.context_domain = 'legacy-underscore-context';

    expect(ModalBinding.resolveCompatibilityContextValue(legacyOnly)).toEqual({
      context: 'legacy-underscore-context',
      usedLegacyAlias: true,
    });
  });
});

// UX-S01 T07: dismissal or a newer read invalidates an older read generation.
describe('ModalBinding read generations', () => {
  let ModalBinding;
  let listeners;

  beforeEach(async () => {
    await loadBrowserScript('webroot/js/bindings/ModalBinding.js');
    ModalBinding = window.ModalBinding;
    listeners = [];

    document.body.innerHTML = `
      <button id="trigger-a" data-sten-endpoint="/language-dictionary/forms/1/representations/1/edit"
        data-sten-modal-title="Edit A">Edit A</button>
      <button id="trigger-b" data-sten-endpoint="/language-dictionary/forms/1/representations/2/edit"
        data-sten-modal-title="Edit B">Edit B</button>
      <div class="modal" id="dynamicModal" aria-hidden="true">
        <h5 id="dynamicModalLabel"></h5>
        <div id="dynamicModalBody"></div>
      </div>
    `;
  });

  afterEach(() => {
    listeners.forEach(([name, handler]) => document.removeEventListener(name, handler));
  });

  function spyOn(name) {
    const handler = vi.fn();
    document.addEventListener(name, handler);
    listeners.push([name, handler]);

    return handler;
  }

  function deferredFetch() {
    const calls = [];
    const fetchImpl = vi.fn((url, init) => new Promise((resolve, reject) => {
      calls.push({ url, init, resolve, reject });
    }));

    return { fetchImpl, calls };
  }

  function htmlResponse(html) {
    return {
      ok: true,
      status: 200,
      redirected: false,
      headers: { get: () => 'text/html; charset=utf-8' },
      text: async () => html,
    };
  }

  async function settle() {
    for (let i = 0; i < 5; i += 1) {
      await Promise.resolve();
    }
    await new Promise((resolve) => setTimeout(resolve, 0));
  }

  function dismiss() {
    const modal = document.querySelector('#dynamicModal');
    modal.dispatchEvent(new Event('hide.bs.modal'));
    modal.dispatchEvent(new Event('hidden.bs.modal'));
  }

  test.each(['resolves', 'rejects'])('a read that %s after dismissal changes nothing', async (outcome) => {
    const { fetchImpl, calls } = deferredFetch();
    const processElement = vi.fn();
    const logger = { error: vi.fn(), warn: vi.fn() };
    const binding = new ModalBinding({ fetchImpl, processElement, logger });
    const opened = spyOn('sten:modal:opened');
    const failed = spyOn('sten:modal:error');
    const loaded = vi.fn();

    const pending = binding.handleModalTrigger(null, document.querySelector('#trigger-a'), { onFormLoaded: loaded });
    await settle();
    const bodyWhileLoading = document.querySelector('#dynamicModalBody').innerHTML;
    dismiss();

    expect(calls[0].init.signal).toBeDefined();
    expect(calls[0].init.signal.aborted).toBe(true);

    if (outcome === 'resolves') {
      calls[0].resolve(htmlResponse('<form id="late-a"><input name="value" value="A"></form>'));
    } else {
      calls[0].reject(new DOMException('The operation was aborted.', 'AbortError'));
    }

    await expect(pending).resolves.toBeNull();
    await settle();

    expect(document.querySelector('#late-a')).toBeNull();
    expect(document.querySelector('#dynamicModalBody').innerHTML).toBe(bodyWhileLoading);
    expect(processElement).not.toHaveBeenCalled();
    expect(loaded).not.toHaveBeenCalled();
    expect(opened).not.toHaveBeenCalled();
    expect(failed).not.toHaveBeenCalled();
    expect(logger.error).not.toHaveBeenCalled();
  });

  test.each(['resolves', 'rejects'])('an obsolete A read that %s after B loaded cannot replace B', async (outcome) => {
    const { fetchImpl, calls } = deferredFetch();
    const processElement = vi.fn();
    const logger = { error: vi.fn(), warn: vi.fn() };
    const binding = new ModalBinding({ fetchImpl, processElement, logger });
    const opened = spyOn('sten:modal:opened');
    const failed = spyOn('sten:modal:error');

    const pendingA = binding.handleModalTrigger(null, document.querySelector('#trigger-a'));
    await settle();
    const pendingB = binding.handleModalTrigger(null, document.querySelector('#trigger-b'));
    await settle();

    expect(calls[0].init.signal.aborted).toBe(true);
    expect(calls[1].init.signal.aborted).toBe(false);

    calls[1].resolve(htmlResponse('<form id="form-b"><input name="value" value="B"></form>'));
    await pendingB;
    await settle();

    if (outcome === 'resolves') {
      calls[0].resolve(htmlResponse('<form id="late-a"><input name="value" value="A"></form>'));
    } else {
      calls[0].reject(new TypeError('Failed to fetch'));
    }
    await expect(pendingA).resolves.toBeNull();
    await settle();

    expect(document.querySelector('#late-a')).toBeNull();
    expect(document.querySelector('#form-b')).not.toBeNull();
    expect(document.querySelector('#dynamicModalLabel').textContent).toBe('Edit B');
    expect(processElement).toHaveBeenCalledTimes(1);
    expect(opened).toHaveBeenCalledTimes(1);
    expect(opened.mock.calls[0][0].detail.trigger.id).toBe('trigger-b');
    expect(failed).not.toHaveBeenCalled();
    expect(logger.error).not.toHaveBeenCalled();
  });

  test('a current read still reports its own failure', async () => {
    const { fetchImpl, calls } = deferredFetch();
    const logger = { error: vi.fn(), warn: vi.fn() };
    const binding = new ModalBinding({ fetchImpl, logger });
    const failed = spyOn('sten:modal:error');

    const pending = binding.handleModalTrigger(null, document.querySelector('#trigger-a'));
    await settle();
    calls[0].reject(new TypeError('Failed to fetch'));
    await pending;

    expect(failed).toHaveBeenCalledTimes(1);
    expect(document.querySelector('#dynamicModalBody').textContent).toContain('Failed to load content.');
  });
});
