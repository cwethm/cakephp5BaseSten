import { beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../unit/helpers/loadBrowserScript.js';

describe('Integration: whole-page round-robin', () => {
  beforeEach(async () => {
    await loadBrowserScript('webroot/js/core/CsrfTokenProvider.js');
    await loadBrowserScript('webroot/js/core/RequestState.js');
    await loadBrowserScript('webroot/js/core/FragmentUpdater.js');
    await loadBrowserScript('webroot/js/bindings/AjaxFormBinding.js');
    await loadBrowserScript('webroot/js/bindings/DependentFieldBinding.js');

    document.body.innerHTML = '';
    document.head.querySelectorAll('meta[name="csrfToken"]').forEach((node) => node.remove());
    const meta = document.createElement('meta');
    meta.setAttribute('name', 'csrfToken');
    meta.setAttribute('content', 'integration-token-1');
    document.head.appendChild(meta);
  });

  function htmlResponse(html) {
    return {
      ok: true,
      status: 200,
      headers: { get: () => 'text/html; charset=utf-8' },
      text: async () => html,
    };
  }

  function jsonResponse(status, payload) {
    return {
      ok: status >= 200 && status < 300,
      status,
      headers: { get: () => 'application/json; charset=utf-8' },
      text: async () => JSON.stringify(payload),
      json: async () => payload,
    };
  }

  function modalPropertyForm(formId, opts = {}) {
    const conflict = opts.conflict === true;
    const value = typeof opts.value === 'string' ? opts.value : '';

    return `
      <form
        id="prop-form-${formId}"
        action="/language-dictionary/forms/${formId}/properties/1"
        method="post"
        data-sten-component="ajax-form"
        data-sten-key="prop-form-${formId}"
        data-sten-response-mode="fragment"
        data-sten-refresh-target="#form-${formId}-properties"
        data-sten-allowed-targets="#dynamicModalBody,#form-${formId}-properties,#prop-conflict-${formId}"
      >
        <input type="hidden" name="_csrfToken" value="integration-token-1">
        <input type="hidden" name="lock_version" value="1">
        <input id="prop-value-${formId}" name="value_uri" value="${value}">
        ${conflict ? `<div id="prop-conflict-${formId}" tabindex="-1">Conflict detected</div>` : ''}
        <button type="submit" id="prop-submit-${formId}">Save Property</button>
      </form>
    `;
  }

  function modalRepresentationForm(formId, opts = {}) {
    const invalid = opts.invalid === true;
    const value = typeof opts.value === 'string' ? opts.value : '';

    return `
      <form
        id="rep-form-${formId}"
        action="/language-dictionary/forms/${formId}/representations/1"
        method="post"
        data-sten-component="ajax-form"
        data-sten-key="rep-form-${formId}"
        data-sten-response-mode="fragment"
        data-sten-refresh-target="#form-${formId}-representations"
        data-sten-allowed-targets="#dynamicModalBody,#form-${formId}-representations"
      >
        <input type="hidden" name="_csrfToken" value="integration-token-1">
        <input type="hidden" name="lock_version" value="1">

        <select
          id="rep-language-id-${formId}"
          name="language_id"
          data-sten-component="dependent-field"
          data-sten-endpoint="/language-dictionary/options/language-varieties"
          data-sten-source-field="language_id"
          data-sten-target-field="language_variety_id"
        >
          <option value="">-- none --</option>
          <option value="1">Language 1</option>
        </select>

        <select
          id="rep-variety-id-${formId}"
          name="language_variety_id"
          data-sten-component="dependent-field"
          data-sten-endpoint="/language-dictionary/options/orthographies"
          data-sten-source-field="language_variety_id"
          data-sten-target-field="orthography_id"
          data-sten-pass-fields="language_id"
        >
          <option value="">-- none --</option>
        </select>

        <select id="rep-orthography-id-${formId}" name="orthography_id">
          <option value="">-- none --</option>
        </select>

        <input id="rep-value-${formId}" name="value" value="${value}">
        ${invalid ? '<div id="rep-error" tabindex="-1">Value required.</div>' : ''}
        <button type="submit" id="rep-submit-${formId}">Save Representation</button>
      </form>
    `;
  }

  test('handles 422/409 cycles and repeated replacements without cross-component regressions', async () => {
    document.body.innerHTML = `
      <div id="dynamicModal"><div id="dynamicModalBody"></div></div>

      <section id="entry-shell">
        <div id="form-1-shell">
          <button id="open-form1-property">Open F1 Property</button>
          <button id="open-form1-representation">Open F1 Representation</button>
          <div id="form-1-properties">Form 1 properties old</div>
          <div id="form-1-representations">Form 1 representations old</div>
        </div>

        <div id="form-2-shell">
          <button id="open-form2-property">Open F2 Property</button>
          <div id="form-2-properties">Form 2 properties old</div>
          <div id="form-2-representations">Form 2 representations old</div>
        </div>
      </section>
    `;

    const csrfTokenProvider = new window.CsrfTokenProvider();
    const requestState = new window.RequestState();

    const dependentBinding = new window.DependentFieldBinding({ logger: console });
    const fragmentUpdater = new window.FragmentUpdater({
      onAfterApply: (root) => dependentBinding.scan(root),
    });

    const ajaxBinding = new window.AjaxFormBinding({
      csrfTokenProvider,
      requestState,
      fragmentUpdater,
      logger: console,
    });

    let f1Property422Used = false;
    let f1Rep422Used = false;
    let f2Property409Used = false;

    const fetchCounts = new Map();
    const previousFetch = globalThis.fetch;
    const fetchSpy = vi.fn(async (url, options = {}) => {
      const method = String(options.method || 'GET').toUpperCase();
      const href = String(url);
      const key = `${method} ${href}`;
      fetchCounts.set(key, (fetchCounts.get(key) || 0) + 1);

      if (method === 'GET' && href.endsWith('/language-dictionary/forms/1/properties/add')) {
        return htmlResponse(modalPropertyForm(1, { value: '' }));
      }

      if (method === 'GET' && href.endsWith('/language-dictionary/forms/1/representations/1/edit')) {
        return htmlResponse(modalRepresentationForm(1, { value: '' }));
      }

      if (method === 'GET' && href.endsWith('/language-dictionary/forms/2/properties/add')) {
        return htmlResponse(modalPropertyForm(2, { value: '' }));
      }

      if (method === 'GET' && href.includes('/language-dictionary/options/language-varieties')) {
        return jsonResponse(200, {
          type: 'select',
          target: 'language_variety_id',
          options: [{ value: '10', label: 'Variety 10' }],
        });
      }

      if (method === 'GET' && href.includes('/language-dictionary/options/orthographies')) {
        return jsonResponse(200, {
          type: 'select',
          target: 'orthography_id',
          options: [{ value: '20', label: 'Orthography 20' }],
        });
      }

      if (method === 'POST' && href.endsWith('/language-dictionary/forms/1/properties/1')) {
        const body = options.body;
        const valueUri = body?.get?.('value_uri') || '';

        if (!f1Property422Used || valueUri === '') {
          f1Property422Used = true;
          return jsonResponse(422, {
            success: false,
            kind: 'validation',
            message: 'Please correct the highlighted fields.',
            fragments: [{
              key: 'prop-form-1',
              target: '#dynamicModalBody',
              mode: 'replace-inner',
              html: modalPropertyForm(1, { value: '' }),
            }],
            state: {
              closeModal: false,
              focusTarget: '#prop-value-1',
            },
            errors: {
              value_uri: ['Required'],
            },
            warnings: [],
          });
        }

        return jsonResponse(200, {
          success: true,
          kind: 'success',
          message: 'Saved',
          fragments: [{
            key: 'f1-properties',
            target: '#form-1-properties',
            mode: 'replace-inner',
            html: '<div id="f1-props-updated">Form 1 properties updated</div>',
          }],
          state: {
            closeModal: true,
            focusTarget: '#open-form1-property',
          },
          errors: {},
          warnings: [],
        });
      }

      if (method === 'POST' && href.endsWith('/language-dictionary/forms/1/representations/1')) {
        const body = options.body;
        const value = body?.get?.('value') || '';

        if (!f1Rep422Used || value === '') {
          f1Rep422Used = true;
          return jsonResponse(422, {
            success: false,
            kind: 'validation',
            message: 'Please correct the highlighted fields.',
            fragments: [{
              key: 'rep-form-1',
              target: '#dynamicModalBody',
              mode: 'replace-inner',
              html: modalRepresentationForm(1, { value: '', invalid: true }),
            }],
            state: {
              closeModal: false,
              focusTarget: '#rep-error',
            },
            errors: {
              value: ['Required'],
            },
            warnings: [],
          });
        }

        return jsonResponse(200, {
          success: true,
          kind: 'success',
          message: 'Saved',
          fragments: [{
            key: 'f1-reps',
            target: '#form-1-representations',
            mode: 'replace-inner',
            html: '<div id="f1-reps-updated">Form 1 representations updated</div>',
          }],
          state: {
            closeModal: true,
            focusTarget: '#open-form1-representation',
          },
          errors: {},
          warnings: [],
        });
      }

      if (method === 'POST' && href.endsWith('/language-dictionary/forms/2/properties/1')) {
        const body = options.body;
        const valueUri = body?.get?.('value_uri') || '';

        if (!f2Property409Used || valueUri === '') {
          f2Property409Used = true;
          return jsonResponse(409, {
            success: false,
            kind: 'conflict',
            message: 'This record was changed by another editor.',
            fragments: [{
              key: 'prop-form-2-conflict',
              target: '#dynamicModalBody',
              mode: 'replace-inner',
              html: modalPropertyForm(2, { value: '', conflict: true }),
            }],
            state: {
              closeModal: false,
              focusTarget: '#prop-conflict-2',
            },
            errors: {
              lock_version: ['Conflict'],
            },
            warnings: [],
          });
        }

        return jsonResponse(200, {
          success: true,
          kind: 'success',
          message: 'Saved',
          fragments: [{
            key: 'f2-properties',
            target: '#form-2-properties',
            mode: 'replace-inner',
            html: '<div id="f2-props-updated">Form 2 properties updated</div>',
          }],
          state: {
            closeModal: false,
            focusTarget: '#open-form2-property',
          },
          errors: {},
          warnings: [],
        });
      }

      throw new Error(`Unexpected request: ${method} ${href}`);
    });
    globalThis.fetch = fetchSpy;

    try {
      ajaxBinding.attach(document.body);
      dependentBinding.attach(document.body);

      async function openModal(url) {
        const response = await fetchSpy(url, {
          method: 'GET',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-Sten-Response-Mode': 'fragment',
          },
          credentials: 'same-origin',
        });
        document.querySelector('#dynamicModalBody').innerHTML = await response.text();
        dependentBinding.scan(document.querySelector('#dynamicModalBody'));
      }

      async function submitAndWait(formSelector) {
        const before = fetchSpy.mock.calls.length;
        const successEvent = new Promise((resolve) => {
          document.addEventListener('sten:request:success', resolve, { once: true });
        });
        document.querySelector(formSelector).dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
        await successEvent;
        const after = fetchSpy.mock.calls.length;
        expect(after - before).toBe(1);
      }

      await openModal('/language-dictionary/forms/1/properties/add');
      await submitAndWait('#prop-form-1');
      expect(document.querySelector('#dynamicModalBody #prop-form-1')).toBeTruthy();
      expect(document.activeElement?.id).toBe('prop-value-1');

      document.querySelector('#prop-value-1').value = 'http://www.lexinfo.net/ontology/3.0/lexinfo#plural';
      await submitAndWait('#prop-form-1');
      expect(document.querySelector('#form-1-properties')?.textContent).toContain('updated');
      expect(document.querySelector('#form-2-properties')?.textContent).toContain('old');

      await openModal('/language-dictionary/forms/1/representations/1/edit');

      const lang = document.querySelector('#rep-language-id-1');
      const variety = document.querySelector('#rep-variety-id-1');

      const varietyCallsBefore = fetchSpy.mock.calls.filter(([u]) => String(u).includes('/options/language-varieties')).length;
      const dep1 = new Promise((resolve) => {
        lang.addEventListener('sten:dependent:afterLoad', resolve, { once: true });
      });
      lang.value = '1';
      lang.dispatchEvent(new Event('change', { bubbles: true }));
      await dep1;
      const varietyCallsAfter = fetchSpy.mock.calls.filter(([u]) => String(u).includes('/options/language-varieties')).length;
      expect(varietyCallsAfter - varietyCallsBefore).toBe(1);

      const orthographyCallsBefore = fetchSpy.mock.calls.filter(([u]) => String(u).includes('/options/orthographies')).length;
      const dep2 = new Promise((resolve) => {
        variety.addEventListener('sten:dependent:afterLoad', resolve, { once: true });
      });
      variety.value = '10';
      variety.dispatchEvent(new Event('change', { bubbles: true }));
      await dep2;
      const orthographyCallsAfter = fetchSpy.mock.calls.filter(([u]) => String(u).includes('/options/orthographies')).length;
      expect(orthographyCallsAfter - orthographyCallsBefore).toBe(1);

      const orthographyValues = Array.from(document.querySelector('#rep-orthography-id-1').options).map((opt) => opt.value);
      expect(orthographyValues).toContain('20');

      await submitAndWait('#rep-form-1');
      expect(document.querySelector('#dynamicModalBody #rep-form-1')).toBeTruthy();
      expect(document.activeElement?.id).toBe('rep-error');

      const varietyEndpointCallsBefore = fetchSpy.mock.calls.filter(([u]) => String(u).includes('/options/language-varieties')).length;
      const rebound = new Promise((resolve) => {
        document.querySelector('#rep-language-id-1').addEventListener('sten:dependent:afterLoad', resolve, { once: true });
      });
      document.querySelector('#rep-language-id-1').value = '1';
      document.querySelector('#rep-language-id-1').dispatchEvent(new Event('change', { bubbles: true }));
      await rebound;
      const varietyEndpointCallsAfter = fetchSpy.mock.calls.filter(([u]) => String(u).includes('/options/language-varieties')).length;
      expect(varietyEndpointCallsAfter - varietyEndpointCallsBefore).toBe(1);

      document.querySelector('#rep-value-1').value = 'normalized representation';
      await submitAndWait('#rep-form-1');
      expect(document.querySelector('#form-1-representations')?.textContent).toContain('updated');
      expect(document.querySelector('#form-2-representations')?.textContent).toContain('old');

      await openModal('/language-dictionary/forms/2/properties/add');
      await submitAndWait('#prop-form-2');
      expect(document.querySelector('#dynamicModalBody #prop-form-2')).toBeTruthy();
      expect(document.activeElement?.id).toBe('prop-conflict-2');

      document.querySelector('#prop-value-2').value = 'http://www.lexinfo.net/ontology/3.0/lexinfo#plural';
      await submitAndWait('#prop-form-2');
      expect(document.querySelector('#form-2-properties')?.textContent).toContain('updated');
      expect(document.querySelector('#form-1-properties')?.textContent).toContain('updated');

      const idCounts = new Map();
      document.querySelectorAll('[id]').forEach((el) => {
        idCounts.set(el.id, (idCounts.get(el.id) || 0) + 1);
      });
      for (const count of idCounts.values()) {
        expect(count).toBe(1);
      }
      expect(document.querySelectorAll('form form').length).toBe(0);

      const activeFocus = document.activeElement?.id || '';
      expect(['open-form2-property', 'prop-conflict-2', 'rep-error', 'prop-value-1']).toContain(activeFocus);
    } finally {
      ajaxBinding.detach(document.body);
      dependentBinding.detach(document.body);
      globalThis.fetch = previousFetch;
    }
  }, 20000);
});
