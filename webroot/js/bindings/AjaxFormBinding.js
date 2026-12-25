(function () {
  'use strict';

  // Decisions §1: a save without any response after 15 s is outcome-unknown.
  const UNKNOWN_AFTER_MS = 15000;
  const SAVING_MESSAGE = 'Saving; the request may already be processing.';
  const UNKNOWN_MESSAGE = "We haven't heard back from the server. Your changes may or may not have been saved. "
    + 'Check the current record before trying again.';

  /**
   * Identifier the server records with a committed write so an outcome-unknown save can later be
   * proven committed or not (M6). Null when the browser offers no secure random source.
   */
  function newWriteId() {
    const crypto = globalThis.crypto;
    if (crypto && typeof crypto.randomUUID === 'function') {
      return crypto.randomUUID();
    }
    if (crypto && typeof crypto.getRandomValues === 'function') {
      return Array.from(crypto.getRandomValues(new Uint8Array(16)), (byte) => byte.toString(16).padStart(2, '0')).join('');
    }

    return null;
  }

  class AjaxFormBinding {
    constructor(options = {}) {
      this.csrfTokenProvider = options.csrfTokenProvider || null;
      this.requestState = options.requestState || null;
      this.fragmentUpdater = options.fragmentUpdater || null;
      this.lastQuery = options.lastQuery || new Map();
      this.buildParamsFromForm = typeof options.buildParamsFromForm === 'function'
        ? options.buildParamsFromForm
        : (form) => new URLSearchParams(new FormData(form));
      this.processElement = typeof options.processElement === 'function'
        ? options.processElement
        : () => {};
      this.logger = options.logger || console;
      this.unknownAfterMs = Number.isFinite(options.unknownAfterMs) ? options.unknownAfterMs : UNKNOWN_AFTER_MS;

      this.attachedRoots = new WeakSet();
      this.rootCount = 0;
      this.boundOnSubmit = this.onSubmit.bind(this);
      this.boundOnResolved = this.onResolved.bind(this);
      // Request key => form whose write currently holds it.
      this.requestOwners = new Map();
    }

    attach(root = document.body) {
      if (!root || this.attachedRoots.has(root)) {
        return;
      }

      root.addEventListener('submit', this.boundOnSubmit);
      this.attachedRoots.add(root);
      this.rootCount += 1;
      if (this.rootCount === 1) {
        document.addEventListener('sten:request:resolved', this.boundOnResolved);
      }
    }

    detach(root = document.body) {
      if (!root || !this.attachedRoots.has(root)) {
        return;
      }

      root.removeEventListener('submit', this.boundOnSubmit);
      this.attachedRoots.delete(root);
      this.rootCount -= 1;
      if (this.rootCount === 0) {
        document.removeEventListener('sten:request:resolved', this.boundOnResolved);
      }
    }

    /**
     * The server proved an outcome-unknown write's outcome: its request key no longer blocks a new save,
     * and its late response is ignored once its editor is replaced.
     */
    onResolved(event) {
      const form = event && event.detail ? event.detail.form : null;
      this.requestOwners.forEach((owner, requestKey) => {
        if (owner === form) {
          this.settleRequest(requestKey, form);
        }
      });
    }

    /**
     * Finishes or fails a request key only while the given form's write still holds it.
     */
    settleRequest(requestKey, form, error = null) {
      if (this.requestOwners.get(requestKey) !== form) {
        return;
      }
      this.requestOwners.delete(requestKey);
      if (!this.requestState) {
        return;
      }
      if (error) {
        this.requestState.fail(requestKey, error);
      } else {
        this.requestState.finish(requestKey);
      }
    }

    async onSubmit(e) {
      const stenForm = e.target.closest('form[data-sten-component="ajax-form"]');
      if (stenForm) {
        e.preventDefault();
        await this.handleStenAjaxFormSubmit(stenForm);

        return;
      }

      const legacyForm = e.target.closest('form[data-ajax-submit="true"]');
      if (!legacyForm) {
        return;
      }

      e.preventDefault();
      await this.handleLegacyAjaxFormSubmit(legacyForm);
    }

    async handleLegacyAjaxFormSubmit(form) {
      const tableName = form.dataset.dataTableName;
      const table = document.querySelector(`table[data-data-table-name="${tableName}"]`);

      let params;
      if (form.dataset.submissionSource === 'pagination' && this.lastQuery.has(tableName)) {
        params = new URLSearchParams(this.lastQuery.get(tableName));
      } else {
        params = this.buildParamsFromForm(form);
        params.set('page', '1');
      }

      const url = form.action;
      const body = new FormData();
      for (const [k, v] of params.entries()) {
        body.append(k, v);
      }

      const csrfToken = this.csrfTokenProvider
        ? this.csrfTokenProvider.getToken()
        : document.querySelector('meta[name="csrfToken"]')?.content;
      if (csrfToken) {
        body.append('_csrfToken', csrfToken);
      }

      table?.classList.add('loading');

      try {
        const response = await fetch(url, {
          method: 'POST',
          body,
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
          credentials: 'same-origin',
        });
        if (!response.ok) {
          throw new Error(`HTTP ${response.status}`);
        }

        const html = await response.text();
        const doc = new DOMParser().parseFromString(html, 'text/html');

        const newBody = doc.querySelector(`table[data-data-table-name="${tableName}"] tbody`);
        if (newBody && table) {
          table.querySelector('tbody').replaceWith(newBody);
        }

        const paginationSelector = form.dataset.paginationContainer;
        if (paginationSelector) {
          const newEls = doc.querySelectorAll(paginationSelector);
          const oldEls = document.querySelectorAll(paginationSelector);
          newEls.forEach((fresh, i) => {
            const old = oldEls[i];
            if (!old) {
              return;
            }
            old.innerHTML = fresh.innerHTML;
            this.processElement(old);
          });
        }

        this.lastQuery.set(tableName, new URLSearchParams(params));
      } catch (error) {
        this.logger.error('AJAX form submit failed:', error);
        if (window.Toastify) {
          window.Toastify({ text: 'Failed to load results.', className: 'error', duration: 3000 }).showToast();
        }
      } finally {
        table?.classList.remove('loading');
        delete form.dataset.submissionSource;
      }
    }

    async handleStenAjaxFormSubmit(form) {
      // A conflicted form carries a stale version; only a freshly issued form may be saved.
      if (form.dataset.stenConflict === 'true') {
        return;
      }

      const action = form.getAttribute('action') || window.location.href;
      const method = String(form.getAttribute('method') || 'POST').toUpperCase();
      const componentKey = form.dataset.stenKey || form.id || action;
      const requestKey = `ajax-form:${componentKey}`;
      const requestUrl = new URL(action, window.location.origin);

      if (requestUrl.origin !== window.location.origin) {
        throw new Error('Cross-origin form submission is not allowed.');
      }

      if (this.requestState) {
        const start = this.requestState.start(requestKey, { method });
        if (!start.accepted) {
          return;
        }
      }
      this.requestOwners.set(requestKey, form);

      const submitButton = form.querySelector('button[type="submit"], input[type="submit"]');
      if (submitButton) {
        submitButton.setAttribute('aria-busy', 'true');
      }
      let frozen = [];
      let unknownTimer = null;
      // Controls are released as soon as any response arrives so focus can be restored into them.
      const release = () => {
        if (unknownTimer !== null) {
          clearTimeout(unknownTimer);
          unknownTimer = null;
        }
        frozen.forEach((control) => {
          control.disabled = false;
        });
        frozen = [];
        if (submitButton) {
          submitButton.removeAttribute('aria-busy');
        }
        form.removeAttribute('aria-busy');
        delete form.dataset.stenRequestState;
        this.setRequestStatus(form, '');
        form.querySelectorAll('[data-sten-unknown-recovery]').forEach((recovery) => recovery.remove());
        delete form.dataset.stenWriteId;
        delete form.dataset.stenWriteVersion;
      };

      const headers = {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json',
      };

      const responseMode = form.dataset.stenResponseMode;
      if (responseMode) {
        headers['X-Sten-Response-Mode'] = responseMode === 'fragment-json' ? 'fragment' : responseMode;
      }

      try {
        if (this.csrfTokenProvider) {
          this.csrfTokenProvider.applyToHeaders(headers, method);
        }

        document.dispatchEvent(new CustomEvent('sten:request:start', {
          bubbles: true,
          detail: { form, method, url: requestUrl.toString() },
        }));

        const body = new FormData(form);
        const writeId = form.dataset.stenCurrentUrl ? newWriteId() : null;
        if (writeId) {
          headers['X-Sten-Write-Id'] = writeId;
          form.dataset.stenWriteId = writeId;
          form.dataset.stenWriteVersion = String(body.get('lock_version') ?? '');
        }
        frozen = this.freezeForm(form);
        this.setRequestStatus(form, SAVING_MESSAGE);
        unknownTimer = setTimeout(() => {
          unknownTimer = null;
          form.dataset.stenRequestState = 'unknown';
          this.setRequestStatus(form, UNKNOWN_MESSAGE);
          document.dispatchEvent(new CustomEvent('sten:request:unknown', {
            bubbles: true,
            detail: { form, method, url: requestUrl.toString() },
          }));
        }, this.unknownAfterMs);

        const response = await fetch(requestUrl.toString(), {
          method,
          headers,
          body,
          credentials: 'same-origin',
        });
        release();

        const contentType = String(response.headers.get('content-type') || '').toLowerCase();
        // The editor that sent this request was discarded or replaced: nothing may change.
        if (!form.isConnected) {
          this.settleRequest(requestKey, form);
          document.dispatchEvent(new CustomEvent('sten:request:orphaned', {
            bubbles: true,
            detail: { form, status: response.status },
          }));

          return;
        }

        if (!contentType.includes('application/json')) {
          throw new Error('Expected JSON fragment response content type.');
        }

        const text = await response.text();
        let payload = null;
        try {
          payload = text !== '' ? JSON.parse(text) : null;
        } catch {
          payload = null;
        }

        if (!payload || typeof payload !== 'object') {
          throw new Error('Malformed fragment response payload.');
        }

        // Only validation (422) and conflict (409) failures carry a redisplayed form; any
        // other failure status is terminal and must not touch the page or the draft.
        const status = Number(response.status);
        if (status >= 400 && status !== 409 && status !== 422) {
          const failure = new Error(`HTTP ${status}`);
          failure.status = status;
          failure.payload = payload;
          throw failure;
        }

        const allowedTargets = this.resolveAllowedTargets(form);
        const fragments = Array.isArray(payload.fragments) ? payload.fragments : [];

        if (this.fragmentUpdater && fragments.length > 0) {
          this.fragmentUpdater.applyAll(fragments, { allowedTargets });
        }

        if (this.fragmentUpdater && payload.state && payload.state.focusTarget) {
          this.fragmentUpdater.restoreFocus(payload.state.focusTarget);
        }

        if (payload.kind === 'validation') {
          document.dispatchEvent(new CustomEvent('sten:validation:failed', {
            bubbles: true,
            detail: { form, payload },
          }));
        }

        if (response.status === 409 || payload.kind === 'conflict') {
          document.dispatchEvent(new CustomEvent('sten:conflict', {
            bubbles: true,
            detail: { form, payload },
          }));
        }

        this.settleRequest(requestKey, form);

        document.dispatchEvent(new CustomEvent('sten:request:success', {
          bubbles: true,
          detail: { form, payload, status: response.status },
        }));

        if (payload.state && payload.state.closeModal) {
          const modal = document.querySelector('#dynamicModal');
          if (modal && (modal.contains(form) || !form.isConnected) && window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(modal).hide();
          }
        }
      } catch (error) {
        this.settleRequest(requestKey, form, error);
        document.dispatchEvent(new CustomEvent('sten:request:error', {
          bubbles: true,
          detail: {
            form,
            error,
            status: error && error.status ? error.status : null,
            payload: error && error.payload ? error.payload : null,
          },
        }));
        this.logger.error('Sten ajax form submit failed:', error);
      } finally {
        release();
      }
    }

    /**
     * Disables every editable control that is not already disabled and returns them for restoring.
     */
    freezeForm(form) {
      const frozen = Array.from(form.elements).filter((control) => control.tagName !== 'FIELDSET'
        && control.type !== 'hidden'
        && !control.disabled);
      frozen.forEach((control) => {
        control.disabled = true;
      });
      form.setAttribute('aria-busy', 'true');
      form.dataset.stenRequestState = 'submitting';

      return frozen;
    }

    setRequestStatus(form, message) {
      let status = form.querySelector('[data-sten-request-status]');
      if (!status) {
        if (message === '') {
          return;
        }
        status = document.createElement('div');
        status.setAttribute('data-sten-request-status', '');
        status.setAttribute('role', 'status');
        status.setAttribute('aria-live', 'polite');
        status.className = 'small text-muted mt-2';
        form.appendChild(status);
      }
      status.textContent = message;
    }

    resolveAllowedTargets(form) {
      const explicit = (form.dataset.stenAllowedTargets || '')
        .split(',')
        .map((item) => item.trim())
        .filter(Boolean);

      const refreshTarget = form.dataset.stenRefreshTarget ? [form.dataset.stenRefreshTarget.trim()] : [];
      const modalDefaults = ['#representation-modal-body', '#form-property-modal-body'];

      return Array.from(new Set([...explicit, ...refreshTarget, ...modalDefaults]));
    }
  }

  window.AjaxFormBinding = AjaxFormBinding;
})();
