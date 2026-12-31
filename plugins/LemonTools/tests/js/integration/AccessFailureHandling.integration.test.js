import { afterEach, beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../unit/helpers/loadBrowserScript.js';

const LOGIN_HTML = '<form id="login-form" action="/login" method="post"><input name="email"></form>';

function jsonResponse(status, payload) {
  return {
    status,
    ok: status >= 200 && status < 300,
    redirected: false,
    headers: { get: () => 'application/json; charset=utf-8' },
    text: async () => JSON.stringify(payload),
  };
}

function htmlResponse(html, { redirected = false } = {}) {
  return {
    status: 200,
    ok: true,
    redirected,
    url: redirected ? `${window.location.origin}/login` : '',
    headers: { get: () => 'text/html; charset=utf-8' },
    text: async () => html,
  };
}

function envelope(kind, message) {
  return { success: false, kind, message, errors: {}, fragments: [] };
}

describe('Integration: access and integrity failures (UX-S01 T05)', () => {
  let previousFetch;
  let previousBootstrap;
  let listeners;

  beforeEach(async () => {
    await loadBrowserScript('webroot/js/core/CsrfTokenProvider.js');
    await loadBrowserScript('webroot/js/core/RequestState.js');
    await loadBrowserScript('webroot/js/core/FragmentUpdater.js');
    await loadBrowserScript('webroot/js/bindings/AjaxFormBinding.js');
    await loadBrowserScript('webroot/js/bindings/ModalBinding.js');

    previousFetch = globalThis.fetch;
    previousBootstrap = window.bootstrap;
    listeners = [];

    document.head.querySelectorAll('meta[name="csrfToken"]').forEach((node) => node.remove());
    const meta = document.createElement('meta');
    meta.setAttribute('name', 'csrfToken');
    meta.setAttribute('content', 'integration-token-access');
    document.head.appendChild(meta);

    document.body.innerHTML = `
      <div id="test-root">
      <div id="form-1-representations">Stored collection</div>
      <div class="modal" id="dynamicModal">
        <h5 class="modal-title" id="dynamicModalLabel">Edit</h5>
        <div class="modal-body" id="dynamicModalBody">
          <div id="representation-modal-body">
            <form
              id="representation-form"
              action="/language-dictionary/forms/1/representations/1"
              method="post"
              data-sten-component="ajax-form"
              data-sten-key="representation-form"
              data-sten-response-mode="fragment"
              data-sten-allowed-targets="#representation-modal-body,#form-1-representations"
            >
              <input type="hidden" name="_csrfToken" value="integration-token-access">
              <input type="hidden" name="lock_version" value="1">
              <input id="representation-value" name="value" value="Unsaved draft">
              <button id="save-representation" type="submit">Save</button>
            </form>
          </div>
        </div>
      </div>
      </div>
    `;
  });

  afterEach(() => {
    globalThis.fetch = previousFetch;
    window.bootstrap = previousBootstrap;
    listeners.forEach(([name, fn]) => document.removeEventListener(name, fn));
  });

  function spyOn(eventName) {
    const spy = vi.fn();
    document.addEventListener(eventName, spy);
    listeners.push([eventName, spy]);

    return spy;
  }

  function submitWith(response) {
    const hideSpy = vi.fn();
    window.bootstrap = { Modal: { getOrCreateInstance: vi.fn(() => ({ hide: hideSpy })) } };
    const fetchSpy = vi.fn(async () => response);
    globalThis.fetch = fetchSpy;

    const binding = new window.AjaxFormBinding({
      csrfTokenProvider: new window.CsrfTokenProvider(),
      requestState: new window.RequestState(),
      fragmentUpdater: new window.FragmentUpdater(),
      logger: { error: vi.fn() },
    });
    binding.attach(document.querySelector('#test-root'));

    const settled = new Promise((resolve) => {
      const done = (event) => resolve(event);
      document.addEventListener('sten:request:error', done, { once: true });
      document.addEventListener('sten:request:success', done, { once: true });
      listeners.push(['sten:request:error', done], ['sten:request:success', done]);
    });

    const form = document.querySelector('#representation-form');
    form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));

    return { settled, fetchSpy, hideSpy };
  }

  test.each([
    [400, envelope('integrity', 'This form could not be verified. Reload the form and try again.')],
    [401, envelope('session', 'Your session has ended. Sign in again, then reload the form.')],
    [403, envelope('forbidden', 'You do not have permission to do this.')],
    [404, envelope('not_found', 'This item is unavailable.')],
  ])('a %i envelope is a terminal failure: no success, no fragments, draft kept, no resend', async (status, payload) => {
    const successSpy = spyOn('sten:request:success');
    const errorSpy = spyOn('sten:request:error');
    const savedSpy = spyOn('sten:modal:saved');
    const replacedSpy = spyOn('sten:fragment:replaced');
    const response = jsonResponse(status, {
      ...payload,
      fragments: [{
        key: 'representation-collection',
        target: '#form-1-representations',
        mode: 'replace-inner',
        html: 'Must not be applied',
      }],
      state: { closeModal: true },
    });

    const { settled, fetchSpy, hideSpy } = submitWith(response);
    await settled;
    await new Promise((resolve) => setTimeout(resolve, 0));

    expect(fetchSpy).toHaveBeenCalledTimes(1);
    expect(successSpy).not.toHaveBeenCalled();
    expect(savedSpy).not.toHaveBeenCalled();
    expect(replacedSpy).not.toHaveBeenCalled();
    expect(hideSpy).not.toHaveBeenCalled();
    expect(errorSpy).toHaveBeenCalledTimes(1);
    expect(errorSpy.mock.calls[0][0].detail.status).toBe(status);
    expect(errorSpy.mock.calls[0][0].detail.payload.kind).toBe(payload.kind);
    expect(document.querySelector('#form-1-representations').textContent).toBe('Stored collection');
    expect(document.querySelector('#representation-value').value).toBe('Unsaved draft');
    expect(document.querySelector('[data-sten-request-error]').textContent).toContain(payload.message);
  });

  test('a write answered with a login page is rejected without inserting it', async () => {
    const successSpy = spyOn('sten:request:success');
    const errorSpy = spyOn('sten:request:error');

    const { settled, fetchSpy } = submitWith(htmlResponse(LOGIN_HTML, { redirected: true }));
    await settled;

    expect(fetchSpy).toHaveBeenCalledTimes(1);
    expect(successSpy).not.toHaveBeenCalled();
    expect(errorSpy).toHaveBeenCalledTimes(1);
    expect(document.querySelector('#login-form')).toBeNull();
    expect(document.querySelector('#representation-value').value).toBe('Unsaved draft');
  });

  test.each([
    ['a redirect to the login page', htmlResponse(LOGIN_HTML, { redirected: true }), 'Your session may have ended'],
    ['a 401 session envelope', jsonResponse(401, envelope('session', 'Your session has ended. Sign in again, then reload the form.')), 'Your session has ended'],
    ['a 403 forbidden envelope', jsonResponse(403, envelope('forbidden', 'You do not have permission to do this.')), 'You do not have permission'],
    ['a 404 unavailable envelope', jsonResponse(404, envelope('not_found', 'This item is unavailable.')), 'This item is unavailable'],
  ])('a modal read answered with %s preserves the existing editor without inserting a response body', async (_label, response, message) => {
    window.bootstrap = { Modal: { getOrCreateInstance: vi.fn(() => ({ show: vi.fn(), hide: vi.fn() })) } };
    const openedSpy = spyOn('sten:modal:opened');
    const errorSpy = spyOn('sten:modal:error');
    const fetchSpy = vi.fn(async () => response);
    const modalBinding = new window.ModalBinding({ fetchImpl: fetchSpy, logger: { error: vi.fn() } });

    const result = await modalBinding.loadModalContent('/language-dictionary/forms/1/representations/1/edit', {
      mode: 'form',
      responseMode: 'fragment',
    });

    expect(result).toBeNull();
    expect(fetchSpy).toHaveBeenCalledTimes(1);
    expect(openedSpy).not.toHaveBeenCalled();
    expect(errorSpy).toHaveBeenCalledTimes(1);
    expect(document.querySelector('#login-form')).toBeNull();
    const retainedForm = document.querySelector('#dynamicModalBody form');
    expect(retainedForm).not.toBeNull();
    expect(retainedForm.dataset.stenStale).toBe('true');
    expect(retainedForm.querySelector('[type="submit"]').disabled).toBe(true);
    expect(document.querySelector('[data-sten-modal-load-error]').textContent).toContain(message);
  });
});
