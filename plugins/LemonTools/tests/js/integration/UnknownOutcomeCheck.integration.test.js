import { afterEach, beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../unit/helpers/loadBrowserScript.js';

// UX-S01 T10: an outcome-unknown save offers a read-only check of the current record. Only the server's
// write correlation (M6) proves an outcome; without it the draft is kept and nothing is resent or reapplied.
const EDIT_URL = '/language-dictionary/forms/1/representations/1/edit';
const OTHER_URL = '/language-dictionary/forms/1/representations/2/edit';
const WRITE_URL = '/language-dictionary/forms/1/representations/1';
const INCONCLUSIVE = 'This check cannot tell whether your save was applied';
const WRITE_ID = /^[A-Za-z0-9-]{16,64}$/;

function trigger(id, url) {
  return `
    <a class="modal-trigger" id="${id}" href="${url}" data-sten-endpoint="${url}"
      data-sten-response-mode="fragment" data-sten-modal-body-target="#representation-modal-body"
      data-sten-allowed-targets="#representation-modal-body,#form-1-representations"
      data-sten-modal-title="Edit Representation">Edit</a>`;
}

function escapeAttr(value) {
  return String(value).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;');
}

function editorHtml({ id = 1, lock, value, outcome = null }) {
  const outcomeAttributes = outcome
    ? ` data-sten-write-outcome="${outcome.outcome}"${outcome.resultingVersion
      ? ` data-sten-write-resulting-version="${outcome.resultingVersion}"` : ''}`
    : '';

  return `
    <div class="form content">
      <h2>Edit Representation</h2>
      <form id="representation-form-${id}" action="/language-dictionary/forms/1/representations/${id}" method="post"${outcomeAttributes}
        data-sten-current-url="/language-dictionary/forms/1/representations/${id}/edit"
        data-sten-component="ajax-form" data-sten-key="representation-form" data-sten-response-mode="fragment"
        data-sten-allowed-targets="#representation-modal-body,#form-1-representations">
        <input type="hidden" name="_method" value="PATCH">
        <input type="hidden" name="_csrfToken" value="integration-token-unknown">
        <label for="representation-value">Value</label>
        <input type="text" id="representation-value" name="value" value="${escapeAttr(value)}">
        <input type="hidden" name="lock_version" value="${lock}">
        <button type="submit">Save Representation</button>
      </form>
    </div>`;
}

function htmlResponse(html, status = 200, redirected = false) {
  return {
    ok: status < 300, status, redirected,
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

async function settle() {
  for (let i = 0; i < 5; i += 1) {
    await Promise.resolve();
  }
  await new Promise((resolve) => setTimeout(resolve, 0));
}

describe('Integration: outcome-unknown read-only check (UX-S01 T10)', () => {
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
    // Writes are held until the test releases them; reads are scripted per test.
    server = {
      lock: 1,
      value: 'Stored',
      writes: [],
      writeHeaders: [],
      reads: [],
      readResponse: null,
      holdRead: null,
      releaseWrite: null,
      // M6: write identifier => version that write committed.
      committed: new Map(),
      correlate: true,
    };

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
        const held = server.holdRead;
        if (held) {
          await held;
        }
        if (server.readResponse) {
          return server.readResponse();
        }
        const id = String(url).includes('/representations/2/') ? 2 : 1;
        const query = new URL(String(url), window.location.origin).searchParams;
        const writeId = query.get('write_id');
        let outcome = null;
        if (server.correlate && id === 1 && writeId && query.get('version')) {
          outcome = server.committed.has(writeId)
            ? { outcome: 'committed', resultingVersion: server.committed.get(writeId) }
            : { outcome: server.lock > Number(query.get('version')) ? 'not_committed' : 'pending' };
        }

        return htmlResponse(editorHtml({
          id, lock: server.lock, value: id === 2 ? 'Other record' : server.value, outcome,
        }));
      }
      server.writes.push(Object.fromEntries(init.body.entries()));
      server.writeHeaders.push(init.headers || {});

      return new Promise((resolve) => {
        server.releaseWrite = resolve;
      });
    });

    document.head.querySelectorAll('meta[name="csrfToken"]').forEach((node) => node.remove());
    const meta = document.createElement('meta');
    meta.setAttribute('name', 'csrfToken');
    meta.setAttribute('content', 'integration-token-unknown');
    document.head.appendChild(meta);

    document.body.innerHTML = `
      <div id="page-root">
        <div id="form-1-representations">${trigger('trigger-a', EDIT_URL)}${trigger('trigger-b', OTHER_URL)}</div>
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
      unknownAfterMs: 20,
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
  const checkButton = () => modal().querySelector('[data-sten-unknown-action="check"]');
  const save = () => $('#representation-form-1 [type="submit"]');

  async function open(triggerId) {
    const opened = nextEvent('sten:modal:opened');
    click($(`#${triggerId}`));
    await opened;
    await settle();
  }

  async function unknownSave(draft) {
    await open('trigger-a');
    $('#representation-value').value = draft;
    const unknown = nextEvent('sten:request:unknown');
    $('#representation-form-1').dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
    await unknown;
    await settle();
  }

  async function check() {
    click(checkButton());
    await settle();
    await settle();
  }

  test('outcome-unknown offers one labelled read-only check and nothing else', async () => {
    await unknownSave('My draft');

    const button = checkButton();
    expect(button).not.toBeNull();
    expect(button.type).toBe('button');
    expect(button.textContent.trim()).toBe('Check current record');
    expect(button.disabled).toBe(false);
    expect(save().disabled).toBe(true);
    expect(modal().querySelectorAll('[data-sten-conflict-action]')).toHaveLength(0);
    expect(server.reads).toHaveLength(1);
    expect(server.writes).toHaveLength(1);
  });

  test('a keyboard save that becomes unknown moves focus from the disabled Save to the check', async () => {
    await open('trigger-a');
    $('#representation-value').value = 'My draft';
    save().focus();
    const unknown = nextEvent('sten:request:unknown');
    $('#representation-form-1').dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
    await unknown;
    await settle();

    expect(save().disabled).toBe(true);
    expect(document.activeElement).toBe(checkButton());
  });

  test.each([
    ['the write is still pending and the stored value differs from the draft', 1, 'Stored', true],
    ['the write is still pending and the stored value matches the draft', 1, 'My draft', true],
    ['the server reports no correlation and a newer version holds the draft value', 2, 'My draft', false],
    ['the server reports no correlation and a newer version holds another value', 2, 'Someone else', false],
  ])('a successful check proves neither outcome when %s', async (_label, lock, value, correlate) => {
    await unknownSave('My draft');
    server.lock = lock;
    server.value = value;
    server.correlate = correlate;

    await check();

    expect(server.reads).toHaveLength(2);
    expect(server.reads[1].url).toContain(EDIT_URL);
    expect(server.reads[1].headers['X-Sten-Response-Mode']).toBe('fragment');
    expect(server.writes).toHaveLength(1);

    const panel = modal().querySelector('[data-sten-current-check]');
    expect(panel).not.toBeNull();
    const heading = panel.querySelector('h3');
    expect(heading.textContent).toBe('Current saved record');
    expect(document.activeElement).toBe(heading);
    expect(Array.from(panel.querySelectorAll('thead th')).map((cell) => cell.textContent))
      .toEqual(['Field', 'Your draft', 'Current saved record']);
    const cells = Array.from(panel.querySelectorAll('tbody td')).map((cell) => cell.textContent);
    expect(cells).toEqual(['My draft', value]);
    expect(panel.textContent).toContain(INCONCLUSIVE);
    expect(panel.textContent).toContain(`Your draft was based on version 1. The current saved version is ${lock}.`);
    expect(panel.querySelectorAll('button')).toHaveLength(0);
    expect(modal().querySelectorAll('[data-sten-conflict-action]')).toHaveLength(0);

    expect($('#representation-value').value).toBe('My draft');
    expect(save().disabled).toBe(true);
    expect($('#representation-form-1').dataset.stenRequestState).toBe('unknown');
    requestClose();
    expect(modal().classList.contains('show')).toBe(true);
    expect(modal().querySelector('[data-sten-confirmation]')).not.toBeNull();
  });

  test.each([
    ['a server error', () => htmlResponse('Server error', 500)],
    ['a network failure', () => { throw new TypeError('Failed to fetch'); }],
  ])('an unavailable check after %s keeps the draft and allows a recheck', async (_label, failure) => {
    await unknownSave('My draft');
    server.readResponse = failure;

    await check();

    expect(modal().querySelector('[data-sten-current-check]')).toBeNull();
    expect(modal().querySelector('[data-sten-recovery-status]').textContent)
      .toBe('The current record could not be loaded. Your draft is unchanged. You can check again.');
    expect($('#representation-value').value).toBe('My draft');
    expect(save().disabled).toBe(true);
    expect(checkButton().disabled).toBe(false);

    server.readResponse = null;
    await check();
    expect(server.reads).toHaveLength(3);
    expect(modal().querySelector('[data-sten-current-check]')).not.toBeNull();
    expect(server.writes).toHaveLength(1);
  });

  test('an unavailable check after a sign-in redirect keeps the draft and offers sign-in without a blind retry', async () => {
    await unknownSave('My draft');
    server.readResponse = () => htmlResponse('<form id="login"></form>', 200, true);

    await check();

    expect(modal().querySelector('[data-sten-current-check]')).toBeNull();
    expect(modal().querySelector('[data-sten-unknown-action="check"]')).toBeNull();
    expect(modal().querySelector('[data-sten-recovery-status]').textContent)
      .toContain('Your session may have ended. Sign in, then check the current record again.');
    expect(modal().querySelector('[data-sten-recovery-status] [data-sten-sign-in]').getAttribute('href')).toBe('/login');
    expect($('#representation-value').value).toBe('My draft');
    expect(save().disabled).toBe(true);
    expect(server.writes).toHaveLength(1);
  });

  test('the late write response clears the check; a check read arriving after it changes nothing', async () => {
    await unknownSave('My draft');
    let releaseRead;
    server.holdRead = new Promise((resolve) => { releaseRead = resolve; });
    click(checkButton());
    await settle();

    const ended = nextEvent('sten:request:success');
    server.releaseWrite(jsonResponse(422, {
      success: false,
      kind: 'validation',
      message: 'Fix the highlighted fields.',
      fragments: [],
      state: { closeModal: false },
      errors: { value: { required: 'Required.' } },
    }));
    await ended;
    await settle();
    expect(checkButton()).toBeNull();
    expect(save().disabled).toBe(false);
    const focused = document.activeElement;

    releaseRead();
    await settle();
    await settle();
    expect(modal().querySelector('[data-sten-current-check]')).toBeNull();
    expect(modal().querySelector('[data-sten-recovery-status]')).toBeNull();
    expect(document.activeElement).toBe(focused);
  });

  test('a check read that arrives after a discard and a transfer to B never mutates, focuses or announces in B', async () => {
    await unknownSave('My draft');
    let releaseRead;
    server.holdRead = new Promise((resolve) => { releaseRead = resolve; });
    click(checkButton());
    await settle();

    requestClose();
    click(modal().querySelector('[data-sten-confirm="discard"]'));
    expect(modal().classList.contains('show')).toBe(false);
    server.holdRead = null;
    await open('trigger-b');
    const bForm = $('#representation-form-2');
    expect(bForm).not.toBeNull();
    const bHtml = modal().innerHTML;
    const focused = document.activeElement;

    releaseRead();
    await settle();
    await settle();
    expect(modal().innerHTML).toBe(bHtml);
    expect(document.activeElement).toBe(focused);
    expect(server.writes).toHaveLength(1);
  });

  // M6: the server proves a committed or not-committed outcome by the write identifier.
  const writeIdOf = (index) => server.writeHeaders[index]['X-Sten-Write-Id'];
  const recoveryStatus = () => modal().querySelector('[data-sten-recovery-status]');

  function commitHeldWrite(lock = 2) {
    server.committed.set(writeIdOf(server.writeHeaders.length - 1), lock);
    server.lock = lock;
    server.value = 'My draft';
  }

  async function submitEditor() {
    $('#representation-form-1').dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
    await settle();
  }

  test('every enhanced save sends a fresh write identifier and the check asks about that write', async () => {
    await unknownSave('My draft');
    const first = writeIdOf(0);
    expect(first).toMatch(WRITE_ID);

    await check();
    const query = new URL(server.reads[1].url, window.location.origin).searchParams;
    expect(query.get('write_id')).toBe(first);
    expect(query.get('version')).toBe('1');
    expect(modal().querySelector('[data-sten-current-check]').textContent).toContain(INCONCLUSIVE);

    const ended = nextEvent('sten:request:success');
    server.releaseWrite(jsonResponse(422, {
      success: false, kind: 'validation', message: 'Fix the highlighted fields.', fragments: [], state: { closeModal: false },
    }));
    await ended;
    await settle();
    await submitEditor();

    expect(server.writes).toHaveLength(2);
    expect(writeIdOf(1)).toMatch(WRITE_ID);
    expect(writeIdOf(1)).not.toBe(first);
  });

  test('a committed write reconciles the editor to the saved version and frees it for the next save', async () => {
    await unknownSave('My draft');
    const pending = $('#representation-form-1');
    commitHeldWrite(2);

    await check();

    const fresh = $('#representation-form-1');
    expect(fresh).not.toBe(pending);
    expect(fresh.querySelector('[name="lock_version"]').value).toBe('2');
    expect($('#representation-value').value).toBe('My draft');
    expect(fresh.dataset.stenRequestState).toBeUndefined();
    expect(save().disabled).toBe(false);
    expect(modal().querySelector('[data-sten-current-check]')).toBeNull();
    expect(checkButton()).toBeNull();
    expect(recoveryStatus().textContent).toBe('Your save was applied as version 2.');
    expect(document.activeElement).toBe($('#representation-value'));
    expect(server.writes).toHaveLength(1);

    const html = modal().innerHTML;
    const orphaned = nextEvent('sten:request:orphaned');
    server.releaseWrite(jsonResponse(200, { success: true, fragments: [], state: { closeModal: true } }));
    await orphaned;
    await settle();
    expect(modal().innerHTML).toBe(html);
    expect(modal().classList.contains('show')).toBe(true);

    $('#representation-value').value = 'Second edit';
    await submitEditor();
    expect(server.writes).toHaveLength(2);
    expect(server.writes[1].lock_version).toBe('2');
  });

  test('a committed write that was since superseded says so and shows the current version', async () => {
    await unknownSave('My draft');
    commitHeldWrite(2);
    server.lock = 3;
    server.value = 'Someone else';

    await check();

    expect($('#representation-form-1 [name="lock_version"]').value).toBe('3');
    expect($('#representation-value').value).toBe('Someone else');
    expect(recoveryStatus().textContent)
      .toBe('Your save was applied as version 2. The record has since changed; this editor shows the current version 3.');
    expect(save().disabled).toBe(false);
  });

  test('contradictory committed evidence stays inconclusive', async () => {
    await unknownSave('My draft');
    commitHeldWrite(3);
    server.lock = 2;

    await check();

    const panel = modal().querySelector('[data-sten-current-check]');
    expect(panel.textContent).toContain(INCONCLUSIVE);
    expect($('#representation-form-1').dataset.stenRequestState).toBe('unknown');
    expect(save().disabled).toBe(true);
  });

  test('a write proven not committed keeps the draft and offers reapply or discard', async () => {
    await unknownSave('My draft');
    server.lock = 2;
    server.value = 'Someone else';

    await check();

    const panel = modal().querySelector('[data-sten-current-check]');
    expect(panel.querySelector('h3').textContent).toBe('Your save was not applied');
    expect(document.activeElement).toBe(panel.querySelector('h3'));
    expect(panel.textContent).toContain('Your draft was based on version 1. The current saved version is 2.');
    expect(panel.textContent).not.toContain(INCONCLUSIVE);
    expect(Array.from(panel.querySelectorAll('tbody td')).map((cell) => cell.textContent))
      .toEqual(['My draft', 'Someone else']);
    expect(Array.from(panel.querySelectorAll('button')).map((button) => button.textContent))
      .toEqual(['Reapply draft to fresh form', 'Discard my draft and use current']);
    expect(save().disabled).toBe(true);
    expect($('#representation-value').value).toBe('My draft');
    expect(server.writes).toHaveLength(1);

    click(panel.querySelector('[data-sten-conflict-action="reapply"]'));
    await settle();
    await settle();

    expect($('#representation-form-1 [name="lock_version"]').value).toBe('2');
    expect($('#representation-value').value).toBe('My draft');
    expect(save().disabled).toBe(false);
    expect(modal().querySelector('[data-sten-reapplied-draft]')).not.toBeNull();
    expect(server.writes).toHaveLength(1);

    await submitEditor();
    expect(server.writes).toHaveLength(2);
    expect(server.writes[1].lock_version).toBe('2');
    expect(server.writes[1].value).toBe('My draft');
  });

  test('a write proven not committed can be discarded for the current version', async () => {
    await unknownSave('My draft');
    server.lock = 2;
    server.value = 'Someone else';
    await check();

    click(modal().querySelector('[data-sten-current-check] [data-sten-conflict-action="discard"]'));
    click(modal().querySelector('[data-sten-confirm="discard"]'));
    await settle();
    await settle();

    expect($('#representation-form-1 [name="lock_version"]').value).toBe('2');
    expect($('#representation-value').value).toBe('Someone else');
    expect(save().disabled).toBe(false);
    expect(server.writes).toHaveLength(1);
  });
});
