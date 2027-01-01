import { beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../helpers/loadBrowserScript.js';

describe('DependentFieldBinding', () => {
  let DependentFieldBinding;

  beforeEach(async () => {
    await loadBrowserScript('webroot/js/bindings/DependentFieldBinding.js');
    DependentFieldBinding = window.DependentFieldBinding;

    document.body.innerHTML = '';
    document.head.querySelectorAll('meta[name="csrfToken"]').forEach((node) => node.remove());
    const meta = document.createElement('meta');
    meta.setAttribute('name', 'csrfToken');
    meta.setAttribute('content', 'dependent-token-1');
    document.head.appendChild(meta);
  });

  function jsonResponse(payload) {
    return {
      ok: true,
      status: 200,
      headers: {
        get: () => 'application/json; charset=utf-8',
      },
      json: async () => payload,
    };
  }

  test('cancels obsolete request and applies latest option payload', async () => {
    document.body.innerHTML = `
      <form id="dependent-form">
        <select
          id="language-id"
          name="language_id"
          data-sten-component="dependent-field"
          data-sten-endpoint="/language-dictionary/options/language-varieties"
          data-sten-source-field="language_id"
          data-sten-target-field="language_variety_id"
        >
          <option value="">-- none --</option>
          <option value="1">Language 1</option>
          <option value="2">Language 2</option>
        </select>

        <select id="language-variety-id" name="language_variety_id">
          <option value="">-- none --</option>
        </select>
      </form>
    `;

    const fetchSpy = vi.fn();
    fetchSpy
      .mockImplementationOnce((url, init = {}) => new Promise((resolve, reject) => {
        const signal = init.signal;
        if (signal && typeof signal.addEventListener === 'function') {
          signal.addEventListener('abort', () => {
            const aborted = new Error('aborted');
            aborted.name = 'AbortError';
            reject(aborted);
          }, { once: true });
        }
      }))
      .mockResolvedValueOnce(jsonResponse({
        type: 'select',
        options: [
          { value: '20', label: 'Variety 20' },
          { value: '21', label: 'Variety 21' },
        ],
      }));

    const binding = new DependentFieldBinding({
      fetchImpl: fetchSpy,
      logger: console,
    });
    binding.attach(document);

    try {
      const language = document.querySelector('#language-id');
      const afterLoad = new Promise((resolve) => {
        language.addEventListener('sten:dependent:afterLoad', resolve, { once: true });
      });

      language.value = '1';
      language.dispatchEvent(new Event('change', { bubbles: true }));

      language.value = '2';
      language.dispatchEvent(new Event('change', { bubbles: true }));

      await afterLoad;

      const variety = document.querySelector('#language-variety-id');
      const values = Array.from(variety.options).map((option) => option.value);

      expect(fetchSpy).toHaveBeenCalledTimes(2);
      expect(values).toContain('20');
      expect(values).toContain('21');
      expect(variety.dataset.stenDependentState).toBe('ready');
    } finally {
      binding.detach(document);
    }
  });

  test('preserves valid option and clears invalid option on reload', async () => {
    document.body.innerHTML = `
      <form id="dependent-form">
        <select
          id="language-id"
          name="language_id"
          data-sten-component="dependent-field"
          data-sten-endpoint="/language-dictionary/options/language-varieties"
          data-sten-source-field="language_id"
          data-sten-target-field="language_variety_id"
        >
          <option value="">-- none --</option>
          <option value="1" selected>Language 1</option>
        </select>

        <select id="language-variety-id" name="language_variety_id">
          <option value="">-- none --</option>
          <option value="2" selected>Variety 2</option>
        </select>
      </form>
    `;

    const fetchSpy = vi.fn();
    fetchSpy
      .mockResolvedValueOnce(jsonResponse({
        type: 'select',
        options: [
          { value: '2', label: 'Variety 2' },
          { value: '3', label: 'Variety 3' },
        ],
      }))
      .mockResolvedValueOnce(jsonResponse({
        type: 'select',
        options: [
          { value: '9', label: 'Variety 9' },
        ],
      }));

    const outcomes = [];
    const binding = new DependentFieldBinding({
      fetchImpl: fetchSpy,
      logger: console,
    });
    binding.attach(document);

    try {
      const source = document.querySelector('#language-id');
      source.addEventListener('sten:dependent:afterLoad', (event) => {
        outcomes.push({
          preserved: Boolean(event.detail?.preserved),
          cleared: Boolean(event.detail?.cleared),
        });
      });

      const firstLoad = new Promise((resolve) => {
        source.addEventListener('sten:dependent:afterLoad', resolve, { once: true });
      });
      source.dispatchEvent(new Event('change', { bubbles: true }));
      await firstLoad;

      const target = document.querySelector('#language-variety-id');
      expect(target.value).toBe('2');

      const secondLoad = new Promise((resolve) => {
        source.addEventListener('sten:dependent:afterLoad', resolve, { once: true });
      });
      source.dispatchEvent(new Event('change', { bubbles: true }));
      await secondLoad;

      expect(target.value).toBe('');
      expect(outcomes[0]).toEqual({ preserved: true, cleared: false });
      expect(outcomes[1]).toEqual({ preserved: false, cleared: true });
    } finally {
      binding.detach(document);
    }
  });
});
