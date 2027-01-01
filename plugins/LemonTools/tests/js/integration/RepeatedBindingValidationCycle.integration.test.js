import { beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../unit/helpers/loadBrowserScript.js';

describe('Integration: repeated binding + validation focus cycle', () => {
  beforeEach(async () => {
    await loadBrowserScript('webroot/js/core/CsrfTokenProvider.js');
    await loadBrowserScript('webroot/js/core/RequestState.js');
    await loadBrowserScript('webroot/js/core/FragmentUpdater.js');
    await loadBrowserScript('webroot/js/bindings/AjaxFormBinding.js');
    await loadBrowserScript('webroot/js/bindings/ValidationFocusBinding.js');

    document.body.innerHTML = '';
    document.head.querySelectorAll('meta[name="csrfToken"]').forEach((node) => node.remove());
    const meta = document.createElement('meta');
    meta.setAttribute('name', 'csrfToken');
    meta.setAttribute('content', 'integration-token-repeat');
    document.head.appendChild(meta);
  });

  test('repeated attach does not duplicate submit requests and focuses validation target after 422 replacement', async () => {
    document.body.innerHTML = `
      <div id="target">
        <form
          id="repeat-form"
          action="/language-dictionary/lexical-entries/1/forms/1"
          method="post"
          data-sten-component="ajax-form"
          data-sten-key="repeat-form"
          data-sten-response-mode="fragment"
          data-sten-refresh-target="#target"
        >
          <input type="hidden" name="_csrfToken" value="integration-token-repeat">
          <input type="text" id="initial-field" name="value" value="bad">
          <button type="submit" id="repeat-submit">Save</button>
        </form>
      </div>
    `;

    const csrfTokenProvider = new window.CsrfTokenProvider();
    const requestState = new window.RequestState();
    const processElement = vi.fn();
    const fragmentUpdater = new window.FragmentUpdater({
      onAfterApply: (root) => processElement(root),
    });

    const ajaxBinding = new window.AjaxFormBinding({
      csrfTokenProvider,
      requestState,
      fragmentUpdater,
      processElement,
      logger: console,
    });
    const validationBinding = new window.ValidationFocusBinding({ logger: console });

    ajaxBinding.attach(document.body);
    ajaxBinding.attach(document.body);
    validationBinding.attach(document);
    validationBinding.attach(document);

    const fetchSpy = vi.fn(async () => ({
      status: 422,
      headers: { get: () => 'application/json; charset=utf-8' },
      text: async () => JSON.stringify({
        success: false,
        kind: 'validation',
        message: 'Please correct fields',
        fragments: [
          {
            key: 'form-editor',
            target: '#target',
            mode: 'replace-inner',
            html: `
              <form
                id="repeat-form"
                action="/language-dictionary/lexical-entries/1/forms/1"
                method="post"
                data-sten-component="ajax-form"
                data-sten-key="repeat-form"
                data-sten-response-mode="fragment"
                data-sten-refresh-target="#target"
              >
                <input type="hidden" name="_csrfToken" value="integration-token-repeat">
                <input type="text" id="form-role-id" name="form_role_id" value="">
                <button type="submit" id="repeat-submit">Save</button>
              </form>
            `,
          },
        ],
        state: {
          closeModal: false,
          focusTarget: '#form-role-id',
        },
        errors: {
          form_role_id: ['Required'],
        },
        warnings: [],
      }),
    }));

    const previousFetch = globalThis.fetch;
    globalThis.fetch = fetchSpy;

    try {
      const firstForm = document.querySelector('#repeat-form');
      const firstSuccessPromise = new Promise((resolve) => {
        document.addEventListener('sten:request:success', resolve, { once: true });
      });

      firstForm.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
      await firstSuccessPromise;

      expect(fetchSpy).toHaveBeenCalledTimes(1);
      expect(document.activeElement?.id).toBe('form-role-id');

      const replacedForm = document.querySelector('#repeat-form');
      const secondSuccessPromise = new Promise((resolve) => {
        document.addEventListener('sten:request:success', resolve, { once: true });
      });

      replacedForm.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
      await secondSuccessPromise;

      expect(fetchSpy).toHaveBeenCalledTimes(2);
      expect(processElement).toHaveBeenCalled();
      expect(requestState.isPending('ajax-form:repeat-form')).toBe(false);
    } finally {
      ajaxBinding.detach(document.body);
      validationBinding.detach(document);
      globalThis.fetch = previousFetch;
    }
  });
});
