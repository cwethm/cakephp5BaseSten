(function () {
  'use strict';

  class DependentFieldBinding {
    constructor(options = {}) {
      this.csrfTokenProvider = options.csrfTokenProvider || null;
      this.fetchImpl = typeof options.fetchImpl === 'function'
        ? options.fetchImpl
        : (...args) => fetch(...args);
      this.logger = options.logger || console;

      this.attachedRoots = new WeakSet();
      this.inflightControllers = new WeakMap();
      this.boundOnChange = this.onChange.bind(this);
    }

    attach(root = document) {
      if (!root) {
        return;
      }

      const eventRoot = this.resolveEventRoot(root);
      if (eventRoot && !this.attachedRoots.has(eventRoot)) {
        eventRoot.addEventListener('change', this.boundOnChange);
        this.attachedRoots.add(eventRoot);
      }

      this.scan(root);
    }

    detach(root = document) {
      if (!root) {
        return;
      }

      const eventRoot = this.resolveEventRoot(root);
      if (!eventRoot || !this.attachedRoots.has(eventRoot)) {
        return;
      }

      eventRoot.removeEventListener('change', this.boundOnChange);
      this.attachedRoots.delete(eventRoot);
    }

    scan(root = document) {
      const sources = [];
      if (root instanceof HTMLElement && this.isDependentSource(root)) {
        sources.push(root);
      }

      if (root.querySelectorAll) {
        root.querySelectorAll(this.sourceSelector()).forEach((el) => {
          if (el instanceof HTMLElement && this.isDependentSource(el)) {
            sources.push(el);
          }
        });
      }

      sources.forEach((source) => {
        source.dataset.stenDependentBound = 'true';
      });
    }

    sourceSelector() {
      return '[data-sten-component="dependent-field"], [data-options-target][data-options-url]';
    }

    isDependentSource(el) {
      if (!(el instanceof HTMLElement)) {
        return false;
      }

      const component = String(el.dataset.stenComponent || '');
      if (component.split(/\s+/).includes('dependent-field')) {
        return true;
      }

      return el.hasAttribute('data-options-target') && el.hasAttribute('data-options-url');
    }

    resolveEventRoot(root) {
      if (root === document || root === document.body || root === window) {
        return document;
      }

      if (root instanceof Document) {
        return root;
      }

      if (root instanceof HTMLElement) {
        return root;
      }

      return document;
    }

    async onChange(event) {
      const source = this.resolveSource(event.target);
      if (!source) {
        return;
      }

      const config = this.resolveConfig(source);
      if (!config || !config.endpoint || !config.sourceField || config.targetFields.length === 0) {
        return;
      }

      const scope = this.resolveScope(source);
      const targets = this.resolveTargets(scope, config.targetFields);
      if (targets.length === 0) {
        return;
      }

      const urlAndInit = this.buildRequest(source, scope, config);
      if (!urlAndInit) {
        return;
      }

      try {
        this.inflightControllers.get(source)?.abort();
      } catch {
        // no-op
      }

      const controller = new AbortController();
      this.inflightControllers.set(source, controller);
      urlAndInit.init.signal = controller.signal;

      const previousValues = new Map();
      targets.forEach((target) => {
        previousValues.set(target, String(target.value ?? ''));
        this.setLoadingState(target, true);
      });

      source.dispatchEvent(new CustomEvent('sten:dependent:beforeLoad', {
        bubbles: true,
        detail: {
          source,
          targets,
          endpoint: config.endpoint,
          url: urlAndInit.url,
          method: config.method,
        },
      }));

      source.dispatchEvent(new CustomEvent('dependent:beforeLoad', {
        bubbles: true,
        detail: {
          trigger: source,
          targets,
          endpoint: config.endpoint,
          url: urlAndInit.url,
          method: config.method,
        },
      }));

      try {
        const response = await this.fetchImpl(urlAndInit.url, urlAndInit.init);
        if (!response.ok) {
          throw new Error(`HTTP ${response.status}`);
        }

        const payload = await this.parseJsonPayload(response);
        const perTarget = this.resolvePerTargetPayloads(payload, targets, config);

        perTarget.forEach(({ target, spec }) => {
          const previousValue = previousValues.get(target) || '';
          const outcome = this.applyTargetOptions(target, spec, previousValue);

          source.dispatchEvent(new CustomEvent('sten:dependent:afterLoad', {
            bubbles: true,
            detail: {
              source,
              target,
              payload: spec,
              preserved: outcome.preserved,
              cleared: outcome.cleared,
            },
          }));

          source.dispatchEvent(new CustomEvent('dependent:afterLoad', {
            bubbles: true,
            detail: {
              trigger: source,
              target,
              data: spec,
              preserved: outcome.preserved,
              cleared: outcome.cleared,
            },
          }));

          if (target !== source && this.isDependentSource(target)) {
            target.dispatchEvent(new Event('change', { bubbles: true }));
          }
        });
      } catch (error) {
        if (error && error.name === 'AbortError') {
          return;
        }

        this.logger.error('DependentFieldBinding request failed:', error);

        targets.forEach((target) => {
          this.setErrorState(target);
        });

        source.dispatchEvent(new CustomEvent('sten:dependent:error', {
          bubbles: true,
          detail: {
            source,
            targets,
            error,
          },
        }));

        source.dispatchEvent(new CustomEvent('dependent:error', {
          bubbles: true,
          detail: {
            trigger: source,
            targets,
            error,
          },
        }));
      } finally {
        targets.forEach((target) => {
          this.setLoadingState(target, false);
        });
      }
    }

    resolveSource(target) {
      if (!(target instanceof HTMLElement)) {
        return null;
      }

      if (this.isDependentSource(target)) {
        return target;
      }

      return target.closest(this.sourceSelector());
    }

    resolveConfig(source) {
      const component = String(source.dataset.stenComponent || '');
      const isCanonical = component.split(/\s+/).includes('dependent-field');

      if (isCanonical) {
        const endpoint = String(source.dataset.stenEndpoint || '').trim();
        const sourceField = String(source.dataset.stenSourceField || source.getAttribute('name') || '').trim();
        const targetFields = this.parseList(source.dataset.stenTargetField || '');

        return {
          endpoint,
          sourceField,
          targetFields,
          passFields: this.parseList(source.dataset.stenPassFields || ''),
          method: String(source.dataset.stenMethod || 'GET').toUpperCase(),
          params: this.parseJsonObject(source.dataset.stenParams),
          emptyLabel: String(source.dataset.stenEmptyLabel || '-- none --'),
        };
      }

      return {
        endpoint: String(source.dataset.optionsUrl || '').trim(),
        sourceField: String(source.getAttribute('name') || '').trim(),
        targetFields: this.parseList(source.dataset.optionsTarget || ''),
        passFields: this.parseList(source.dataset.optionsPass || ''),
        method: String(source.dataset.optionsMethod || 'GET').toUpperCase(),
        params: this.parseJsonObject(source.dataset.optionsParams),
        emptyLabel: '-- none --',
      };
    }

    parseList(value) {
      return String(value || '')
        .split(',')
        .map((item) => item.trim())
        .filter(Boolean);
    }

    parseJsonObject(value) {
      if (!value) {
        return {};
      }

      try {
        const parsed = JSON.parse(value);
        return parsed && typeof parsed === 'object' && !Array.isArray(parsed) ? parsed : {};
      } catch {
        return {};
      }
    }

    resolveScope(source) {
      return source.closest('form, .modal, .modal-content') || document;
    }

    resolveTargets(scope, targetFields) {
      const targets = [];

      targetFields.forEach((targetField) => {
        const resolved = this.resolveTarget(scope, targetField);
        resolved.forEach((target) => {
          if (!targets.includes(target)) {
            targets.push(target);
          }
        });
      });

      return targets;
    }

    resolveTarget(scope, targetField) {
      if (!targetField) {
        return [];
      }

      const selectors = this.looksLikeSelector(targetField)
        ? [targetField]
        : [
          `[name="${this.escapeAttributeValue(targetField)}"]`,
          `#${this.cssEscape(targetField)}`,
        ];

      const results = [];
      selectors.forEach((selector) => {
        const local = this.query(scope, selector);
        if (local.length) {
          local.forEach((el) => {
            if (el instanceof HTMLElement && !results.includes(el)) {
              results.push(el);
            }
          });
          return;
        }

        this.query(document, selector).forEach((el) => {
          if (el instanceof HTMLElement && !results.includes(el)) {
            results.push(el);
          }
        });
      });

      return results;
    }

    query(root, selector) {
      try {
        if (root && root.querySelectorAll) {
          return Array.from(root.querySelectorAll(selector));
        }
      } catch {
        // no-op
      }

      return [];
    }

    looksLikeSelector(value) {
      return /[#.\[\]>\s:]/.test(value);
    }

    buildRequest(source, scope, config) {
      const sourceValue = String(source.value ?? '');
      let url = String(config.endpoint || '').replace(':value', encodeURIComponent(sourceValue));
      if (!url) {
        return null;
      }

      const params = {
        ...config.params,
      };

      params[config.sourceField] = sourceValue;

      config.passFields.forEach((fieldName) => {
        const element = this.resolveTarget(scope, fieldName)[0];
        if (!element) {
          return;
        }

        params[fieldName] = String(element.value ?? '');
      });

      const method = config.method || 'GET';
      const headers = {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json',
      };

      if (this.csrfTokenProvider && method !== 'GET' && method !== 'HEAD') {
        this.csrfTokenProvider.applyToHeaders(headers, method);
      }

      if (method === 'GET' || method === 'HEAD') {
        const searchParams = new URLSearchParams();
        Object.entries(params).forEach(([key, value]) => {
          if (Array.isArray(value)) {
            value.forEach((item) => searchParams.append(key, String(item)));
            return;
          }

          searchParams.set(key, String(value ?? ''));
        });

        const queryString = searchParams.toString();
        if (queryString !== '') {
          url += (url.includes('?') ? '&' : '?') + queryString;
        }

        return {
          url,
          init: {
            method,
            headers,
            credentials: 'same-origin',
          },
        };
      }

      headers['Content-Type'] = 'application/json';

      return {
        url,
        init: {
          method,
          headers,
          body: JSON.stringify(params),
          credentials: 'same-origin',
        },
      };
    }

    async parseJsonPayload(response) {
      const contentType = String(response.headers.get('content-type') || '').toLowerCase();
      if (!contentType.includes('application/json')) {
        throw new Error('Expected JSON response for dependent-field request.');
      }

      return await response.json();
    }

    resolvePerTargetPayloads(payload, targets, config) {
      if (Array.isArray(payload)) {
        return targets.map((target) => {
          const match = payload.find((item) => this.itemTargetsElement(item, target));
          return {
            target,
            spec: this.normalizePayloadSpec(match && match.spec ? match.spec : match, config),
          };
        });
      }

      if (payload && Array.isArray(payload.targets)) {
        return targets.map((target) => {
          const match = payload.targets.find((item) => this.itemTargetsElement(item, target));
          return {
            target,
            spec: this.normalizePayloadSpec(match && match.spec ? match.spec : match, config),
          };
        });
      }

      return targets.map((target) => ({
        target,
        spec: this.normalizePayloadSpec(payload, config),
      }));
    }

    itemTargetsElement(item, element) {
      if (!item || typeof item !== 'object') {
        return false;
      }

      const target = String(item.target || '').trim();
      if (target === '') {
        return false;
      }

      if (target.startsWith('#') && element.id) {
        return target.slice(1) === element.id;
      }

      return target === element.getAttribute('name');
    }

    normalizePayloadSpec(payload, config) {
      const spec = payload && typeof payload === 'object' && !Array.isArray(payload)
        ? payload
        : {};

      return {
        type: String(spec.type || 'select'),
        options: this.normalizeOptions(spec.options || spec.items || []),
        value: spec.value ?? null,
        empty: String(spec.empty || config.emptyLabel || '-- none --'),
      };
    }

    normalizeOptions(options) {
      if (Array.isArray(options)) {
        return options
          .map((option) => {
            if (option && typeof option === 'object' && !Array.isArray(option)) {
              return {
                value: String(option.value ?? ''),
                label: String(option.label ?? option.text ?? option.value ?? ''),
                disabled: Boolean(option.disabled),
                attributes: option.attributes && typeof option.attributes === 'object'
                  ? option.attributes
                  : {},
              };
            }

            return {
              value: String(option ?? ''),
              label: String(option ?? ''),
              disabled: false,
              attributes: {},
            };
          })
          .filter((option) => option.value !== '' || option.label !== '');
      }

      if (options && typeof options === 'object') {
        return Object.entries(options).map(([value, label]) => ({
          value: String(value),
          label: String(label),
          disabled: false,
          attributes: {},
        }));
      }

      return [];
    }

    applyTargetOptions(target, spec, previousValue) {
      if (!(target instanceof HTMLSelectElement)) {
        target.dataset.stenDependentState = 'ready';
        return { preserved: false, cleared: false };
      }

      const fragment = document.createDocumentFragment();
      const emptyOption = document.createElement('option');
      emptyOption.value = '';
      emptyOption.textContent = spec.empty;
      fragment.appendChild(emptyOption);

      const values = new Set(['']);
      spec.options.forEach((optionSpec) => {
        const option = document.createElement('option');
        option.value = optionSpec.value;
        option.textContent = optionSpec.label;
        option.disabled = optionSpec.disabled;

        Object.entries(optionSpec.attributes || {}).forEach(([key, value]) => {
          option.setAttribute(key, String(value));
        });

        values.add(optionSpec.value);
        fragment.appendChild(option);
      });

      target.replaceChildren(fragment);

      const explicitValue = spec.value === null || spec.value === undefined
        ? null
        : String(spec.value);
      const desiredValue = explicitValue !== null ? explicitValue : String(previousValue || '');
      const preserved = desiredValue !== '' && desiredValue === String(previousValue || '') && values.has(desiredValue);
      const cleared = desiredValue !== '' && !values.has(desiredValue);

      target.value = values.has(desiredValue) ? desiredValue : '';
      target.dataset.stenDependentState = 'ready';
      target.classList.remove('is-invalid');

      return { preserved, cleared };
    }

    setLoadingState(target, isLoading) {
      if (!(target instanceof HTMLElement)) {
        return;
      }

      if (isLoading) {
        target.dataset.stenDependentWasDisabled = target.hasAttribute('disabled') ? '1' : '0';
        target.setAttribute('aria-busy', 'true');
        target.classList.add('is-loading');
        target.dataset.stenDependentState = 'loading';
        target.setAttribute('disabled', 'disabled');

        return;
      }

      target.removeAttribute('aria-busy');
      target.classList.remove('is-loading');
      if (target.dataset.stenDependentWasDisabled === '0') {
        target.removeAttribute('disabled');
      }
      delete target.dataset.stenDependentWasDisabled;
    }

    setErrorState(target) {
      if (!(target instanceof HTMLElement)) {
        return;
      }

      target.dataset.stenDependentState = 'error';
      target.classList.add('is-invalid');

      if (target instanceof HTMLSelectElement) {
        const currentOptions = Array.from(target.options || []);
        if (currentOptions.length === 0) {
          const unavailable = document.createElement('option');
          unavailable.value = '';
          unavailable.textContent = '-- unavailable --';
          target.appendChild(unavailable);
        }
      }
    }

    escapeAttributeValue(value) {
      return String(value).replace(/"/g, '\\"');
    }

    cssEscape(value) {
      if (window.CSS && typeof window.CSS.escape === 'function') {
        return window.CSS.escape(value);
      }

      return String(value).replace(/[^a-zA-Z0-9_-]/g, '\\$&');
    }
  }

  window.DependentFieldBinding = DependentFieldBinding;
})();
