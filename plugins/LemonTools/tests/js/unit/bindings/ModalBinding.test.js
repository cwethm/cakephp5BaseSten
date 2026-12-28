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
    expect(document.querySelector('#dynamicModalBody').textContent).toContain('The editor could not be loaded. Try again.');
    expect(document.querySelector('#dynamicModalBody [data-sten-modal-load-retry]')).not.toBeNull();
  });
});

// UX-S01 T08: dismissal and transfer guards for a dirty, saving or outcome-unknown editor.
describe('ModalBinding dismissal guard (UX-S01 T08)', () => {
  let ModalBinding;
  let listeners;
  let previousBootstrap;
  let hideCalls;

  const EDITOR = `
    <form id="editor-a" action="/language-dictionary/forms/1/representations/1" method="post">
      <input type="hidden" name="_csrfToken" value="t">
      <input type="hidden" name="lock_version" value="1">
      <input type="text" id="value-a" name="value" value="Stored">
      <select id="type-a" name="representation_type"><option value="a" selected>A</option><option value="b">B</option></select>
      <button type="submit" id="save-a">Save</button>
      <a href="/language-dictionary/lexical-entries/1/forms/1/edit#representations" id="cancel-a"
        data-sten-modal-cancel="true">Back to Form</a>
      <div data-sten-request-status role="status" aria-live="polite"></div>
    </form>`;

  beforeEach(async () => {
    await loadBrowserScript('webroot/js/core/FormDirtyState.js');
    await loadBrowserScript('webroot/js/bindings/ModalBinding.js');
    ModalBinding = window.ModalBinding;
    listeners = [];
    hideCalls = 0;

    previousBootstrap = window.bootstrap;
    window.bootstrap = {
      Modal: {
        getOrCreateInstance: (modal) => ({
          show: () => modal.classList.add('show'),
          hide: () => {
            hideCalls += 1;
            const event = new Event('hide.bs.modal', { cancelable: true });
            modal.dispatchEvent(event);
            if (!event.defaultPrevented) {
              modal.classList.remove('show');
              modal.dispatchEvent(new Event('hidden.bs.modal'));
            }
          },
        }),
      },
    };

    document.body.innerHTML = `
      <div id="page">
        <button id="trigger-a" data-sten-endpoint="/language-dictionary/forms/1/representations/1/edit">Edit A</button>
        <button id="trigger-b" data-sten-endpoint="/language-dictionary/forms/1/representations/2/edit">Edit B</button>
        <div id="collection">Stored collection</div>
        <div class="modal" id="dynamicModal" aria-hidden="true">
          <div class="modal-content">
            <h5 id="dynamicModalLabel"></h5>
            <div id="dynamicModalBody"></div>
          </div>
        </div>
      </div>
    `;
  });

  afterEach(() => {
    window.bootstrap = previousBootstrap;
    listeners.forEach(([name, fn]) => document.removeEventListener(name, fn));
  });

  function spyOn(name) {
    const spy = vi.fn();
    document.addEventListener(name, spy);
    listeners.push([name, spy]);

    return spy;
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

  async function openEditor(fetchImpl = vi.fn(async () => htmlResponse(EDITOR))) {
    const binding = new ModalBinding({ fetchImpl, logger: { error: vi.fn(), warn: vi.fn() } });
    const trigger = document.querySelector('#trigger-a');
    trigger.focus();
    await binding.handleModalTrigger(null, trigger);

    return { binding, fetchImpl };
  }

  function modal() {
    return document.querySelector('#dynamicModal');
  }

  function requestClose() {
    window.bootstrap.Modal.getOrCreateInstance(modal()).hide();
  }

  function confirmation() {
    return modal().querySelector('[data-sten-confirmation]');
  }

  function makeDirty() {
    const value = document.querySelector('#value-a');
    value.focus();
    value.value = 'Stored ';
  }

  test('the loading state names the editor and offers no Save', async () => {
    let release;
    const fetchImpl = vi.fn(() => new Promise((resolve) => { release = resolve; }));
    const binding = new ModalBinding({ fetchImpl, logger: { error: vi.fn(), warn: vi.fn() } });

    const pending = binding.handleModalTrigger(null, document.querySelector('#trigger-a'));
    await Promise.resolve();

    expect(document.querySelector('#dynamicModalLabel').textContent).toBe('Loading editor');
    expect(modal().querySelector('[type="submit"]')).toBeNull();

    release(htmlResponse(EDITOR));
    await pending;
  });

  test('closing a clean editor is allowed and returns focus to its trigger', async () => {
    await openEditor();
    document.querySelector('#value-a').focus();

    requestClose();

    expect(modal().classList.contains('show')).toBe(false);
    expect(confirmation()).toBeNull();
    expect(document.activeElement.id).toBe('trigger-a');
  });

  test('closing a dirty editor asks first, with Keep editing as the focused default', async () => {
    await openEditor();
    makeDirty();

    requestClose();

    expect(modal().classList.contains('show')).toBe(true);
    const dialog = confirmation();
    expect(dialog).not.toBeNull();
    expect(dialog.getAttribute('role')).toBe('alertdialog');
    const labelledBy = document.getElementById(dialog.getAttribute('aria-labelledby'));
    expect(labelledBy.textContent).toBe('Discard unsaved changes?');
    expect(document.getElementById(dialog.getAttribute('aria-describedby'))).not.toBeNull();
    const buttons = Array.from(dialog.querySelectorAll('button'));
    expect(buttons.map((button) => button.textContent)).toEqual(['Keep editing', 'Discard local changes']);
    expect(buttons.every((button) => button.type === 'button')).toBe(true);
    expect(document.activeElement).toBe(buttons[0]);
    expect(document.querySelector('#dynamicModalBody').hasAttribute('inert')).toBe(true);
  });

  test('the in-editor Cancel link is a guarded dismissal, never a navigation', async () => {
    await openEditor();
    const cancel = document.querySelector('#cancel-a');

    const cleanClick = new MouseEvent('click', { bubbles: true, cancelable: true });
    makeDirty();
    cancel.dispatchEvent(cleanClick);
    expect(cleanClick.defaultPrevented).toBe(true);
    expect(confirmation()).not.toBeNull();
    expect(modal().classList.contains('show')).toBe(true);
  });

  test.each(['Keep editing', 'a second dismissal'])('%s cancels the pending close and restores the previous control', async (how) => {
    await openEditor();
    makeDirty();
    requestClose();

    if (how === 'Keep editing') {
      confirmation().querySelector('[data-sten-confirm="keep"]').click();
    } else {
      requestClose();
    }

    expect(confirmation()).toBeNull();
    expect(modal().classList.contains('show')).toBe(true);
    expect(document.querySelector('#dynamicModalBody').hasAttribute('inert')).toBe(false);
    expect(document.querySelector('#value-a').value).toBe('Stored ');
    expect(document.activeElement.id).toBe('value-a');
  });

  test('Discard local changes clears only the local draft, writes nothing and closes', async () => {
    const { fetchImpl } = await openEditor();
    makeDirty();
    requestClose();

    confirmation().querySelector('[data-sten-confirm="discard"]').click();

    expect(modal().classList.contains('show')).toBe(false);
    expect(document.querySelector('#value-a')).toBeNull();
    expect(fetchImpl).toHaveBeenCalledTimes(1);
    expect(fetchImpl.mock.calls[0][1].method).toBe('GET');
    expect(document.querySelector('#collection').textContent).toBe('Stored collection');
    expect(document.activeElement.id).toBe('trigger-a');
  });

  test('opening B from a dirty editor asks first; Keep editing keeps A and never reads B', async () => {
    const { binding, fetchImpl } = await openEditor();
    makeDirty();

    const result = await binding.handleModalTrigger(null, document.querySelector('#trigger-b'));

    expect(result).toBeNull();
    expect(confirmation()).not.toBeNull();
    expect(fetchImpl).toHaveBeenCalledTimes(1);

    confirmation().querySelector('[data-sten-confirm="keep"]').click();
    await Promise.resolve();
    expect(fetchImpl).toHaveBeenCalledTimes(1);
    expect(document.querySelector('#value-a').value).toBe('Stored ');
    expect(document.activeElement.id).toBe('value-a');
  });

  test('opening B from a dirty editor and discarding loads B', async () => {
    const { binding, fetchImpl } = await openEditor();
    makeDirty();
    const opened = spyOn('sten:modal:opened');
    fetchImpl.mockImplementation(async () => htmlResponse('<form id="editor-b"><input name="value" value="B"></form>'));

    await binding.handleModalTrigger(null, document.querySelector('#trigger-b'));
    confirmation().querySelector('[data-sten-confirm="discard"]').click();
    await vi.waitFor(() => expect(opened).toHaveBeenCalledTimes(1));

    expect(fetchImpl).toHaveBeenCalledTimes(2);
    expect(fetchImpl.mock.calls[1][0]).toContain('/representations/2/edit');
    expect(document.querySelector('#editor-b')).not.toBeNull();
    expect(document.querySelector('#editor-a')).toBeNull();
  });

  test('while a save is in flight, closing and opening B are blocked with an explanation', async () => {
    const { binding, fetchImpl } = await openEditor();
    const form = document.querySelector('#editor-a');
    document.dispatchEvent(new CustomEvent('sten:request:start', { detail: { form, method: 'POST' } }));

    requestClose();
    expect(modal().classList.contains('show')).toBe(true);
    expect(confirmation()).toBeNull();
    expect(form.querySelector('[data-sten-request-status]').textContent)
      .toBe('Saving is in progress. Wait for it to finish before closing this editor.');

    await binding.handleModalTrigger(null, document.querySelector('#trigger-b'));
    expect(fetchImpl).toHaveBeenCalledTimes(1);
    expect(confirmation()).toBeNull();

    document.dispatchEvent(new CustomEvent('sten:request:error', { detail: { form, status: 403 } }));
    requestClose();
    expect(modal().classList.contains('show')).toBe(false);
  });

  test('an outcome-unknown save keeps the editor and only a confirmed discard closes it', async () => {
    await openEditor();
    const form = document.querySelector('#editor-a');
    document.dispatchEvent(new CustomEvent('sten:request:start', { detail: { form, method: 'POST' } }));
    document.dispatchEvent(new CustomEvent('sten:request:unknown', { detail: { form } }));

    requestClose();

    expect(modal().classList.contains('show')).toBe(true);
    const dialog = confirmation();
    expect(dialog).not.toBeNull();
    expect(document.getElementById(dialog.getAttribute('aria-describedby')).textContent)
      .toContain('may or may not have been saved');
    expect(document.activeElement.textContent).toBe('Keep editing');
  });

  test('a confirmed save closes without asking even though values differ from the issued ones', async () => {
    await openEditor();
    makeDirty();
    const form = document.querySelector('#editor-a');
    document.dispatchEvent(new CustomEvent('sten:request:start', { detail: { form, method: 'POST' } }));
    document.dispatchEvent(new CustomEvent('sten:request:success', {
      detail: { form, status: 200, payload: { success: true, state: { closeModal: true } } },
    }));

    requestClose();

    expect(confirmation()).toBeNull();
    expect(modal().classList.contains('show')).toBe(false);
  });
});

// UX-S01 T13: dialog naming, focus order, containment, background exclusion and announcements.
describe('ModalBinding accessibility (UX-S01 T13)', () => {
  let ModalBinding;
  let previousBootstrap;

  const EDITOR = `
    <form id="editor-a" action="/language-dictionary/forms/1/representations/1" method="post">
      <input type="hidden" name="lock_version" value="1">
      <select id="type-a" name="representation_type"><option value="a" selected>A</option></select>
      <input type="text" id="value-a" name="value" value="Stored">
      <button type="submit">Save</button>
    </form>`;

  beforeEach(async () => {
    await loadBrowserScript('webroot/js/core/FormDirtyState.js');
    await loadBrowserScript('webroot/js/bindings/ModalBinding.js');
    ModalBinding = window.ModalBinding;
    previousBootstrap = window.bootstrap;
    window.bootstrap = {
      Modal: {
        getOrCreateInstance: (modal) => ({
          show: () => modal.classList.add('show'),
          hide: () => {
            const event = new Event('hide.bs.modal', { cancelable: true });
            modal.dispatchEvent(event);
            if (!event.defaultPrevented) {
              modal.classList.remove('show');
              modal.dispatchEvent(new Event('hidden.bs.modal'));
            }
          },
        }),
      },
    };

    document.body.innerHTML = `
      <main id="page">
        <div id="collection" data-sten-component="representation-collection">
          <h3 id="collection-heading">Representations</h3>
          <div id="row-1">
            <span>Stored</span>
            <button id="trigger-a" data-sten-key="trigger-1" data-sten-modal-title="Edit Representation"
              data-sten-modal-context="<b>Stored</b>"
              data-sten-endpoint="/language-dictionary/forms/1/representations/1/edit">Edit</button>
          </div>
        </div>
      </main>
      <div class="modal" id="dynamicModal" aria-hidden="true">
        <div class="modal-content">
          <h5 id="dynamicModalLabel" tabindex="-1"></h5>
          <button type="button" class="btn-close" aria-label="Close"></button>
          <div id="dynamicModalStatus" role="status" aria-live="polite"></div>
          <div id="dynamicModalBody"></div>
        </div>
      </div>
      <div id="dynamicModalAnnouncer" role="status" aria-live="polite"></div>
    `;
  });

  afterEach(() => {
    window.bootstrap = previousBootstrap;
  });

  function htmlResponse(html) {
    return {
      ok: true,
      status: 200,
      redirected: false,
      headers: { get: () => 'text/html; charset=utf-8' },
      text: async () => html,
    };
  }

  function binding(fetchImpl = vi.fn(async () => htmlResponse(EDITOR))) {
    return new ModalBinding({ fetchImpl, logger: { error: vi.fn(), warn: vi.fn() } });
  }

  function modal() {
    return document.querySelector('#dynamicModal');
  }

  function close() {
    window.bootstrap.Modal.getOrCreateInstance(modal()).hide();
  }

  function save(payload) {
    const form = document.querySelector('#editor-a');
    document.dispatchEvent(new CustomEvent('sten:request:start', { detail: { form, method: 'POST' } }));
    document.dispatchEvent(new CustomEvent('sten:request:success', { detail: { form, status: 200, payload } }));
  }

  test('the dialog is named with its record context as text, never markup', async () => {
    await binding().handleModalTrigger(null, document.querySelector('#trigger-a'));

    const title = document.querySelector('#dynamicModalLabel');
    expect(title.textContent).toBe('Edit Representation: <b>Stored</b>');
    expect(title.querySelector('b')).toBeNull();
    expect(modal().getAttribute('role')).toBe('dialog');
    expect(modal().getAttribute('aria-modal')).toBe('true');
    expect(modal().getAttribute('aria-labelledby')).toBe('dynamicModalLabel');
  });

  test('loading focuses the heading and reports busy; the loaded editor focuses its first editable control', async () => {
    let release;
    const fetchImpl = vi.fn(() => new Promise((resolve) => { release = resolve; }));
    const pending = binding(fetchImpl).handleModalTrigger(null, document.querySelector('#trigger-a'));
    await Promise.resolve();

    expect(document.activeElement.id).toBe('dynamicModalLabel');
    expect(document.querySelector('#dynamicModalBody').getAttribute('aria-busy')).toBe('true');
    expect(document.querySelector('#dynamicModalStatus').textContent).toBe('Loading editor');

    release(htmlResponse(EDITOR));
    await pending;

    expect(document.activeElement.id).toBe('type-a');
    expect(document.querySelector('#dynamicModalBody').hasAttribute('aria-busy')).toBe(false);
    expect(document.querySelector('#dynamicModalStatus').textContent).toBe('');
  });

  test('a loaded editor that opens with a recovery summary focuses that summary', async () => {
    const html = `<div id="summary" role="alert" tabindex="-1">Changed by someone else</div>${EDITOR}`;
    await binding(vi.fn(async () => htmlResponse(html))).handleModalTrigger(null, document.querySelector('#trigger-a'));

    expect(document.activeElement.id).toBe('summary');
  });

  test('the background is inert while the dialog is open and restored when it closes', async () => {
    await binding().handleModalTrigger(null, document.querySelector('#trigger-a'));

    expect(document.querySelector('#page').hasAttribute('inert')).toBe(true);
    expect(document.querySelector('#dynamicModalAnnouncer').hasAttribute('inert')).toBe(false);
    expect(modal().hasAttribute('inert')).toBe(false);

    close();

    expect(document.querySelector('#page').hasAttribute('inert')).toBe(false);
    expect(document.activeElement.id).toBe('trigger-a');
  });

  test('Tab and Shift+Tab wrap inside the dialog instead of leaving the document', async () => {
    await binding().handleModalTrigger(null, document.querySelector('#trigger-a'));
    const closeButton = modal().querySelector('.btn-close');
    const saveButton = modal().querySelector('#editor-a [type="submit"]');

    saveButton.focus();
    const forward = new KeyboardEvent('keydown', { key: 'Tab', bubbles: true, cancelable: true });
    saveButton.dispatchEvent(forward);
    expect(forward.defaultPrevented).toBe(true);
    expect(document.activeElement).toBe(closeButton);

    const backward = new KeyboardEvent('keydown', { key: 'Tab', shiftKey: true, bubbles: true, cancelable: true });
    closeButton.dispatchEvent(backward);
    expect(backward.defaultPrevented).toBe(true);
    expect(document.activeElement).toBe(saveButton);
  });

  test('Tab and Shift+Tab stay inside the discard confirmation', async () => {
    const instance = binding();
    await instance.handleModalTrigger(null, document.querySelector('#trigger-a'));
    document.querySelector('#value-a').value = 'Changed';
    close();

    const keep = modal().querySelector('[data-sten-confirm="keep"]');
    const discard = modal().querySelector('[data-sten-confirm="discard"]');
    expect(document.activeElement).toBe(keep);

    discard.focus();
    const forward = new KeyboardEvent('keydown', { key: 'Tab', bubbles: true, cancelable: true });
    discard.dispatchEvent(forward);
    expect(forward.defaultPrevented).toBe(true);
    expect(document.activeElement).toBe(keep);

    const backward = new KeyboardEvent('keydown', { key: 'Tab', shiftKey: true, bubbles: true, cancelable: true });
    keep.dispatchEvent(backward);
    expect(backward.defaultPrevented).toBe(true);
    expect(document.activeElement).toBe(discard);
  });

  test('after a save replaces the trigger, focus goes to the updated record action and success is announced outside the dialog', async () => {
    await binding().handleModalTrigger(null, document.querySelector('#trigger-a'));
    save({ success: true, message: 'Representation saved.', state: { closeModal: true, focusTarget: '#row-1' } });
    document.querySelector('#collection').outerHTML = `
      <div id="collection" data-sten-component="representation-collection">
        <h3>Representations</h3>
        <div id="row-1"><span>Saved</span><button id="trigger-a-new" data-sten-key="trigger-1">Edit</button></div>
      </div>`;

    close();

    expect(document.activeElement.id).toBe('trigger-a-new');
    const announcer = document.querySelector('#dynamicModalAnnouncer');
    expect(announcer.textContent).toBe('Representation saved.');
    expect(modal().contains(announcer)).toBe(false);
  });

  test('without a surviving trigger or record action, focus goes to the owning component heading', async () => {
    await binding().handleModalTrigger(null, document.querySelector('#trigger-a'));
    document.querySelector('#collection').outerHTML = `
      <div id="collection" data-sten-component="representation-collection">
        <h3 id="new-heading">Representations</h3><p>No representations have been added yet.</p>
      </div>`;

    close();

    expect(document.activeElement.id).toBe('new-heading');
    expect(document.activeElement.getAttribute('tabindex')).toBe('-1');
  });
});
