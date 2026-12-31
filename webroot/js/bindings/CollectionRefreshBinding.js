(function () {
  'use strict';

  const STALE_MESSAGE = 'Results could not be updated. Showing previous results.';
  const SIGNED_OUT_MESSAGE = 'Your session has ended. Showing previous results.';

  function isSignedOut(response) {
    if (response.status === 401 || response.status === 403) {
      return true;
    }
    if (!response.redirected || typeof response.url !== 'string' || response.url === '') {
      return false;
    }

    const redirectedUrl = new URL(response.url, window.location.origin);

    return redirectedUrl.origin === window.location.origin && /^\/login(?:\/|$)/.test(redirectedUrl.pathname);
  }

  class CollectionRefreshBinding {
    constructor(options = {}) {
      this.logger = options.logger || console;
      this.fetch = options.fetch || window.fetch.bind(window);
      this.attachedRoots = new WeakSet();
      this.attachedCount = 0;
      this.sequence = 0;
      this.controller = null;
      this.boundOnSubmit = this.onSubmit.bind(this);
      this.boundOnClick = this.onClick.bind(this);
      this.boundOnPopState = this.onPopState.bind(this);
    }

    attach(root = document) {
      if (!root || this.attachedRoots.has(root)) {
        return;
      }

      root.addEventListener('submit', this.boundOnSubmit);
      root.addEventListener('click', this.boundOnClick);
      if (this.attachedCount === 0) {
        window.addEventListener('popstate', this.boundOnPopState);
      }
      this.attachedCount += 1;
      this.attachedRoots.add(root);
    }

    detach(root = document) {
      if (!root || !this.attachedRoots.has(root)) {
        return;
      }

      root.removeEventListener('submit', this.boundOnSubmit);
      root.removeEventListener('click', this.boundOnClick);
      this.attachedRoots.delete(root);
      this.attachedCount -= 1;
      // The popstate listener is shared by every attached root.
      if (this.attachedCount === 0) {
        window.removeEventListener('popstate', this.boundOnPopState);
      }
    }

    onSubmit(event) {
      const form = event.target instanceof Element ? event.target.closest('form[data-sten-collection-form]') : null;
      const component = form ? form.closest('[data-sten-collection]') : null;
      if (!component || event.defaultPrevented) {
        return;
      }

      event.preventDefault();
      const url = this.formActionUrl(form);
      const params = new URLSearchParams();
      for (const [name, value] of new FormData(form)) {
        if (typeof value === 'string' && value !== '') {
          params.append(name, value);
        }
      }
      url.search = params.toString();
      this.refresh(component, url, { push: true, trigger: form });
    }

    onClick(event) {
      if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
        return;
      }

      const link = event.target instanceof Element ? event.target.closest('a[href]') : null;
      const results = link ? link.closest('[data-sten-collection-results]') : null;
      const component = results ? results.closest('[data-sten-collection]') : null;
      const form = component ? component.querySelector('form[data-sten-collection-form]') : null;
      if (!form || (link.target && link.target !== '_self') || link.hasAttribute('download')) {
        return;
      }

      // Only links back to this collection (search tokens, clear, pagination, sorting) are refreshed in place.
      const url = new URL(link.getAttribute('href'), window.location.href);
      const action = this.formActionUrl(form);
      if (url.origin !== action.origin || url.pathname !== action.pathname) {
        return;
      }

      event.preventDefault();
      this.refresh(component, url, { push: true, trigger: link });
    }

    onPopState() {
      const component = document.querySelector('[data-sten-collection]');
      const form = component ? component.querySelector('form[data-sten-collection-form]') : null;
      if (!form) {
        return;
      }

      const url = new URL(window.location.href);
      if (url.pathname !== this.formActionUrl(form).pathname) {
        return;
      }

      this.refresh(component, url, { push: false, trigger: null });
    }

    formActionUrl(form) {
      return new URL(form.getAttribute('action') || window.location.href, window.location.href);
    }

    async refresh(component, url, { push, trigger }) {
      const sequence = ++this.sequence;
      if (this.controller) {
        this.controller.abort();
      }
      const controller = new AbortController();
      this.controller = controller;

      const results = component.querySelector('[data-sten-collection-results]');
      const moveFocus = Boolean(trigger && results && results.contains(trigger));
      if (results) {
        results.setAttribute('aria-busy', 'true');
      }

      try {
        const response = await this.fetch(url.href, {
          method: 'GET',
          credentials: 'same-origin',
          headers: { Accept: 'text/html' },
          signal: controller.signal,
        });
        if (sequence !== this.sequence) {
          return;
        }
        if (isSignedOut(response)) {
          this.markSignedOut(component);

          return;
        }
        if (!response.ok) {
          throw new Error(`Collection refresh failed with HTTP ${response.status}`);
        }

        const html = await response.text();
        if (sequence !== this.sequence) {
          return;
        }

        this.apply(component, html);
        if (push) {
          window.history.pushState({ stenCollection: component.dataset.stenCollection }, '', url.href);
        }
        if (moveFocus) {
          const heading = component.querySelector('[data-sten-collection-heading]');
          if (heading) {
            heading.focus();
          }
        }
      } catch (error) {
        if (sequence !== this.sequence) {
          return;
        }
        this.markStale(component);
        this.logger.warn('Collection refresh failed', error);
      } finally {
        if (sequence === this.sequence) {
          this.controller = null;
          const current = component.querySelector('[data-sten-collection-results]');
          if (current) {
            current.removeAttribute('aria-busy');
          }
        }
      }
    }

    apply(component, html) {
      const doc = new DOMParser().parseFromString(html, 'text/html');
      const name = component.dataset.stenCollection;
      const next = [...doc.querySelectorAll('[data-sten-collection]')].find((el) => el.dataset.stenCollection === name);
      const nextResults = next ? next.querySelector('[data-sten-collection-results]') : null;
      const nextStatus = next ? next.querySelector('[data-sten-collection-status]') : null;
      const nextForm = next ? next.querySelector('form[data-sten-collection-form]') : null;
      const results = component.querySelector('[data-sten-collection-results]');
      const status = component.querySelector('[data-sten-collection-status]');
      const form = component.querySelector('form[data-sten-collection-form]');
      if (!nextResults || !nextStatus || !nextForm || !results || !status || !form) {
        throw new Error('Collection response did not contain the expected collection.');
      }

      results.replaceWith(document.importNode(nextResults, true));
      status.textContent = nextStatus.textContent;
      for (const nextControl of nextForm.querySelectorAll('input[name], select[name], textarea[name]')) {
        const control = form.elements.namedItem(nextControl.name);
        if (control && 'value' in control) {
          control.value = nextControl.value;
        }
      }
    }

    markStale(component) {
      const results = component.querySelector('[data-sten-collection-results]');
      const status = component.querySelector('[data-sten-collection-status]');
      if (results) {
        results.dataset.stale = 'true';
      }
      if (status) {
        status.textContent = STALE_MESSAGE;
      }
    }

    markSignedOut(component) {
      this.markStale(component);
      const status = component.querySelector('[data-sten-collection-status]');
      if (!status) {
        return;
      }

      const signIn = document.createElement('a');
      signIn.href = '/login';
      signIn.target = '_blank';
      signIn.rel = 'noopener';
      signIn.setAttribute('data-sten-sign-in', '');
      signIn.textContent = 'Sign in in a new tab';
      status.textContent = `${SIGNED_OUT_MESSAGE} `;
      status.append(signIn);
    }
  }

  window.CollectionRefreshBinding = CollectionRefreshBinding;
})();
