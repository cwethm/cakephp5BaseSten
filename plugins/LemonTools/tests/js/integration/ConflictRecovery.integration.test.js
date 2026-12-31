import { afterEach, beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../unit/helpers/loadBrowserScript.js';

// UX-S01 T09: a legitimate conflict blocks the stale Save; recovery is deliberate and never writes by itself.
const EDIT_URL = '/language-dictionary/forms/1/representations/1/edit';
const WRITE_URL = '/language-dictionary/forms/1/representations/1';

function trigger() {
  return `
    <a class="modal-trigger" id="trigger" href="${EDIT_URL}" data-sten-endpoint="${EDIT_URL}"
      data-sten-response-mode="fragment" data-sten-modal-body-target="#representation-modal-body"
      data-sten-allowed-targets="#representation-modal-body,#form-1-representations"
      data-sten-modal-title="Edit Representation">Edit</a>`;
}

function escapeAttr(value) {
  return String(value).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;');
}

function editorHtml({ lock, value, preferred = false, token, conflict = false }) {
  const summary = conflict ? `
    <div id="representation-conflict-summary" class="alert alert-warning" role="alert" tabindex="-1">
      The record was changed by another editor.
      <p>Your draft was based on version ${lock}. Nothing has been saved.</p>
      <div data-sten-conflict-recovery="true">
        <button type="button" data-sten-conflict-action="compare">Compare current version</button>
        <button type="button" data-sten-conflict-action="reapply">Reapply draft to fresh form</button>
        <button type="button" data-sten-conflict-action="discard">Discard my draft and use current</button>
      </div>
    </div>` : '';
  const conflictAttrs = conflict
    ? `data-sten-conflict="true" data-sten-current-url="${EDIT_URL}" data-sten-draft-version="${lock}"`
    : '';

  return `
    <div class="form content">
      <h2>Edit Representation</h2>
      ${summary}
      <form id="representation-form-1" action="${WRITE_URL}" method="post" ${conflictAttrs}
        data-sten-component="ajax-form" data-sten-key="representation-form" data-sten-response-mode="fragment"
        data-sten-allowed-targets="#representation-modal-body,#form-1-representations">
        <input type="hidden" name="_method" value="PATCH">
        <input type="hidden" name="_csrfToken" value="integration-token-conflict">
        <label for="representation-type-id">Representation Type</label>
        <select id="representation-type-id" name="representation_type_id">
          <option value="">-- legacy type --</option><option value="1" selected>Orthographic</option>
        </select>
        <label for="representation-value">Value</label>
        <input type="text" id="representation-value" name="value" value="${escapeAttr(value)}">
        <input type="hidden" name="is_preferred" value="0">
        <label for="representation-is-preferred">Is Preferred</label>
        <input type="checkbox" id="representation-is-preferred" name="is_preferred" value="1" ${preferred ? 'checked' : ''}>
        <input type="hidden" name="lock_version" id="representation-lock-version" value="${lock}">
        <button type="submit" ${conflict ? 'disabled' : ''}>Save Representation</button>
        <div style="display:none"><input type="hidden" name="_Token[fields]" value="${token}"></div>
      </form>
    </div>`;
}

function htmlResponse(html, status = 200) {
  return {
    ok: status < 300, status, redirected: false,
    headers: { get: () => 'text/html; charset=utf-8' },
    text: async () => html,
  };
}

function jsonResponse(status, payload) {
  return {
    ok: status < 300, status, redirected: false,
    headers: { get: () => 'application/json; charset=utf-8' },
    text: async () => JSON.stringify(payload),
  };
}

function conflictResponse(lock, value, preferred = false) {
  return jsonResponse(409, {
    success: false,
    kind: 'conflict',
    message: 'This record was changed by another editor.',
    fragments: [{
      key: 'conflict-form',
      target: '#representation-modal-body',
      mode: 'replace-inner',
      html: editorHtml({ lock, value, preferred, token: `stale-token-${lock}`, conflict: true }),
    }],
    state: { closeModal: false, focusTarget: '#representation-conflict-summary' },
    errors: { lock_version: { conflict: 'The record was changed by another editor.' } },
  });
}

async function settle() {
  for (let i = 0; i < 5; i += 1) {
    await Promise.resolve();
  }
  await new Promise((resolve) => setTimeout(resolve, 0));
}

describe('Integration: conflict recovery (UX-S01 T09)', () => {
  let previousFetch;
  let previousBootstrap;
  let listeners;
  let server;
  let modalBinding;

  beforeEach(async () => {
    await loadBrowserScript('webroot/js/core/ComponentRegistry.js');
    await loadBrowserScript('webroot/js/core/CsrfTokenProvider.js');
    await loadBrowserScript('webroot/js/core/RequestState.js');
    await loadBrowserScript('webroot/js/core/FragmentUpdater.js');
    await loadBrowserScript('webroot/js/core/FormDirtyState.js');
    await loadBrowserScript('webroot/js/bindings/AjaxFormBinding.js');
    await loadBrowserScript('webroot/js/bindings/ModalBinding.js');
    await loadBrowserScript('webroot/js/bindings/ConflictRecoveryBinding.js');

    previousFetch = globalThis.fetch;
    previousBootstrap = window.bootstrap;
    listeners = [];
    // The stored record, the next write outcome and how reads behave are scripted per test.
    server = { lock: 1, value: 'Stored', preferred: false, writes: [], reads: [], nextWrite: null, readFailure: null, holdRead: null };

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

    globalThis.fetch = vi.fn(async (url, init = {}) => {
      if ((init.method || 'GET') === 'GET') {
        server.reads.push({ url: String(url), headers: init.headers || {} });
        if (server.holdRead) {
          await server.holdRead;
        }
        if (server.readFailure) {
          return htmlResponse('Server error', server.readFailure);
        }

        return htmlResponse(editorHtml({ lock: server.lock, value: server.value, preferred: server.preferred, token: `fresh-token-${server.lock}` }));
      }
      const body = Object.fromEntries(init.body.entries());
      server.writes.push(body);

      return server.nextWrite(body);
    });

    document.head.querySelectorAll('meta[name="csrfToken"]').forEach((node) => node.remove());
    const meta = document.createElement('meta');
    meta.setAttribute('name', 'csrfToken');
    meta.setAttribute('content', 'integration-token-conflict');
    document.head.appendChild(meta);

    document.body.innerHTML = `
      <div id="page-root">
        <div id="form-1-representations">${trigger()}</div>
        <div class="modal" id="dynamicModal" aria-hidden="true">
          <h5 id="dynamicModalLabel"></h5>
          <div class="modal-body" id="dynamicModalBody"></div>
        </div>
      </div>
    `;

    const registry = new window.ComponentRegistry();
    const processElement = (root) => registry.scan(root);
    modalBinding = new window.ModalBinding({ processElement, logger: { error: vi.fn(), warn: vi.fn() } });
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
      logger: { error: vi.fn() },
    });
    const recovery = new window.ConflictRecoveryBinding({ modalBinding, logger: { error: vi.fn() } });
    const root = document.querySelector('#page-root');
    registry.scan(root);
    ajaxBinding.attach(root);
    recovery.attach(root);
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

  const $ = (selector) => document.querySelector(selector);
  const modal = () => $('#dynamicModal');
  const requestClose = () => window.bootstrap.Modal.getOrCreateInstance(modal()).hide();
  const click = (element) => element.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true }));
  const action = (name) => modal().querySelector(`:not([hidden]) > [data-sten-conflict-action="${name}"], [data-sten-conflict-comparison] [data-sten-conflict-action="${name}"]`);

  async function openEditor() {
    const opened = nextEvent('sten:modal:opened');
    click($('#trigger'));
    await opened;
    await settle();
  }

  // Another editor saves first, then this editor submits its draft based on the old version.
  async function conflictWith(draft, { otherValue = 'Server value', preferred = false } = {}) {
    await openEditor();
    $('#representation-value').value = draft;
    server.lock = 2;
    server.value = otherValue;
    server.nextWrite = (body) => conflictResponse(Number(body.lock_version), body.value, body.is_preferred === '1');
    const done = nextEvent('sten:request:success');
    $('#representation-form-1').dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
    await done;
    await settle();
    if (preferred) {
      $('#representation-is-preferred').checked = true;
    }
  }

  test('a conflict blocks the stale Save and its dismissal always asks, even with an unchanged draft', async () => {
    await conflictWith('Stored');

    expect($('#representation-form-1').dataset.stenConflict).toBe('true');
    expect($('#representation-value').value).toBe('Stored');
    expect(modalBinding.isDirty()).toBe(false);

    $('#representation-form-1').dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
    await settle();
    expect(server.writes).toHaveLength(1);

    requestClose();
    expect(modal().classList.contains('show')).toBe(true);
    const dialog = modal().querySelector('[data-sten-confirmation]');
    expect(dialog).not.toBeNull();
    expect(document.getElementById(dialog.getAttribute('aria-describedby')).textContent)
      .toContain('another editor changed this record');

    click(dialog.querySelector('[data-sten-confirm="discard"]'));
    expect(modal().classList.contains('show')).toBe(false);
    expect(server.writes).toHaveLength(1);
  });

  test('Compare shows the labelled draft and current version; Back to draft changes neither draft nor baseline', async () => {
    await conflictWith('My draft', { otherValue: '<img src=x onerror="window.__xss=1">' });
    const reads = server.reads.length;

    click(action('compare'));
    await settle();

    expect(server.reads).toHaveLength(reads + 1);
    expect(server.reads.at(-1).url).toContain(EDIT_URL);
    expect(server.reads.at(-1).headers['X-Sten-Response-Mode']).toBe('fragment');
    const comparison = modal().querySelector('[data-sten-conflict-comparison]');
    expect(comparison).not.toBeNull();
    const headers = Array.from(comparison.querySelectorAll('thead th')).map((th) => th.textContent.trim());
    expect(headers).toEqual(['Field', 'Your submitted draft', 'Current server version']);
    const valueRow = Array.from(comparison.querySelectorAll('tbody tr'))
      .find((row) => row.querySelector('th').textContent.trim() === 'Value');
    expect(Array.from(valueRow.querySelectorAll('td')).map((td) => td.textContent))
      .toEqual(['My draft', '<img src=x onerror="window.__xss=1">']);
    expect(comparison.querySelector('img')).toBeNull();
    expect(window.__xss).toBeUndefined();
    expect(comparison.textContent).toContain('Your draft was based on version 1. The current server version is 2.');
    expect(document.activeElement).toBe(comparison.querySelector('h3'));
    expect($('#representation-form-1').hidden).toBe(true);
    expect(server.writes).toHaveLength(1);

    click(comparison.querySelector('[data-sten-comparison-action="back"]'));

    expect(modal().querySelector('[data-sten-conflict-comparison]')).toBeNull();
    expect($('#representation-form-1').hidden).toBe(false);
    expect($('#representation-value').value).toBe('My draft');
    expect($('#representation-form-1').dataset.stenConflict).toBe('true');
    expect(modalBinding.isDirty()).toBe(true);
    $('#representation-value').value = 'Stored';
    expect(modalBinding.isDirty()).toBe(false);
    expect(document.activeElement).toBe($('#representation-conflict-summary'));
  });

  test('Reapply copies only editable draft fields into a fresh form; Save is a separate write and a second conflict keeps the latest draft', async () => {
    await conflictWith('My draft', { preferred: true });

    click(action('reapply'));
    await settle();

    const form = $('#representation-form-1');
    expect(form.dataset.stenConflict).toBeUndefined();
    expect(form.querySelector('[type="submit"]').disabled).toBe(false);
    expect(form.querySelector('[name="lock_version"]').value).toBe('2');
    expect(form.querySelector('[name="_Token[fields]"]').value).toBe('fresh-token-2');
    expect($('#representation-value').value).toBe('My draft');
    expect($('#representation-is-preferred').checked).toBe(true);
    expect(document.activeElement).toBe($('#representation-value'));
    expect(modal().querySelector('[data-sten-recovery-status]').textContent)
      .toBe('Nothing has been saved yet. Review the reapplied draft, then choose Save.');
    const kept = modal().querySelector('[data-sten-reapplied-draft]');
    expect(kept.textContent).toContain('Your submitted draft');
    expect(kept.textContent).toContain('My draft');
    expect(server.writes).toHaveLength(1);

    // The fresh server values are the new baseline; the copied draft makes the editor dirty.
    expect(modalBinding.isDirty()).toBe(true);
    $('#representation-value').value = 'Server value';
    $('#representation-is-preferred').checked = false;
    expect(modalBinding.isDirty()).toBe(false);
    $('#representation-value').value = 'My draft';

    server.lock = 3;
    server.value = 'Third editor value';
    const done = nextEvent('sten:request:success');
    form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
    await done;
    await settle();

    expect(server.writes).toHaveLength(2);
    expect(server.writes[1].lock_version).toBe('2');
    expect(server.writes[1]['_Token[fields]']).toBe('fresh-token-2');
    expect(server.writes[1].value).toBe('My draft');
    expect($('#representation-form-1').dataset.stenConflict).toBe('true');
    expect($('#representation-form-1').dataset.stenDraftVersion).toBe('2');
    expect($('#representation-value').value).toBe('My draft');
    await new Promise((resolve) => setTimeout(resolve, 20));
    expect(server.writes).toHaveLength(2);
  });

  test('Discard my draft needs confirmation and a successful fresh read; Keep my draft and a failed read keep the draft', async () => {
    await conflictWith('My draft');
    const reads = server.reads.length;

    click(action('discard'));
    let dialog = modal().querySelector('[data-sten-confirmation]');
    expect(dialog.getAttribute('role')).toBe('alertdialog');
    expect(document.getElementById(dialog.getAttribute('aria-labelledby')).textContent)
      .toBe('Discard your draft and use the current version?');
    expect(document.activeElement.textContent).toBe('Keep my draft');
    click(dialog.querySelector('[data-sten-confirm="keep"]'));
    expect(modal().querySelector('[data-sten-confirmation]')).toBeNull();
    expect(server.reads).toHaveLength(reads);
    expect($('#representation-value').value).toBe('My draft');

    server.readFailure = 500;
    click(action('discard'));
    dialog = modal().querySelector('[data-sten-confirmation]');
    expect(dialog.querySelector('[data-sten-confirm="discard"]').textContent).toBe('Discard my draft');
    click(dialog.querySelector('[data-sten-confirm="discard"]'));
    await settle();
    expect(server.reads).toHaveLength(reads + 1);
    expect($('#representation-value').value).toBe('My draft');
    expect($('#representation-form-1').dataset.stenConflict).toBe('true');
    expect(modal().querySelector('[data-sten-recovery-status]').textContent)
      .toBe('The current version could not be loaded. Your draft is unchanged.');

    server.readFailure = null;
    click(action('discard'));
    click(modal().querySelector('[data-sten-confirm="discard"]'));
    await settle();

    expect($('#representation-form-1').dataset.stenConflict).toBeUndefined();
    expect($('#representation-value').value).toBe('Server value');
    expect(modalBinding.isDirty()).toBe(false);
    expect(server.writes).toHaveLength(1);
    expect(modal().querySelector('[data-sten-recovery-status]').textContent)
      .toBe('Showing the current version. Your draft was discarded; nothing was saved.');

    requestClose();
    expect(modal().classList.contains('show')).toBe(false);
  });

  test('a recovery read that arrives after the editor was discarded and closed changes nothing', async () => {
    await conflictWith('My draft');
    let release;
    server.holdRead = new Promise((resolve) => { release = resolve; });

    click(action('reapply'));
    await settle();
    requestClose();
    click(modal().querySelector('[data-sten-confirm="discard"]'));
    expect(modal().classList.contains('show')).toBe(false);

    release();
    await settle();

    expect(modal().querySelector('form')).toBeNull();
    expect(modal().querySelector('[data-sten-reapplied-draft]')).toBeNull();
    expect(server.writes).toHaveLength(1);
  });
});
