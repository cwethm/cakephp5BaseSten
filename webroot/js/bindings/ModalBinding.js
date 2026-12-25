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
      this.boundOnRequestSuccess = this.onRequestSuccess.bind(this);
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
      return {
        modal: document.querySelector(this.modalSelector),
        body: document.querySelector(this.modalBodySelector),
        title: document.querySelector(this.modalTitleSelector),
      };
    }

    ensureModalLifecycleBindings(modal) {
      if (!modal || this.modalLifecycleBound) {
        return;
      }

      // Cancel, X, Escape and backdrop all start with hide.bs.modal.
      modal.addEventListener('hide.bs.modal', () => this.invalidateRead());

      modal.addEventListener('hidden.bs.modal', () => {
        this.invalidateRead();
        this.dirtyBaseline = null;
        const trigger = this.activeTrigger;
        this.activeTrigger = null;

        const focused = this.focusSelector(this.pendingFocusTarget);
        this.pendingFocusTarget = null;
        if (!focused && trigger && typeof trigger.focus === 'function') {
          trigger.focus();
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
      this.modalLifecycleBound = true;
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

      const { modal } = this.getModalElements();
      if (!modal || !modal.contains(form)) {
        return;
      }

      const state = payload.state && typeof payload.state === 'object' ? payload.state : {};
      if (typeof state.focusTarget === 'string' && state.focusTarget.trim() !== '') {
        this.pendingFocusTarget = state.focusTarget.trim();
      }

      if (state.closeModal) {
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

    focusSelector(selector) {
      if (typeof selector !== 'string' || selector.trim() === '') {
        return false;
      }

      const target = document.querySelector(selector.trim());
      if (!target || typeof target.focus !== 'function') {
        return false;
      }

      target.focus();

      return document.activeElement === target;
    }

    showModal(modal) {
      if (!modal) {
        return;
      }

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

      this.activeTrigger = trigger;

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
      this.dirtyBaseline = null;
      const generation = this.readGeneration;
      const controller = typeof AbortController === 'function' ? new AbortController() : null;
      this.readController = controller;
      const isObsolete = () => generation !== this.readGeneration;

      if (title) {
        title.textContent = 'Loading...';
      }

      body.innerHTML = '<div class="text-center p-4"><div class="spinner-border"></div></div>';
      this.showModal(modal);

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
          throw new Error(`HTTP ${response.status}`);
        }
        // A redirected read is the sign-in page, not the requested content.
        if (response.redirected) {
          throw new Error('Modal content request was redirected.');
        }

        const html = await response.text();
        if (isObsolete()) {
          return null;
        }
        this.readController = null;
        body.innerHTML = this.wrapModalBody(html, options.modalBodyTarget);

        if (title) {
          title.textContent = options.modalTitle || (options.mode === 'form' ? 'Edit' : 'Details');
        }

        this.hydrateSelectedValues(body);
        this.processElement(body);

        const loadedForm = body.querySelector('form');
        this.dirtyBaseline = loadedForm && window.FormDirtyState
          ? window.FormDirtyState.capture(loadedForm)
          : null;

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
        body.innerHTML = "<div class='alert alert-danger'>Failed to load content.</div>";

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
