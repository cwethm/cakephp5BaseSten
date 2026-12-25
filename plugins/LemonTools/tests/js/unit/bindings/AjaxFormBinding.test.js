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

  test('handles malformed JSON response safely', async () => {
    const form = mountAjaxForm();
    const { binding, logger, requestState } = createBinding();

    const errorSpy = vi.fn();
    document.addEventListener('sten:request:error', errorSpy);

    const fetchSpy = vi.fn(async () => ({
      status: 200,
      headers: {
        get: () => 'application/json; charset=utf-8',
      },
      text: async () => '{"malformed"',
    }));
    globalThis.fetch = fetchSpy;

    const errorEvent = onDocumentEvent('sten:request:error');
    submitForm(form);
    await errorEvent;

    expect(fetchSpy).toHaveBeenCalledTimes(1);
    expect(errorSpy).toHaveBeenCalledTimes(1);
    expect(logger.error).toHaveBeenCalledTimes(1);
    expect(requestState.isPending('ajax-form:ajax-form-under-test')).toBe(false);

    document.removeEventListener('sten:request:error', errorSpy);
    binding.detach(document.body);
  });

  test('handles network failure safely', async () => {
    const form = mountAjaxForm();
    const { binding, logger, requestState } = createBinding();

    const failure = new Error('Network failure');
    const fetchSpy = vi.fn(async () => {
      throw failure;
    });
    globalThis.fetch = fetchSpy;

    const errorEvent = onDocumentEvent('sten:request:error');
    submitForm(form);
    await errorEvent;

    expect(fetchSpy).toHaveBeenCalledTimes(1);
    expect(logger.error).toHaveBeenCalledTimes(1);
    expect(requestState.isPending('ajax-form:ajax-form-under-test')).toBe(false);
    expect(requestState.getError('ajax-form:ajax-form-under-test')).toBe(failure);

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

  test('restores submit control state after failure', async () => {
    const form = mountAjaxForm();
    const { binding } = createBinding();
    const submitButton = document.querySelector('#submit-button');

    const fetchSpy = vi.fn(async () => {
      expect(submitButton.disabled).toBe(true);
      expect(submitButton.getAttribute('aria-busy')).toBe('true');
      throw new Error('Server down');
    });
    globalThis.fetch = fetchSpy;

    const errorEvent = onDocumentEvent('sten:request:error');
    submitForm(form);
    await errorEvent;

    expect(submitButton.disabled).toBe(false);
    expect(submitButton.hasAttribute('aria-busy')).toBe(false);

    binding.detach(document.body);
  });

  test('does not automatically retry an unsafe write', async () => {
    const form = mountAjaxForm();
    const { binding } = createBinding();

    const fetchSpy = vi.fn(async () => {
      throw new Error('No retry expected');
    });
    globalThis.fetch = fetchSpy;

    const errorEvent = onDocumentEvent('sten:request:error');
    submitForm(form);
    await errorEvent;
    await waitForMacrotask();

    expect(fetchSpy).toHaveBeenCalledTimes(1);

    binding.detach(document.body);
  });
});
