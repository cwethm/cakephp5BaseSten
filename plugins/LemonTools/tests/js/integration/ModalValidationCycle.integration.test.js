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

  // UX-S01 T02: a valid save refreshes only the owning collection, using the production payload shape.
  test('T02 success replaces only the owning collection and leaves sibling regions and drafts intact', async () => {
    const saved = 'k\u0313w\u00e9  <b>t7</b> & \u0101\u0331';
    const escaped = saved.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const trigger = (id) => `
      <a id="trigger-${id}" href="/language-dictionary/forms/1/representations/${id}/edit"
        data-sten-component="modal-trigger"
        data-sten-key="representation-modal-trigger-${id}"
        data-sten-endpoint="/language-dictionary/forms/1/representations/${id}/edit"
        data-sten-response-mode="fragment"
        data-sten-allowed-targets="#representation-modal-body,#form-1-representations"
        data-sten-modal-body-target="#representation-modal-body"
        data-sten-modal-title="Edit Representation">Edit Representation</a>`;
    const collection = (firstValue) => `
      <div id="form-1-representations" data-sten-component="representation-collection">
        <table><tbody>
          <tr id="representation-1"><td>${firstValue}</td><td>${trigger(1)}</td></tr>
          <tr id="representation-2"><td>/sibling/</td><td>${trigger(2)}</td></tr>
        </tbody></table>
      </div>`;

    document.body.innerHTML = `
      <input id="unrelated-draft" name="unrelated" value="">
      ${collection('Original')}
      <div id="form-1-properties"><span>Property one</span></div>
      <div id="form-2-representations"><span>Other form representation</span></div>
      <div class="modal fade" id="dynamicModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog"><div class="modal-content">
          <div class="modal-header"><h5 class="modal-title" id="dynamicModalLabel">Loading...</h5></div>
          <div class="modal-body" id="dynamicModalBody"></div>
        </div></div>
      </div>
    `;

    const modalElement = document.querySelector('#dynamicModal');
    const hideSpy = vi.fn(() => modalElement.dispatchEvent(new Event('hidden.bs.modal')));
    const previousBootstrap = window.bootstrap;
    window.bootstrap = { Modal: { getOrCreateInstance: vi.fn(() => ({ show: vi.fn(), hide: hideSpy })) } };

    const processElementSpy = vi.fn();
    const fetchSpy = vi.fn(async (url, options = {}) => {
      const method = String(options.method || 'GET').toUpperCase();
      if (method === 'GET') {
        return htmlResponse(`
          <form id="representation-form-in-modal" action="/language-dictionary/forms/1/representations/1" method="post"
            data-sten-component="ajax-form" data-sten-key="representation-form" data-sten-response-mode="fragment"
            data-sten-refresh-target="#form-1-representations"
            data-sten-allowed-targets="#representation-modal-body,#form-1-representations">
            <input type="hidden" name="_csrfToken" value="integration-token-modal">
            <input type="hidden" name="lock_version" value="1">
            <input id="representation-value" name="value" value="Original">
            <button id="save-representation" type="submit">Save</button>
          </form>`);
      }

      return jsonResponse(200, {
        success: true,
        kind: 'success',
        message: 'The representation has been saved.',
        resource: { type: 'form-representation', id: 1, lockVersion: 2 },
        fragments: [
          { key: 'representation-collection', target: '#form-1-representations', mode: 'replace', html: collection(escaped) },
        ],
        state: { closeModal: true, focusTarget: '#representation-1' },
        errors: {},
        warnings: [],
      });
    });

    const fragmentUpdater = new window.FragmentUpdater({ onAfterApply: (root) => processElementSpy(root) });
    const ajaxBinding = new window.AjaxFormBinding({
      csrfTokenProvider: new window.CsrfTokenProvider(),
      requestState: new window.RequestState(),
      fragmentUpdater,
      processElement: (el) => processElementSpy(el),
      logger: console,
    });
    const modalBinding = new window.ModalBinding({
      resolveUrlTemplate: (value) => value,
      hydrateSelectedValues: () => {},
      processElement: (el) => processElementSpy(el),
      fetchImpl: fetchSpy,
      logger: console,
    });

    const previousFetch = globalThis.fetch;
    globalThis.fetch = fetchSpy;

    try {
      ajaxBinding.attach(document.body);
      document.querySelector('#unrelated-draft').value = 'typed but unsaved';
      const originalCollection = document.querySelector('#form-1-representations');
      const properties = document.querySelector('#form-1-properties');
      const otherForm = document.querySelector('#form-2-representations');
      const propertiesHtml = properties.innerHTML;
      const otherFormHtml = otherForm.innerHTML;

      await modalBinding.handleModalTrigger({ preventDefault: () => {} }, document.querySelector('#trigger-1'));
      document.querySelector('#representation-value').value = saved;

      const successPromise = new Promise((resolve) => {
        document.addEventListener('sten:request:success', resolve, { once: true });
      });
      document.querySelector('#representation-form-in-modal')
        .dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
      await successPromise;

      const postBody = fetchSpy.mock.calls[1][1].body;
      expect(postBody.get('value')).toBe(saved);
      expect(postBody.get('lock_version')).toBe('1');

      const refreshed = document.querySelectorAll('#form-1-representations');
      expect(refreshed.length).toBe(1);
      expect(refreshed[0]).not.toBe(originalCollection);
      expect(document.querySelector('#representation-1 td').textContent).toBe(saved);
      expect(document.querySelector('#representation-1 b')).toBeNull();
      expect(document.querySelector('#representation-2 td').textContent).toBe('/sibling/');
      expect(processElementSpy).toHaveBeenCalledWith(refreshed[0]);

      expect(document.querySelector('#form-1-properties')).toBe(properties);
      expect(properties.innerHTML).toBe(propertiesHtml);
      expect(document.querySelector('#form-2-representations')).toBe(otherForm);
      expect(otherForm.innerHTML).toBe(otherFormHtml);
      expect(document.querySelector('#unrelated-draft').value).toBe('typed but unsaved');

      expect(hideSpy).toHaveBeenCalledTimes(1);
      expect(fetchSpy).toHaveBeenCalledTimes(2);
      expect(duplicateIds(document.body)).toEqual([]);
    } finally {
      ajaxBinding.detach(document.body);
      globalThis.fetch = previousFetch;
      window.bootstrap = previousBootstrap;
    }
  });

  // UX-S01 T03: a 422 keeps the modal open, shows the submitted draft and focuses the owner's first invalid control.
  test('T03 validation keeps the draft and focuses the first invalid control inside the owner only', async () => {
    const draft = '  \u00a0\t ';
    const formHtml = (value, invalid) => `
      <form id="representation-form-1" action="/language-dictionary/forms/1/representations/1" method="post"
        data-sten-component="ajax-form" data-sten-key="representation-form" data-sten-response-mode="fragment"
        data-sten-allowed-targets="#representation-modal-body,#form-1-representations">
        <input type="hidden" name="lock_version" value="1">
        <select id="representation-language-id" name="language_id" ${invalid ? 'aria-invalid="true"' : ''}><option value="">none</option></select>
        <input id="representation-value" name="value" value="${value}"
          ${invalid ? 'aria-invalid="true" aria-describedby="representation-value-error"' : ''}>
        ${invalid ? '<div class="error-message" id="representation-value-error">Please provide a representation value.</div>' : ''}
        <button type="submit">Save</button>
      </form>`;

    document.body.innerHTML = `
      <form id="other-component"><input id="other-invalid" aria-invalid="true" value="other draft"></form>
      <div class="modal" id="dynamicModal"><div id="representation-modal-body">${formHtml('Original', false)}</div></div>
    `;

    const hideSpy = vi.fn();
    const previousBootstrap = window.bootstrap;
    window.bootstrap = { Modal: { getOrCreateInstance: vi.fn(() => ({ show: vi.fn(), hide: hideSpy })) } };

    const fetchSpy = vi.fn(async () => jsonResponse(422, {
      success: false,
      kind: 'validation',
      message: 'Please correct the highlighted fields.',
      fragments: [
        { key: 'representation-form', target: '#representation-modal-body', mode: 'replace-inner', html: formHtml(draft, true) },
      ],
      state: { closeModal: false, focusTarget: '#representation-value' },
      errors: { value: { requiredValue: 'Please provide a representation value.' }, language_id: { integer: 'Invalid.' } },
      warnings: [],
    }));

    const ajaxBinding = new window.AjaxFormBinding({
      csrfTokenProvider: new window.CsrfTokenProvider(),
      requestState: new window.RequestState(),
      fragmentUpdater: new window.FragmentUpdater(),
      processElement: () => {},
      logger: console,
    });
    const validationBinding = new window.ValidationFocusBinding({ logger: console });
    const previousFetch = globalThis.fetch;
    globalThis.fetch = fetchSpy;

    try {
      ajaxBinding.attach(document.body);
      validationBinding.attach(document);
      document.querySelector('#representation-value').value = draft;

      const focused = new Promise((resolve) => {
        document.addEventListener('sten:validation:focused', resolve, { once: true });
      });
      document.querySelector('#representation-form-1')
        .dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
      const event = await focused;

      expect(fetchSpy.mock.calls[0][1].body.get('value')).toBe(draft);
      expect(document.querySelectorAll('#representation-modal-body form').length).toBe(1);
      expect(document.querySelector('#representation-value').value).toBe(draft);
      expect(document.activeElement?.id).toBe('representation-language-id');
      expect(event.detail.target.id).toBe('representation-language-id');
      expect(document.querySelector('#other-invalid').value).toBe('other draft');
      expect(hideSpy).not.toHaveBeenCalled();
      expect(duplicateIds(document.body)).toEqual([]);
    } finally {
      ajaxBinding.detach(document.body);
      validationBinding.detach(document);
      globalThis.fetch = previousFetch;
      window.bootstrap = previousBootstrap;
    }
  });
});
