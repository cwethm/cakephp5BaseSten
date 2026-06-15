import { beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../helpers/loadBrowserScript.js';

describe('ValidationFocusBinding', () => {
  let ValidationFocusBinding;

  beforeEach(async () => {
    await loadBrowserScript('webroot/js/bindings/ValidationFocusBinding.js');
    ValidationFocusBinding = window.ValidationFocusBinding;

    document.body.innerHTML = '';
    document.head.querySelectorAll('meta[name="csrfToken"]').forEach((node) => node.remove());
  });

  test('focuses first invalid visible control from payload errors', () => {
    document.body.innerHTML = `
      <form id="f1">
        <input id="hidden-field" name="hidden_field" style="display:none" />
        <input id="visible-field" name="visible_field" />
      </form>
    `;

    const binding = new ValidationFocusBinding();
    binding.attach(document);

    document.dispatchEvent(new CustomEvent('sten:validation:failed', {
      bubbles: true,
      detail: {
        form: document.querySelector('#f1'),
        payload: {
          errors: {
            hidden_field: ['bad'],
            visible_field: ['bad'],
          },
        },
      },
    }));

    expect(document.activeElement?.id).toBe('visible-field');
    binding.detach(document);
  });

  test('skips disabled controls and falls back to next focusable error field', () => {
    document.body.innerHTML = `
      <form id="f2">
        <input id="disabled-field" name="disabled_field" disabled />
        <textarea id="fallback-field" name="fallback_field"></textarea>
      </form>
    `;

    const binding = new ValidationFocusBinding();
    binding.attach(document);

    document.dispatchEvent(new CustomEvent('sten:validation:failed', {
      bubbles: true,
      detail: {
        form: document.querySelector('#f2'),
        payload: {
          errors: {
            disabled_field: ['bad'],
            fallback_field: ['bad'],
          },
        },
      },
    }));

    expect(document.activeElement?.id).toBe('fallback-field');
    binding.detach(document);
  });

  test('uses payload state focusTarget when available', () => {
    document.body.innerHTML = `
      <form id="f3">
        <input id="explicit-focus" name="x" />
      </form>
    `;

    const binding = new ValidationFocusBinding();
    binding.attach(document);

    document.dispatchEvent(new CustomEvent('sten:validation:failed', {
      bubbles: true,
      detail: {
        form: document.querySelector('#f3'),
        payload: {
          state: {
            focusTarget: '#explicit-focus',
          },
          errors: {
            x: ['bad'],
          },
        },
      },
    }));

    expect(document.activeElement?.id).toBe('explicit-focus');
    binding.detach(document);
  });

  test('falls back to validation summary and dispatches validation focused event', () => {
    document.body.innerHTML = `
      <form id="f4">
        <div id="summary" data-sten-validation-summary tabindex="-1">Summary</div>
      </form>
    `;

    const focusedSpy = vi.fn();
    document.addEventListener('sten:validation:focused', focusedSpy);

    const binding = new ValidationFocusBinding();
    binding.attach(document);

    document.dispatchEvent(new CustomEvent('sten:validation:failed', {
      bubbles: true,
      detail: {
        form: document.querySelector('#f4'),
        payload: {
          errors: {
            missing_field: ['bad'],
          },
        },
      },
    }));

    expect(document.activeElement?.id).toBe('summary');
    expect(focusedSpy).toHaveBeenCalledTimes(1);

    binding.detach(document);
    document.removeEventListener('sten:validation:focused', focusedSpy);
  });
});
