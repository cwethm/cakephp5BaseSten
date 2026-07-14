import { beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../helpers/loadBrowserScript.js';

describe('ModalBinding', () => {
  let ModalBinding;

  beforeEach(async () => {
    await loadBrowserScript('webroot/js/bindings/ModalBinding.js');
    ModalBinding = window.ModalBinding;

    document.body.innerHTML = '';
    document.head.querySelectorAll('meta[name="csrfToken"]').forEach((node) => node.remove());
  });

  test('does not intercept trigger click when modal shell is absent', async () => {
    document.body.innerHTML = `
      <a
        id="trigger"
        href="/language-dictionary/forms/1/representations/1/edit"
        data-sten-component="modal-trigger"
        data-sten-endpoint="/language-dictionary/forms/1/representations/1/edit"
      >Edit</a>
    `;

    const fetchSpy = vi.fn();
    const binding = new ModalBinding({ fetchImpl: fetchSpy, logger: console });
    const preventDefaultSpy = vi.fn();

    const result = await binding.handleModalTrigger(
      { preventDefault: preventDefaultSpy },
      document.querySelector('#trigger'),
    );

    expect(result).toBeNull();
    expect(preventDefaultSpy).not.toHaveBeenCalled();
    expect(fetchSpy).not.toHaveBeenCalled();
  });

  test('restores focus to payload target when modal closes after successful save', async () => {
    document.body.innerHTML = `
      <button
        id="trigger"
        data-sten-component="modal-trigger"
        data-sten-endpoint="/language-dictionary/forms/1/representations/1/edit"
        data-sten-allowed-targets="#dynamicModalBody,#summary"
        data-sten-modal-body-target="#dynamicModalBody"
      >Open</button>
      <div id="summary" tabindex="-1">Summary</div>

      <div class="modal" id="dynamicModal" aria-hidden="true">
        <h5 id="dynamicModalLabel"></h5>
        <div id="dynamicModalBody"></div>
      </div>
    `;

    const modalOpenedSpy = vi.fn();
    const modalSavedSpy = vi.fn();
    const modalClosedSpy = vi.fn();
    document.addEventListener('sten:modal:opened', modalOpenedSpy);
    document.addEventListener('sten:modal:saved', modalSavedSpy);
    document.addEventListener('sten:modal:closed', modalClosedSpy);

    const binding = new ModalBinding({
      fetchImpl: vi.fn(async () => ({
        status: 200,
        ok: true,
        headers: {
          get: () => 'text/html; charset=utf-8',
        },
        text: async () => '<form id="modal-form" data-sten-component="ajax-form"></form>',
      })),
      logger: console,
    });

    const trigger = document.querySelector('#trigger');
    await binding.handleModalTrigger(
      { preventDefault: () => {} },
      trigger,
    );

    const modalForm = document.querySelector('#modal-form');
    document.dispatchEvent(new CustomEvent('sten:request:success', {
      bubbles: true,
      detail: {
        form: modalForm,
        payload: {
          state: {
            closeModal: true,
            focusTarget: '#summary',
          },
        },
        status: 200,
      },
    }));

    document.querySelector('#dynamicModal').dispatchEvent(new Event('hidden.bs.modal'));

    expect(modalOpenedSpy).toHaveBeenCalledTimes(1);
    expect(modalSavedSpy).toHaveBeenCalledTimes(1);
    expect(modalClosedSpy).toHaveBeenCalledTimes(1);
    expect(document.activeElement?.id).toBe('summary');

    document.removeEventListener('sten:modal:opened', modalOpenedSpy);
    document.removeEventListener('sten:modal:saved', modalSavedSpy);
    document.removeEventListener('sten:modal:closed', modalClosedSpy);
  });

  test('normalizes canonical and legacy context aliases through static resolver', async () => {
    const canonicalOnly = document.createElement('button');
    canonicalOnly.dataset.context = 'canonical-context';
    canonicalOnly.dataset.contextDomain = 'legacy-context';

    expect(ModalBinding.resolveCompatibilityContextValue(canonicalOnly)).toEqual({
      context: 'canonical-context',
      usedLegacyAlias: false,
    });

    const legacyOnly = document.createElement('button');
    legacyOnly.dataset.context_domain = 'legacy-underscore-context';

    expect(ModalBinding.resolveCompatibilityContextValue(legacyOnly)).toEqual({
      context: 'legacy-underscore-context',
      usedLegacyAlias: true,
    });
  });
});
