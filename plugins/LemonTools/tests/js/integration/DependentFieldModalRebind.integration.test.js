import { beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../unit/helpers/loadBrowserScript.js';

describe('Integration: dependent fields modal rebind', () => {
  beforeEach(async () => {
    await loadBrowserScript('webroot/js/core/FragmentUpdater.js');
    await loadBrowserScript('webroot/js/bindings/DependentFieldBinding.js');

    document.body.innerHTML = '';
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

  function modalFormMarkup(suffix) {
    return `
      <form id="representation-form-${suffix}">
        <select
          id="representation-language-id-${suffix}"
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
          id="representation-language-variety-id-${suffix}"
          name="language_variety_id"
          data-sten-component="dependent-field"
          data-sten-endpoint="/language-dictionary/options/orthographies"
          data-sten-source-field="language_variety_id"
          data-sten-target-field="orthography_id"
          data-sten-pass-fields="language_id"
        >
          <option value="">-- none --</option>
        </select>

        <select id="representation-orthography-id-${suffix}" name="orthography_id">
          <option value="">-- none --</option>
        </select>
      </form>
    `;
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

  test('dependent controls continue working after modal fragment replacement', async () => {
    document.body.innerHTML = `
      <div id="representation-modal-body">
        ${modalFormMarkup('a')}
      </div>
    `;

    const fetchSpy = vi.fn(async (url) => {
      const parsed = new URL(String(url), 'http://localhost');

      if (parsed.pathname === '/language-dictionary/options/language-varieties') {
        return jsonResponse({
          type: 'select',
          target: 'language_variety_id',
          options: [
            { value: '1', label: 'Eastern / General' },
            { value: '2', label: 'Northern' },
          ],
        });
      }

      if (parsed.pathname === '/language-dictionary/options/orthographies') {
        const variety = parsed.searchParams.get('language_variety_id');
        if (variety === '2') {
          return jsonResponse({
            type: 'select',
            target: 'orthography_id',
            options: [{ value: '22', label: 'Northern Practical' }],
          });
        }

        return jsonResponse({
          type: 'select',
          target: 'orthography_id',
          options: [{ value: '11', label: 'Practical Orthography' }],
        });
      }

      throw new Error(`Unexpected dependent request: ${parsed.pathname}`);
    });

    const binding = new window.DependentFieldBinding({
      fetchImpl: fetchSpy,
      logger: console,
    });
    binding.attach(document);

    const fragmentUpdater = new window.FragmentUpdater({
      onAfterApply: (root) => binding.scan(root),
    });

    const languageA = document.querySelector('#representation-language-id-a');
    const varietyA = document.querySelector('#representation-language-variety-id-a');

    const firstVarietyLoad = new Promise((resolve) => {
      languageA.addEventListener('sten:dependent:afterLoad', resolve, { once: true });
    });
    const firstOrthographyLoad = new Promise((resolve) => {
      varietyA.addEventListener('sten:dependent:afterLoad', resolve, { once: true });
    });

    languageA.value = '1';
    languageA.dispatchEvent(new Event('change', { bubbles: true }));

    await firstVarietyLoad;
    await firstOrthographyLoad;

    const orthographyA = document.querySelector('#representation-orthography-id-a');
    expect(Array.from(orthographyA.options).map((option) => option.value)).toContain('11');

    fragmentUpdater.applyAll([
      {
        key: 'representation-form',
        target: '#representation-modal-body',
        mode: 'replace-inner',
        html: modalFormMarkup('b'),
      },
    ], {
      allowedTargets: ['#representation-modal-body'],
    });

    expect(document.querySelectorAll('#representation-modal-body form').length).toBe(1);
    expect(duplicateIds(document.querySelector('#representation-modal-body'))).toEqual([]);

    const languageB = document.querySelector('#representation-language-id-b');
    const varietyB = document.querySelector('#representation-language-variety-id-b');

    const secondVarietyLoad = new Promise((resolve) => {
      languageB.addEventListener('sten:dependent:afterLoad', resolve, { once: true });
    });
    const secondOrthographyLoad = new Promise((resolve) => {
      varietyB.addEventListener('sten:dependent:afterLoad', resolve, { once: true });
    });

    languageB.value = '1';
    languageB.dispatchEvent(new Event('change', { bubbles: true }));

    await secondVarietyLoad;

    varietyB.value = '2';
    varietyB.dispatchEvent(new Event('change', { bubbles: true }));

    await secondOrthographyLoad;

    const orthographyB = document.querySelector('#representation-orthography-id-b');
    expect(Array.from(orthographyB.options).map((option) => option.value)).toContain('22');
    expect(fetchSpy.mock.calls.length).toBeGreaterThanOrEqual(4);
  });
});
