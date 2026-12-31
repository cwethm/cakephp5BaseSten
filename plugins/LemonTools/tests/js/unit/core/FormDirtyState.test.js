import { beforeEach, describe, expect, test } from 'vitest';
import { loadBrowserScript } from '../helpers/loadBrowserScript.js';

// UX-S01 T07: the dirty baseline is the exact editable values first issued for the edit session.
describe('FormDirtyState', () => {
  let FormDirtyState;

  beforeEach(async () => {
    await loadBrowserScript('webroot/js/core/FormDirtyState.js');
    FormDirtyState = window.FormDirtyState;

    document.body.innerHTML = `
      <form id="editor">
        <input type="hidden" name="_method" value="PATCH">
        <input type="hidden" name="_csrfToken" value="token-a">
        <input type="hidden" name="_Token[fields]" value="fields-a">
        <input type="hidden" name="_Token[unlocked]" value="">
        <input type="hidden" name="lock_version" value="3">
        <input type="text" id="value" name="value" value="  k\u0313w\u00e9 ">
        <input type="text" id="empty" name="note" value="">
        <textarea id="comment" name="comment">line one
line two</textarea>
        <input type="hidden" name="is_preferred" value="0">
        <input type="checkbox" id="preferred" name="is_preferred" value="1" checked>
        <select id="type" name="representation_type">
          <option value="orthographic" selected>Orthographic</option>
          <option value="phonemic">Phonemic</option>
        </select>
        <select id="tags" name="tags[]" multiple>
          <option value="a" selected>A</option>
          <option value="b">B</option>
        </select>
        <input type="radio" id="script-latn" name="script" value="Latn" checked>
        <input type="radio" id="script-cyrl" name="script" value="Cyrl">
        <button type="submit" name="save" value="1">Save</button>
      </form>
    `;
  });

  function form() {
    return document.querySelector('#editor');
  }

  test('a form is clean against its own baseline', () => {
    const baseline = FormDirtyState.capture(form());

    expect(FormDirtyState.isDirty(form(), baseline)).toBe(false);
  });

  test.each([
    ['adding trailing whitespace', '#value', '  k\u0313w\u00e9  '],
    ['removing leading whitespace', '#value', 'k\u0313w\u00e9 '],
    ['changing to a canonically equivalent but differently composed string', '#value', '  k\u0313we\u0301 '],
    ['clearing a filled value', '#value', ''],
    ['filling an empty value', '#empty', ' '],
    ['changing a line break inside a textarea', '#comment', 'line one\r\nline two '],
  ])('%s is dirty, and restoring the exact value is clean again', (_label, selector, changed) => {
    const baseline = FormDirtyState.capture(form());
    const control = document.querySelector(selector);
    const original = control.value;

    control.value = changed;
    expect(FormDirtyState.isDirty(form(), baseline)).toBe(true);

    control.value = original;
    expect(FormDirtyState.isDirty(form(), baseline)).toBe(false);
  });

  test.each([
    ['unchecking a checkbox', (f) => { f.querySelector('#preferred').checked = false; }],
    ['choosing another single-select option', (f) => { f.querySelector('#type').value = 'phonemic'; }],
    ['adding a multi-select option', (f) => { f.querySelector('#tags option[value="b"]').selected = true; }],
    ['choosing another radio', (f) => { f.querySelector('#script-cyrl').checked = true; }],
  ])('%s is dirty', (_label, change) => {
    const baseline = FormDirtyState.capture(form());

    change(form());

    expect(FormDirtyState.isDirty(form(), baseline)).toBe(true);
  });

  test('security, version and other hidden fields and presentation-only changes are not edits', () => {
    const baseline = FormDirtyState.capture(form());

    form().querySelector('[name="_csrfToken"]').value = 'token-b';
    form().querySelector('[name="_Token[fields]"]').value = 'fields-b';
    form().querySelector('[name="_method"]').value = 'PUT';
    form().querySelector('[name="lock_version"]').value = '4';
    form().querySelector('input[type="hidden"][name="is_preferred"]').value = '1';
    form().querySelector('#value').classList.add('is-invalid');
    form().querySelector('#value').setAttribute('aria-invalid', 'true');
    form().querySelector('button[name="save"]').value = '2';

    expect(FormDirtyState.isDirty(form(), baseline)).toBe(false);
  });

  test('a missing baseline or form is never reported clean by accident', () => {
    expect(FormDirtyState.isDirty(form(), null)).toBe(true);
    expect(FormDirtyState.isDirty(null, FormDirtyState.capture(form()))).toBe(true);
  });
});
