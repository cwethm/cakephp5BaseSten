/**
 * StenPlayground: exemplar bindings for DOMMutationBinder (development only).
 *
 * Lifecycle
 * - Each exemplar is a ComponentRegistry binding `{ key, selector, bind, unbind }`.
 *   Listeners use one AbortController per element and binding, so unbind() removes them all.
 * - DOMMutationBinder.init() rebuilds the registry from `handlers` and drops `unbind`.
 *   This file therefore adds the selectors to `handlers` (so init binds them) and, once init
 *   has run, upgrades the registry entries to the full binding objects.
 * - The binder's observer only handles added nodes. Until it handles removals, this file
 *   observes removed nodes and calls `componentRegistry.unbindTree()` on nodes that left the
 *   document (moved nodes are still connected and are skipped).
 *
 * Exemplars: counter, char-count, lazy-details, repeater, live-filter.
 */
(function () {
  'use strict';

  const stats = { bound: 0, unbound: 0 };
  const controllers = new WeakMap();
  let idSequence = 0;
  const nextId = (prefix) => `${prefix}-${++idSequence}`;

  const emit = (element, name, detail) => {
    element.dispatchEvent(new CustomEvent(`sten:play:${name}`, { bubbles: true, detail }));
  };

  const srOnly = (tag = 'div') => {
    const node = document.createElement(tag);
    node.className = 'visually-hidden';
    node.setAttribute('aria-live', 'polite');
    return node;
  };

  const debounce = (fn, ms) => {
    let timer = null;
    return (...args) => {
      clearTimeout(timer);
      timer = setTimeout(() => fn(...args), ms);
    };
  };

  function makeBinding(key, setup) {
    return {
      key,
      selector: key,
      bind(element) {
        const controller = new AbortController();
        let perElement = controllers.get(element);
        if (!perElement) {
          perElement = new Map();
          controllers.set(element, perElement);
        }
        perElement.set(key, controller);
        stats.bound += 1;
        setup(element, controller.signal);
      },
      unbind(element) {
        const perElement = controllers.get(element);
        const controller = perElement && perElement.get(key);
        if (!controller) {
          return;
        }
        controller.abort();
        perElement.delete(key);
        stats.unbound += 1;
      },
    };
  }

  /**
   * Counter: a real number input with step buttons. The input is the source of truth,
   * so it submits with the form and FormDirtyState sees it. Without JavaScript the
   * buttons stay hidden and the number input works on its own.
   * <div data-play="counter">
   *   <label for="qty">Quantity</label>
   *   <button type="button" data-play-dec hidden>-</button>
   *   <input id="qty" name="qty" type="number" min="0" max="5" step="1" value="2">
   *   <button type="button" data-play-inc hidden>+</button>
   * </div>
   */
  function setupCounter(root, signal) {
    const input = root.querySelector('input[type="number"]');
    const dec = root.querySelector('[data-play-dec]');
    const inc = root.querySelector('[data-play-inc]');
    if (!input || !dec || !inc) {
      return;
    }

    const label = root.querySelector(`label[for="${input.id}"]`);
    const name = label ? label.textContent.trim() : 'Value';
    const live = srOnly();
    root.appendChild(live);
    const announce = debounce(() => {
      live.textContent = `${name} ${input.value}`;
    }, 600);

    const bounds = () => ({
      min: input.min === '' ? Number.NEGATIVE_INFINITY : Number(input.min),
      max: input.max === '' ? Number.POSITIVE_INFINITY : Number(input.max),
    });

    const sync = () => {
      const { min, max } = bounds();
      const value = Number(input.value);
      dec.disabled = !(value > min);
      inc.disabled = !(value < max);
    };

    const step = (direction) => {
      const before = input.value;
      if (direction > 0) {
        input.stepUp();
      } else {
        input.stepDown();
      }
      if (input.value === before) {
        return;
      }
      input.dispatchEvent(new Event('input', { bubbles: true }));
      input.dispatchEvent(new Event('change', { bubbles: true }));
      announce();
      emit(root, 'counter', { value: Number(input.value) });
    };

    dec.hidden = false;
    inc.hidden = false;
    dec.addEventListener('click', () => step(-1), { signal });
    inc.addEventListener('click', () => step(1), { signal });
    input.addEventListener('input', sync, { signal });
    signal.addEventListener('abort', () => {
      live.remove();
      dec.hidden = true;
      inc.hidden = true;
    });
    sync();
  }

  /**
   * Character count by graphemes (what a person sees as one character), not UTF-16 units.
   * Native maxlength is not used: it counts UTF-16 code units and truncates early for
   * combining marks and emoji. The server must apply the same rule (PHP: grapheme_strlen).
   * The visible count updates on every keystroke but is not a live region; a hidden live
   * region speaks only when a threshold is crossed (low, at the limit, over the limit).
   * <textarea data-play="char-count" data-play-max-graphemes="40"></textarea>
   */
  const segmenter = typeof Intl !== 'undefined' && Intl.Segmenter
    ? new Intl.Segmenter(undefined, { granularity: 'grapheme' })
    : null;
  const graphemeLength = (text) => (segmenter ? [...segmenter.segment(text)].length : [...text].length);

  function setupCharCount(field, signal) {
    const max = Number(field.dataset.playMaxGraphemes);
    if (!max) {
      return;
    }

    const status = document.createElement('div');
    status.id = field.id ? `${field.id}-count` : nextId('play-count');
    status.className = 'form-text';
    const live = srOnly();
    field.insertAdjacentElement('afterend', status);
    status.insertAdjacentElement('afterend', live);

    const described = (field.getAttribute('aria-describedby') || '').split(/\s+/).filter(Boolean);
    if (!described.includes(status.id)) {
      described.push(status.id);
    }
    field.setAttribute('aria-describedby', described.join(' '));

    const lowAt = Math.max(1, Math.ceil(max * 0.2));
    let band = null;

    const render = () => {
      const left = max - graphemeLength(field.value);
      const over = left < 0;
      status.textContent = over
        ? `${-left} ${-left === 1 ? 'character' : 'characters'} over the limit of ${max}`
        : `${left} of ${max} characters left`;
      status.classList.toggle('text-danger', over || left <= lowAt);
      if (over) {
        field.setAttribute('aria-invalid', 'true');
      } else {
        field.removeAttribute('aria-invalid');
      }

      const nextBand = over ? 'over' : left === 0 ? 'full' : left <= lowAt ? 'low' : 'ok';
      if (band !== null && nextBand !== band && nextBand !== 'ok') {
        live.textContent = status.textContent;
      }
      band = nextBand;
    };

    field.addEventListener('input', render, { signal });
    signal.addEventListener('abort', () => {
      status.remove();
      live.remove();
      field.setAttribute('aria-describedby',
        described.filter((id) => id !== status.id).join(' '));
      if (field.getAttribute('aria-describedby') === '') {
        field.removeAttribute('aria-describedby');
      }
    });
    render();
  }

  /**
   * Lazy details: native <details>/<summary> that loads its body from the server the first
   * time it opens, through FragmentUpdater (target allowlist and sanitizing apply). Static
   * disclosures should use plain <details> and need no binding. The body holds a normal link
   * to the same URL, so the content stays reachable without JavaScript.
   * <details data-play="lazy-details" data-play-src="/play/fragments/advanced.html">
   *   <summary>Advanced fields</summary>
   *   <div id="adv-body"><a href="/play/fragments/advanced.html">Open advanced fields</a></div>
   * </details>
   */
  function setupLazyDetails(details, signal) {
    const src = details.dataset.playSrc;
    const body = details.querySelector(':scope > summary + *');
    if (!src || !body) {
      return;
    }
    if (!body.id) {
      body.id = nextId('play-lazy');
    }
    const target = `#${body.id}`;
    let state = 'idle';

    const updater = () => {
      if (typeof DOMMutationBinder !== 'undefined' && DOMMutationBinder.fragmentUpdater) { // eslint-disable-line no-undef
        return DOMMutationBinder.fragmentUpdater; // eslint-disable-line no-undef
      }
      if (window.FragmentUpdater) {
        return new window.FragmentUpdater();
      }
      // Standalone fallback: same rules as the hardened FragmentUpdater (allowlist, no scripts,
      // no on* attributes, no javascript:/vbscript: URLs).
      return {
        applyFragment(fragment, context) {
          if (!(context.allowedTargets || []).includes(fragment.target)) {
            throw new Error(`Undeclared fragment target: ${fragment.target}`);
          }
          const el = document.querySelector(fragment.target);
          const tpl = document.createElement('template');
          tpl.innerHTML = fragment.html;
          tpl.content.querySelectorAll('script').forEach((node) => node.remove());
          tpl.content.querySelectorAll('*').forEach((node) => {
            [...node.attributes].forEach((attr) => {
              const value = attr.value.replace(/[\u0000-\u0020]/g, '').toLowerCase();
              if (/^on/i.test(attr.name) || /^(javascript|vbscript):/.test(value)) {
                node.removeAttribute(attr.name);
              }
            });
          });
          el.replaceChildren(tpl.content);
        },
      };
    };

    // Only 'idle' loads. A failure waits for the Retry button: browsers also fire `toggle`
    // for a <details> that starts open, which must not silently retry or hide the error.
    const load = async () => {
      if (state !== 'idle') {
        return;
      }
      state = 'loading';
      body.setAttribute('aria-busy', 'true');
      body.textContent = 'Loading…';
      try {
        const response = await fetch(src, {
          headers: { 'X-Sten-Response-Mode': 'fragment', Accept: 'text/html' },
          credentials: 'same-origin',
          signal,
        });
        if (!response.ok || response.redirected) {
          throw new Error(`HTTP ${response.status}`);
        }
        const html = await response.text();
        const fu = updater();
        if (!fu) {
          throw new Error('FragmentUpdater unavailable');
        }
        fu.applyFragment({ key: 'lazy-details', target, mode: 'replace-inner', html }, { allowedTargets: [target] });
        state = 'loaded';
        emit(details, 'lazy-details', { state, src });
      } catch (error) {
        if (signal.aborted) {
          return;
        }
        state = 'failed';
        body.textContent = 'These fields could not be loaded. ';
        const retry = document.createElement('button');
        retry.type = 'button';
        retry.className = 'btn btn-link p-0 align-baseline';
        retry.textContent = 'Try again';
        retry.addEventListener('click', () => {
          state = 'idle';
          load();
        }, { signal });
        body.appendChild(retry);
        retry.focus();
        emit(details, 'lazy-details', { state, src, error: String(error.message || error) });
      } finally {
        body.removeAttribute('aria-busy');
      }
    };

    details.addEventListener('toggle', () => {
      if (details.open) {
        load();
      }
    }, { signal });
    if (details.open) {
      load();
    }
  }

  /**
   * Repeater for UI lists that are NOT inside a FormProtection-signed form: fields added in the
   * browser are not in the signed field list, so a protected form rejects them (HTTP 400).
   * Child records (representations, senses, examples) use server-rendered rows and modal edit.
   * Every __ID__ in the template is replaced per clone, so id, for, aria-describedby and
   * aria-labelledby stay paired. Bindings inside clones are applied by the binder's observer.
   * <div data-play="repeater">
   *   <ul data-play-list></ul>
   *   <template data-play-template><li>... <button type="button" data-play-remove>Remove</button></li></template>
   *   <button type="button" data-play-add>Add</button>
   * </div>
   */
  function setupRepeater(root, signal) {
    const list = root.querySelector('[data-play-list]');
    const template = root.querySelector('template[data-play-template]');
    const add = root.querySelector('[data-play-add]');
    if (!list || !template || !add) {
      return;
    }

    const live = srOnly();
    root.appendChild(live);
    const say = (text) => {
      live.textContent = text;
    };
    const count = () => list.children.length;

    add.addEventListener('click', () => {
      const id = nextId('play-item');
      const holder = document.createElement('template');
      holder.innerHTML = template.innerHTML.replaceAll('__ID__', id).trim();
      const item = holder.content.firstElementChild;
      if (!item) {
        return;
      }
      list.appendChild(item);
      const focusable = item.querySelector('input, select, textarea, button');
      if (focusable) {
        focusable.focus();
      }
      say(`Item added. ${count()} ${count() === 1 ? 'item' : 'items'}.`);
      emit(root, 'repeater', { action: 'add', id, count: count() });
    }, { signal });

    list.addEventListener('click', (event) => {
      const remove = event.target.closest('[data-play-remove]');
      if (!remove || !list.contains(remove)) {
        return;
      }
      const item = [...list.children].find((child) => child.contains(remove));
      if (!item) {
        return;
      }
      item.remove();
      add.focus();
      say(`Item removed. ${count()} ${count() === 1 ? 'item' : 'items'}.`);
      emit(root, 'repeater', { action: 'remove', count: count() });
    }, { signal });

    signal.addEventListener('abort', () => live.remove());
  }

  /**
   * Live filter for short lists already on the page. Paginated or large collections must use
   * server-side search (GET), since items that are not rendered cannot be filtered here.
   * Folding: Unicode decomposition removes combining marks (ā á ǎ à -> a); letters that do not
   * decompose use FOLD plus optional per-list extras in data-play-fold (JSON object).
   * <input type="search" data-play="live-filter" data-play-target="#people" data-play-fold='{"ʔ":"\'"}'>
   * <ul id="people"><li data-play-filter-item>Ada</li>...</ul>
   */
  const FOLD = {
    ł: 'l', đ: 'd', ð: 'd', ø: 'o', ŋ: 'n', ħ: 'h', ŧ: 't', ı: 'i',
    ß: 'ss', æ: 'ae', œ: 'oe', þ: 'th', ɛ: 'e', ɔ: 'o',
  };

  function makeFolder(extra) {
    const map = { ...FOLD, ...extra };
    const keys = Object.keys(map).sort((a, b) => b.length - a.length).map((k) => k.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'));
    const pattern = keys.length ? new RegExp(keys.join('|'), 'gu') : null;
    return (text) => {
      let out = text.toLowerCase().normalize('NFKD').replace(/\p{M}/gu, '');
      if (pattern) {
        out = out.replace(pattern, (ch) => map[ch]);
      }
      return out.trim();
    };
  }

  function setupLiveFilter(input, signal) {
    const target = document.querySelector(input.dataset.playTarget || '');
    if (!target) {
      return;
    }

    let extra = {};
    try {
      extra = input.dataset.playFold ? JSON.parse(input.dataset.playFold) : {};
    } catch (error) {
      console.warn('[StenPlayground] data-play-fold must be a JSON object', error);
    }
    const fold = makeFolder(extra);

    const status = document.createElement('div');
    status.className = 'form-text';
    status.setAttribute('role', 'status');
    input.insertAdjacentElement('afterend', status);

    const apply = () => {
      const items = [...target.querySelectorAll('[data-play-filter-item]')];
      const query = fold(input.value);
      let shown = 0;
      items.forEach((item) => {
        if (item.dataset.playFolded === undefined) {
          item.dataset.playFolded = fold(item.textContent);
        }
        const match = query === '' || item.dataset.playFolded.includes(query);
        item.hidden = !match;
        shown += match ? 1 : 0;
      });
      status.textContent = `${shown} of ${items.length} shown`;
    };

    const delay = Number(input.dataset.playDebounce ?? 120);
    input.addEventListener('input', delay > 0 ? debounce(apply, delay) : apply, { signal });
    signal.addEventListener('abort', () => status.remove());
    apply();
  }

  const bindings = [
    makeBinding('[data-play="counter"]', setupCounter),
    makeBinding('[data-play="char-count"]', setupCharCount),
    makeBinding('[data-play="lazy-details"]', setupLazyDetails),
    makeBinding('[data-play="repeater"]', setupRepeater),
    makeBinding('[data-play="live-filter"]', setupLiveFilter),
  ];

  const observed = new WeakSet();

  function observeRemovals(registry) {
    if (observed.has(registry) || typeof MutationObserver === 'undefined' || !document.body) {
      return;
    }
    observed.add(registry);
    new MutationObserver((mutations) => {
      mutations.forEach((mutation) => {
        mutation.removedNodes.forEach((node) => {
          if (node.nodeType === Node.ELEMENT_NODE && !node.isConnected) {
            registry.unbindTree(node);
          }
        });
      });
    }).observe(document.body, { childList: true, subtree: true });
  }

  function register(binder) {
    if (!binder) {
      return false;
    }

    bindings.forEach((binding) => {
      if (binder.handlers && !binder.handlers[binding.key]) {
        binder.handlers[binding.key] = binding.bind;
      }
    });

    const registry = binder.componentRegistry;
    if (!registry) {
      return true;
    }

    bindings.forEach((binding) => {
      const index = registry.bindings.findIndex((entry) => entry.key === binding.key);
      if (index === -1) {
        registry.registerBinding(binding);
      } else {
        registry.bindings[index] = binding;
      }
    });
    observeRemovals(registry);
    if (typeof binder.processElement === 'function') {
      binder.processElement(document.body);
    }

    return true;
  }

  /**
   * Standalone mode: when DOMMutationBinder is not on the page (e.g. the demo opened from disk),
   * run the same bindings on a minimal registry and an added-nodes observer, so the exemplars
   * still work. With the real binder present this is never used.
   */
  function createStandaloneBinder() {
    const registry = window.ComponentRegistry ? new window.ComponentRegistry() : {
      bindings: [],
      boundMap: new WeakMap(),
      registerBinding(binding) {
        this.bindings.push(binding);
      },
      scan(root) {
        const scanRoot = root && root.nodeType === Node.ELEMENT_NODE ? root : document.body;
        this.bindings.forEach((binding) => {
          const matches = [...scanRoot.querySelectorAll(binding.selector)];
          if (scanRoot.matches && scanRoot.matches(binding.selector)) {
            matches.unshift(scanRoot);
          }
          matches.forEach((el) => {
            const keys = this.boundMap.get(el) || new Set();
            if (!keys.has(binding.key)) {
              binding.bind(el);
              keys.add(binding.key);
              this.boundMap.set(el, keys);
            }
          });
        });
      },
      unbindTree(root) {
        const nodes = root.querySelectorAll ? [root, ...root.querySelectorAll('*')] : [root];
        nodes.forEach((el) => {
          const keys = this.boundMap.get(el);
          if (!keys) {
            return;
          }
          this.bindings.forEach((binding) => {
            if (keys.has(binding.key) && binding.unbind) {
              binding.unbind(el);
            }
          });
          this.boundMap.delete(el);
        });
      },
    };

    const binder = {
      handlers: {},
      componentRegistry: registry,
      processElement(el) {
        registry.scan(el);
      },
    };
    new MutationObserver((mutations) => {
      mutations.forEach((mutation) => mutation.addedNodes.forEach((node) => {
        if (node.nodeType === Node.ELEMENT_NODE) {
          binder.processElement(node);
        }
      }));
    }).observe(document.body, { childList: true, subtree: true });

    return binder;
  }

  const api = { bindings, register, stats, graphemeLength, makeFolder, mode: 'pending', binder: null };
  api.rescan = () => api.binder && api.binder.processElement(document.body);
  window.StenPlayground = api;

  const hasBinder = typeof DOMMutationBinder !== 'undefined'; // eslint-disable-line no-undef

  const start = () => {
    if (hasBinder) {
      api.binder = DOMMutationBinder; // eslint-disable-line no-undef
      api.mode = DOMMutationBinder.componentRegistry ? 'DOMMutationBinder' : 'DOMMutationBinder (legacy handlers)'; // eslint-disable-line no-undef
    } else {
      api.binder = createStandaloneBinder();
      api.mode = 'standalone (DOMMutationBinder not loaded)';
    }
    register(api.binder);
    document.dispatchEvent(new CustomEvent('sten:play:ready', { detail: { mode: api.mode } }));
  };

  // Set window.StenPlaygroundManual = true before loading to skip auto-start and call
  // StenPlayground.register(yourBinder) yourself (used by the unit tests).
  if (window.StenPlaygroundManual === true) {
    api.mode = 'manual';
    return;
  }
  if (hasBinder) {
    register(DOMMutationBinder); // eslint-disable-line no-undef
  }
  if (document.readyState === 'loading') {
    // Runs after the binder's own DOMContentLoaded handler (registered earlier), i.e. after init().
    document.addEventListener('DOMContentLoaded', start);
  } else {
    start();
  }
})();
