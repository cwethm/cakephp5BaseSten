(function () {
  'use strict';

  class FragmentUpdater {
    constructor(options = {}) {
      this.allowedModes = options.allowedModes || ['replace', 'replace-inner', 'append', 'prepend', 'remove'];
      this.forbiddenTargets = options.forbiddenTargets || ['html', 'body'];
      this.onAfterApply = typeof options.onAfterApply === 'function' ? options.onAfterApply : null;
      this.dispatchTarget = options.dispatchTarget || document;
    }

    validateTarget(selector, allowedTargets = []) {
      if (typeof selector !== 'string' || selector.trim() === '') {
        throw new Error('Fragment target selector is required.');
      }

      const trimmed = selector.trim();
      if (this.forbiddenTargets.includes(trimmed.toLowerCase())) {
        throw new Error('Forbidden fragment target: ' + trimmed);
      }

      if (!Array.isArray(allowedTargets) || !allowedTargets.includes(trimmed)) {
        throw new Error('Undeclared fragment target: ' + trimmed);
      }

      const target = document.querySelector(trimmed);
      if (!target) {
        throw new Error('Fragment target not found: ' + trimmed);
      }

      return target;
    }

    applyFragment(fragment, context = {}) {
      if (!fragment || typeof fragment !== 'object') {
        throw new Error('Fragment payload must be an object.');
      }

      const targetSelector = fragment.target;
      const mode = fragment.mode || 'replace';
      const html = typeof fragment.html === 'string' ? fragment.html : '';
      const allowedTargets = context.allowedTargets || [];

      if (!this.allowedModes.includes(mode)) {
        throw new Error('Unsupported fragment mode: ' + mode);
      }

      const target = this.validateTarget(targetSelector, allowedTargets);
      this.dispatchTarget.dispatchEvent(new CustomEvent('sten:fragment:beforeReplace', {
        bubbles: true,
        detail: { fragment, target }
      }));

      let insertedRoot = null;

      if (mode === 'replace') {
        const next = this.createSanitizedFragment(html);
        target.replaceWith(next.fragment);
        insertedRoot = next.firstElement;
      }

      if (mode === 'replace-inner') {
        target.innerHTML = '';
        const next = this.createSanitizedFragment(html);
        target.append(next.fragment);
        insertedRoot = target;
      }

      if (mode === 'append') {
        const next = this.createSanitizedFragment(html);
        target.append(next.fragment);
        insertedRoot = target;
      }

      if (mode === 'prepend') {
        const next = this.createSanitizedFragment(html);
        target.prepend(next.fragment);
        insertedRoot = target;
      }

      if (mode === 'remove') {
        target.remove();
      }

      this.dispatchTarget.dispatchEvent(new CustomEvent('sten:fragment:replaced', {
        bubbles: true,
        detail: { fragment, targetSelector }
      }));

      if (insertedRoot && this.onAfterApply) {
        this.onAfterApply(insertedRoot);
      }
    }

    applyAll(fragments, context = {}) {
      const list = Array.isArray(fragments) ? fragments : [];
      // Validate the whole batch first so a bad entry cannot leave the page half-updated.
      list.forEach((fragment) => this.validateFragment(fragment, context));
      list.forEach((fragment) => this.applyFragment(fragment, context));
    }

    validateFragment(fragment, context = {}) {
      if (!fragment || typeof fragment !== 'object') {
        throw new Error('Fragment payload must be an object.');
      }
      const mode = fragment.mode || 'replace';
      if (!this.allowedModes.includes(mode)) {
        throw new Error('Unsupported fragment mode: ' + mode);
      }

      return this.validateTarget(fragment.target, context.allowedTargets || []);
    }

    restoreFocus(focusTarget) {
      if (typeof focusTarget !== 'string' || focusTarget.trim() === '') {
        return;
      }

      const el = document.querySelector(focusTarget);
      if (!el || typeof el.focus !== 'function') {
        return;
      }

      el.focus({ preventScroll: false });
    }

    createSanitizedFragment(html) {
      const template = document.createElement('template');
      template.innerHTML = html;
      template.content.querySelectorAll('script').forEach((node) => node.remove());
      template.content.querySelectorAll('*').forEach((node) => {
        Array.from(node.attributes).forEach((attribute) => {
          const name = attribute.name.toLowerCase();
          if (name.startsWith('on')) {
            node.removeAttribute(attribute.name);
            return;
          }
          if (FragmentUpdater.URL_ATTRIBUTES.includes(name)) {
            // Browsers ignore control characters and whitespace when reading a URL scheme.
            const scheme = attribute.value.replace(/[\u0000-\u0020]/g, '').toLowerCase();
            if (scheme.startsWith('javascript:') || scheme.startsWith('vbscript:')) {
              node.removeAttribute(attribute.name);
            }
          }
        });
      });

      const firstElement = template.content.firstElementChild;

      return {
        fragment: template.content,
        firstElement,
      };
    }
  }

  FragmentUpdater.URL_ATTRIBUTES = ['href', 'src', 'action', 'formaction', 'xlink:href'];

  window.FragmentUpdater = FragmentUpdater;
})();
