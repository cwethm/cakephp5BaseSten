/**
 * StenPlayground: exemplar bindings for DOMMutationBinder.
 *
 * Each exemplar is a plain function `bind(element)` keyed by a CSS selector.
 * Load this file after DOMMutationBinder.js:
 *  - before DOMContentLoaded, the selectors are added to DOMMutationBinder.handlers,
 *    which init() copies into the ComponentRegistry;
 *  - after init(), they are registered on the live ComponentRegistry and the page is rescanned.
 * Elements inserted later (fragments, templates, innerHTML) are bound by the binder's
 * MutationObserver. The registry binds each element once per selector.
 */
(function () {
  'use strict';

  let idSequence = 0;
  const nextId = (prefix) => `${prefix}-${++idSequence}`;

  const emit = (element, name, detail) => {
    element.dispatchEvent(new CustomEvent(`sten:play:${name}`, { bubbles: true, detail }));
  };

  /**
   * Counter: buttons change a number inside bounds.
   * <div data-play="counter" data-play-min="0" data-play-max="10" data-play-step="1">
   *   <button type="button" data-play-dec>-</button>
   *   <output data-play-value>0</output>
   *   <button type="button" data-play-inc>+</button>
   * </div>
   */
  function bindCounter(root) {
    const output = root.querySelector('[data-play-value]');
    const dec = root.querySelector('[data-play-dec]');
    const inc = root.querySelector('[data-play-inc]');
    if (!output || !dec || !inc) {
      return;
    }

    const min = Number(root.dataset.playMin ?? Number.NEGATIVE_INFINITY);
    const max = Number(root.dataset.playMax ?? Number.POSITIVE_INFINITY);
    const step = Number(root.dataset.playStep ?? 1) || 1;
    let value = Number(output.textContent.trim()) || 0;

    const render = () => {
      output.textContent = String(value);
      dec.disabled = value - step < min;
      inc.disabled = value + step > max;
    };

    const change = (delta) => {
      const next = value + delta;
      if (next < min || next > max) {
        return;
      }
      value = next;
      render();
      emit(root, 'counter', { value });
    };

    dec.addEventListener('click', () => change(-step));
    inc.addEventListener('click', () => change(step));
    output.setAttribute('aria-live', 'polite');
    render();
  }

  /**
   * Character count: polite remaining-character status for an input or textarea with maxlength.
   * <textarea data-play="char-count" maxlength="140"></textarea>
   */
  function bindCharCount(field) {
    const max = Number(field.getAttribute('maxlength'));
    if (!max) {
      return;
    }

    const status = document.createElement('div');
    status.id = field.id ? `${field.id}-count` : nextId('play-count');
    status.className = 'form-text';
    status.setAttribute('aria-live', 'polite');
    field.insertAdjacentElement('afterend', status);

    const described = (field.getAttribute('aria-describedby') || '').split(/\s+/).filter(Boolean);
    described.push(status.id);
    field.setAttribute('aria-describedby', described.join(' '));

    const render = () => {
      const left = max - [...field.value].length;
      status.textContent = `${left} of ${max} characters left`;
      status.classList.toggle('text-danger', left <= Math.ceil(max * 0.1));
    };

    field.addEventListener('input', render);
    render();
  }

  /**
   * Disclosure: a button shows and hides the panel named by aria-controls.
   * Without JavaScript the panel stays visible; the binding hides it on bind.
   * <button type="button" data-play="disclosure" aria-controls="panel-1">Details</button>
   * <div id="panel-1">...</div>
   */
  function bindDisclosure(button) {
    const panel = document.getElementById(button.getAttribute('aria-controls') || '');
    if (!panel) {
      return;
    }

    const set = (open) => {
      button.setAttribute('aria-expanded', open ? 'true' : 'false');
      panel.hidden = !open;
    };

    set(button.dataset.playOpen === 'true');
    button.addEventListener('click', () => {
      const open = button.getAttribute('aria-expanded') !== 'true';
      set(open);
      emit(button, 'disclosure', { open });
    });
  }

  /**
   * Repeater: clones a <template> into a list. Clones may contain other exemplars;
   * the binder's MutationObserver binds them, so the repeater never binds children itself.
   * <div data-play="repeater">
   *   <ul data-play-list></ul>
   *   <template data-play-template><li>... <button type="button" data-play-remove>Remove</button></li></template>
   *   <button type="button" data-play-add>Add</button>
   * </div>
   * Inside the template, the token __ID__ is replaced with a unique id per clone.
   */
  function bindRepeater(root) {
    const list = root.querySelector('[data-play-list]');
    const template = root.querySelector('template[data-play-template]');
    const add = root.querySelector('[data-play-add]');
    if (!list || !template || !add) {
      return;
    }

    add.addEventListener('click', () => {
      const id = nextId('play-item');
      const html = template.innerHTML.replaceAll('__ID__', id);
      const holder = document.createElement('div');
      holder.innerHTML = html.trim();
      const item = holder.firstElementChild;
      if (!item) {
        return;
      }
      list.appendChild(item);
      const focusable = item.querySelector('input, select, textarea, button');
      if (focusable) {
        focusable.focus();
      }
      emit(root, 'repeater', { action: 'add', id, count: list.children.length });
    });

    list.addEventListener('click', (event) => {
      const remove = event.target.closest('[data-play-remove]');
      if (!remove || !list.contains(remove)) {
        return;
      }
      const item = remove.closest('[data-play-list] > *');
      if (!item) {
        return;
      }
      item.remove();
      add.focus();
      emit(root, 'repeater', { action: 'remove', count: list.children.length });
    });
  }

  /**
   * Live filter: an input hides list items whose text does not contain the query.
   * <input type="search" data-play="live-filter" data-play-target="#people">
   * <ul id="people"><li data-play-filter-item>Ada</li>...</ul>
   */
  function bindLiveFilter(input) {
    const target = document.querySelector(input.dataset.playTarget || '');
    if (!target) {
      return;
    }

    const status = document.createElement('div');
    status.className = 'form-text';
    status.setAttribute('role', 'status');
    input.insertAdjacentElement('afterend', status);

    const normalize = (text) => text.normalize('NFKD').replace(/\p{M}/gu, '').toLowerCase().trim();

    const apply = () => {
      const items = [...target.querySelectorAll('[data-play-filter-item]')];
      const query = normalize(input.value);
      let shown = 0;
      items.forEach((item) => {
        const match = query === '' || normalize(item.textContent).includes(query);
        item.hidden = !match;
        if (match) {
          shown += 1;
        }
      });
      status.textContent = `${shown} of ${items.length} shown`;
    };

    input.addEventListener('input', apply);
    apply();
  }

  const bindings = {
    '[data-play="counter"]': bindCounter,
    '[data-play="char-count"]': bindCharCount,
    '[data-play="disclosure"]': bindDisclosure,
    '[data-play="repeater"]': bindRepeater,
    '[data-play="live-filter"]': bindLiveFilter,
  };

  function register(binder) {
    if (!binder) {
      return false;
    }

    const registry = binder.componentRegistry;
    Object.entries(bindings).forEach(([selector, bind]) => {
      if (binder.handlers && !binder.handlers[selector]) {
        binder.handlers[selector] = bind;
      }
      if (registry && !registry.bindings.some((entry) => entry.key === selector)) {
        registry.registerBinding({ key: selector, selector, bind });
      }
    });

    if (registry && typeof binder.processElement === 'function') {
      binder.processElement(document.body);
    }

    return true;
  }

  window.StenPlayground = { bindings, register };

  if (typeof DOMMutationBinder !== 'undefined') {
    register(DOMMutationBinder); // eslint-disable-line no-undef
  }
})();
