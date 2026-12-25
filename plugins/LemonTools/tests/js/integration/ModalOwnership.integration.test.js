import { afterEach, beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../unit/helpers/loadBrowserScript.js';

// UX-S01 T07: one modal owner, one handler per element, and an exact dirty baseline.
const EDIT_URL = '/language-dictionary/forms/1/representations/1/edit';
const WRITE_URL = '/language-dictionary/forms/1/representations/1';

function triggerMarkup() {
  return `
    <a class="modal-trigger" id="trigger" href="${EDIT_URL}"
      data-sten-endpoint="${EDIT_URL}"
      data-sten-response-mode="fragment"
      data-sten-modal-body-target="#representation-modal-body"
      data-sten-allowed-targets="#representation-modal-body,#form-1-representations"
      data-sten-modal-title="Edit Representation">Edit</a>`;
}

function editorMarkup(lockVersion, value) {
  return `
    <form id="representation-form" action="${WRITE_URL}" method="post"
      data-sten-component="ajax-form"
      data-sten-key="representation-form"
      data-sten-response-mode="fragment"
      data-sten-allowed-targets="#representation-modal-body,#form-1-representations">
      <input type="hidden" name="_method" value="PATCH">
      <input type="hidden" name="_csrfToken" value="integration-token-owner">
      <input type="hidden" name="lock_version" value="${lockVersion}">
      <input id="representation-value" name="value" value="${value}">
      <button type="submit">Save</button>
    </form>`;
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

function savedResponse() {
  const payload = {
    success: true,
    kind: 'success',
    message: 'Saved.',
    fragments: [{ key: 'collection', target: '#form-1-representations', mode: 'replace-inner', html: triggerMarkup() }],
    state: { closeModal: true },
    errors: {},
  };

  return {
    ok: true,
    status: 200,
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

describe('Integration: modal ownership, repeated binding and dirty baseline (UX-S01 T07)', () => {
  let previousFetch;
  let previousBootstrap;
  let listeners;
  let registry;
  let modalBinding;
  let ajaxBinding;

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
    window.bootstrap = { Modal: { getOrCreateInstance: vi.fn(() => ({ show: vi.fn(), hide: vi.fn() })) } };
    listeners = [];

    document.head.querySelectorAll('meta[name="csrfToken"]').forEach((node) => node.remove());
    const meta = document.createElement('meta');
    meta.setAttribute('name', 'csrfToken');
    meta.setAttribute('content', 'integration-token-owner');
    document.head.appendChild(meta);

    // A fresh root per test: document.body survives between tests and keeps earlier listeners.
    document.body.innerHTML = `
      <div id="page-root">
        <div id="form-1-representations">${triggerMarkup()}</div>
        <div class="modal" id="dynamicModal" aria-hidden="true">
          <h5 id="dynamicModalLabel"></h5>
          <div class="modal-body" id="dynamicModalBody"></div>
        </div>
      </div>
    `;

    registry = new window.ComponentRegistry();
    const processElement = (root) => registry.scan(root);
    modalBinding = new window.ModalBinding({ processElement, logger: { error: vi.fn(), warn: vi.fn() } });
    registry.registerBinding({
      key: '.modal-trigger',
      selector: '.modal-trigger',
      bind: (el) => el.addEventListener('click', (event) => modalBinding.handleModalTrigger(event, el)),
    });
    ajaxBinding = new window.AjaxFormBinding({
      csrfTokenProvider: new window.CsrfTokenProvider(),
      requestState: new window.RequestState(),
      fragmentUpdater: new window.FragmentUpdater({ onAfterApply: processElement }),
      processElement,
      logger: { error: vi.fn() },
    });
  });

  afterEach(() => {
    globalThis.fetch = previousFetch;
    window.bootstrap = previousBootstrap;
    listeners.forEach(([name, fn]) => document.removeEventListener(name, fn));
  });

  function nextEvent(name) {
    return new Promise((resolve) => {
      const handler = (event) => resolve(event);
      document.addEventListener(name, handler, { once: true });
      listeners.push([name, handler]);
    });
  }

  function reads() {
    return globalThis.fetch.mock.calls.filter(([, init]) => (init?.method || 'GET') === 'GET');
  }

  function writes() {
    return globalThis.fetch.mock.calls.filter(([, init]) => (init?.method || 'GET') !== 'GET');
  }

  async function openEditor() {
    const opened = nextEvent('sten:modal:opened');
    document.querySelector('#trigger').click();
    await opened;
    await settle();
  }

  async function save() {
    const done = nextEvent('sten:request:success');
    document.querySelector('#representation-form')
      .dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
    await done;
    await settle();
  }

  test('repeated binding, reopening and collection replacement give one read per click and one write per Save', async () => {
    globalThis.fetch = vi.fn(async (url, init = {}) => ((init.method || 'GET') === 'GET'
      ? htmlResponse(editorMarkup(1, 'Stored'))
      : savedResponse()));

    registry.scan(document.querySelector('#page-root'));
    registry.scan(document.querySelector('#page-root'));
    ajaxBinding.attach(document.querySelector('#page-root'));
    ajaxBinding.attach(document.querySelector('#page-root'));

    await openEditor();
    await openEditor();
    expect(reads()).toHaveLength(2);
    expect(document.querySelectorAll('#representation-form')).toHaveLength(1);

    await save();
    expect(writes()).toHaveLength(1);

    await openEditor();
    expect(reads()).toHaveLength(3);
    await save();
    expect(writes()).toHaveLength(2);
  });

  test('dirty state compares the loaded editor with its exact issued values', async () => {
    globalThis.fetch = vi.fn(async () => htmlResponse(editorMarkup(1, 'k\u0313w\u00e9')));
    ajaxBinding.attach(document.querySelector('#page-root'));
    registry.scan(document.querySelector('#page-root'));

    expect(modalBinding.isDirty()).toBe(false);
    await openEditor();
    expect(modalBinding.isDirty()).toBe(false);

    const value = document.querySelector('#representation-value');
    value.value = 'k\u0313w\u00e9 ';
    expect(modalBinding.isDirty()).toBe(true);
    value.value = 'k\u0313w\u00e9';
    expect(modalBinding.isDirty()).toBe(false);

    document.querySelector('[name="lock_version"]').value = '9';
    document.querySelector('[name="_csrfToken"]').value = 'rotated';
    expect(modalBinding.isDirty()).toBe(false);

    value.value = 'changed';
    const modal = document.querySelector('#dynamicModal');
    modal.dispatchEvent(new Event('hide.bs.modal'));
    modal.dispatchEvent(new Event('hidden.bs.modal'));
    expect(modalBinding.isDirty()).toBe(false);
  });

  test('an obsolete read for the dismissed editor cannot replace the reopened one or its write', async () => {
    const pendingReads = [];
    globalThis.fetch = vi.fn((url, init = {}) => {
      if ((init.method || 'GET') !== 'GET') {
        return Promise.resolve(savedResponse());
      }

      return new Promise((resolve) => pendingReads.push(resolve));
    });
    ajaxBinding.attach(document.querySelector('#page-root'));
    registry.scan(document.querySelector('#page-root'));

    document.querySelector('#trigger').click();
    await settle();
    const modal = document.querySelector('#dynamicModal');
    modal.dispatchEvent(new Event('hide.bs.modal'));
    modal.dispatchEvent(new Event('hidden.bs.modal'));

    const opened = nextEvent('sten:modal:opened');
    document.querySelector('#trigger').click();
    await settle();
    pendingReads[1](htmlResponse(editorMarkup(2, 'Fresh')));
    await opened;
    await settle();

    pendingReads[0](htmlResponse(editorMarkup(1, 'Obsolete')));
    await settle();

    expect(document.querySelector('#representation-value').value).toBe('Fresh');
    expect(document.querySelector('[name="lock_version"]').value).toBe('2');
    expect(modalBinding.isDirty()).toBe(false);

    await save();
    expect(writes()).toHaveLength(1);
    const sent = writes()[0][1].body;
    expect(sent.get('lock_version')).toBe('2');
    expect(sent.get('value')).toBe('Fresh');
  });
});
