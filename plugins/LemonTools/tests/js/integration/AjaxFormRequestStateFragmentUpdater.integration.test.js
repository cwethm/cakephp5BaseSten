import { beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../unit/helpers/loadBrowserScript.js';

describe('Integration: AjaxFormBinding + RequestState + FragmentUpdater', () => {
  beforeEach(async () => {
    await loadBrowserScript('webroot/js/core/CsrfTokenProvider.js');
    await loadBrowserScript('webroot/js/core/RequestState.js');
    await loadBrowserScript('webroot/js/core/FragmentUpdater.js');
    await loadBrowserScript('webroot/js/bindings/AjaxFormBinding.js');

    document.body.innerHTML = '';
    document.head.querySelectorAll('meta[name="csrfToken"]').forEach((node) => node.remove());
    const meta = document.createElement('meta');
    meta.setAttribute('name', 'csrfToken');
    meta.setAttribute('content', 'integration-token-1');
    document.head.appendChild(meta);
  });

  function createBinding() {
    const csrfTokenProvider = new window.CsrfTokenProvider();
    const requestState = new window.RequestState();
    const processElement = vi.fn();
    const fragmentUpdater = new window.FragmentUpdater({
      onAfterApply: (root) => processElement(root),
    });

    const binding = new window.AjaxFormBinding({
      csrfTokenProvider,
      requestState,
      fragmentUpdater,
      processElement,
      logger: console,
    });

    return { binding, requestState, processElement };
  }

  test('submits sten form, applies fragments, tracks request state, and emits lifecycle events', async () => {
    document.body.innerHTML = `
      <div id="target">Old</div>
      <input id="focus-target" value="x">
      <form
        id="integration-form"
        action="/language-dictionary/forms/1/representations/1"
        method="post"
        data-sten-component="ajax-form"
        data-sten-key="integration-form"
        data-sten-response-mode="fragment"
        data-sten-refresh-target="#target"
      >
        <input type="hidden" name="_csrfToken" value="integration-token-1">
        <input type="text" name="value" value="Updated value">
        <button type="submit" id="submit-btn">Save</button>
      </form>
    `;

    const { binding, requestState, processElement } = createBinding();

    const startSpy = vi.fn();
    const successSpy = vi.fn();
    const validationSpy = vi.fn();
    const conflictSpy = vi.fn();
    document.addEventListener('sten:request:start', startSpy);
    document.addEventListener('sten:request:success', successSpy);
    document.addEventListener('sten:validation:failed', validationSpy);
    document.addEventListener('sten:conflict', conflictSpy);

    const fetchSpy = vi.fn(async () => {
      await Promise.resolve();

      return {
        status: 200,
        headers: {
          get: () => 'application/json; charset=utf-8',
        },
        text: async () => JSON.stringify({
          success: true,
          kind: 'success',
          message: 'Saved',
          fragments: [
            {
              key: 'form-editor',
              target: '#target',
              mode: 'replace-inner',
              html: '<span id="new-fragment">Fresh Content</span>',
            },
          ],
          state: {
            closeModal: false,
            focusTarget: '#focus-target',
          },
          errors: {},
          warnings: [],
        }),
      };
    });

    const previousFetch = globalThis.fetch;
    globalThis.fetch = fetchSpy;

    try {
      const form = document.querySelector('#integration-form');
      const submit = document.querySelector('#submit-btn');

      binding.attach(document.body);
      const successEventPromise = new Promise((resolve) => {
        document.addEventListener('sten:request:success', resolve, { once: true });
      });
      form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));

      // wait for request lifecycle completion
      await successEventPromise;

      expect(fetchSpy).toHaveBeenCalledTimes(1);

      const [url, options] = fetchSpy.mock.calls[0];
      expect(String(url)).toContain('/language-dictionary/forms/1/representations/1');
      expect(options.method).toBe('POST');
      expect(options.headers['X-Requested-With']).toBe('XMLHttpRequest');
      expect(options.headers['X-Sten-Response-Mode']).toBe('fragment');
      expect(options.headers['X-CSRF-Token']).toBe('integration-token-1');

      expect(startSpy).toHaveBeenCalledTimes(1);
      expect(successSpy).toHaveBeenCalledTimes(1);
      expect(validationSpy).not.toHaveBeenCalled();
      expect(conflictSpy).not.toHaveBeenCalled();

      expect(document.querySelector('#new-fragment')?.textContent).toBe('Fresh Content');
      expect(document.activeElement?.id).toBe('focus-target');
      expect(processElement).toHaveBeenCalled();

      expect(requestState.isPending('ajax-form:integration-form')).toBe(false);
      expect(requestState.getError('ajax-form:integration-form')).toBeNull();
      expect(submit.disabled).toBe(false);
      expect(submit.hasAttribute('aria-busy')).toBe(false);
    } finally {
      binding.detach(document.body);
      globalThis.fetch = previousFetch;
      document.removeEventListener('sten:request:start', startSpy);
      document.removeEventListener('sten:request:success', successSpy);
      document.removeEventListener('sten:validation:failed', validationSpy);
      document.removeEventListener('sten:conflict', conflictSpy);
    }
  });

  test('handles 422 validation by emitting sten:validation:failed, keeping modal open, and focusing invalid field', async () => {
    document.body.innerHTML = `
      <div id="dynamicModal"></div>
      <div id="representation-modal-body">Old Validation Body</div>
      <form
        id="validation-form"
        action="/language-dictionary/forms/1/representations/1"
        method="post"
        data-sten-component="ajax-form"
        data-sten-key="validation-form"
        data-sten-response-mode="fragment"
        data-sten-refresh-target="#representation-modal-body"
      >
        <input type="hidden" name="_csrfToken" value="integration-token-1">
        <input type="text" name="value" value="">
        <button type="submit" id="validation-submit-btn">Save</button>
      </form>
    `;

    const previousBootstrap = window.bootstrap;
    const hideSpy = vi.fn();
    const getModalSpy = vi.fn(() => ({ hide: hideSpy }));
    window.bootstrap = {
      Modal: {
        getOrCreateInstance: getModalSpy,
      },
    };

    const { binding, requestState } = createBinding();

    const startSpy = vi.fn();
    const successSpy = vi.fn();
    const validationSpy = vi.fn();
    const conflictSpy = vi.fn();
    document.addEventListener('sten:request:start', startSpy);
    document.addEventListener('sten:request:success', successSpy);
    document.addEventListener('sten:validation:failed', validationSpy);
    document.addEventListener('sten:conflict', conflictSpy);

    const fetchSpy = vi.fn(async () => ({
      status: 422,
      headers: {
        get: () => 'application/json; charset=utf-8',
      },
      text: async () => JSON.stringify({
        success: false,
        kind: 'validation',
        message: 'Please correct the highlighted fields.',
        fragments: [
          {
            key: 'representation-form',
            target: '#representation-modal-body',
            mode: 'replace-inner',
            html: '<form><input id="representation-value" value=""></form>',
          },
        ],
        state: {
          closeModal: false,
          focusTarget: '#representation-value',
        },
        errors: {
          value: ['Please provide a representation value.'],
        },
        warnings: [],
      }),
    }));

    const previousFetch = globalThis.fetch;
    globalThis.fetch = fetchSpy;

    try {
      const form = document.querySelector('#validation-form');

      binding.attach(document.body);
      const successEventPromise = new Promise((resolve) => {
        document.addEventListener('sten:request:success', resolve, { once: true });
      });
      form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
      await successEventPromise;

      expect(fetchSpy).toHaveBeenCalledTimes(1);
      expect(startSpy).toHaveBeenCalledTimes(1);
      expect(successSpy).toHaveBeenCalledTimes(1);
      expect(successSpy.mock.calls[0][0].detail.status).toBe(422);
      expect(validationSpy).toHaveBeenCalledTimes(1);
      expect(conflictSpy).not.toHaveBeenCalled();

      expect(document.querySelector('#representation-modal-body')?.textContent).not.toContain('Old Validation Body');
      expect(document.querySelector('#representation-value')).toBeTruthy();
      expect(document.activeElement?.id).toBe('representation-value');

      expect(getModalSpy).not.toHaveBeenCalled();
      expect(hideSpy).not.toHaveBeenCalled();

      expect(requestState.isPending('ajax-form:validation-form')).toBe(false);
      expect(requestState.getError('ajax-form:validation-form')).toBeNull();
    } finally {
      binding.detach(document.body);
      globalThis.fetch = previousFetch;
      window.bootstrap = previousBootstrap;
      document.removeEventListener('sten:request:start', startSpy);
      document.removeEventListener('sten:request:success', successSpy);
      document.removeEventListener('sten:validation:failed', validationSpy);
      document.removeEventListener('sten:conflict', conflictSpy);
    }
  });

  test('handles 409 conflict by emitting sten:conflict and updating conflict fragment target', async () => {
    document.body.innerHTML = `
      <div id="dynamicModal"></div>
      <div id="form-property-modal-body">Old Conflict Body</div>
      <form
        id="conflict-form"
        action="/language-dictionary/forms/1/properties/1"
        method="post"
        data-sten-component="ajax-form"
        data-sten-key="conflict-form"
        data-sten-response-mode="fragment"
        data-sten-refresh-target="#form-property-modal-body"
      >
        <input type="hidden" name="_csrfToken" value="integration-token-1">
        <input type="text" name="value_uri" value="">
        <button type="submit" id="conflict-submit-btn">Save</button>
      </form>
    `;

    const previousBootstrap = window.bootstrap;
    const hideSpy = vi.fn();
    const getModalSpy = vi.fn(() => ({ hide: hideSpy }));
    window.bootstrap = {
      Modal: {
        getOrCreateInstance: getModalSpy,
      },
    };

    const { binding, requestState } = createBinding();

    const startSpy = vi.fn();
    const successSpy = vi.fn();
    const validationSpy = vi.fn();
    const conflictSpy = vi.fn();
    document.addEventListener('sten:request:start', startSpy);
    document.addEventListener('sten:request:success', successSpy);
    document.addEventListener('sten:validation:failed', validationSpy);
    document.addEventListener('sten:conflict', conflictSpy);

    const fetchSpy = vi.fn(async () => ({
      status: 409,
      headers: {
        get: () => 'application/json; charset=utf-8',
      },
      text: async () => JSON.stringify({
        success: false,
        kind: 'conflict',
        message: 'This record was changed by another editor.',
        fragments: [
          {
            key: 'conflict-form',
            target: '#form-property-modal-body',
            mode: 'replace-inner',
            html: '<div id="form-property-conflict-summary" tabindex="-1">Conflict detected.</div>',
          },
        ],
        state: {
          closeModal: false,
          focusTarget: '#form-property-conflict-summary',
        },
        errors: {
          lock_version: ['This record was changed by another editor.'],
        },
        warnings: [],
      }),
    }));

    const previousFetch = globalThis.fetch;
    globalThis.fetch = fetchSpy;

    try {
      const form = document.querySelector('#conflict-form');

      binding.attach(document.body);
      const successEventPromise = new Promise((resolve) => {
        document.addEventListener('sten:request:success', resolve, { once: true });
      });
      form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
      await successEventPromise;

      expect(fetchSpy).toHaveBeenCalledTimes(1);
      expect(startSpy).toHaveBeenCalledTimes(1);
      expect(successSpy).toHaveBeenCalledTimes(1);
      expect(successSpy.mock.calls[0][0].detail.status).toBe(409);
      expect(validationSpy).not.toHaveBeenCalled();
      expect(conflictSpy).toHaveBeenCalledTimes(1);

      expect(document.querySelector('#form-property-conflict-summary')).toBeTruthy();
      expect(document.querySelector('#form-property-modal-body')?.textContent).toContain('Conflict detected.');
      expect(document.activeElement?.id).toBe('form-property-conflict-summary');

      expect(getModalSpy).not.toHaveBeenCalled();
      expect(hideSpy).not.toHaveBeenCalled();

      expect(requestState.isPending('ajax-form:conflict-form')).toBe(false);
      expect(requestState.getError('ajax-form:conflict-form')).toBeNull();
    } finally {
      binding.detach(document.body);
      globalThis.fetch = previousFetch;
      window.bootstrap = previousBootstrap;
      document.removeEventListener('sten:request:start', startSpy);
      document.removeEventListener('sten:request:success', successSpy);
      document.removeEventListener('sten:validation:failed', validationSpy);
      document.removeEventListener('sten:conflict', conflictSpy);
    }
  });
});
