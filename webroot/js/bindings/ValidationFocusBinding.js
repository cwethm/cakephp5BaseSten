(function () {
  'use strict';

  class ValidationFocusBinding {
    constructor(options = {}) {
      this.logger = options.logger || console;
      this.attachedRoots = new WeakSet();
      this.boundOnValidationFailed = this.onValidationFailed.bind(this);
    }

    attach(root = document) {
      if (!root || this.attachedRoots.has(root)) {
        return;
      }

      root.addEventListener('sten:validation:failed', this.boundOnValidationFailed);
      this.attachedRoots.add(root);
    }

    detach(root = document) {
      if (!root || !this.attachedRoots.has(root)) {
        return;
      }

      root.removeEventListener('sten:validation:failed', this.boundOnValidationFailed);
      this.attachedRoots.delete(root);
    }

    onValidationFailed(event) {
      const detail = event && event.detail && typeof event.detail === 'object' ? event.detail : {};
      const form = detail.form instanceof HTMLElement ? detail.form : null;
      const payload = detail.payload && typeof detail.payload === 'object' ? detail.payload : {};

      const root = this.resolveOwnerRoot(form, payload);
      if (!root) {
        return;
      }

      const target = this.resolveFocusTarget(root, payload);
      if (!target) {
        return;
      }

      this.focusElement(target);
      document.dispatchEvent(new CustomEvent('sten:validation:focused', {
        bubbles: true,
        detail: {
          form,
          payload,
          target,
        },
      }));
    }

    // A replaced form is detached; its owner is then the region the fragment was applied to.
    resolveOwnerRoot(form, payload) {
      if (form && form.isConnected) {
        return form;
      }

      const fragments = payload && Array.isArray(payload.fragments) ? payload.fragments : [];
      for (const fragment of fragments) {
        const selector = fragment && typeof fragment.target === 'string' ? fragment.target.trim() : '';
        if (selector === '') {
          continue;
        }
        try {
          const target = document.querySelector(selector);
          if (target) {
            return target;
          }
        } catch (error) {
          this.logger.warn('ValidationFocusBinding owner query failed:', selector, error);
        }
      }

      return null;
    }

    resolveFocusTarget(root, payload) {
      const firstInvalid = this.findFirstFocusable(root, ['[aria-invalid="true"], .is-invalid, .form-error']);
      if (firstInvalid) {
        return firstInvalid;
      }

      const stateFocusTarget = payload && payload.state ? payload.state.focusTarget : null;
      const explicitTarget = this.findFocusableSelector(root, stateFocusTarget);
      if (explicitTarget) {
        return explicitTarget;
      }

      const errors = payload && payload.errors && typeof payload.errors === 'object' ? payload.errors : {};
      for (const field of Object.keys(errors)) {
        const fieldTarget = this.findFieldTarget(root, field);
        if (fieldTarget) {
          return fieldTarget;
        }
      }

      const summaryTarget = payload && payload.state ? payload.state.validationSummaryTarget : null;
      const summary = this.findVisibleSelector(root, summaryTarget)
        || this.findVisibleSelector(root, '[data-sten-validation-summary], [role="alert"]');

      return summary;
    }

    findFieldTarget(root, fieldName) {
      if (typeof fieldName !== 'string' || fieldName.trim() === '') {
        return null;
      }

      const escaped = this.cssEscape(fieldName.trim());
      const selectors = [
        `#${escaped}`,
        `[name="${fieldName}"]`,
        `[name="${fieldName}[]"]`,
      ];

      for (const selector of selectors) {
        const candidate = this.findFirstFocusable(root, [selector]);
        if (candidate) {
          return candidate;
        }
      }

      return null;
    }

    findFocusableSelector(root, selector) {
      if (typeof selector !== 'string' || selector.trim() === '') {
        return null;
      }

      return this.findFirstFocusable(root, [selector]);
    }

    findVisibleSelector(root, selector) {
      if (typeof selector !== 'string' || selector.trim() === '') {
        return null;
      }

      const candidates = this.queryCandidates(root, selector);
      return candidates.find((el) => this.isVisible(el)) || null;
    }

    findFirstFocusable(root, selectors) {
      for (const selector of selectors) {
        const candidates = this.queryCandidates(root, selector);
        for (const candidate of candidates) {
          if (this.isFocusable(candidate)) {
            return candidate;
          }
        }
      }

      return null;
    }

    queryCandidates(root, selector) {
      try {
        return root && root.querySelectorAll ? Array.from(root.querySelectorAll(selector)) : [];
      } catch (error) {
        this.logger.warn('ValidationFocusBinding selector query failed:', selector, error);
        return [];
      }
    }

    isFocusable(el) {
      if (!el || !(el instanceof HTMLElement)) {
        return false;
      }
      if (!this.isVisible(el)) {
        return false;
      }
      if (el.hasAttribute('disabled')) {
        return false;
      }

      const focusableSelectors = [
        'input',
        'select',
        'textarea',
        'button',
        'a[href]',
      ];

      if (focusableSelectors.some((sel) => el.matches(sel))) {
        return true;
      }

      const tabIndex = el.getAttribute('tabindex');
      return tabIndex !== null && tabIndex !== '-1';
    }

    isVisible(el) {
      if (!el || !(el instanceof HTMLElement)) {
        return false;
      }

      const style = window.getComputedStyle(el);
      if (style.display === 'none' || style.visibility === 'hidden') {
        return false;
      }

      if (el.hasAttribute('hidden') || el.getAttribute('aria-hidden') === 'true') {
        return false;
      }

      if (el.closest('[hidden], [aria-hidden="true"]')) {
        return false;
      }

      // jsdom does not compute real layout metrics, so lack of rects is not
      // a reliable visibility signal during tests.
      if (typeof navigator !== 'undefined' && /jsdom/i.test(String(navigator.userAgent || ''))) {
        return true;
      }

      return el.getClientRects().length > 0;
    }

    focusElement(el) {
      if (!el) {
        return;
      }

      if (!this.isFocusable(el) && !el.hasAttribute('tabindex')) {
        el.setAttribute('tabindex', '-1');
      }

      if (typeof el.focus === 'function') {
        el.focus({ preventScroll: false });
      }
    }

    cssEscape(value) {
      if (window.CSS && typeof window.CSS.escape === 'function') {
        return window.CSS.escape(value);
      }

      return String(value).replace(/[^a-zA-Z0-9_-]/g, '\\$&');
    }
  }

  window.ValidationFocusBinding = ValidationFocusBinding;
})();
