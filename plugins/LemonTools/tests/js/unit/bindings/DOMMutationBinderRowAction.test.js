import { afterEach, beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../helpers/loadBrowserScript.js';

describe('DOMMutationBinder compatibility aliases', () => {
  let previousFetch;
  let previousConfirm;
  let previousWarn;
  let previousModalBinding;
  let modalLoadSpy;

  beforeEach(async () => {
    previousFetch = globalThis.fetch;
    previousConfirm = globalThis.confirm;
    previousWarn = console.warn;
    previousModalBinding = window.ModalBinding;

    globalThis.fetch = vi.fn(async () => ({
      ok: true,
      status: 200,
      json: async () => ({ success: true }),
      text: async () => '',
      headers: { get: () => 'application/json; charset=utf-8' },
    }));

    globalThis.confirm = vi.fn(() => false);
    console.warn = vi.fn();
    modalLoadSpy = vi.fn((_url, _mode, callback) => {
      callback({ modal: [] });
    });

    window.ModalBinding = class {
      constructor() {}
      loadModalContent(url, mode, callback) {
        modalLoadSpy(url, mode, callback);
      }
      handleModalTrigger(e) {
        if (e && typeof e.preventDefault === 'function') {
          e.preventDefault();
        }
      }
      bindModalFormSubmit() {}
    };

    document.body.innerHTML = '';
    await loadBrowserScript('webroot/js/DOMMutationBinder.js');
  });

  afterEach(() => {
    globalThis.fetch = previousFetch;
    globalThis.confirm = previousConfirm;
    console.warn = previousWarn;
    window.ModalBinding = previousModalBinding;
    delete window.RowActionMessageResolver;
    document.body.innerHTML = '';
  });

  test('keeps default delete confirmation message when no resolver is present', async () => {
    document.body.innerHTML = '<table><tbody><tr id="row-42" data-row-id="42"></tr></tbody></table>';

    document.dispatchEvent(new Event('DOMContentLoaded'));

    const row = document.querySelector('#row-42');
    document.dispatchEvent(new CustomEvent('lemon:rowAction', {
      bubbles: true,
      detail: {
        action: 'delete',
        rowId: '42',
        url: '/language-dictionary/lexical-entries/42',
        row,
      },
    }));

    expect(globalThis.confirm).toHaveBeenCalledWith('Are you sure you want to delete lexical entry id#: 42?');
  });

  test('uses RowActionMessageResolver when available', async () => {
    const resolverSpy = vi.fn(() => 'Custom delete confirmation');
    window.RowActionMessageResolver = {
      resolveDeleteConfirmationMessage: resolverSpy,
    };

    document.body.innerHTML = '<table><tbody><tr id="row-42" data-row-id="42"></tr></tbody></table>';

    document.dispatchEvent(new Event('DOMContentLoaded'));

    const row = document.querySelector('#row-42');
    document.dispatchEvent(new CustomEvent('lemon:rowAction', {
      bubbles: true,
      detail: {
        action: 'delete',
        rowId: '42',
        url: '/language-dictionary/lexical-entries/42',
        row,
      },
    }));

    expect(resolverSpy).toHaveBeenCalledWith(expect.objectContaining({ rowId: '42' }));
    expect(globalThis.confirm).toHaveBeenCalledWith('Custom delete confirmation');
  });

  test('legacy .data-table-row-actions selector still dispatches canonical lemon:rowAction event', async () => {
    document.body.innerHTML = `
      <table>
        <tbody>
          <tr id="row-42" data-row-id="42">
            <td class="data-table-row-actions">
              <button
                id="legacy-action"
                data-action="delete"
                data-url="/language-dictionary/lexical-entries/:id"
              >Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
    `;

    const eventSpy = vi.fn();
    document.addEventListener('lemon:rowAction', eventSpy, { once: true });

    document.dispatchEvent(new Event('DOMContentLoaded'));

    document.querySelector('#legacy-action').dispatchEvent(
      new MouseEvent('click', { bubbles: true, cancelable: true }),
    );

    expect(eventSpy).toHaveBeenCalledTimes(1);
    expect(eventSpy.mock.calls[0][0].detail).toEqual(expect.objectContaining({
      action: 'delete',
      rowId: '42',
      url: '/language-dictionary/lexical-entries/42',
    }));
    expect(console.warn).toHaveBeenCalledWith(
      '[LemonTools compatibility] Legacy selector .data-table-row-actions [data-action] is in use; prefer canonical binding paths where available.',
      expect.any(Object),
    );
  });

  test('emits compatibility warnings for legacy selector and legacy attributes', async () => {
    document.body.innerHTML = `
      <div id="dynamicModal"><div id="dynamicModalBody"></div></div>
      <table>
        <tbody>
          <tr id="row-42" data-row-id="42">
            <td class="data-table-row-actions">
              <button
                id="legacy-action"
                data-action="edit"
                data-url="/language-dictionary/forms/:id/edit"
              >Edit</button>
            </td>
          </tr>
        </tbody>
      </table>
      <button
        id="legacy-add-row"
        data-datatable-add-row="true"
        data-modal-url="/language-dictionary/forms/:id/edit"
        data-context-domain="forms"
      >Add</button>
    `;

    document.dispatchEvent(new Event('DOMContentLoaded'));

    document.querySelector('#legacy-add-row').dispatchEvent(
      new MouseEvent('click', { bubbles: true, cancelable: true }),
    );

    const warningMessages = console.warn.mock.calls.map((call) => call[0]);

    expect(warningMessages).toContain(
      '[LemonTools compatibility] Legacy data-modal-url alias is in use; prefer data-url.',
    );
    expect(warningMessages).toContain(
      '[LemonTools compatibility] Legacy data-context-domain alias is in use; prefer data-context.',
    );
  });

  test('legacy data-context_domain alias maps to canonical context for add-row modal URL resolution', async () => {
    document.body.innerHTML = `
      <div id="dynamicModal"><div id="dynamicModalBody"></div></div>
      <table>
        <tbody>
          <tr id="row-42" data-row-id="42">
            <td>
              <button
                id="legacy-add-row-underscore"
                data-datatable-add-row="true"
                data-modal-url="/language-dictionary/forms/:id/edit"
                data-context_domain="lemon:LexicalEntry"
              >Add</button>
            </td>
          </tr>
        </tbody>
      </table>
    `;

    document.dispatchEvent(new Event('DOMContentLoaded'));

    document.querySelector('#legacy-add-row-underscore').dispatchEvent(
      new MouseEvent('click', { bubbles: true, cancelable: true }),
    );

    expect(modalLoadSpy).toHaveBeenCalledTimes(1);
    expect(modalLoadSpy.mock.calls[0][0]).toBe('/language-dictionary/forms/42/edit/lemon%3ALexicalEntry');
  });
});
