import { beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../unit/helpers/loadBrowserScript.js';

describe('Integration: conflict handling', () => {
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
      status: 409,
      headers: {
        get: () => 'application/json; charset=utf-8',
      },
      text: async () => JSON.stringify(payload),
    };
  }

  test('stale-lock 409 conflict keeps context stable and usable', async () => {
    document.body.innerHTML = `
      <div id="dynamicModal" class="modal show" aria-hidden="false">
        <div id="form-property-modal-body">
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
            <input type="hidden" name="lock_version" value="1">
            <input id="property-editorial-note" type="text" name="editorial_note" value="Edited Title">
            <button type="submit" id="conflict-submit-btn">Save</button>
          </form>
        </div>
      </div>

      <div id="unrelated-collection">Stable Unrelated Collection</div>
    `;

    const previousBootstrap = window.bootstrap;
    const hideSpy = vi.fn();
    window.bootstrap = {
      Modal: {
        getOrCreateInstance: vi.fn(() => ({ hide: hideSpy })),
      },
    };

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

    const conflictSpy = vi.fn();
    document.addEventListener('sten:conflict', conflictSpy);

    const fetchSpy = vi.fn(async () => jsonResponse({
      success: false,
      kind: 'conflict',
      message: 'This record was changed by another editor.',
      fragments: [
        {
          key: 'form-property-edit',
          target: '#form-property-modal-body',
          mode: 'replace-inner',
          html: `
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
              <input type="hidden" name="lock_version" value="2">
              <div id="conflict-feedback" role="alert" aria-live="assertive" tabindex="-1">Conflict detected.</div>
              <input id="property-editorial-note" type="text" name="editorial_note" value="Edited Title">
              <button type="submit" id="conflict-submit-btn">Save</button>
            </form>
          `,
        },
      ],
      state: {
        closeModal: false,
        focusTarget: '#conflict-feedback',
      },
      errors: {
        lock_version: ['This record was changed by another editor.'],
      },
      warnings: [],
    }));

    const previousFetch = globalThis.fetch;
    globalThis.fetch = fetchSpy;

    try {
      binding.attach(document.body);

      const successEvent = new Promise((resolve) => {
        document.addEventListener('sten:request:success', resolve, { once: true });
      });

      const form = document.querySelector('#conflict-form');
      const submitButton = document.querySelector('#conflict-submit-btn');
      form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));

      await successEvent;
      await new Promise((resolve) => setTimeout(resolve, 0));

      expect(fetchSpy).toHaveBeenCalledTimes(1);
      expect(conflictSpy).toHaveBeenCalledTimes(1);

      expect(hideSpy).not.toHaveBeenCalled();
      expect(document.querySelector('#dynamicModal')).toBeTruthy();
      expect(document.querySelector('#form-property-modal-body')).toBeTruthy();

      const noteField = document.querySelector('#property-editorial-note');
      expect(noteField?.value).toBe('Edited Title');

      expect(document.querySelector('#unrelated-collection')?.textContent).toContain('Stable Unrelated Collection');

      const conflictFeedback = document.querySelector('#conflict-feedback');
      expect(conflictFeedback).toBeTruthy();
      expect(conflictFeedback?.getAttribute('role')).toBe('alert');
      expect(document.activeElement?.id).toBe('conflict-feedback');

      expect(submitButton.disabled).toBe(false);
      expect(submitButton.hasAttribute('aria-busy')).toBe(false);
    } finally {
      binding.detach(document.body);
      document.removeEventListener('sten:conflict', conflictSpy);
      globalThis.fetch = previousFetch;
      window.bootstrap = previousBootstrap;
    }
  });
});
