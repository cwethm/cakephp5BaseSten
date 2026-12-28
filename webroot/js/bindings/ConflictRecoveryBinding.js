(function () {
  'use strict';

  const SECURITY_FIELD = /^(_|lock_version$)/;
  const INCONCLUSIVE = 'This check cannot tell whether your save was applied: the same value or a newer version '
    + 'may come from another editor. Your draft is kept, and Save stays disabled until the server answers '
    + 'or you discard the draft.';

  /**
   * Deliberate recovery from a legitimate save conflict (design §4.2), and the read-only check offered
   * while a save's outcome is unknown (T10). Every continuation uses a freshly issued server form;
   * nothing here ever writes.
   */
  class ConflictRecoveryBinding {
    constructor(options = {}) {
      this.modalBinding = options.modalBinding || null;
      this.fetchImpl = typeof options.fetchImpl === 'function'
        ? options.fetchImpl
        : (...args) => fetch(...args);
      this.logger = options.logger || console;
      this.attachedRoots = new WeakSet();
      this.roots = new Set();
      this.boundOnClick = this.onClick.bind(this);
      this.boundOnUnknown = this.onUnknown.bind(this);
      this.pendingReads = new WeakSet();
    }

    attach(root = document) {
      if (!root || this.attachedRoots.has(root)) {
        return;
      }

      root.addEventListener('click', this.boundOnClick);
      this.attachedRoots.add(root);
      this.roots.add(root);
      if (this.roots.size === 1) {
        document.addEventListener('sten:request:unknown', this.boundOnUnknown);
      }
    }

    detach(root = document) {
      if (!root || !this.attachedRoots.has(root)) {
        return;
      }

      root.removeEventListener('click', this.boundOnClick);
      this.attachedRoots.delete(root);
      this.roots.delete(root);
      if (this.roots.size === 0) {
        document.removeEventListener('sten:request:unknown', this.boundOnUnknown);
      }
    }

    /**
     * Offers the read-only check on an outcome-unknown form. AjaxFormBinding removes it when the
     * save's own response arrives.
     */
    onUnknown(event) {
      const form = event && event.detail ? event.detail.form : null;
      if (!form || !form.isConnected || !form.dataset.stenCurrentUrl
        || form.querySelector('[data-sten-unknown-recovery]')
        || !Array.from(this.roots).some((root) => root.contains(form))) {
        return;
      }

      const container = document.createElement('div');
      container.setAttribute('data-sten-unknown-recovery', '');
      container.className = 'mt-2';
      const check = this.button('Check current record', 'btn btn-sm btn-outline-secondary');
      check.setAttribute('data-sten-unknown-action', 'check');
      container.appendChild(check);
      if (event.detail.session) {
        const signIn = document.createElement('a');
        signIn.href = '/login';
        signIn.target = '_blank';
        signIn.rel = 'noopener';
        signIn.setAttribute('data-sten-sign-in', '');
        signIn.className = 'ms-2';
        signIn.textContent = 'Sign in in a new tab';
        container.appendChild(signIn);
      }
      form.appendChild(container);

      // Save is disabled while unsettled, so a keyboard user's focus has fallen to <body>; offer the safe action.
      const active = document.activeElement;
      if (!active || active === document.body || active.disabled || !active.isConnected) {
        check.focus();
      }
    }

    onClick(event) {
      const button = event.target && event.target.closest
        ? event.target.closest('[data-sten-conflict-action], [data-sten-comparison-action], [data-sten-unknown-action], [data-sten-request-action]')
        : null;
      if (!button) {
        return;
      }

      if (button.dataset.stenRequestAction === 'reload') {
        const form = button.closest('form[data-sten-request-state="rejected"]');
        const owner = form ? (this.ownerOf(form) || form.parentElement) : null;
        if (form && owner) {
          event.preventDefault();
          this.reloadRejected(owner, form);
        }

        return;
      }

      if (button.dataset.stenUnknownAction === 'check') {
        const pending = button.closest('form');
        const container = button.closest('[data-sten-unknown-recovery]');
        if (pending && container) {
          event.preventDefault();
          this.checkCurrent(container, pending);
        }

        return;
      }

      const owner = this.ownerOf(button);
      const form = owner
        ? owner.querySelector('form[data-sten-conflict="true"], form[data-sten-write-outcome-state="not_committed"]')
        : null;
      if (!form) {
        return;
      }

      event.preventDefault();
      if (button.dataset.stenComparisonAction === 'back') {
        this.backToDraft(owner, form);

        return;
      }

      const action = button.dataset.stenConflictAction;
      if (action === 'compare') {
        this.compare(owner, form);
      } else if (action === 'reapply') {
        this.reapply(owner, form);
      } else if (action === 'discard') {
        this.confirmDiscard(owner, form);
      }
    }

    ownerOf(element) {
      const target = this.modalBinding && this.modalBinding.modalBodyTarget;
      return (target && element.closest(target)) || element.closest('.modal-body');
    }

    /**
     * Authorized read of the current editor. Resolves to null when it failed or became obsolete.
     */
    async readCurrent(owner, form, options = {}) {
      if (this.pendingReads.has(form)) {
        return null;
      }

      const url = new URL(form.dataset.stenCurrentUrl || '', window.location.origin);
      if (url.origin !== window.location.origin || !form.dataset.stenCurrentUrl) {
        return null;
      }
      Object.entries(options.query || {}).forEach(([name, value]) => url.searchParams.set(name, value));

      const generation = this.modalBinding ? this.modalBinding.readGeneration : 0;
      const stillWanted = typeof options.stillWanted === 'function' ? options.stillWanted : () => true;
      const isObsolete = () => !form.isConnected
        || (this.modalBinding && this.modalBinding.readGeneration !== generation)
        || !stillWanted();

      this.pendingReads.add(form);
      this.setStatus(owner, 'Loading the current version…');
      try {
        const response = await this.fetchImpl(url.toString(), {
          method: 'GET',
          headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-Sten-Response-Mode': 'fragment' },
          credentials: 'same-origin',
        });
        if (isObsolete()) {
          return null;
        }
        // A redirected read is the sign-in page, not the current record.
        if (response.redirected) {
          const error = new Error('The editor request was redirected.');
          error.status = response.status;
          error.redirected = true;
          throw error;
        }
        if (!response.ok) {
          const error = new Error(`HTTP ${response.status}`);
          error.status = response.status;
          const contentType = response.headers && response.headers.get('content-type');
          if (contentType && contentType.toLowerCase().includes('application/json')) {
            try {
              error.payload = JSON.parse(await response.text());
            } catch (parseError) {
              this.logger.warn('Could not read the current-version error envelope:', parseError);
            }
          }
          throw error;
        }

        const html = await response.text();
        if (isObsolete()) {
          return null;
        }
        const fresh = new DOMParser().parseFromString(html, 'text/html').querySelector('form');
        if (!fresh) {
          throw new Error('The current version did not contain an editor.');
        }
        this.setStatus(owner, '');

        return { html, fresh };
      } catch (error) {
        if (!isObsolete()) {
          this.logger.error('Failed to load the current version:', error);
          const status = Number(error && error.status);
          const redirected = Boolean(error && error.redirected);
          let message = typeof options.failed === 'string'
            ? options.failed
            : 'The current version could not be loaded. Your draft is unchanged.';
          let retry = status >= 500 || status === 0 || !Number.isFinite(status);
          let signIn = false;
          const envelopeMessage = error && error.payload && typeof error.payload.message === 'string'
            ? error.payload.message
            : '';

          if (status === 400) {
            message = envelopeMessage || 'The editor request was rejected. Your draft is unchanged. Return to the record or ask for help.';
          } else if (status === 403) {
            message = envelopeMessage || 'You are not permitted to load the current record. Your draft is unchanged.';
          } else if (status === 404) {
            message = envelopeMessage || 'This item is unavailable. Your draft is unchanged.';
          } else if (status === 401 || redirected) {
            message = envelopeMessage || 'Your session may have ended. Sign in, then check the current record again.';
            signIn = true;
          }

          this.setStatus(owner, message, { error: true, signIn });
          if (!retry) {
            const container = owner && (owner.matches('[data-sten-unknown-recovery]')
              ? owner
              : owner.querySelector('[data-sten-unknown-recovery]'));
            if (container) {
              container.querySelectorAll('[data-sten-unknown-action="check"]').forEach((control) => control.remove());
            }
          }
        }

        return null;
      } finally {
        this.pendingReads.delete(form);
      }
    }

    /**
     * A pre-write rejection never reuses its stale protection fields. Fetch a fresh authorized form,
     * then copy only the user's editable values for a separate, deliberate save.
     */
    async reloadRejected(owner, form) {
      const draft = this.collectDraft(form);
      const current = await this.readCurrent(owner, form, {
        failed: 'The fresh form could not be loaded. Your draft is unchanged; you can try again later.',
      });
      if (!current) {
        return;
      }

      const { body } = this.modalBinding ? this.modalBinding.getModalElements() : { body: null };
      const inModal = Boolean(body && body.contains(form));
      const fresh = inModal
        ? this.modalBinding.replaceEditorContent(current.html)
        : document.importNode(current.fresh, true);
      if (!fresh) {
        return;
      }
      if (!inModal) {
        form.replaceWith(fresh);
      }
      this.applyDraft(fresh, draft);
      this.setStatus(this.ownerOf(fresh) || fresh.parentNode, 'Your draft is still unsaved. Review it, then choose Save.');
      const value = fresh.querySelector('[name="value"]') || this.editableControls(fresh)[0];
      if (value) {
        value.focus();
      }
    }

    /**
     * T10: shows the current record next to the draft. Only the server's correlation of this save's write
     * identifier (M6) proves an outcome; any other read is inconclusive and never resends, reapplies or
     * clears the unknown state.
     */
    async checkCurrent(container, form) {
      const stillWanted = () => form.dataset.stenRequestState === 'unknown' && container.isConnected;
      const writeId = form.dataset.stenWriteId || '';
      const query = writeId !== '' ? { write_id: writeId, version: form.dataset.stenWriteVersion || '' } : {};
      const current = await this.readCurrent(container, form, {
        stillWanted,
        query,
        failed: 'The current record could not be loaded. Your draft is unchanged. You can check again.',
      });
      if (!current || !stillWanted()) {
        return;
      }

      const outcome = writeId !== '' ? current.fresh.dataset.stenWriteOutcome : '';
      const currentVersion = Number(this.versionOf(current.fresh));
      const resultingVersion = Number(current.fresh.dataset.stenWriteResultingVersion);
      if (outcome === 'committed' && this.modalBinding
        && Number.isInteger(resultingVersion) && resultingVersion > 0 && currentVersion >= resultingVersion) {
        this.reconcileCommitted(form, current, resultingVersion, currentVersion);

        return;
      }
      const notCommitted = outcome === 'not_committed' && this.modalBinding !== null;
      if (notCommitted) {
        form.dataset.stenWriteOutcomeState = 'not_committed';
        this.resolved(form, outcome);
      }

      const panel = document.createElement('section');
      panel.setAttribute('data-sten-current-check', '');
      panel.setAttribute('aria-labelledby', 'sten-current-check-heading');
      panel.className = 'mt-2';

      const heading = document.createElement('h3');
      heading.id = 'sten-current-check-heading';
      heading.className = 'h5';
      heading.tabIndex = -1;
      heading.textContent = notCommitted ? 'Your save was not applied' : 'Current saved record';

      const context = document.createElement('p');
      context.textContent = `Your draft was based on version ${this.versionOf(form)}. `
        + `The current saved version is ${this.versionOf(current.fresh)}. `
        + (notCommitted
          ? 'The record changed before your save could be applied, so it can no longer be applied. '
            + 'Your draft is kept: reapply it to the current version, or discard it.'
          : INCONCLUSIVE);

      const table = document.createElement('table');
      table.className = 'table table-sm';
      const head = table.createTHead().insertRow();
      ['Field', 'Your draft', 'Current saved record'].forEach((label) => {
        const cell = document.createElement('th');
        cell.scope = 'col';
        cell.textContent = label;
        head.appendChild(cell);
      });
      const body = table.createTBody();
      const freshValues = this.displayValues(current.fresh);
      this.displayValues(form).forEach((draft, name) => {
        const row = body.insertRow();
        const label = document.createElement('th');
        label.scope = 'row';
        label.textContent = draft.label;
        row.appendChild(label);
        row.insertCell().textContent = draft.text;
        row.insertCell().textContent = freshValues.has(name) ? freshValues.get(name).text : '';
      });

      panel.append(heading, context, table);
      if (notCommitted) {
        const reapply = this.button('Reapply draft to fresh form', 'btn btn-primary me-2');
        reapply.setAttribute('data-sten-conflict-action', 'reapply');
        const discard = this.button('Discard my draft and use current', 'btn btn-outline-danger');
        discard.setAttribute('data-sten-conflict-action', 'discard');
        panel.append(reapply, discard);
      }
      container.querySelectorAll('[data-sten-current-check]').forEach((previous) => previous.remove());
      container.appendChild(panel);
      heading.focus();
    }

    /**
     * The server proved this save committed: the editor becomes the current record, and the save's late
     * response is ignored because its editor is gone.
     */
    reconcileCommitted(form, current, resultingVersion, currentVersion) {
      this.resolved(form, 'committed');
      const fresh = this.modalBinding.replaceEditorContent(current.html);
      if (!fresh) {
        return;
      }
      const superseded = currentVersion > resultingVersion
        ? ` The record has since changed; this editor shows the current version ${currentVersion}.`
        : '';
      this.setStatus(this.ownerOf(fresh) || fresh.parentNode, `Your save was applied as version ${resultingVersion}.${superseded}`);
      const value = fresh.querySelector('[name="value"]') || this.editableControls(fresh)[0];
      if (value) {
        value.focus();
      }
    }

    resolved(form, outcome) {
      document.dispatchEvent(new CustomEvent('sten:request:resolved', {
        bubbles: true,
        detail: { form, outcome },
      }));
    }

    async compare(owner, form) {
      const current = await this.readCurrent(owner, form);
      if (!current) {
        return;
      }

      const panel = document.createElement('section');
      panel.setAttribute('data-sten-conflict-comparison', '');
      panel.setAttribute('aria-labelledby', 'sten-conflict-comparison-heading');

      const heading = document.createElement('h3');
      heading.id = 'sten-conflict-comparison-heading';
      heading.className = 'h5';
      heading.tabIndex = -1;
      heading.textContent = 'Compare your draft with the current version';

      const context = document.createElement('p');
      context.textContent = `Your draft was based on version ${form.dataset.stenDraftVersion}. `
        + `The current server version is ${this.versionOf(current.fresh)}. Nothing has been merged or saved.`;

      const table = document.createElement('table');
      table.className = 'table table-sm';
      const head = table.createTHead().insertRow();
      ['Field', 'Your submitted draft', 'Current server version'].forEach((label) => {
        const cell = document.createElement('th');
        cell.scope = 'col';
        cell.textContent = label;
        head.appendChild(cell);
      });
      const body = table.createTBody();
      const freshValues = this.displayValues(current.fresh);
      this.displayValues(form).forEach((draft, name) => {
        const row = body.insertRow();
        const label = document.createElement('th');
        label.scope = 'row';
        label.textContent = draft.label;
        row.appendChild(label);
        row.insertCell().textContent = draft.text;
        row.insertCell().textContent = freshValues.has(name) ? freshValues.get(name).text : '';
      });

      const back = this.button('Back to draft', 'btn btn-secondary me-2');
      back.setAttribute('data-sten-comparison-action', 'back');
      const reapply = this.button('Reapply draft to fresh form', 'btn btn-primary me-2');
      reapply.setAttribute('data-sten-conflict-action', 'reapply');
      const discard = this.button('Discard my draft and use current', 'btn btn-outline-danger');
      discard.setAttribute('data-sten-conflict-action', 'discard');

      panel.append(heading, context, table, back, reapply, discard);
      this.removeComparison(owner);
      this.setDraftHidden(owner, form, true);
      owner.insertBefore(panel, owner.firstChild);
      heading.focus();
    }

    backToDraft(owner, form) {
      this.removeComparison(owner);
      this.setDraftHidden(owner, form, false);
      const summary = owner.querySelector('#representation-conflict-summary, [role="alert"]');
      if (summary) {
        summary.focus();
      }
    }

    async reapply(owner, form) {
      const draft = this.collectDraft(form);
      const kept = this.displayValues(form);
      const current = await this.readCurrent(owner, form);
      if (!current || !this.modalBinding) {
        return;
      }

      const fresh = this.modalBinding.replaceEditorContent(current.html);
      if (!fresh) {
        return;
      }
      this.applyDraft(fresh, draft);

      const panel = document.createElement('section');
      panel.setAttribute('data-sten-reapplied-draft', '');
      panel.className = 'alert alert-secondary';
      const heading = document.createElement('p');
      heading.className = 'fw-bold mb-1';
      heading.textContent = 'Your submitted draft (not saved)';
      const list = document.createElement('dl');
      list.className = 'mb-0';
      kept.forEach((entry) => {
        const term = document.createElement('dt');
        term.textContent = entry.label;
        const value = document.createElement('dd');
        value.textContent = entry.text;
        list.append(term, value);
      });
      panel.append(heading, list);
      fresh.parentNode.insertBefore(panel, fresh);

      const owningRegion = this.ownerOf(fresh) || fresh.parentNode;
      this.setStatus(owningRegion, 'Nothing has been saved yet. Review the reapplied draft, then choose Save.');
      const value = fresh.querySelector('[name="value"]') || this.editableControls(fresh)[0];
      if (value) {
        value.focus();
      }
    }

    confirmDiscard(owner, form) {
      if (!this.modalBinding) {
        return;
      }

      this.modalBinding.openConfirmation({
        type: 'custom',
        text: {
          title: 'Discard your draft and use the current version?',
          message: 'Your draft is removed from this editor only after the current version has loaded. '
            + 'Nothing is saved or undone on the server.',
          keep: 'Keep my draft',
          discard: 'Discard my draft',
        },
        onConfirm: () => this.useCurrent(owner, form),
      });
    }

    async useCurrent(owner, form) {
      const current = await this.readCurrent(owner, form);
      if (!current) {
        if (form.isConnected) {
          const summary = owner.querySelector('#representation-conflict-summary, [role="alert"]');
          if (summary) {
            summary.focus();
          }
        }

        return;
      }

      const fresh = this.modalBinding.replaceEditorContent(current.html);
      if (!fresh) {
        return;
      }
      this.setStatus(this.ownerOf(fresh) || fresh.parentNode, 'Showing the current version. Your draft was discarded; nothing was saved.');
      const value = fresh.querySelector('[name="value"]') || this.editableControls(fresh)[0];
      if (value) {
        value.focus();
      }
    }

    editableControls(form) {
      return Array.from(form.elements).filter((control) => control.name
        && !SECURITY_FIELD.test(control.name)
        && !['hidden', 'submit', 'button', 'reset', 'image'].includes(control.type)
        && control.tagName !== 'BUTTON'
        && control.tagName !== 'FIELDSET');
    }

    versionOf(form) {
      const field = form.querySelector('[name="lock_version"]');
      return field ? field.value : '';
    }

    labelFor(control) {
      const label = control.labels && control.labels.length > 0 ? control.labels[0] : null;
      return label ? label.textContent.trim() : control.name;
    }

    /**
     * Human-readable values of the editable fields, keyed by field name, in form order.
     */
    displayValues(form) {
      const values = new Map();
      this.editableControls(form).forEach((control) => {
        let text;
        if (control.type === 'checkbox' || control.type === 'radio') {
          if (control.type === 'radio' && !control.checked && values.has(control.name)) {
            return;
          }
          text = control.checked ? 'Yes' : 'No';
        } else if (control.tagName === 'SELECT') {
          text = Array.from(control.selectedOptions).map((option) => option.textContent.trim()).join(', ');
        } else {
          text = control.value;
        }
        values.set(control.name, { label: this.labelFor(control), text });
      });

      return values;
    }

    collectDraft(form) {
      return this.editableControls(form).map((control) => ({
        name: control.name,
        type: control.type,
        value: control.value,
        checked: control.checked,
        selected: control.tagName === 'SELECT'
          ? Array.from(control.selectedOptions).map((option) => ({ value: option.value, text: option.textContent }))
          : null,
      }));
    }

    /**
     * Copies the draft's editable values into the fresh form; its security and version fields stay untouched.
     */
    applyDraft(fresh, draft) {
      const controls = this.editableControls(fresh);
      draft.forEach((entry) => {
        controls.filter((control) => control.name === entry.name).forEach((control) => {
          if (control.type === 'checkbox' || control.type === 'radio') {
            if (control.value === entry.value) {
              control.checked = entry.checked;
            }
          } else if (control.tagName === 'SELECT') {
            Array.from(control.options).forEach((option) => {
              option.selected = false;
            });
            entry.selected.forEach((choice) => {
              let option = Array.from(control.options).find((candidate) => candidate.value === choice.value);
              if (!option) {
                option = new Option(choice.text, choice.value);
                control.add(option);
              }
              option.selected = true;
            });
          } else {
            control.value = entry.value;
          }
        });
      });
    }

    setDraftHidden(owner, form, hidden) {
      form.hidden = hidden;
      const summary = owner.querySelector('#representation-conflict-summary');
      if (summary) {
        summary.hidden = hidden;
      }
    }

    removeComparison(owner) {
      owner.querySelectorAll('[data-sten-conflict-comparison]').forEach((panel) => panel.remove());
    }

    setStatus(owner, message, options = {}) {
      if (!owner) {
        return;
      }

      let status = owner.querySelector('[data-sten-recovery-status]');
      if (!status) {
        if (message === '') {
          return;
        }
        status = document.createElement('p');
        status.setAttribute('data-sten-recovery-status', '');
        status.setAttribute('role', 'status');
        status.setAttribute('aria-live', 'polite');
        status.className = 'small mb-2';
        owner.insertBefore(status, owner.firstChild);
      }
      status.textContent = message;
      status.setAttribute('role', options.error ? 'alert' : 'status');
      status.setAttribute('aria-live', options.error ? 'assertive' : 'polite');
      if (options.signIn) {
        const signIn = document.createElement('a');
        signIn.href = '/login';
        signIn.target = '_blank';
        signIn.rel = 'noopener';
        signIn.setAttribute('data-sten-sign-in', '');
        signIn.className = 'ms-2';
        signIn.textContent = 'Sign in in a new tab';
        status.append(document.createTextNode(' '), signIn);
      }
    }

    button(label, className) {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = className;
      button.textContent = label;

      return button;
    }
  }

  window.ConflictRecoveryBinding = ConflictRecoveryBinding;
})();
