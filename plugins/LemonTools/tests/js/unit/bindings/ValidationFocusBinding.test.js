import { afterEach, beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../helpers/loadBrowserScript.js';

// UX-S01 T03: focus after a 422 goes to the owner's first usable invalid control, otherwise its summary.
describe('ValidationFocusBinding', () => {
  let binding;

  beforeEach(async () => {
    await loadBrowserScript('webroot/js/bindings/ValidationFocusBinding.js');
    document.body.innerHTML = '';
    binding = new window.ValidationFocusBinding({ logger: console });
    binding.attach(document);
  });

  afterEach(() => binding.detach(document));

  function fail(form, payload) {
    document.dispatchEvent(new CustomEvent('sten:validation:failed', { bubbles: true, detail: { form, payload } }));
  }

  function replacedOwner(innerHtml) {
    document.body.innerHTML = `
      <form id="other-component"><input id="other-invalid" aria-invalid="true"></form>
      <div id="representation-modal-body">${innerHtml}</div>
    `;
    // The submitting form was replaced by the fragment, so the event carries a detached node.
    const detached = document.createElement('form');
    detached.innerHTML = '<input id="representation-value">';

    return detached;
  }

  const payloadFor = (focusTarget, errors) => ({
    kind: 'validation',
    fragments: [{ key: 'representation-form', target: '#representation-modal-body', mode: 'replace-inner', html: '' }],
    state: { closeModal: false, focusTarget },
    errors,
  });

  test('focuses the first invalid control in document order, not the server hint or error-key order', () => {
    const form = replacedOwner(`
      <form>
        <select id="representation-language-id" name="language_id" aria-invalid="true"></select>
        <input id="representation-value" name="value" aria-invalid="true">
      </form>`);

    fail(form, payloadFor('#representation-value', { value: ['x'], language_id: ['y'] }));

    expect(document.activeElement?.id).toBe('representation-language-id');
  });

  test('skips hidden and disabled invalid controls', () => {
    const form = replacedOwner(`
      <form>
        <input id="hidden-invalid" aria-invalid="true" style="display:none">
        <input id="disabled-invalid" aria-invalid="true" disabled>
        <input id="representation-value" name="value" aria-invalid="true">
      </form>`);

    fail(form, payloadFor('#hidden-invalid', { value: ['x'] }));

    expect(document.activeElement?.id).toBe('representation-value');
  });

  test('falls back to the owner summary when no invalid control can take focus', () => {
    const form = replacedOwner(`
      <div id="representation-validation-summary" data-sten-validation-summary>Please correct the form.</div>
      <form><input type="hidden" name="lock_version" aria-invalid="true"></form>`);

    fail(form, payloadFor('#representation-modal-body', { lock_version: ['x'] }));

    expect(document.activeElement?.id).toBe('representation-validation-summary');
    expect(document.activeElement?.getAttribute('tabindex')).toBe('-1');
  });

  test('never focuses an invalid control owned by another component', () => {
    const form = replacedOwner('<form><input type="hidden" name="value"></form>');
    const before = document.activeElement;

    fail(form, payloadFor('#representation-value', { value: ['x'] }));

    expect(document.activeElement).toBe(before);
    expect(document.activeElement?.id).not.toBe('other-invalid');
  });

  test('announces focus once per failure even when attached twice', () => {
    const form = replacedOwner('<form><input id="representation-value" aria-invalid="true"></form>');
    binding.attach(document);
    const focused = vi.fn();
    document.addEventListener('sten:validation:focused', focused);

    fail(form, payloadFor('#representation-value', { value: ['x'] }));

    document.removeEventListener('sten:validation:focused', focused);
    expect(focused).toHaveBeenCalledTimes(1);
  });
});
