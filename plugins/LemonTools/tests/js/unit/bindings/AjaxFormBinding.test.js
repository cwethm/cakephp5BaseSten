import { afterEach, beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../helpers/loadBrowserScript.js';

describe('AjaxFormBinding (unit)', () => {
  let previousFetch;

  beforeEach(async () => {
    await loadBrowserScript('webroot/js/core/CsrfTokenProvider.js');
    await loadBrowserScript('webroot/js/core/RequestState.js');
    await loadBrowserScript('webroot/js/core/FragmentUpdater.js');
    await loadBrowserScript('webroot/js/bindings/AjaxFormBinding.js');

    document.body.innerHTML = '';
    document.head.querySelectorAll('meta[name="csrfToken"]').forEach((node) => node.remove());
    const meta = document.createElement('meta');
    meta.setAttribute('name', 'csrfToken');
    meta.setAttribute('content', 'unit-token-1');
    document.head.appendChild(meta);

    previousFetch = globalThis.fetch;
  });

  afterEach(() => {
    globalThis.fetch = previousFetch;
    document.body.innerHTML = '';
  });

  function mountAjaxForm() {
    document.body.innerHTML = `
      <div id="refresh-target">Old Content</div>
      <div id="representation-modal-body"></div>
      <div id="form-property-modal-body"></div>

      <form
        id="ajax-form-under-test"
        action="/language-dictionary/forms/1/identity"
        method="post"
        data-sten-component="ajax-form"
        data-sten-key="ajax-form-under-test"
        data-sten-response-mode="fragment"
        data-sten-refresh-target="#refresh-target"
      >
        <input type="hidden" name="_csrfToken" value="unit-token-1">
        <input type="hidden" name="_Token[fields]" value="token-fields-signature">
        <input type="hidden" name="_Token[unlocked]" value="">
        <input type="hidden" name="_Token[debug]" value="debug-signature">
        <input type="hidden" name="_method" value="PATCH">

        <input type="text" name="display_headword" value="Headword One">
        <input type="number" name="homograph_number" value="2">
        <select name="workflow_status_id">
          <option value="1" selected>Draft</option>
          <option value="2">Review</option>
        </select>

        <button type="submit" id="submit-button">Save</button>
      </form>
    `;

    return document.querySelector('#ajax-form-under-test');
  }

  function createBinding() {
    const csrfTokenProvider = new window.CsrfTokenProvider();
    const requestState = new window.RequestState();
    const fragmentUpdater = new window.FragmentUpdater();
    const logger = {
      error: vi.fn(),
    };

    const binding = new window.AjaxFormBinding({
      csrfTokenProvider,
      requestState,
      fragmentUpdater,
      logger,
    });
    binding.attach(document.body);

    return { binding, requestState, logger };
  }

  function submitForm(form) {
    form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
  }

  function onDocumentEvent(name) {
    return new Promise((resolve) => {
      document.addEventListener(name, resolve, { once: true });
    });
  }

  function jsonResponse(status, payload, contentType = 'application/json; charset=utf-8') {
    return {
      status,
      headers: {
        get: () => contentType,
      },
      text: async () => JSON.stringify(payload),
    };
  }

  async function waitForMacrotask() {
    await new Promise((resolve) => setTimeout(resolve, 0));
  }

  test('serializes ordinary visible fields', async () => {
    const form = mountAjaxForm();
    const { binding } = createBinding();

    const fetchSpy = vi.fn(async () => jsonResponse(200, {
      success: true,
      kind: 'success',
      fragments: [],
      state: {},
    }));
    globalThis.fetch = fetchSpy;

    const successEvent = onDocumentEvent('sten:request:success');
    submitForm(form);
    await successEvent;

    const [, options] = fetchSpy.mock.calls[0];
    expect(options.body.get('display_headword')).toBe('Headword One');
    expect(options.body.get('homograph_number')).toBe('2');
    expect(options.body.get('workflow_status_id')).toBe('1');

    binding.detach(document.body);
  });

  test('preserves hidden FormProtection fields', async () => {
    const form = mountAjaxForm();
    const { binding } = createBinding();

    const fetchSpy = vi.fn(async () => jsonResponse(200, {
      success: true,
      kind: 'success',
      fragments: [],
      state: {},
    }));
    globalThis.fetch = fetchSpy;

    const successEvent = onDocumentEvent('sten:request:success');
    submitForm(form);
    await successEvent;

    const [, options] = fetchSpy.mock.calls[0];
    expect(options.body.get('_Token[fields]')).toBe('token-fields-signature');
    expect(options.body.get('_Token[unlocked]')).toBe('');
    expect(options.body.get('_Token[debug]')).toBe('debug-signature');

    binding.detach(document.body);
  });

  test('preserves _method override', async () => {
    const form = mountAjaxForm();
    const { binding } = createBinding();

    const fetchSpy = vi.fn(async () => jsonResponse(200, {
      success: true,
      kind: 'success',
      fragments: [],
      state: {},
    }));
    globalThis.fetch = fetchSpy;

    const successEvent = onDocumentEvent('sten:request:success');
    submitForm(form);
    await successEvent;

    const [, options] = fetchSpy.mock.calls[0];
    expect(options.body.get('_method')).toBe('PATCH');

    binding.detach(document.body);
  });

  test('adds CSRF header for unsafe request', async () => {
    const form = mountAjaxForm();
    const { binding } = createBinding();

    const fetchSpy = vi.fn(async () => jsonResponse(200, {
      success: true,
      kind: 'success',
      fragments: [],
      state: {},
    }));
    globalThis.fetch = fetchSpy;

    const successEvent = onDocumentEvent('sten:request:success');
    submitForm(form);
    await successEvent;

    const [, options] = fetchSpy.mock.calls[0];
    expect(options.headers['X-CSRF-Token']).toBe('unit-token-1');

    binding.detach(document.body);
  });

  test('prevents duplicate submission on second immediate click', async () => {
    const form = mountAjaxForm();
    const { binding, requestState } = createBinding();

    let resolveFetch;
    const fetchSpy = vi.fn(() => new Promise((resolve) => {
      resolveFetch = resolve;
    }));
    globalThis.fetch = fetchSpy;

    const successEvent = onDocumentEvent('sten:request:success');

    submitForm(form);
    submitForm(form);

    expect(fetchSpy).toHaveBeenCalledTimes(1);
    expect(requestState.isPending('ajax-form:ajax-form-under-test')).toBe(true);

    resolveFetch(jsonResponse(200, {
      success: true,
      kind: 'success',
      fragments: [],
      state: {},
    }));

    await successEvent;
    expect(requestState.isPending('ajax-form:ajax-form-under-test')).toBe(false);

    binding.detach(document.body);
  });

  test('handles HTTP 200 success and dispatches lifecycle events once', async () => {
    const form = mountAjaxForm();
    const { binding } = createBinding();

    const startSpy = vi.fn();
    const successSpy = vi.fn();
    document.addEventListener('sten:request:start', startSpy);
    document.addEventListener('sten:request:success', successSpy);

    const fetchSpy = vi.fn(async () => jsonResponse(200, {
      success: true,
      kind: 'success',
      message: 'Saved',
      fragments: [],
      state: {},
    }));
    globalThis.fetch = fetchSpy;

    const successEvent = onDocumentEvent('sten:request:success');
    submitForm(form);
    await successEvent;

    expect(fetchSpy).toHaveBeenCalledTimes(1);
    expect(startSpy).toHaveBeenCalledTimes(1);
    expect(successSpy).toHaveBeenCalledTimes(1);
    expect(successSpy.mock.calls[0][0].detail.status).toBe(200);

    document.removeEventListener('sten:request:start', startSpy);
    document.removeEventListener('sten:request:success', successSpy);
    binding.detach(document.body);
  });

  test('handles HTTP 422 validation response', async () => {
    const form = mountAjaxForm();
    const { binding } = createBinding();

    const validationSpy = vi.fn();
    document.addEventListener('sten:validation:failed', validationSpy);

    const fetchSpy = vi.fn(async () => jsonResponse(422, {
      success: false,
      kind: 'validation',
      message: 'Validation failed',
      fragments: [],
      state: {},
      errors: {
        display_headword: ['Required'],
      },
    }));
    globalThis.fetch = fetchSpy;

    const successEvent = onDocumentEvent('sten:request:success');
    submitForm(form);
    await successEvent;

    expect(fetchSpy).toHaveBeenCalledTimes(1);
    expect(validationSpy).toHaveBeenCalledTimes(1);

    document.removeEventListener('sten:validation:failed', validationSpy);
    binding.detach(document.body);
  });

  test('handles HTTP 409 conflict response', async () => {
    const form = mountAjaxForm();
    const { binding } = createBinding();

    const conflictSpy = vi.fn();
    document.addEventListener('sten:conflict', conflictSpy);

    const fetchSpy = vi.fn(async () => jsonResponse(409, {
      success: false,
      kind: 'conflict',
      message: 'Conflict',
      fragments: [],
      state: {},
    }));
    globalThis.fetch = fetchSpy;

    const successEvent = onDocumentEvent('sten:request:success');
    submitForm(form);
    await successEvent;

    expect(fetchSpy).toHaveBeenCalledTimes(1);
    expect(conflictSpy).toHaveBeenCalledTimes(1);

    document.removeEventListener('sten:conflict', conflictSpy);
    binding.detach(document.body);
  });

  test.each([403, 404])('handles HTTP %i response as a terminal failure without throwing', async (statusCode) => {
    const form = mountAjaxForm();
    const { binding } = createBinding();
    const successSpy = vi.fn();
    document.addEventListener('sten:request:success', successSpy);

    const fetchSpy = vi.fn(async () => jsonResponse(statusCode, {
      success: false,
      kind: 'error',
      message: `HTTP ${statusCode}`,
      fragments: [],
      state: {},
    }));
    globalThis.fetch = fetchSpy;

    const errorEvent = onDocumentEvent('sten:request:error');
    submitForm(form);
    await errorEvent;

    expect(fetchSpy).toHaveBeenCalledTimes(1);
    expect(successSpy).not.toHaveBeenCalled();

    document.removeEventListener('sten:request:success', successSpy);
    binding.detach(document.body);
  });

  test('malformed JSON enters outcome-unknown and keeps Save disabled', async () => {
    const form = mountAjaxForm();
    const { binding, logger, requestState } = createBinding();

    const unknownSpy = vi.fn();
    document.addEventListener('sten:request:unknown', unknownSpy);

    const fetchSpy = vi.fn(async () => ({
      status: 200,
      headers: {
        get: () => 'application/json; charset=utf-8',
      },
      text: async () => '{"malformed"',
    }));
    globalThis.fetch = fetchSpy;

    const unknownEvent = onDocumentEvent('sten:request:unknown');
    submitForm(form);
    await unknownEvent;

    expect(fetchSpy).toHaveBeenCalledTimes(1);
    expect(unknownSpy).toHaveBeenCalledTimes(1);
    expect(logger.error).not.toHaveBeenCalled();
    expect(requestState.isPending('ajax-form:ajax-form-under-test')).toBe(true);
    expect(form.dataset.stenRequestState).toBe('unknown');
    expect(document.querySelector('#submit-button').disabled).toBe(true);

    document.removeEventListener('sten:request:unknown', unknownSpy);
    binding.detach(document.body);
  });

  test('network failure enters outcome-unknown and retains its request key', async () => {
    const form = mountAjaxForm();
    const { binding, logger, requestState } = createBinding();

    const failure = new Error('Network failure');
    const fetchSpy = vi.fn(async () => {
      throw failure;
    });
    globalThis.fetch = fetchSpy;

    const unknownEvent = onDocumentEvent('sten:request:unknown');
    submitForm(form);
    await unknownEvent;

    expect(fetchSpy).toHaveBeenCalledTimes(1);
    expect(logger.error).toHaveBeenCalledTimes(1);
    expect(requestState.isPending('ajax-form:ajax-form-under-test')).toBe(true);
    expect(requestState.getError('ajax-form:ajax-form-under-test')).toBeNull();
    expect(form.dataset.stenRequestState).toBe('unknown');

    binding.detach(document.body);
  });

  test('restores submit control state after success', async () => {
    const form = mountAjaxForm();
    const { binding } = createBinding();
    const submitButton = document.querySelector('#submit-button');

    const fetchSpy = vi.fn(async () => {
      expect(submitButton.disabled).toBe(true);
      expect(submitButton.getAttribute('aria-busy')).toBe('true');

      return jsonResponse(200, {
        success: true,
        kind: 'success',
        fragments: [],
        state: {},
      });
    });
    globalThis.fetch = fetchSpy;

    const successEvent = onDocumentEvent('sten:request:success');
    submitForm(form);
    await successEvent;

    expect(submitButton.disabled).toBe(false);
    expect(submitButton.hasAttribute('aria-busy')).toBe(false);

    binding.detach(document.body);
  });

  test('keeps the submit control frozen after an ambiguous network failure', async () => {
    const form = mountAjaxForm();
    const { binding } = createBinding();
    const submitButton = document.querySelector('#submit-button');

    const fetchSpy = vi.fn(async () => {
      expect(submitButton.disabled).toBe(true);
      expect(submitButton.getAttribute('aria-busy')).toBe('true');
      throw new Error('Server down');
    });
    globalThis.fetch = fetchSpy;

    const unknownEvent = onDocumentEvent('sten:request:unknown');
    submitForm(form);
    await unknownEvent;

    expect(submitButton.disabled).toBe(true);
    expect(submitButton.getAttribute('aria-busy')).toBe('true');
    expect(form.dataset.stenRequestState).toBe('unknown');

    binding.detach(document.body);
  });

  test('does not automatically retry an unsafe write', async () => {
    const form = mountAjaxForm();
    const { binding } = createBinding();

    const fetchSpy = vi.fn(async () => {
      throw new Error('No retry expected');
    });
    globalThis.fetch = fetchSpy;

    const unknownEvent = onDocumentEvent('sten:request:unknown');
    submitForm(form);
    await unknownEvent;
    await waitForMacrotask();

    expect(fetchSpy).toHaveBeenCalledTimes(1);

    binding.detach(document.body);
  });
});

// UX-S01 T08: a pending write freezes the form, announces saving and becomes outcome-unknown after 15 s.
describe('AjaxFormBinding pending writes (UX-S01 T08)', () => {
  let previousFetch;
  let listeners;

  beforeEach(async () => {
    await loadBrowserScript('webroot/js/core/CsrfTokenProvider.js');
    await loadBrowserScript('webroot/js/core/RequestState.js');
    await loadBrowserScript('webroot/js/core/FragmentUpdater.js');
    await loadBrowserScript('webroot/js/bindings/AjaxFormBinding.js');

    previousFetch = globalThis.fetch;
    listeners = [];
    document.head.querySelectorAll('meta[name="csrfToken"]').forEach((node) => node.remove());
    const meta = document.createElement('meta');
    meta.setAttribute('name', 'csrfToken');
    meta.setAttribute('content', 'unit-token-t08');
    document.head.appendChild(meta);

    document.body.innerHTML = `
      <div id="t08-root">
        <div id="form-1-representations">Stored collection</div>
        <div id="representation-modal-body">
          <form id="t08-form" action="/language-dictionary/forms/1/representations/1" method="post"
            data-sten-component="ajax-form" data-sten-key="t08-form" data-sten-response-mode="fragment"
            data-sten-allowed-targets="#representation-modal-body,#form-1-representations">
            <input type="hidden" name="_csrfToken" value="unit-token-t08">
            <input type="hidden" name="lock_version" value="1">
            <input type="text" id="t08-value" name="value" value="Draft">
            <select id="t08-type" name="representation_type"><option value="a" selected>A</option></select>
            <input type="checkbox" id="t08-preferred" name="is_preferred" value="1">
            <input type="text" id="t08-locked" name="locked" value="x" disabled>
            <button type="submit" id="t08-save">Save</button>
          </form>
        </div>
      </div>
    `;
  });

  afterEach(() => {
    vi.useRealTimers();
    globalThis.fetch = previousFetch;
    listeners.forEach(([name, fn]) => document.removeEventListener(name, fn));
  });

  function spyOn(name) {
    const spy = vi.fn();
    document.addEventListener(name, spy);
    listeners.push([name, spy]);

    return spy;
  }

  function heldFetch() {
    const calls = [];
    globalThis.fetch = vi.fn((url, init) => new Promise((resolve) => calls.push({ url, init, resolve })));

    return calls;
  }

  function jsonResponse(status, payload) {
    return {
      status,
      ok: status >= 200 && status < 300,
      redirected: false,
      headers: { get: () => 'application/json; charset=utf-8' },
      text: async () => JSON.stringify(payload),
    };
  }

  function createBinding(options = {}) {
    const binding = new window.AjaxFormBinding({
      csrfTokenProvider: new window.CsrfTokenProvider(),
      requestState: new window.RequestState(),
      fragmentUpdater: new window.FragmentUpdater(),
      logger: { error: vi.fn() },
      ...options,
    });
    binding.attach(document.querySelector('#t08-root'));

    return binding;
  }

  function submit() {
    document.querySelector('#t08-form').dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
  }

  async function flush() {
    for (let i = 0; i < 10; i += 1) {
      await Promise.resolve();
    }
  }

  test('a pending write freezes every editable control, sends the values and announces saving', async () => {
    const calls = heldFetch();
    createBinding();
    const success = spyOn('sten:request:success');

    submit();
    await flush();

    const form = document.querySelector('#t08-form');
    expect(calls).toHaveLength(1);
    expect(calls[0].init.body.get('value')).toBe('Draft');
    expect(calls[0].init.body.get('lock_version')).toBe('1');
    ['#t08-value', '#t08-type', '#t08-preferred', '#t08-save'].forEach((selector) => {
      expect(document.querySelector(selector).disabled).toBe(true);
    });
    expect(form.getAttribute('aria-busy')).toBe('true');
    expect(form.dataset.stenRequestState).toBe('submitting');
    const status = form.querySelector('[data-sten-request-status]');
    expect(status.getAttribute('role')).toBe('status');
    expect(status.getAttribute('aria-live')).toBe('polite');
    expect(status.textContent).toBe('Saving; the request may already be processing.');

    submit();
    await flush();
    expect(calls).toHaveLength(1);

    calls[0].resolve(jsonResponse(200, { success: true, kind: 'success', fragments: [], state: {}, errors: {} }));
    await flush();
    await new Promise((resolve) => setTimeout(resolve, 0));

    expect(success).toHaveBeenCalledTimes(1);
    ['#t08-value', '#t08-type', '#t08-preferred', '#t08-save'].forEach((selector) => {
      expect(document.querySelector(selector).disabled).toBe(false);
    });
    expect(document.querySelector('#t08-locked').disabled).toBe(true);
    expect(form.hasAttribute('aria-busy')).toBe(false);
    expect(form.dataset.stenRequestState).toBeUndefined();
    expect(status.textContent).toBe('');
  });

  test('no response within 15 seconds enters outcome-unknown without aborting or resending', async () => {
    vi.useFakeTimers();
    const calls = heldFetch();
    createBinding();
    const unknown = spyOn('sten:request:unknown');
    const success = spyOn('sten:request:success');

    submit();
    await flush();
    const form = document.querySelector('#t08-form');

    vi.advanceTimersByTime(14_999);
    expect(unknown).not.toHaveBeenCalled();
    expect(form.dataset.stenRequestState).toBe('submitting');

    vi.advanceTimersByTime(1);
    expect(unknown).toHaveBeenCalledTimes(1);
    expect(unknown.mock.calls[0][0].detail.form).toBe(form);
    expect(form.dataset.stenRequestState).toBe('unknown');
    expect(form.querySelector('[data-sten-request-status]').textContent).toBe(
      "We haven't heard back from the server. Your changes may or may not have been saved. "
        + 'Check the current record before trying again.',
    );
    expect(document.querySelector('#t08-value').value).toBe('Draft');
    expect(document.querySelector('#t08-save').disabled).toBe(true);
    expect(calls[0].init.signal?.aborted ?? false).toBe(false);
    expect(globalThis.fetch).toHaveBeenCalledTimes(1);

    vi.advanceTimersByTime(60_000);
    expect(unknown).toHaveBeenCalledTimes(1);

    vi.useRealTimers();
    calls[0].resolve(jsonResponse(200, { success: true, kind: 'success', fragments: [], state: {}, errors: {} }));
    await flush();
    await new Promise((resolve) => setTimeout(resolve, 0));
    expect(success).toHaveBeenCalledTimes(1);
    expect(form.dataset.stenRequestState).toBeUndefined();
  });

  test('a response for a form that was discarded from the page changes nothing', async () => {
    const calls = heldFetch();
    createBinding();
    const success = spyOn('sten:request:success');
    const errorSpy = spyOn('sten:request:error');
    const orphaned = spyOn('sten:request:orphaned');
    const hide = vi.fn();
    const previousBootstrap = window.bootstrap;
    window.bootstrap = { Modal: { getOrCreateInstance: () => ({ hide }) } };

    submit();
    await flush();
    document.querySelector('#representation-modal-body').innerHTML = '<form id="form-b"><input name="value" value="B"></form>';

    calls[0].resolve(jsonResponse(422, {
      success: false,
      kind: 'validation',
      fragments: [
        { key: 'a', target: '#representation-modal-body', mode: 'replace-inner', html: '<p id="late-a">A</p>' },
        { key: 'c', target: '#form-1-representations', mode: 'replace-inner', html: 'Late collection' },
      ],
      state: { closeModal: true },
      errors: {},
    }));
    await flush();
    await new Promise((resolve) => setTimeout(resolve, 0));
    window.bootstrap = previousBootstrap;

    expect(document.querySelector('#form-b')).not.toBeNull();
    expect(document.querySelector('#late-a')).toBeNull();
    expect(document.querySelector('#form-1-representations').textContent).toBe('Stored collection');
    expect(success).not.toHaveBeenCalled();
    expect(errorSpy).not.toHaveBeenCalled();
    expect(hide).not.toHaveBeenCalled();
    expect(orphaned).toHaveBeenCalledTimes(1);
    expect(orphaned.mock.calls[0][0].detail.status).toBe(422);
  });
});
