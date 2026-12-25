(function () {
  'use strict';

  const SECURITY_FIELD = /^(_|lock_version$)/;

  /**
   * Deliberate recovery from a legitimate save conflict (design §4.2). Every continuation uses a
   * freshly issued server form; nothing here ever writes.
   */
  class ConflictRecoveryBinding {
    constructor(options = {}) {
      this.modalBinding = options.modalBinding || null;
      this.fetchImpl = typeof options.fetchImpl === 'function'
        ? options.fetchImpl
        : (...args) => fetch(...args);
      this.logger = options.logger || console;
      this.attachedRoots = new WeakSet();
      this.boundOnClick = this.onClick.bind(this);
      this.busy = false;
    }

    attach(root = document) {
      if (!root || this.attachedRoots.has(root)) {
        return;
      }

      root.addEventListener('click', this.boundOnClick);
      this.attachedRoots.add(root);
    }

    detach(root = document) {
      if (!root || !this.attachedRoots.has(root)) {
        return;
      }

      root.removeEventListener('click', this.boundOnClick);
      this.attachedRoots.delete(root);
    }

    onClick(event) {
      const button = event.target && event.target.closest
        ? event.target.closest('[data-sten-conflict-action], [data-sten-comparison-action]')
        : null;
      if (!button) {
        return;
      }

      const owner = this.ownerOf(button);
      const form = owner ? owner.querySelector('form[data-sten-conflict="true"]') : null;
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
    async readCurrent(owner, form) {
      if (this.busy) {
        return null;
      }

      const url = new URL(form.dataset.stenCurrentUrl || '', window.location.origin);
      if (url.origin !== window.location.origin || !form.dataset.stenCurrentUrl) {
        return null;
      }

      const generation = this.modalBinding ? this.modalBinding.readGeneration : 0;
      const isObsolete = () => !form.isConnected
        || (this.modalBinding && this.modalBinding.readGeneration !== generation);

      this.busy = true;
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
        if (!response.ok || response.redirected) {
          throw new Error(`HTTP ${response.status}`);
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
          this.setStatus(owner, 'The current version could not be loaded. Your draft is unchanged.');
        }

        return null;
      } finally {
        this.busy = false;
      }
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

    setStatus(owner, message) {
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
