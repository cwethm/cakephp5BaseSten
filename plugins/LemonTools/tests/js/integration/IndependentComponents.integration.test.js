import { beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../unit/helpers/loadBrowserScript.js';

describe('Integration: independent components', () => {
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

  function jsonResponse(payload) {
    return {
      status: 200,
      headers: {
        get: () => 'application/json; charset=utf-8',
      },
      text: async () => JSON.stringify(payload),
    };
  }

  test('submitting Form A only updates Form A context and does not duplicate requests', async () => {
    document.body.innerHTML = `
      <section id="form-a-shell">
        <div id="target-a">Form A Old Target</div>
        <form
          id="form-a"
          action="/language-dictionary/forms/1/identity"
          method="post"
          data-sten-component="ajax-form"
          data-sten-key="form-a"
          data-sten-response-mode="fragment"
          data-sten-refresh-target="#target-a"
        >
          <input type="hidden" name="_csrfToken" value="integration-token-1">
          <input id="form-a-field" type="text" name="display_headword" value="Form A Value">
          <button type="submit" id="form-a-submit">Save A</button>
        </form>
      </section>

      <section id="form-b-shell">
        <div id="target-b">Form B Old Target</div>
        <form
          id="form-b"
          action="/language-dictionary/forms/2/identity"
          method="post"
          data-sten-component="ajax-form"
          data-sten-key="form-b"
          data-sten-response-mode="fragment"
          data-sten-refresh-target="#target-b"
        >
          <input type="hidden" name="_csrfToken" value="integration-token-1">
          <input id="form-b-field" type="text" name="display_headword" value="Form B Value">
          <button type="submit" id="form-b-submit">Save B</button>
        </form>
      </section>
    `;

    const formBBefore = document.querySelector('#form-b').outerHTML;
    const targetBBefore = document.querySelector('#target-b').outerHTML;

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

    const fetchSpy = vi.fn(async (url) => {
      if (!String(url).includes('/language-dictionary/forms/1/identity')) {
        throw new Error(`Unexpected form target URL: ${String(url)}`);
      }

      return jsonResponse({
        success: true,
        kind: 'success',
        message: 'Saved',
        fragments: [
          {
            key: 'form-a-target',
            target: '#target-a',
            mode: 'replace-inner',
            html: '<span id="form-a-updated">Form A Updated Target</span>',
          },
        ],
        state: {
          closeModal: false,
          focusTarget: '#form-a-field',
        },
        errors: {},
        warnings: [],
      });
    });

    const previousFetch = globalThis.fetch;
    globalThis.fetch = fetchSpy;

    try {
      binding.attach(document.body);
      binding.attach(document.body);

      expect(requestState.isPending('ajax-form:form-a')).toBe(false);
      expect(requestState.isPending('ajax-form:form-b')).toBe(false);

      const successEvent = new Promise((resolve) => {
        document.addEventListener('sten:request:success', resolve, { once: true });
      });

      document.querySelector('#form-a').dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
      await successEvent;
      await new Promise((resolve) => setTimeout(resolve, 0));

      expect(fetchSpy).toHaveBeenCalledTimes(1);
      expect(requestState.isPending('ajax-form:form-a')).toBe(false);
      expect(requestState.isPending('ajax-form:form-b')).toBe(false);

      expect(document.querySelector('#target-a')?.textContent).toContain('Form A Updated Target');
      expect(document.querySelector('#target-b')?.textContent).toContain('Form B Old Target');

      expect(document.querySelector('#form-b').outerHTML).toBe(formBBefore);
      expect(document.querySelector('#target-b').outerHTML).toBe(targetBBefore);

      expect(document.activeElement?.id).toBe('form-a-field');
    } finally {
      binding.detach(document.body);
      globalThis.fetch = previousFetch;
    }
  });
});
