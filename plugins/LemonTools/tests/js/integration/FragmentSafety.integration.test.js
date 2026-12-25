import { afterEach, beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../unit/helpers/loadBrowserScript.js';

function jsonResponse(status, payload) {
  return {
    status,
    ok: status >= 200 && status < 300,
    redirected: false,
    headers: { get: () => 'application/json; charset=utf-8' },
    text: async () => JSON.stringify(payload),
  };
}

const FORM_ATTRIBUTES = `
  action="/language-dictionary/forms/1/representations/1"
  method="post"
  data-sten-component="ajax-form"
  data-sten-key="representation-form"
  data-sten-response-mode="fragment"
  data-sten-allowed-targets="#representation-modal-body,#form-1-representations"
`;

describe('Integration: fragment safety and response negotiation (UX-S01 T06)', () => {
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
    window.bootstrap = { Modal: { getOrCreateInstance: vi.fn(() => ({ show: vi.fn(), hide: vi.fn() })) } };
    listeners = [];

    document.head.querySelectorAll('meta[name="csrfToken"]').forEach((node) => node.remove());
    const meta = document.createElement('meta');
    meta.setAttribute('name', 'csrfToken');
    meta.setAttribute('content', 'integration-token-safety');
    document.head.appendChild(meta);

    document.body.innerHTML = `
      <div id="test-root">
        <div id="form-1-representations">Stored collection</div>
        <div id="unrelated">Unrelated content</div>
        <div class="modal" id="dynamicModal">
          <div class="modal-body" id="dynamicModalBody">
            <div id="representation-modal-body">
              <form id="representation-form" ${FORM_ATTRIBUTES}>
                <input type="hidden" name="lock_version" value="1">
                <input id="representation-value" name="value" value="Draft">
                <button type="submit">Save</button>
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

  async function submitWith(response) {
    globalThis.fetch = vi.fn(async () => response);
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
    document.querySelector('#representation-form')
      .dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
    await settled;
  }

  test('a response naming any undeclared target changes nothing', async () => {
    const successSpy = spyOn('sten:request:success');
    const errorSpy = spyOn('sten:request:error');

    await submitWith(jsonResponse(200, {
      success: true,
      kind: 'success',
      message: 'Saved.',
      fragments: [
        { key: 'a', target: '#form-1-representations', mode: 'replace-inner', html: 'Updated collection' },
        { key: 'b', target: '#unrelated', mode: 'replace-inner', html: 'Hijacked' },
      ],
      state: { closeModal: false },
      errors: {},
    }));

    expect(successSpy).not.toHaveBeenCalled();
    expect(errorSpy).toHaveBeenCalledTimes(1);
    expect(document.querySelector('#form-1-representations').textContent).toBe('Stored collection');
    expect(document.querySelector('#unrelated').textContent).toBe('Unrelated content');
    expect(document.querySelector('#representation-value').value).toBe('Draft');
  });

  test('a redisplayed draft containing markup stays text', async () => {
    const draft = '<img src=x onerror="alert(1)"><script>alert(2)</script>&amp;';
    const escaped = draft
      .replaceAll('&', '&amp;')
      .replaceAll('<', '&lt;')
      .replaceAll('>', '&gt;')
      .replaceAll('"', '&quot;');

    await submitWith(jsonResponse(409, {
      success: false,
      kind: 'conflict',
      message: 'This record was changed by another editor.',
      fragments: [{
        key: 'conflict-form',
        target: '#representation-modal-body',
        mode: 'replace-inner',
        html: `<form id="representation-form" ${FORM_ATTRIBUTES}>
          <input type="hidden" name="lock_version" value="2">
          <input id="representation-value" name="value" value="${escaped}">
          <button type="submit">Save</button>
        </form>`,
      }],
      state: { closeModal: false },
      errors: { lock_version: ['This record was changed by another editor.'] },
    }));

    const modalBody = document.querySelector('#representation-modal-body');
    expect(document.querySelector('#representation-value').value).toBe(draft);
    expect(modalBody.querySelector('img')).toBeNull();
    expect(modalBody.querySelector('script')).toBeNull();
  });

  test('a trigger data-mode attribute is not read as a response mode', async () => {
    document.body.insertAdjacentHTML('beforeend', `
      <a id="trigger" href="/language-dictionary/forms/1/representations/1/edit" data-mode="plain">Edit</a>
    `);
    const fetchSpy = vi.fn(async () => ({
      status: 200,
      ok: true,
      redirected: false,
      headers: { get: () => 'text/html; charset=utf-8' },
      text: async () => '<form id="loaded"></form>',
    }));
    const modalBinding = new window.ModalBinding({ fetchImpl: fetchSpy, logger: { error: vi.fn() } });

    await modalBinding.handleModalTrigger({ preventDefault: vi.fn() }, document.querySelector('#trigger'));

    expect(fetchSpy).toHaveBeenCalledTimes(1);
    expect(fetchSpy.mock.calls[0][1].headers['X-Sten-Response-Mode']).toBe('fragment');
    expect(String(fetchSpy.mock.calls[0][0])).not.toContain('response_mode');
  });
});
