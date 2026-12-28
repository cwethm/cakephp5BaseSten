(function () {
  'use strict';

  class ModalBinding {
    static resolveCompatibilityContextValue(trigger) {
      const canonical = String(trigger?.dataset?.context || '').trim();
      if (canonical !== '') {
        return {
          context: canonical,
          usedLegacyAlias: false,
        };
      }

      const legacy = String(trigger?.dataset?.contextDomain || trigger?.dataset?.context_domain || '').trim();
      return {
        context: legacy,
        usedLegacyAlias: legacy !== '',
      };
    }

    constructor(options = {}) {
      this.resolveUrlTemplate = typeof options.resolveUrlTemplate === 'function'
        ? options.resolveUrlTemplate
        : (url) => url;
      this.hydrateSelectedValues = typeof options.hydrateSelectedValues === 'function'
        ? options.hydrateSelectedValues
        : () => {};
      this.processElement = typeof options.processElement === 'function'
        ? options.processElement
        : () => {};
      this.fetchImpl = typeof options.fetchImpl === 'function'
        ? options.fetchImpl
        : (...args) => fetch(...args);
      this.modalSelector = options.modalSelector || '#dynamicModal';
      this.modalBodySelector = options.modalBodySelector || '#dynamicModalBody';
      this.modalTitleSelector = options.modalTitleSelector || '#dynamicModalLabel';
      this.onCompatibilityWarning = typeof options.onCompatibilityWarning === 'function'
        ? options.onCompatibilityWarning
        : null;
      this.logger = options.logger || console;

      this.activeTrigger = null;
      this.pendingFocusTarget = null;
      this.modalLifecycleBound = false;
      this.readGeneration = 0;
      this.readController = null;
      this.dirtyBaseline = null;
      this.allowHide = false;
      this.confirmation = null;
      this.activeWrite = null;
      this.writeState = null;
      this.lastFocused = null;
      this.modalBodyTarget = null;
      this.inertElements = [];
      this.ownerKey = '';
      this.ownerComponentId = '';
      this.pendingAnnouncement = '';
      this.boundOnRequestSuccess = this.onRequestSuccess.bind(this);
      this.boundOnRequestStart = this.onRequestStart.bind(this);
      this.boundOnRequestUnknown = this.onRequestUnknown.bind(this);
      this.boundOnRequestEnded = this.onRequestEnded.bind(this);
      this.boundOnRequestRejected = this.onRequestRejected.bind(this);
    }

    emitCompatibilityWarning(key, message, metadata = {}) {
      if (this.onCompatibilityWarning) {
        this.onCompatibilityWarning(key, message, metadata);
      }
    }

    resolveCompatibilityContext(trigger) {
      const resolved = ModalBinding.resolveCompatibilityContextValue(trigger);
      if (resolved.usedLegacyAlias) {
        this.emitCompatibilityWarning(
          'legacy-attr:data-context-domain',
          'Legacy data-context-domain alias is in use; prefer data-context.',
          { element: trigger },
        );
      }

      return resolved.context;
    }

    resolveTriggerRequest(trigger, options = {}) {
      const allowLegacyModalUrl = options.allowLegacyModalUrl === true;

      let raw = String(trigger?.dataset?.stenEndpoint || '').trim();
      if (raw === '') {
        raw = String(trigger?.dataset?.url || '').trim();
      }
      if (raw === '') {
        raw = String(trigger?.dataset?.remoteUrl || '').trim();
      }
      if (raw === '') {
        raw = String(trigger?.getAttribute?.('href') || '').trim();
      }

      if (raw === '' && allowLegacyModalUrl) {
        const legacyModalUrl = String(trigger?.dataset?.modalUrl || '').trim();
        if (legacyModalUrl !== '') {
          this.emitCompatibilityWarning(
            'legacy-attr:data-modal-url',
            'Legacy data-modal-url alias is in use; prefer data-url.',
            { element: trigger },
          );
          raw = legacyModalUrl;
        }
      }

      const context = this.resolveCompatibilityContext(trigger);
      const ctx = {
        id: trigger?.closest?.('tr')?.dataset?.rowId || trigger?.dataset?.id || '',
        context,
        model: trigger?.dataset?.model || '',
      };

      let url = this.resolveUrlTemplate(raw, ctx);
      if (ctx.context && !/:context\b/.test(raw)) {
        url += '/' + encodeURIComponent(ctx.context);
      }

      return {
        raw,
        ctx,
        url,
      };
    }

    createDefaultOptions() {
      return {
        mode: 'form',
        responseMode: 'fragment',
        modalBodyTarget: '#dynamicModalBody',
        modalTitle: 'Edit',
        allowedTargets: ['#dynamicModalBody'],
        trigger: null,
      };
    }

    resolveModalOptions(triggerOrOptions) {
      const defaults = this.createDefaultOptions();

      if (triggerOrOptions && typeof triggerOrOptions === 'object' && triggerOrOptions.dataset) {
        const trigger = triggerOrOptions;
        const mode = trigger.dataset.stenModalMode || trigger.dataset.mode || defaults.mode;
        const responseMode = trigger.dataset.stenResponseMode || defaults.responseMode;
        const modalBodyTarget = trigger.dataset.stenModalBodyTarget || defaults.modalBodyTarget;
        const modalTitle = trigger.dataset.stenModalTitle
          || trigger.getAttribute('title')
          || trigger.textContent?.trim()
          || defaults.modalTitle;
        const allowedTargets = this.parseAllowedTargets(trigger.dataset.stenAllowedTargets, modalBodyTarget);

        return {
          mode,
          responseMode,
          modalBodyTarget,
          modalTitle,
          modalContext: String(trigger.dataset.stenModalContext || '').trim(),
          allowedTargets,
          trigger,
        };
      }

      const provided = (triggerOrOptions && typeof triggerOrOptions === 'object')
        ? triggerOrOptions
        : {};
      const modalBodyTarget = typeof provided.modalBodyTarget === 'string' && provided.modalBodyTarget.trim() !== ''
        ? provided.modalBodyTarget.trim()
        : defaults.modalBodyTarget;

      return {
        mode: typeof provided.mode === 'string' && provided.mode.trim() !== ''
          ? provided.mode.trim()
          : defaults.mode,
        responseMode: typeof provided.responseMode === 'string' && provided.responseMode.trim() !== ''
          ? provided.responseMode.trim()
          : defaults.responseMode,
        modalBodyTarget,
        modalTitle: typeof provided.modalTitle === 'string' && provided.modalTitle.trim() !== ''
          ? provided.modalTitle.trim()
          : defaults.modalTitle,
        modalContext: typeof provided.modalContext === 'string' ? provided.modalContext.trim() : '',
        allowedTargets: this.parseAllowedTargets(provided.allowedTargets || '', modalBodyTarget),
        trigger: provided.trigger || null,
      };
    }

    parseAllowedTargets(raw, modalBodyTarget) {
      const targets = [];

      if (Array.isArray(raw)) {
        raw.forEach((entry) => {
          const value = String(entry || '').trim();
          if (value !== '') {
            targets.push(value);
          }
        });
      } else if (typeof raw === 'string' && raw.trim() !== '') {
        raw.split(',').forEach((entry) => {
          const value = entry.trim();
          if (value !== '') {
            targets.push(value);
          }
        });
      }

      if (typeof modalBodyTarget === 'string' && modalBodyTarget.trim() !== '') {
        targets.push(modalBodyTarget.trim());
      }

      return Array.from(new Set(targets));
    }

    getModalElements() {
      const modal = document.querySelector(this.modalSelector);

      return {
        modal,
        body: document.querySelector(this.modalBodySelector),
        title: document.querySelector(this.modalTitleSelector),
        status: modal ? modal.querySelector('#dynamicModalStatus') : null,
      };
    }

    setLoadingState(loading) {
      const { body, status } = this.getModalElements();
      if (body) {
        if (loading) {
          body.setAttribute('aria-busy', 'true');
        } else {
          body.removeAttribute('aria-busy');
        }
      }
      if (status) {
        status.textContent = loading ? 'Loading editor' : '';
      }
    }

    /**
     * Tabbable, enabled and rendered controls inside the container, in DOM order.
     */
    focusableWithin(container) {
      const selector = 'a[href], button, input:not([type="hidden"]), select, textarea, '
        + '[tabindex]:not([tabindex="-1"]), [contenteditable="true"]';

      return Array.from(container.querySelectorAll(selector)).filter((el) => {
        if (el.disabled || el.getAttribute('tabindex') === '-1' || el.closest('[inert], [hidden]')) {
          return false;
        }
        for (let node = el; node && node !== container.parentElement; node = node.parentElement) {
          const style = window.getComputedStyle(node);
          if (style.display === 'none' || style.visibility === 'hidden') {
            return false;
          }
        }

        return true;
      });
    }

    focusTitle() {
      const { title } = this.getModalElements();
      if (!title) {
        return;
      }
      if (!title.hasAttribute('tabindex')) {
        title.setAttribute('tabindex', '-1');
      }
      title.focus();
    }

    /**
     * A recovery or error summary delivered with the content wins; otherwise the first editable control.
     */
    applyInitialFocus() {
      const { body } = this.getModalElements();
      if (!body) {
        return;
      }

      const summary = body.querySelector('[role="alert"][tabindex="-1"]');
      if (summary) {
        summary.focus();

        return;
      }

      const control = body.querySelector(
        'input:not([type="hidden"]):not([disabled]):not([readonly]), '
          + 'select:not([disabled]), textarea:not([disabled]):not([readonly])',
      );
      if (control) {
        control.focus();

        return;
      }

      this.focusTitle();
    }

    /**
     * Makes everything outside the dialog inert, walking from the dialog up to <body>.
     */
    excludeBackground(modal) {
      this.restoreBackground();
      const announcer = document.querySelector('#dynamicModalAnnouncer');
      let node = modal;
      while (node && node.parentElement && node !== document.body) {
        Array.from(node.parentElement.children).forEach((sibling) => {
          if (sibling === node || sibling === announcer || sibling.hasAttribute('inert')
            || sibling.classList.contains('modal-backdrop') || ['SCRIPT', 'STYLE', 'LINK'].includes(sibling.tagName)) {
            return;
          }
          sibling.setAttribute('inert', '');
          this.inertElements.push(sibling);
        });
        node = node.parentElement;
      }
    }

    restoreBackground() {
      this.inertElements.forEach((element) => element.removeAttribute('inert'));
      this.inertElements = [];
    }

    /**
     * Closing focus: prescribed focusable target, surviving trigger, the owner's record action or record
     * heading, then the owning component's heading. Never leaves focus on <body> when any of those exist.
     */
    restoreOwnerFocus(trigger) {
      const target = typeof this.pendingFocusTarget === 'string' && this.pendingFocusTarget.trim() !== ''
        ? document.querySelector(this.pendingFocusTarget.trim())
        : null;
      const tryFocus = (element) => {
        if (!element || !element.isConnected || typeof element.focus !== 'function' || element.closest('[hidden], [inert]')) {
          return false;
        }
        element.focus();

        return document.activeElement === element;
      };
      const focusHeading = (scope) => {
        const heading = scope ? scope.querySelector('h1, h2, h3, h4, h5, h6') : null;
        if (heading && !heading.hasAttribute('tabindex')) {
          heading.setAttribute('tabindex', '-1');
        }

        return tryFocus(heading);
      };
      const ownerAction = this.ownerKey
        ? Array.from(document.querySelectorAll('[data-sten-key]')).find((el) => el.dataset.stenKey === this.ownerKey)
        : null;

      if (target && (target.matches('a[href], button, input, select, textarea') || target.hasAttribute('tabindex'))
        && tryFocus(target)) {
        return;
      }
      if (tryFocus(trigger) || tryFocus(ownerAction) || focusHeading(target)) {
        return;
      }
      focusHeading(this.ownerComponentId ? document.getElementById(this.ownerComponentId) : null);
    }

    announceOutside(message) {
      let announcer = document.querySelector('#dynamicModalAnnouncer');
      if (!announcer) {
        announcer = document.createElement('div');
        announcer.id = 'dynamicModalAnnouncer';
        announcer.className = 'visually-hidden';
        announcer.setAttribute('role', 'status');
        announcer.setAttribute('aria-live', 'polite');
        document.body.appendChild(announcer);
      }
      announcer.textContent = message;
    }

    ensureModalLifecycleBindings(modal) {
      if (!modal || this.modalLifecycleBound) {
        return;
      }

      // Bootstrap's jQuery hide handler blurs the focused control before native listeners run,
      // so the last focused editor control is tracked for restoring focus after a refused close.
      modal.addEventListener('focusin', (event) => {
        if (!this.confirmation || !this.confirmation.panel.contains(event.target)) {
          this.lastFocused = event.target;
        }
      });

      modal.addEventListener('click', (event) => {
        const cancel = event.target.closest ? event.target.closest('[data-sten-modal-cancel]') : null;
        if (cancel && modal.contains(cancel)) {
          event.preventDefault();
          this.requestHide();
        }
      });

      // Cancel, X, Escape and backdrop all start with the cancelable hide.bs.modal.
      modal.addEventListener('hide.bs.modal', (event) => this.onModalHide(event, modal));

      // With the background inert, Tab past either end would leave the document; wrap inside the dialog.
      modal.addEventListener('keydown', (event) => {
        if (event.key !== 'Tab' || event.defaultPrevented || this.confirmation) {
          return;
        }
        const focusable = this.focusableWithin(modal);
        if (focusable.length === 0) {
          event.preventDefault();
          this.focusTitle();

          return;
        }
        const first = focusable[0];
        const last = focusable[focusable.length - 1];
        const active = document.activeElement;
        const outside = !focusable.includes(active);
        if (event.shiftKey && (active === first || outside)) {
          event.preventDefault();
          last.focus();
        } else if (!event.shiftKey && (active === last || outside)) {
          event.preventDefault();
          first.focus();
        }
      });

      // Bootstrap's focus trap focuses the dialog element on shown; move focus to the state's target.
      modal.addEventListener('shown.bs.modal', (event) => {
        if (event.target !== modal) {
          return;
        }
        const { body } = this.getModalElements();
        if (body && body.getAttribute('aria-busy') === 'true') {
          this.focusTitle();
        } else if (document.activeElement === modal || !modal.contains(document.activeElement)) {
          this.applyInitialFocus();
        }
      });

      modal.addEventListener('hidden.bs.modal', () => {
        this.invalidateRead();
        this.setLoadingState(false);
        this.restoreBackground();
        this.dirtyBaseline = null;
        this.allowHide = false;
        this.activeWrite = null;
        this.writeState = null;
        this.lastFocused = null;
        this.removeConfirmation();
        const trigger = this.activeTrigger;
        this.activeTrigger = null;

        this.restoreOwnerFocus(trigger);
        this.pendingFocusTarget = null;
        if (this.pendingAnnouncement) {
          this.announceOutside(this.pendingAnnouncement);
          this.pendingAnnouncement = '';
        }

        document.dispatchEvent(new CustomEvent('sten:modal:closed', {
          bubbles: true,
          detail: {
            trigger,
            modal,
          },
        }));
      });

      document.addEventListener('sten:request:success', this.boundOnRequestSuccess);
      document.addEventListener('sten:request:start', this.boundOnRequestStart);
      document.addEventListener('sten:request:unknown', this.boundOnRequestUnknown);
      document.addEventListener('sten:request:error', this.boundOnRequestEnded);
      document.addEventListener('sten:request:orphaned', this.boundOnRequestEnded);
      document.addEventListener('sten:request:rejected', this.boundOnRequestRejected);
      this.modalLifecycleBound = true;
    }

    onModalHide(event, modal) {
      if (event.target !== modal) {
        return;
      }

      if (this.allowHide) {
        this.allowHide = false;
        this.invalidateRead();

        return;
      }

      if (this.confirmation) {
        event.preventDefault();
        this.keepEditing();

        return;
      }

      if (this.writeState === 'submitting') {
        event.preventDefault();
        this.announceBusy();
        this.restoreFocus();

        return;
      }

      if (this.hasOutstandingState() || this.isDirty()) {
        event.preventDefault();
        this.openConfirmation({ type: 'close' });

        return;
      }

      this.invalidateRead();
    }

    /**
     * Outcome-unknown and conflict need an explicit disposition even when the values equal the baseline.
     */
    hasOutstandingState() {
      return this.writeState === 'unknown' || this.writeState === 'conflict' || this.writeState === 'rejected';
    }

    /**
     * Puts a freshly issued editor into the modal; its values become the new baseline.
     */
    replaceEditorContent(html) {
      const { body } = this.getModalElements();
      if (!body) {
        return null;
      }

      const target = (this.modalBodyTarget && body.querySelector(this.modalBodyTarget)) || body;
      target.innerHTML = html;
      this.hydrateSelectedValues(body);
      this.processElement(body);

      const form = target.querySelector('form');
      this.dirtyBaseline = form && window.FormDirtyState ? window.FormDirtyState.capture(form) : null;
      this.activeWrite = null;
      this.writeState = null;

      return form;
    }

    /**
     * Asks the modal to close; the request goes through the same guard as X, Escape and backdrop.
     */
    requestHide() {
      const { modal } = this.getModalElements();
      if (!modal) {
        return;
      }

      if (window.bootstrap && window.bootstrap.Modal) {
        window.bootstrap.Modal.getOrCreateInstance(modal).hide();

        return;
      }

      const hide = new Event('hide.bs.modal', { cancelable: true });
      modal.dispatchEvent(hide);
      if (!hide.defaultPrevented) {
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        modal.dispatchEvent(new Event('hidden.bs.modal'));
      }
    }

    announceBusy() {
      const form = this.activeWrite;
      if (!form) {
        return;
      }

      let status = form.querySelector('[data-sten-request-status]');
      if (!status) {
        status = document.createElement('div');
        status.setAttribute('data-sten-request-status', '');
        status.setAttribute('role', 'status');
        status.setAttribute('aria-live', 'polite');
        form.appendChild(status);
      }
      status.textContent = 'Saving is in progress. Wait for it to finish before closing this editor.';
    }

    restoreFocus() {
      const { body } = this.getModalElements();
      const previous = this.lastFocused;
      if (previous && previous.isConnected && body && body.contains(previous) && typeof previous.focus === 'function') {
        previous.focus();
        if (document.activeElement === previous) {
          return;
        }
      }

      const fallback = body ? body.querySelector('input:not([type="hidden"]), select, textarea, button, [href]') : null;
      if (fallback) {
        fallback.focus();
      }
    }

    /**
     * Shows the in-modal discard confirmation; Keep editing is the focused default.
     */
    openConfirmation(action) {
      const { body } = this.getModalElements();
      if (!body || !body.parentNode) {
        return;
      }

      this.removeConfirmation();
      const unknown = this.writeState === 'unknown';
      const conflict = this.writeState === 'conflict';
      const rejected = this.writeState === 'rejected';
      const text = action.text || {};

      const panel = document.createElement('div');
      panel.setAttribute('data-sten-confirmation', '');
      panel.setAttribute('role', 'alertdialog');
      panel.setAttribute('aria-modal', 'true');
      panel.setAttribute('aria-labelledby', 'sten-confirmation-title');
      panel.setAttribute('aria-describedby', 'sten-confirmation-message');
      panel.className = 'alert alert-warning m-3';

      const heading = document.createElement('p');
      heading.id = 'sten-confirmation-title';
      heading.className = 'fw-bold mb-1';
      heading.textContent = text.title || 'Discard unsaved changes?';

      const message = document.createElement('p');
      message.id = 'sten-confirmation-message';
      if (text.message) {
        message.textContent = text.message;
      } else if (unknown) {
        message.textContent = "We haven't heard back from the server about your last save. Your changes may or may not have been saved. "
          + 'Discarding closes this editor without sending anything; check the current record afterwards.';
      } else if (conflict) {
        message.textContent = 'Your draft was not saved because another editor changed this record. '
          + 'Discarding closes this editor and leaves the current server version as it is.';
      } else if (rejected) {
        message.textContent = 'The server rejected this save. Your draft remains in this editor. '
          + 'Discarding closes the editor without sending the save again.';
      } else {
        message.textContent = 'The changes in this editor have not been saved. Discarding them cannot be undone.';
      }

      const keep = document.createElement('button');
      keep.type = 'button';
      keep.className = 'btn btn-primary me-2';
      keep.setAttribute('data-sten-confirm', 'keep');
      keep.textContent = text.keep || 'Keep editing';
      keep.addEventListener('click', () => this.keepEditing());

      const discard = document.createElement('button');
      discard.type = 'button';
      discard.className = 'btn btn-outline-danger';
      discard.setAttribute('data-sten-confirm', 'discard');
      discard.textContent = text.discard || 'Discard local changes';
      discard.addEventListener('click', () => this.discardLocalChanges());

      panel.append(heading, message, keep, discard);
      panel.addEventListener('keydown', (event) => {
        if (event.key !== 'Tab') {
          return;
        }
        event.preventDefault();
        const next = event.shiftKey
          ? (document.activeElement === keep ? discard : keep)
          : (document.activeElement === discard ? keep : discard);
        next.focus();
      });
      body.parentNode.insertBefore(panel, body);
      body.setAttribute('inert', '');
      this.confirmation = { panel, action };
      keep.focus();
    }

    removeConfirmation() {
      const { body } = this.getModalElements();
      if (this.confirmation) {
        this.confirmation.panel.remove();
        this.confirmation = null;
      }
      if (body) {
        body.removeAttribute('inert');
      }
    }

    keepEditing() {
      this.removeConfirmation();
      this.restoreFocus();
    }

    /**
     * Drops the local draft only. Nothing is sent; an outcome-unknown request keeps running and its
     * late response is ignored because its form is no longer on the page.
     */
    discardLocalChanges() {
      const action = this.confirmation ? this.confirmation.action : { type: 'close' };
      const { body } = this.getModalElements();
      this.removeConfirmation();
      if (action.type === 'custom') {
        return typeof action.onConfirm === 'function' ? action.onConfirm() : null;
      }
      this.dirtyBaseline = null;
      this.activeWrite = null;
      this.writeState = null;
      this.lastFocused = null;
      if (body) {
        body.innerHTML = '';
      }

      if (action.type === 'open') {
        return this.handleModalTrigger(null, action.trigger, action.context || {});
      }

      this.allowHide = true;
      this.requestHide();

      return null;
    }

    onRequestStart(event) {
      const form = event && event.detail ? event.detail.form : null;
      const { body } = this.getModalElements();
      if (form && body && body.contains(form)) {
        this.activeWrite = form;
        this.writeState = 'submitting';
      }
    }

    onRequestUnknown(event) {
      const form = event && event.detail ? event.detail.form : null;
      if (form && form === this.activeWrite) {
        this.writeState = 'unknown';
      }
    }

    onRequestEnded(event) {
      const form = event && event.detail ? event.detail.form : null;
      if (form && form === this.activeWrite) {
        if (event.type === 'sten:request:error' && event.detail.terminal) {
          this.writeState = 'rejected';

          return;
        }
        if (event.type === 'sten:request:error' && event.detail.unknown) {
          this.writeState = 'unknown';

          return;
        }
        this.activeWrite = null;
        this.writeState = null;
      }
    }

    onRequestRejected(event) {
      const form = event && event.detail ? event.detail.form : null;
      if (form && form === this.activeWrite) {
        this.writeState = 'rejected';
      }
    }

    /**
     * Makes any in-flight modal read obsolete so its response can never reach the modal.
     */
    invalidateRead() {
      this.readGeneration += 1;
      if (this.readController) {
        this.readController.abort();
        this.readController = null;
      }
    }

    /**
     * True when the open editor's values differ from the values it was issued with.
     */
    isDirty() {
      const { body } = this.getModalElements();
      const form = body ? body.querySelector('form') : null;
      if (!form || this.dirtyBaseline === null || !window.FormDirtyState) {
        return false;
      }

      return window.FormDirtyState.isDirty(form, this.dirtyBaseline);
    }

    onRequestSuccess(event) {
      const detail = event && event.detail ? event.detail : null;
      const form = detail && detail.form ? detail.form : null;
      const payload = detail && detail.payload ? detail.payload : null;
      if (!form || !payload || typeof payload !== 'object') {
        return;
      }

      if (form === this.activeWrite) {
        this.activeWrite = null;
        const status = Number(detail.status);
        this.writeState = status === 409 || payload.kind === 'conflict' ? 'conflict' : null;
        const saved = status >= 200 && status < 300 && payload.success !== false
          && payload.kind !== 'validation' && payload.kind !== 'conflict';
        // Saved values are the new baseline, so closing after a save never asks.
        if (saved) {
          const { body } = this.getModalElements();
          const current = body ? body.querySelector('form') : null;
          this.dirtyBaseline = current && window.FormDirtyState ? window.FormDirtyState.capture(current) : null;
        }
      }

      const { modal } = this.getModalElements();
      if (!modal || !modal.contains(form)) {
        return;
      }

      const state = payload.state && typeof payload.state === 'object' ? payload.state : {};
      if (typeof state.focusTarget === 'string' && state.focusTarget.trim() !== '') {
        this.pendingFocusTarget = state.focusTarget.trim();
      }

      if (state.closeModal) {
        if (payload.success !== false) {
          this.pendingAnnouncement = typeof payload.message === 'string' && payload.message.trim() !== ''
            ? payload.message.trim()
            : 'Saved.';
        }
        document.dispatchEvent(new CustomEvent('sten:modal:saved', {
          bubbles: true,
          detail: {
            trigger: this.activeTrigger,
            form,
            payload,
          },
        }));
      }
    }

    showModal(modal) {
      if (!modal) {
        return;
      }

      modal.setAttribute('role', 'dialog');
      modal.setAttribute('aria-modal', 'true');
      const { title } = this.getModalElements();
      if (title && title.id) {
        modal.setAttribute('aria-labelledby', title.id);
      }
      this.excludeBackground(modal);

      if (window.bootstrap && window.bootstrap.Modal) {
        window.bootstrap.Modal.getOrCreateInstance(modal).show();

        return;
      }

      modal.classList.add('show');
      modal.setAttribute('aria-hidden', 'false');
    }

    handleModalTrigger(e, trigger, context = {}) {
      const { modal } = this.getModalElements();
      if (!modal) {
        // No modal shell available: keep full-page fallback behaviour.
        return null;
      }

      if (e && typeof e.preventDefault === 'function') {
        e.preventDefault();
      }

      if (this.writeState === 'submitting') {
        this.announceBusy();

        return null;
      }

      if (this.confirmation) {
        return null;
      }

      if (this.hasOutstandingState() || this.isDirty()) {
        this.openConfirmation({ type: 'open', trigger, context });

        return null;
      }

      this.activeTrigger = trigger;
      this.ownerKey = String(trigger?.dataset?.stenKey || '');
      const owner = trigger?.parentElement?.closest?.('[data-sten-component][id]');
      this.ownerComponentId = owner ? owner.id : '';
      this.pendingAnnouncement = '';

      const request = this.resolveTriggerRequest(trigger, { allowLegacyModalUrl: false });
      const url = request.url;

      const options = this.resolveModalOptions(trigger);

      return this.loadModalContent(url, options, (responseData) => {
        if (options.mode === 'form' && typeof context.onFormLoaded === 'function') {
          context.onFormLoaded(responseData);
        }
      });
    }

    async loadModalContent(url, modeOrOptions = {}, callback = () => {}) {
      const options = typeof modeOrOptions === 'string'
        ? this.resolveModalOptions({ mode: modeOrOptions })
        : this.resolveModalOptions(modeOrOptions);
      const { modal, body, title } = this.getModalElements();
      if (!modal || !body) {
        return null;
      }

      this.ensureModalLifecycleBindings(modal);

      this.invalidateRead();
      const previousDirtyBaseline = this.dirtyBaseline;
      this.dirtyBaseline = null;
      this.modalBodyTarget = options.modalBodyTarget || null;
      const generation = this.readGeneration;
      const controller = typeof AbortController === 'function' ? new AbortController() : null;
      this.readController = controller;
      const isObsolete = () => generation !== this.readGeneration;
      const previousHtml = body.innerHTML;
      const hadPreviousContent = previousHtml.trim() !== ''
        && !body.querySelector('.spinner-border, [data-sten-modal-load-error]');

      if (title) {
        title.textContent = options.mode === 'form' ? 'Loading editor' : 'Loading...';
      }

      body.innerHTML = '<div class="text-center p-4"><div class="spinner-border"></div></div>';
      this.showModal(modal);
      this.setLoadingState(true);
      this.focusTitle();

      const headers = {
        'X-Requested-With': 'XMLHttpRequest',
      };
      if (options.responseMode) {
        headers['X-Sten-Response-Mode'] = options.responseMode === 'fragment-json'
          ? 'fragment'
          : options.responseMode;
      }

      try {
        const response = await this.fetchImpl(url, {
          method: 'GET',
          headers,
          credentials: 'same-origin',
          signal: controller ? controller.signal : undefined,
        });
        if (isObsolete()) {
          return null;
        }
        if (!response.ok) {
          const error = new Error(`HTTP ${response.status}`);
          error.status = response.status;
          const contentType = response.headers && response.headers.get('content-type');
          if (contentType && contentType.toLowerCase().includes('application/json')) {
            try {
              error.payload = JSON.parse(await response.text());
            } catch (parseError) {
              this.logger.warn('Could not read the editor error envelope:', parseError);
            }
          }
          throw error;
        }
        // A redirected read is the sign-in page, not the requested content.
        if (response.redirected) {
          const error = new Error('Modal content request was redirected.');
          error.redirected = true;
          throw error;
        }

        const html = await response.text();
        if (isObsolete()) {
          return null;
        }
        if (options.mode === 'form' && !new DOMParser().parseFromString(html, 'text/html').querySelector('form')) {
          const error = new Error('The editor response did not contain a form.');
          error.malformed = true;
          throw error;
        }
        this.readController = null;
        body.innerHTML = this.wrapModalBody(html, options.modalBodyTarget);

        if (title) {
          const name = options.modalTitle || (options.mode === 'form' ? 'Edit' : 'Details');
          title.textContent = options.modalContext ? `${name}: ${options.modalContext}` : name;
        }

        this.hydrateSelectedValues(body);
        this.processElement(body);

        const loadedForm = body.querySelector('form');
        this.dirtyBaseline = loadedForm && window.FormDirtyState
          ? window.FormDirtyState.capture(loadedForm)
          : null;
        this.setLoadingState(false);
        this.applyInitialFocus();

        document.dispatchEvent(new CustomEvent('sten:modal:opened', {
          bubbles: true,
          detail: {
            trigger: options.trigger || null,
            url,
            allowedTargets: options.allowedTargets || [],
            modalBodyTarget: options.modalBodyTarget || '#dynamicModalBody',
          },
        }));

        const modalContent = window.$
          ? window.$(body).find('form, .modal-content')
          : (body.querySelector('form, .modal-content') || body);

        if (typeof callback === 'function') {
          callback({ modal: modalContent, body, url, options });
        }

        return { modal: modalContent, body, url, options };
      } catch (error) {
        if (isObsolete()) {
          return null;
        }
        this.readController = null;
        this.logger.error('Failed to load modal content:', error);
        this.setLoadingState(false);
        this.dirtyBaseline = hadPreviousContent ? previousDirtyBaseline : null;
        this.renderModalLoadFailure(body, error, url, options, previousHtml, hadPreviousContent);

        document.dispatchEvent(new CustomEvent('sten:modal:error', {
          bubbles: true,
          detail: {
            trigger: options.trigger || null,
            url,
            error,
          },
        }));

        return null;
      }
    }

    renderModalLoadFailure(body, error, url, options, previousHtml, hadPreviousContent) {
      const status = Number(error && error.status);
      const redirected = Boolean(error && error.redirected);
      let message = 'The editor could not be loaded. Try again.';
      let retry = status >= 500 || status === 0 || Boolean(error && error.malformed);
      let signIn = false;
      const envelopeMessage = error && error.payload && typeof error.payload.message === 'string'
        ? error.payload.message
        : '';

      if (status === 400) {
        message = envelopeMessage || 'The editor request was rejected. Return to the record or ask for help.';
        retry = false;
      } else if (status === 403) {
        message = envelopeMessage || 'You are not permitted to load this editor.';
        retry = false;
      } else if (status === 404) {
        message = envelopeMessage || 'This item is unavailable.';
        retry = false;
      } else if (status === 401 || redirected) {
        message = envelopeMessage || 'Your session may have ended. Sign in, then try loading the editor again.';
        retry = false;
        signIn = true;
      } else if (!Number.isFinite(status) || status === 0) {
        retry = true;
      }

      body.innerHTML = '';
      if (hadPreviousContent) {
        body.innerHTML = previousHtml;
        const staleForm = body.querySelector('form');
        if (staleForm) {
          staleForm.dataset.stenStale = 'true';
          const submit = staleForm.querySelector('button[type="submit"], input[type="submit"]');
          if (submit) {
            submit.disabled = true;
          }
        }
      }

      const alert = document.createElement('div');
      alert.setAttribute('data-sten-modal-load-error', '');
      alert.setAttribute('role', 'alert');
      alert.setAttribute('tabindex', '-1');
      alert.className = 'alert alert-warning m-2';
      alert.textContent = hadPreviousContent
        ? `The current version could not be loaded. The displayed editor may be stale. ${message}`
        : message;

      if (signIn) {
        const link = document.createElement('a');
        link.href = '/login';
        link.target = '_blank';
        link.rel = 'noopener';
        link.setAttribute('data-sten-sign-in', '');
        link.textContent = 'Sign in in a new tab';
        alert.append(document.createTextNode(' '), link);
      }

      if (retry) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'btn btn-sm btn-outline-primary mt-2';
        button.setAttribute('data-sten-modal-load-retry', '');
        button.textContent = 'Retry loading editor';
        button.addEventListener('click', () => {
          alert.remove();
          this.loadModalContent(url, options);
        });
        alert.append(document.createElement('br'), button);
      }

      body.appendChild(alert);
      alert.focus();
    }

    wrapModalBody(html, modalBodyTarget) {
      if (typeof modalBodyTarget !== 'string') {
        return html;
      }

      const trimmed = modalBodyTarget.trim();
      if (trimmed === '' || trimmed === '#dynamicModalBody') {
        return html;
      }

      const id = this.selectorToId(trimmed);
      if (!id) {
        return html;
      }

      return `<div id="${id}">${html}</div>`;
    }

    selectorToId(selector) {
      const trimmed = String(selector || '').trim();
      if (!trimmed.startsWith('#')) {
        return null;
      }

      const id = trimmed.slice(1);
      if (id === '' || /\s/.test(id)) {
        return null;
      }

      return id;
    }

    // Compatibility path for legacy non-sten modal forms.
    bindModalFormSubmit(table, modalContent, context = {}) {
      if (!window.$) {
        return;
      }

      const $root = modalContent && typeof modalContent.find === 'function'
        ? modalContent
        : window.$(modalContent);
      const $forms = $root.find('form').filter(function () {
        return this.dataset?.stenComponent !== 'ajax-form';
      });
      if (!$forms.length) {
        return;
      }

      $forms.off('submit.stenModal').on('submit.stenModal', (event) => {
        event.preventDefault();
        const $form = window.$(event.currentTarget);

        window.$.post($form.attr('action'), $form.serialize())
          .done((response) => {
            if (response && response.success) {
              if (typeof context.onSuccess === 'function') {
                context.onSuccess(table, response);
              }

              const { modal } = this.getModalElements();
              if (modal && window.bootstrap && window.bootstrap.Modal) {
                window.bootstrap.Modal.getOrCreateInstance(modal).hide();
              }

              if (window.Toastify) {
                window.Toastify({ text: 'Saved successfully', className: 'success', duration: 3000 }).showToast();
              }
            } else if (window.Toastify) {
              window.Toastify({ text: response?.message || 'Save failed', className: 'error', duration: 3000 }).showToast();
            }
          })
          .fail(() => {
            if (window.Toastify) {
              window.Toastify({ text: 'AJAX failed', className: 'error', duration: 3000 }).showToast();
            }
          });
      });
    }
  }

  window.ModalBinding = ModalBinding;
})();
