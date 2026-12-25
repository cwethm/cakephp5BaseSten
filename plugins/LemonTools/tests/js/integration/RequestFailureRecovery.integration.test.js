import { afterEach, beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../unit/helpers/loadBrowserScript.js';

const EDIT_URL = '/language-dictionary/forms/1/representations/1/edit';
const WRITE_URL = '/language-dictionary/forms/1/representations/1';
const DRAFT = 'My unsaved draft';

function editorHtml({ lock = 1, value = 'Stored' } = {}) {
  return `
    <form id="representation-form-1" action="${WRITE_URL}" method="post"
      data-sten-current-url="${EDIT_URL}" data-sten-component="ajax-form" data-sten-key="representation-form"
      data-sten-response-mode="fragment">
      <input type="hidden" name="_method" value="PATCH">
      <input type="hidden" name="_csrfToken" value="test-token">
      <label for="representation-value">Value</label>
      <input id="representation-value" name="value" value="${value}">
      <input type="hidden" name="lock_version" value="${lock}">
      <button type="submit">Save</button>
    </form>`;
}

function response(status, body, contentType = 'application/json; charset=utf-8', redirected = false, url = '') {
  return {
    ok: status >= 200 && status < 300,
    status,
    redirected,
    url,
    headers: { get: () => contentType },
    text: async () => body,
  };
}

function successResponse(html = editorHtml()) {
  return response(200, html, 'text/html; charset=utf-8');
}

function failureEnvelope(kind, message) {
  return JSON.stringify({ success: false, kind, message, errors: {}, fragments: [] });
}

async function settle() {
  for (let i = 0; i < 5; i += 1) {
    await Promise.resolve();
  }
  await new Promise((resolve) => setTimeout(resolve, 0));
}

describe('Integration: UX-S01 T11 request failure recovery', () => {
  let previousFetch;
  let previousBootstrap;
  let fetchImpl;
  let server;
  let modalBinding;
  let ajaxBinding;
  let recoveryBinding;
  let listeners;
  let requestEvents;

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
    requestEvents = { unknown: vi.fn(), rejected: vi.fn() };
    document.addEventListener('sten:request:unknown', requestEvents.unknown);
    document.addEventListener('sten:request:rejected', requestEvents.rejected);
    listeners.push(['sten:request:unknown', requestEvents.unknown], ['sten:request:rejected', requestEvents.rejected]);
    server = { writes: [], reads: [], writeResult: null, readResult: null };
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
    fetchImpl = vi.fn(async (url, init = {}) => {
      if ((init.method || 'GET') === 'GET') {
        server.reads.push(String(url));
        if (server.readResult) {
          const next = server.readResult;
          server.readResult = null;
          if (next instanceof Error) {
            throw next;
          }
          return next;
        }
        return successResponse();
      }
      server.writes.push({ url: String(url), body: Object.fromEntries(init.body.entries()), headers: init.headers });
      if (server.writeResult instanceof Error) {
        throw server.writeResult;
      }
      if (server.writeResult) {
        return server.writeResult;
      }
      return response(200, JSON.stringify({
        success: true, kind: 'success', fragments: [], state: { closeModal: false },
      }));
    });
    globalThis.fetch = fetchImpl;

    document.body.innerHTML = `
      <div id="page-root">
        <div class="modal" id="dynamicModal" aria-hidden="true">
          <h5 id="dynamicModalLabel"></h5>
          <div class="modal-body" id="dynamicModalBody"></div>
        </div>
      </div>`;

    const root = document.querySelector('#page-root');
    modalBinding = new window.ModalBinding({
      fetchImpl,
      processElement: () => {},
      logger: { error: vi.fn(), warn: vi.fn() },
    });
    ajaxBinding = new window.AjaxFormBinding({
      fetchImpl,
      csrfTokenProvider: null,
      requestState: new window.RequestState(),
      fragmentUpdater: new window.FragmentUpdater(),
      processElement: () => {},
      logger: { error: vi.fn() },
      unknownAfterMs: 5000,
    });
    recoveryBinding = new window.ConflictRecoveryBinding({
      modalBinding,
      fetchImpl,
      logger: { error: vi.fn(), warn: vi.fn() },
    });
    ajaxBinding.attach(root);
    recoveryBinding.attach(root);
  });

  afterEach(() => {
    globalThis.fetch = previousFetch;
    window.bootstrap = previousBootstrap;
    listeners.forEach(([name, handler]) => document.removeEventListener(name, handler));
    ajaxBinding?.detach(document.querySelector('#page-root'));
    recoveryBinding?.detach(document.querySelector('#page-root'));
  });

  function nextEvent(name) {
    return new Promise((resolve) => {
      const handler = (event) => resolve(event);
      document.addEventListener(name, handler, { once: true });
      listeners.push([name, handler]);
    });
  }

  const modal = () => document.querySelector('#dynamicModal');
  const form = () => document.querySelector('#representation-form-1');
  const value = () => document.querySelector('#representation-value');
  const save = () => form()?.querySelector('[type="submit"]');
  const click = (element) => element.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true }));

  async function openEditor() {
    await modalBinding.loadModalContent(EDIT_URL, {
      mode: 'form',
      responseMode: 'fragment',
      modalBodyTarget: '#dynamicModalBody',
      modalTitle: 'Edit representation',
    });
    await settle();
  }

  async function submitDraft() {
    await openEditor();
    value().value = DRAFT;
    server.writeResult = new TypeError('Failed to fetch');
    form().dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
    await settle();
  }

  test.each([
    ['a network error', () => new TypeError('Failed to fetch')],
    ['a 500 response', () => response(500, failureEnvelope('server_error', 'Server error.'))],
    ['a malformed success response', () => response(200, '<html>not JSON</html>', 'text/html; charset=utf-8')],
    ['a redirect away from sign-in', () => response(
      200,
      '<html>Unexpected redirect target</html>',
      'text/html; charset=utf-8',
      true,
      `${window.location.origin}/language-dictionary/forms`,
    )],
  ])('an ambiguous write failure after %s immediately enters outcome unknown', async (_label, result) => {
    server.writeResult = result();
    await openEditor();
    value().value = DRAFT;
    form().dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
    await settle();

    expect(requestEvents.unknown).toHaveBeenCalledTimes(1);
    expect(form().dataset.stenRequestState).toBe('unknown');
    expect(save().disabled).toBe(true);
    expect(value().value).toBe(DRAFT);
    expect(modal().querySelector('[data-sten-unknown-action="check"]')).not.toBeNull();
    expect(server.writes).toHaveLength(1);

    click(modal().querySelector('[data-sten-unknown-action="check"]'));
    await settle();
    expect(modal().querySelector('[data-sten-current-check]')).not.toBeNull();
    expect(modal().querySelector('[data-sten-current-check]').textContent)
      .toContain('This check cannot tell whether your save was applied');
    expect(server.writes).toHaveLength(1);
  });

  test('an error applying the response correlates against the originally submitted version', async () => {
    server.writeResult = response(200, JSON.stringify({
      success: true,
      kind: 'success',
      fragments: [{ key: 'representation', target: '#representation-form-1', mode: 'replace-inner', html: '' }],
      state: { closeModal: false },
    }));
    await openEditor();
    value().value = DRAFT;
    ajaxBinding.fragmentUpdater.applyAll = () => {
      form().querySelector('[name="lock_version"]').value = '2';
      throw new Error('Fragment application failed');
    };
    form().dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
    await settle();

    expect(form().dataset.stenRequestState).toBe('unknown');
    expect(form().dataset.stenWriteVersion).toBe('1');
    click(modal().querySelector('[data-sten-unknown-action="check"]'));
    await settle();
    expect(new URL(server.reads.at(-1), window.location.origin).searchParams.get('version')).toBe('1');
    expect(server.writes).toHaveLength(1);
  });

  test('a protected-form 400 retains the draft and only enables saving after a fresh form is loaded', async () => {
    server.writeResult = response(400, failureEnvelope('integrity', 'This form has expired or was changed. Reload it and try again.'));
    await openEditor();
    value().value = DRAFT;
    form().dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
    await settle();

    expect(requestEvents.rejected).toHaveBeenCalledTimes(1);
    expect(form().dataset.stenRequestState).toBe('rejected');
    expect(value().value).toBe(DRAFT);
    expect(save().disabled).toBe(true);
    expect(form().querySelector('[role="alert"]').textContent).toContain('This form has expired or was changed');
    expect(form().querySelector('[data-sten-request-action="reload"]')).not.toBeNull();
    expect(server.writes).toHaveLength(1);

    click(form().querySelector('[data-sten-request-action="reload"]'));
    await settle();
    await settle();
    expect(server.reads).toHaveLength(2);
    expect(form().querySelector('[name="lock_version"]').value).toBe('1');
    expect(value().value).toBe(DRAFT);
    expect(save().disabled).toBe(false);
    expect(server.writes).toHaveLength(1);
  });

  test.each([
    [403, 'Your session or permissions have changed'],
    [404, 'This item is unavailable'],
  ])('a write %s preserves the draft, does not disclose or retry, and requires reload', async (status, message) => {
    server.writeResult = response(status, '<html>private detail</html>', 'text/html; charset=utf-8');
    await openEditor();
    value().value = DRAFT;
    form().dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
    await settle();

    expect(form().dataset.stenRequestState).toBe('rejected');
    expect(value().value).toBe(DRAFT);
    expect(save().disabled).toBe(true);
    expect(form().textContent).toContain(message);
    expect(form().textContent).not.toContain('private detail');
    expect(server.writes).toHaveLength(1);

    click(form().querySelector('[data-sten-request-action="reload"]'));
    await settle();
    await settle();
    expect(server.reads).toHaveLength(2);
    expect(value().value).toBe(DRAFT);
    expect(save().disabled).toBe(false);
    expect(server.writes).toHaveLength(1);
  });

  test('a redirected write is treated as an authentication rejection and never inserts login HTML', async () => {
    server.writeResult = response(
      200,
      '<form id="login">Sign in</form>',
      'text/html; charset=utf-8',
      true,
      `${window.location.origin}/login`,
    );
    await openEditor();
    value().value = DRAFT;
    form().dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
    await settle();

    expect(form().dataset.stenRequestState).toBe('rejected');
    expect(value().value).toBe(DRAFT);
    expect(form().querySelector('#login')).toBeNull();
    const signIn = form().querySelector('[data-sten-request-error] [data-sten-sign-in]');
    expect(signIn?.getAttribute('href')).toBe('/login');
    expect(signIn?.getAttribute('target')).toBe('_blank');
    expect(server.writes).toHaveLength(1);
  });

  test('a current-record read rejected with 400 is not offered as an unchanged retry', async () => {
    await submitDraft();
    server.readResult = response(400, failureEnvelope('bad_request', 'Request rejected.'));
    click(modal().querySelector('[data-sten-unknown-action="check"]'));
    await settle();

    expect(value().value).toBe(DRAFT);
    expect(save().disabled).toBe(true);
    expect(modal().querySelector('[data-sten-unknown-action="check"]')).toBeNull();
    expect(modal().querySelector('[data-sten-recovery-status]').textContent)
      .toContain('Request rejected.');
    expect(server.writes).toHaveLength(1);
  });

  test.each([
    [403, 'You do not have permission to load this record.'],
    [404, 'This item is unavailable.'],
  ])('a current-record read rejected with %s preserves concealment and draft', async (status, message) => {
    await submitDraft();
    server.readResult = response(
      status,
      failureEnvelope(status === 403 ? 'forbidden' : 'not_found', message),
    );
    click(modal().querySelector('[data-sten-unknown-action="check"]'));
    await settle();

    expect(value().value).toBe(DRAFT);
    expect(save().disabled).toBe(true);
    expect(modal().querySelector('[data-sten-unknown-action="check"]')).toBeNull();
    expect(modal().textContent).toContain(message);
    expect(modal().querySelector('[data-sten-recovery-status]')).not.toBeNull();
    expect(server.writes).toHaveLength(1);
  });

  test('a failed initial editor read offers retry only for a safe transient failure', async () => {
    server.readResult = response(503, 'Unavailable', 'text/html; charset=utf-8');
    await openEditor();
    const retry = modal().querySelector('[data-sten-modal-load-retry]');
    expect(retry).not.toBeNull();
    click(retry);
    await settle();
    expect(modal().querySelector('#representation-form-1')).not.toBeNull();
    expect(server.reads).toHaveLength(2);
  });

  test.each([
    [400, 'The editor request was rejected'],
    [403, 'You are not permitted to load this editor'],
    [404, 'This item is unavailable'],
  ])('a failed initial editor read with status %s gives safe guidance, not a retry or response body', async (status, message) => {
    server.readResult = response(status, '<html>private detail</html>', 'text/html; charset=utf-8');
    await openEditor();

    expect(modal().textContent).toContain(message);
    expect(modal().textContent).not.toContain('private detail');
    expect(modal().querySelector('[data-sten-modal-load-retry]')).toBeNull();
  });

  test('a redirected initial editor read offers sign-in without inserting login HTML', async () => {
    server.readResult = response(200, '<form id="login">Sign in</form>', 'text/html; charset=utf-8', true);
    await openEditor();

    expect(modal().querySelector('#login')).toBeNull();
    expect(modal().querySelector('[data-sten-sign-in]')?.getAttribute('href')).toBe('/login');
  });
});
