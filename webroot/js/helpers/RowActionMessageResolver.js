(function () {
  'use strict';

  class RowActionMessageResolver {
    static resolveDeleteConfirmationMessage(context = {}) {
      const rowId = context.rowId ?? '';

      return `Are you sure you want to delete lexical entry id#: ${rowId}?`;
    }
  }

  window.RowActionMessageResolver = RowActionMessageResolver;
})();
