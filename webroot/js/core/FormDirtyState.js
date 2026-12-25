(function () {
  'use strict';

  /**
   * Exact dirty comparison for an edit session.
   *
   * The baseline is the editable values as issued: no trimming or Unicode normalization.
   * Hidden inputs (security tokens, `_method`, `lock_version`, checkbox companions), buttons
   * and presentation-only changes are not edits.
   */
  class FormDirtyState {
    static capture(form) {
      if (!form || !form.elements) {
        return null;
      }

      return Array.from(form.elements)
        .filter((control) => FormDirtyState.isEditable(control))
        .map((control) => [control.name, FormDirtyState.controlState(control)]);
    }

    static isDirty(form, baseline) {
      const current = FormDirtyState.capture(form);
      if (!Array.isArray(baseline) || current === null) {
        // Without a known baseline the safe answer is "may have unsaved changes".
        return true;
      }
      if (current.length !== baseline.length) {
        return true;
      }

      return current.some(([name, state], index) => {
        const [baseName, baseState] = baseline[index];

        return name !== baseName
          || state.length !== baseState.length
          || state.some((value, position) => value !== baseState[position]);
      });
    }

    static isEditable(control) {
      if (!control || typeof control.name !== 'string' || control.name === '') {
        return false;
      }

      const tag = control.tagName.toLowerCase();
      if (tag === 'select' || tag === 'textarea') {
        return true;
      }
      if (tag !== 'input') {
        return false;
      }

      return !FormDirtyState.NON_EDITABLE_TYPES.includes(String(control.type).toLowerCase());
    }

    static controlState(control) {
      const tag = control.tagName.toLowerCase();
      if (tag === 'select') {
        return Array.from(control.options).map((option) => (option.selected ? '1' : '0'));
      }

      const type = String(control.type).toLowerCase();
      if (type === 'checkbox' || type === 'radio') {
        return [control.checked ? '1' : '0'];
      }

      return [String(control.value)];
    }
  }

  FormDirtyState.NON_EDITABLE_TYPES = ['hidden', 'submit', 'button', 'reset', 'image'];

  window.FormDirtyState = FormDirtyState;
})();
