import { afterEach, beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../unit/helpers/loadBrowserScript.js';

// UX-S01 T08: a pending or outcome-unknown write owns its editor until it ends or is deliberately discarded.
const EDIT_A = '/language-dictionary/forms/1/representations/1/edit';
const EDIT_B = '/language-dictionary/forms/1/representations/2/edit';

function trigger(id, url) {
  return `
    <a class="modal-trigger" id="${id}" href="${url}"
      data-sten-endpoint="${url}"
      data-sten-response-mode="fragment"
      data-sten-modal-body-target="#representation-modal-body"
      data-sten-allowed-targets="#representation-modal-body,#form-1-representations"
      data-sten-modal-title="Edit Representation">Edit</a>`;
}

function editor(id, representationId, value) {
  return `
    <form id="${id}" action="/language-dictionary/forms/1/representations/${representationId}" method="post"
      data-sten-component="ajax-form" data-sten-key="representation-form-${representationId}" data-sten-response-mode="fragment"
      data-sten-allowed-targets="#representation-modal-body,#form-1-representations">
      <input type="hidden" name="_method" value="PATCH">
      <input type="hidden" name="_csrfToken" value="integration-token-pending">
      <input type="hidden" name="lock_version" value="1">
      <input id="${id}-value" name="value" value="${value}">
      <button type="submit">Save</button>
    </form>`;
}

function htmlResponse(html) {
  return { ok: true, status: 200, redirected: false, headers: { get: () => 'text/html; charset=utf-8' }, text: async () => html };
}

function jsonResponse(status, payload) {
  return {
    ok: status < 300,
    status,
    redirected: false,
    headers: { get: () => 'application/json; charset=utf-8' },
    text: async () => JSON.stringify(payload),
  };
}

async function settle() {
  for (let i = 0; i < 5; i += 1) {
    await Promise.resolve();
  }
  await new Promise((resolve) => setTimeout(resolve, 0));
}

describe('Integration: pending and outcome-unknown writes (UX-S01 T08)', () => {
  let previousFetch;
  let previousBootstrap;
  let listeners;
  let heldWrites;

  beforeEach(async () => {
    await loadBrowserScript('webroot/js/core/ComponentRegistry.js');
    await loadBrowserScript('webroot/js/core/CsrfTokenProvider.js');
    await loadBrowserScript('webroot/js/core/RequestState.js');
    await loadBrowserScript('webroot/js/core/FragmentUpdater.js');
    await loadBrowserScript('webroot/js/core/FormDirtyState.js');
    await loadBrowserScript('webroot/js/bindings/AjaxFormBinding.js');
    await loadBrowserScript('webroot/js/bindings/ModalBinding.js');

    previousFetch = globalThis.fetch;
    previousBootstrap = window.bootstrap;
    listeners = [];
    heldWrites = [];

    // Behaves like Bootstrap: hide.bs.modal is cancelable and hidden.bs.modal only follows an allowed hide.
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

    globalThis.fetch = vi.fn((url, init = {}) => {
      if ((init.method || 'GET') !== 'GET') {
        return new Promise((resolve) => heldWrites.push({ url, init, resolve }));
      }

      return Promise.resolve(htmlResponse(String(url).includes('/2/edit')
        ? editor('editor-b', 2, 'Stored B')
        : editor('editor-a', 1, 'Stored A')));
    });

    document.head.querySelectorAll('meta[name="csrfToken"]').forEach((node) => node.remove());
    const meta = document.createElement('meta');
    meta.setAttribute('name', 'csrfToken');
    meta.setAttribute('content', 'integration-token-pending');
    document.head.appendChild(meta);

    document.body.innerHTML = `
      <div id="page-root">
        <div id="form-1-representations">${trigger('trigger-a', EDIT_A)}${trigger('trigger-b', EDIT_B)}</div>
        <div class="modal" id="dynamicModal" aria-hidden="true">
          <h5 id="dynamicModalLabel"></h5>
          <div class="modal-body" id="dynamicModalBody"></div>
        </div>
      </div>
    `;
  });

  afterEach(() => {
    globalThis.fetch = previousFetch;
    window.bootstrap = previousBootstrap;
    listeners.forEach(([name, fn]) => document.removeEventListener(name, fn));
  });

  function wire(unknownAfterMs) {
    const registry = new window.ComponentRegistry();
    const processElement = (root) => registry.scan(root);
    const modalBinding = new window.ModalBinding({ processElement, logger: { error: vi.fn(), warn: vi.fn() } });
    registry.registerBinding({
      key: '.modal-trigger',
      selector: '.modal-trigger',
      bind: (el) => el.addEventListener('click', (event) => modalBinding.handleModalTrigger(event, el)),
    });
    const ajaxBinding = new window.AjaxFormBinding({
      csrfTokenProvider: new window.CsrfTokenProvider(),
      requestState: new window.RequestState(),
      fragmentUpdater: new window.FragmentUpdater({ onAfterApply: processElement }),
      processElement,
      unknownAfterMs,
      logger: { error: vi.fn() },
    });
    const root = document.querySelector('#page-root');
    registry.scan(root);
    ajaxBinding.attach(root);

    return modalBinding;
  }

  function spyOn(name) {
    const spy = vi.fn();
    document.addEventListener(name, spy);
    listeners.push([name, spy]);

    return spy;
  }

  function nextEvent(name) {
    return new Promise((resolve) => {
      const handler = (event) => resolve(event);
      document.addEventListener(name, handler, { once: true });
      listeners.push([name, handler]);
    });
  }

  async function open(id) {
    const opened = nextEvent('sten:modal:opened');
    document.querySelector(`#${id}`).click();
    await opened;
    await settle();
  }

  function reads() {
    return globalThis.fetch.mock.calls.filter(([, init]) => (init?.method || 'GET') === 'GET');
  }

  function modal() {
    return document.querySelector('#dynamicModal');
  }

  function requestClose() {
    window.bootstrap.Modal.getOrCreateInstance(modal()).hide();
  }

  function submit(id) {
    document.querySelector(`#${id}`).dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
  }

  test('a pending save blocks closing and opening another editor until its response ends it', async () => {
    wire(60_000);
    await open('trigger-a');
    document.querySelector('#editor-a-value').value = 'Changed A';

    submit('editor-a');
    await settle();
    expect(heldWrites).toHaveLength(1);
    expect(document.querySelector('#editor-a-value').disabled).toBe(true);

    requestClose();
    expect(modal().classList.contains('show')).toBe(true);
    expect(modal().querySelector('[data-sten-confirmation]')).toBeNull();

    document.querySelector('#trigger-b').click();
    await settle();
    expect(reads()).toHaveLength(1);
    expect(document.querySelector('#editor-a')).not.toBeNull();

    heldWrites[0].resolve(jsonResponse(200, {
      success: true,
      kind: 'success',
      fragments: [{ key: 'c', target: '#form-1-representations', mode: 'replace-inner', html: 'Saved collection' }],
      state: { closeModal: true },
      errors: {},
    }));
    await settle();

    expect(modal().classList.contains('show')).toBe(false);
    expect(document.querySelector('#form-1-representations').textContent).toBe('Saved collection');
  });

  test('discarding an outcome-unknown editor, then opening B: the late response for A never touches B', async () => {
    wire(20);
    const success = spyOn('sten:request:success');
    const orphaned = spyOn('sten:request:orphaned');
    await open('trigger-a');
    document.querySelector('#editor-a-value').value = 'Changed A';

    const unknown = nextEvent('sten:request:unknown');
    submit('editor-a');
    await unknown;
    expect(document.querySelector('#editor-a [data-sten-request-status]').textContent)
      .toContain('may or may not have been saved');

    requestClose();
    expect(modal().classList.contains('show')).toBe(true);
    modal().querySelector('[data-sten-confirm="discard"]').click();
    await settle();
    expect(modal().classList.contains('show')).toBe(false);
    expect(heldWrites).toHaveLength(1);

    await open('trigger-b');
    const valueB = document.querySelector('#editor-b-value');
    valueB.value = 'Draft B';
    const collectionBefore = document.querySelector('#form-1-representations').innerHTML;

    heldWrites[0].resolve(jsonResponse(422, {
      success: false,
      kind: 'validation',
      fragments: [
        { key: 'a', target: '#representation-modal-body', mode: 'replace-inner', html: editor('editor-a', 1, 'Late A') },
        { key: 'c', target: '#form-1-representations', mode: 'replace-inner', html: 'Late collection' },
      ],
      state: { closeModal: true, focusTarget: '#editor-a-value' },
      errors: {},
    }));
    await settle();

    expect(document.querySelector('#editor-a')).toBeNull();
    expect(document.querySelector('#editor-b-value')).toBe(valueB);
    expect(valueB.value).toBe('Draft B');
    expect(valueB.disabled).toBe(false);
    expect(document.querySelector('#form-1-representations').innerHTML).toBe(collectionBefore);
    expect(modal().classList.contains('show')).toBe(true);
    expect(success).not.toHaveBeenCalled();
    expect(orphaned).toHaveBeenCalledTimes(1);
    expect(heldWrites).toHaveLength(1);
  });

  test('after a 500 leaves A outcome-unknown, discarding it lets a reopened A save again', async () => {
    wire(60_000);
    await open('trigger-a');
    document.querySelector('#editor-a-value').value = 'Changed A';

    const unknown = nextEvent('sten:request:unknown');
    submit('editor-a');
    await settle();
    heldWrites[0].resolve({ ok: false, status: 500, redirected: false, headers: { get: () => 'text/html' }, text: async () => '' });
    await unknown;
    await settle();

    requestClose();
    modal().querySelector('[data-sten-confirm="discard"]').click();
    await settle();
    expect(modal().classList.contains('show')).toBe(false);

    await open('trigger-a');
    document.querySelector('#editor-a-value').value = 'Retry A';
    submit('editor-a');
    await settle();

    expect(heldWrites).toHaveLength(2);
    expect(heldWrites[1].init.body.get('value')).toBe('Retry A');
    expect(document.querySelector('#editor-a').dataset.stenRequestState).toBe('submitting');
  });
});
