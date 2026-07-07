import { beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../unit/helpers/loadBrowserScript.js';

describe('Integration: modal validation cycle', () => {
  beforeEach(async () => {
    await loadBrowserScript('webroot/js/core/CsrfTokenProvider.js');
    await loadBrowserScript('webroot/js/core/RequestState.js');
    await loadBrowserScript('webroot/js/core/FragmentUpdater.js');
    await loadBrowserScript('webroot/js/bindings/AjaxFormBinding.js');
    await loadBrowserScript('webroot/js/bindings/ValidationFocusBinding.js');
    await loadBrowserScript('webroot/js/bindings/ModalBinding.js');

    document.body.innerHTML = '';
    document.head.querySelectorAll('meta[name="csrfToken"]').forEach((node) => node.remove());
    const meta = document.createElement('meta');
    meta.setAttribute('name', 'csrfToken');
    meta.setAttribute('content', 'integration-token-modal');
    document.head.appendChild(meta);
  });

  function htmlResponse(html) {
    return {
      status: 200,
      ok: true,
      headers: {
        get: () => 'text/html; charset=utf-8',
      },
      text: async () => html,
    };
  }

  function jsonResponse(status, payload) {
    return {
      status,
      ok: status >= 200 && status < 300,
      headers: {
        get: () => 'application/json; charset=utf-8',
      },
      text: async () => JSON.stringify(payload),
    };
  }

  function duplicateIds(root) {
    const counts = new Map();
    root.querySelectorAll('[id]').forEach((el) => {
      const id = String(el.id || '');
      if (id === '') {
        return;
      }
      counts.set(id, (counts.get(id) || 0) + 1);
    });

    return Array.from(counts.entries())
      .filter(([, count]) => count > 1)
      .map(([id]) => id);
  }

  test('loads modal form, keeps modal open on 422, closes on success, and restores focus to payload target', async () => {
    document.body.innerHTML = `
      <div id="form-1-representations">Original Representations</div>
      <a
        id="representation-modal-trigger"
        class="btn btn-outline-primary btn-sm modal-trigger"
        href="/language-dictionary/forms/1/representations/1/edit"
        data-sten-component="modal-trigger"
        data-sten-endpoint="/language-dictionary/forms/1/representations/1/edit"
        data-sten-response-mode="fragment"
        data-sten-allowed-targets="#representation-modal-body,#form-1-representations"
        data-sten-modal-body-target="#representation-modal-body"
        data-sten-modal-title="Edit Representation"
      >
        Edit Representation
      </a>

      <div class="modal fade" id="dynamicModal" tabindex="-1" aria-labelledby="dynamicModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="dynamicModalLabel">Loading...</h5>
            </div>
            <div class="modal-body" id="dynamicModalBody"></div>
          </div>
        </div>
      </div>
    `;

    const modalElement = document.querySelector('#dynamicModal');
    const showSpy = vi.fn();
    const hideSpy = vi.fn(() => {
      modalElement.dispatchEvent(new Event('hidden.bs.modal'));
    });
    const getModalSpy = vi.fn(() => ({
      show: showSpy,
      hide: hideSpy,
    }));

    const previousBootstrap = window.bootstrap;
    window.bootstrap = {
      Modal: {
        getOrCreateInstance: getModalSpy,
      },
    };

    const processElementSpy = vi.fn();
    const hydrateSelectedValuesSpy = vi.fn();
    const modalOpenedSpy = vi.fn();
    const modalSavedSpy = vi.fn();
    const modalClosedSpy = vi.fn();
    const validationSpy = vi.fn();
    const fragmentReplacedSpy = vi.fn();

    document.addEventListener('sten:modal:opened', modalOpenedSpy);
    document.addEventListener('sten:modal:saved', modalSavedSpy);
    document.addEventListener('sten:modal:closed', modalClosedSpy);
    document.addEventListener('sten:validation:failed', validationSpy);
    document.addEventListener('sten:fragment:replaced', fragmentReplacedSpy);

    let submitCount = 0;
    const fetchSpy = vi.fn(async (url, options = {}) => {
      const method = String(options.method || 'GET').toUpperCase();
      const targetUrl = String(url);

      if (method === 'GET' && targetUrl.includes('/language-dictionary/forms/1/representations/1/edit')) {
        return htmlResponse(`
          <form
            id="representation-form-in-modal"
            action="/language-dictionary/forms/1/representations/1"
            method="post"
            data-sten-component="ajax-form"
            data-sten-key="representation-form"
            data-sten-response-mode="fragment"
            data-sten-refresh-target="#form-1-representations"
            data-sten-allowed-targets="#representation-modal-body,#form-1-representations"
          >
            <input type="hidden" name="_csrfToken" value="integration-token-modal">
            <input id="representation-value" name="value" value="">
            <button id="save-representation" type="submit">Save</button>
          </form>
        `);
      }

      if (method === 'POST' && targetUrl.includes('/language-dictionary/forms/1/representations/1')) {
        submitCount += 1;

        if (submitCount === 1) {
          return jsonResponse(422, {
            success: false,
            kind: 'validation',
            message: 'Please correct the highlighted fields.',
            fragments: [
              {
                key: 'representation-form',
                target: '#representation-modal-body',
                mode: 'replace-inner',
                html: `
                  <form
                    id="representation-form-in-modal"
                    action="/language-dictionary/forms/1/representations/1"
                    method="post"
                    data-sten-component="ajax-form"
                    data-sten-key="representation-form"
                    data-sten-response-mode="fragment"
                    data-sten-refresh-target="#form-1-representations"
                    data-sten-allowed-targets="#representation-modal-body,#form-1-representations"
                  >
                    <input type="hidden" name="_csrfToken" value="integration-token-modal">
                    <input id="representation-value" name="value" value="">
                    <button id="save-representation" type="submit">Save</button>
                  </form>
                `,
              },
            ],
            state: {
              closeModal: false,
              focusTarget: '#representation-value',
            },
            errors: {
              value: ['Please provide a value.'],
            },
            warnings: [],
          });
        }

        return jsonResponse(200, {
          success: true,
          kind: 'success',
          message: 'Saved.',
          fragments: [
            {
              key: 'representation-collection',
              target: '#form-1-representations',
              mode: 'replace-inner',
              html: '<div id="representation-1" tabindex="-1">Updated Representation</div>',
            },
          ],
          state: {
            closeModal: true,
            focusTarget: '#representation-1',
          },
          errors: {},
          warnings: [],
        });
      }

      throw new Error(`Unexpected request: ${method} ${targetUrl}`);
    });

    const csrfTokenProvider = new window.CsrfTokenProvider();
    const requestState = new window.RequestState();
    const fragmentUpdater = new window.FragmentUpdater({
      onAfterApply: (root) => processElementSpy(root),
    });

    const ajaxBinding = new window.AjaxFormBinding({
      csrfTokenProvider,
      requestState,
      fragmentUpdater,
      processElement: (el) => processElementSpy(el),
      logger: console,
    });
    const validationBinding = new window.ValidationFocusBinding({ logger: console });
    const modalBinding = new window.ModalBinding({
      resolveUrlTemplate: (value) => value,
      hydrateSelectedValues: (root) => hydrateSelectedValuesSpy(root),
      processElement: (el) => processElementSpy(el),
      fetchImpl: fetchSpy,
      logger: console,
    });

    const previousFetch = globalThis.fetch;
    globalThis.fetch = fetchSpy;

    try {
      ajaxBinding.attach(document.body);
      validationBinding.attach(document);

      const trigger = document.querySelector('#representation-modal-trigger');
      const preventDefaultSpy = vi.fn();

      await modalBinding.handleModalTrigger({ preventDefault: preventDefaultSpy }, trigger);

      expect(trigger.getAttribute('href')).toBe('/language-dictionary/forms/1/representations/1/edit');
      expect(preventDefaultSpy).toHaveBeenCalledTimes(1);
      expect(modalOpenedSpy).toHaveBeenCalledTimes(1);
      expect(showSpy).toHaveBeenCalledTimes(1);
      expect(hydrateSelectedValuesSpy).toHaveBeenCalled();
      expect(processElementSpy).toHaveBeenCalled();

      const [loadUrl, loadOptions] = fetchSpy.mock.calls[0];
      expect(String(loadUrl)).toContain('/language-dictionary/forms/1/representations/1/edit');
      expect(loadOptions.headers['X-Sten-Response-Mode']).toBe('fragment');
      expect(document.querySelector('#representation-modal-body form')).toBeTruthy();
      expect(document.querySelectorAll('#representation-modal-body form').length).toBe(1);
      expect(duplicateIds(document.querySelector('#representation-modal-body'))).toEqual([]);

      const firstForm = document.querySelector('#representation-form-in-modal');
      const validationPromise = new Promise((resolve) => {
        document.addEventListener('sten:validation:failed', resolve, { once: true });
      });
      firstForm.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
      await validationPromise;

      expect(validationSpy).toHaveBeenCalledTimes(1);
      expect(document.activeElement?.id).toBe('representation-value');
      expect(document.querySelectorAll('#representation-modal-body form').length).toBe(1);
      expect(duplicateIds(document.querySelector('#representation-modal-body'))).toEqual([]);
      expect(hideSpy).toHaveBeenCalledTimes(0);
      expect(modalSavedSpy).toHaveBeenCalledTimes(0);
      expect(modalClosedSpy).toHaveBeenCalledTimes(0);

      const secondForm = document.querySelector('#representation-form-in-modal');
      const successPromise = new Promise((resolve) => {
        const handler = (event) => {
          if (event.detail?.status === 200) {
            document.removeEventListener('sten:request:success', handler);
            resolve(event);
          }
        };

        document.addEventListener('sten:request:success', handler);
      });

      secondForm.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
      await successPromise;

      expect(fetchSpy).toHaveBeenCalledTimes(3);
      expect(fragmentReplacedSpy).toHaveBeenCalled();
      expect(hideSpy).toHaveBeenCalledTimes(1);
      expect(modalSavedSpy).toHaveBeenCalledTimes(1);
      expect(modalClosedSpy).toHaveBeenCalledTimes(1);
      expect(document.querySelector('#form-1-representations')?.textContent).toContain('Updated Representation');
      expect(document.activeElement?.id).toBe('representation-1');
    } finally {
      ajaxBinding.detach(document.body);
      validationBinding.detach(document);
      globalThis.fetch = previousFetch;
      window.bootstrap = previousBootstrap;
      document.removeEventListener('sten:modal:opened', modalOpenedSpy);
      document.removeEventListener('sten:modal:saved', modalSavedSpy);
      document.removeEventListener('sten:modal:closed', modalClosedSpy);
      document.removeEventListener('sten:validation:failed', validationSpy);
      document.removeEventListener('sten:fragment:replaced', fragmentReplacedSpy);
    }
  });
});
