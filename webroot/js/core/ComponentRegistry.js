(function () {
  'use strict';

  class ComponentRegistry {
    constructor() {
      this.bindings = [];
      this.boundMap = new WeakMap();
    }

    registerBinding(binding) {
      if (!binding || typeof binding.selector !== 'string' || typeof binding.bind !== 'function') {
        throw new Error('Invalid binding: selector and bind() are required.');
      }

      const key = typeof binding.key === 'string' && binding.key !== ''
        ? binding.key
        : binding.selector;

      this.bindings.push({ ...binding, key });
    }

    scan(root) {
      const scanRoot = root && root.nodeType === Node.ELEMENT_NODE ? root : document;

      this.bindings.forEach((binding) => {
        if (scanRoot.matches && scanRoot.matches(binding.selector)) {
          this.bindElement(scanRoot, binding);
        }

        if (scanRoot.querySelectorAll) {
          scanRoot.querySelectorAll(binding.selector).forEach((el) => {
            this.bindElement(el, binding);
          });
        }
      });
    }

    bindElement(element, binding) {
      if (!element || !binding) {
        return;
      }

      if (this.isBound(element, binding.key)) {
        return;
      }

      binding.bind(element);
      this.markBound(element, binding.key);
    }

    unbindElement(element) {
      if (!element) {
        return;
      }

      const keys = this.boundMap.get(element);
      if (!keys) {
        return;
      }

      this.bindings.forEach((binding) => {
        if (keys.has(binding.key) && typeof binding.unbind === 'function') {
          binding.unbind(element);
        }
      });

      this.boundMap.delete(element);
    }

    unbindTree(root) {
      if (!root || !root.querySelectorAll) {
        this.unbindElement(root);
        return;
      }

      this.unbindElement(root);
      this.bindings.forEach((binding) => {
        root.querySelectorAll(binding.selector).forEach((el) => {
          this.unbindElement(el);
        });
      });
    }

    isBound(element, bindingKey) {
      const keys = this.boundMap.get(element);
      return !!keys && keys.has(bindingKey);
    }

    markBound(element, bindingKey) {
      let keys = this.boundMap.get(element);
      if (!keys) {
        keys = new Set();
        this.boundMap.set(element, keys);
      }
      keys.add(bindingKey);
    }
  }

  window.ComponentRegistry = ComponentRegistry;
})();
