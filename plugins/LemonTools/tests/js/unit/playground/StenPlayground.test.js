import { afterEach, beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../helpers/loadBrowserScript.js';

const tick = () => new Promise((resolve) => setTimeout(resolve, 0));

describe('StenPlayground exemplars', () => {
  let binder;
  let observer;
  let previousFetch;

  beforeEach(async () => {
    previousFetch = globalThis.fetch;
    window.StenPlaygroundManual = true;
    await loadBrowserScript('webroot/js/core/ComponentRegistry.js');
    await loadBrowserScript('webroot/js/core/FragmentUpdater.js');
    await loadBrowserScript('webroot/js/playground/StenPlayground.js');

    const registry = new window.ComponentRegistry();
    binder = {
      handlers: {},
      componentRegistry: registry,
      processElement(el) {
        registry.scan(el);
      },
    };
    observer = new MutationObserver((mutations) => {
      mutations.forEach((m) => m.addedNodes.forEach((n) => {
        if (n.nodeType === Node.ELEMENT_NODE) {
          binder.processElement(n);
        }
      }));
    });
    observer.observe(document.body, { childList: true, subtree: true });
  });

  afterEach(() => {
    observer.disconnect();
    globalThis.fetch = previousFetch;
    vi.useRealTimers();
  });

  const counterHtml = (value = 1, max = 2) => `
    <div data-play="counter">
      <label for="q">Quantity</label>
      <button type="button" data-play-dec hidden>-</button>
      <input id="q" type="number" min="0" max="${max}" step="1" value="${value}">
      <button type="button" data-play-inc hidden>+</button>
    </div>`;

  test('registry entries carry unbind, and rescans never bind twice', () => {
    document.body.innerHTML = counterHtml(0, 5);
    window.StenPlayground.register(binder);
    binder.processElement(document.body);
    binder.processElement(document.body);

    expect(binder.handlers['[data-play="counter"]']).toBeTypeOf('function');
    const entry = binder.componentRegistry.bindings.find((b) => b.key === '[data-play="counter"]');
    expect(entry.unbind).toBeTypeOf('function');

    document.querySelector('[data-play-inc]').click();
    expect(document.getElementById('q').value).toBe('1');
  });

  test('upgrades entries that init() registered without unbind', () => {
    document.body.innerHTML = counterHtml(0, 5);
    window.StenPlayground.register(binder);
    binder.componentRegistry.bindings = [];
    Object.entries(binder.handlers).forEach(([selector, bind]) => {
      binder.componentRegistry.registerBinding({ key: selector, selector, bind });
    });

    window.StenPlayground.register(binder);
    const entry = binder.componentRegistry.bindings.find((b) => b.key === '[data-play="counter"]');
    expect(entry.unbind).toBeTypeOf('function');
  });

  test('counter drives a real input, fires input events and respects bounds', () => {
    document.body.innerHTML = counterHtml(1, 2);
    window.StenPlayground.register(binder);
    const input = document.getElementById('q');
    const inc = document.querySelector('[data-play-inc]');
    const events = [];
    input.addEventListener('input', () => events.push(input.value));

    expect(inc.hidden).toBe(false);
    inc.click();
    expect(input.value).toBe('2');
    expect(events).toEqual(['2']);
    expect(inc.disabled).toBe(true);
    inc.click();
    expect(events).toEqual(['2']);
  });

  test('counter announcement is debounced', () => {
    vi.useFakeTimers();
    document.body.innerHTML = counterHtml(0, 5);
    window.StenPlayground.register(binder);
    const inc = document.querySelector('[data-play-inc]');
    const live = document.querySelector('[data-play="counter"] .visually-hidden');
    inc.click();
    inc.click();
    inc.click();
    expect(live.textContent).toBe('');
    vi.advanceTimersByTime(600);
    expect(live.textContent).toBe('Quantity 3');
  });

  test('char count measures graphemes, not UTF-16 units', () => {
    const value = 'a\u0304\u{1F44D}\u{1F3FD}';
    expect(value.length).toBe(6);
    expect(window.StenPlayground.graphemeLength(value)).toBe(2);

    document.body.innerHTML = `<textarea id="n" data-play="char-count" data-play-max-graphemes="5">${value}</textarea>`;
    window.StenPlayground.register(binder);
    expect(document.getElementById('n-count').textContent).toBe('3 of 5 characters left');
    expect(document.getElementById('n').getAttribute('aria-describedby')).toBe('n-count');
  });

  test('char count announces only when a threshold is crossed and marks over-limit', () => {
    document.body.innerHTML = '<textarea id="n" data-play="char-count" data-play-max-graphemes="10"></textarea>';
    window.StenPlayground.register(binder);
    const field = document.getElementById('n');
    const live = document.querySelector('#n-count + .visually-hidden');
    const type = (text) => {
      field.value = text;
      field.dispatchEvent(new Event('input'));
    };

    type('abc');
    expect(live.textContent).toBe('');
    type('abcdefghi');
    expect(live.textContent).toBe('1 of 10 characters left');
    live.textContent = '';
    type('abcdefgh');
    expect(live.textContent).toBe('');
    type('abcdefghijkl');
    expect(live.textContent).toBe('2 characters over the limit of 10');
    expect(field.getAttribute('aria-invalid')).toBe('true');
    type('abc');
    expect(field.hasAttribute('aria-invalid')).toBe(false);
  });

  test('lazy details loads once through FragmentUpdater and binds the inserted fields', async () => {
    globalThis.fetch = vi.fn(async () => ({
      ok: true,
      status: 200,
      redirected: false,
      text: async () => '<input id="g" data-play="char-count" data-play-max-graphemes="4"><script>window.__ran = true</script>',
    }));
    document.body.innerHTML = `
      <details data-play="lazy-details" data-play-src="/x.html">
        <summary>More</summary><div id="body"><a href="/x.html">Open</a></div>
      </details>`;
    window.StenPlayground.register(binder);
    const details = document.querySelector('details');

    details.open = true;
    details.dispatchEvent(new Event('toggle'));
    await tick();
    await tick();

    expect(globalThis.fetch).toHaveBeenCalledTimes(1);
    expect(globalThis.fetch.mock.calls[0][1].headers['X-Sten-Response-Mode']).toBe('fragment');
    expect(document.querySelector('#body script')).toBeNull();
    expect(window.__ran).toBeUndefined();
    expect(document.getElementById('g-count').textContent).toBe('4 of 4 characters left');

    details.dispatchEvent(new Event('toggle'));
    await tick();
    expect(globalThis.fetch).toHaveBeenCalledTimes(1);
  });

  test('lazy details failure keeps a retry and can recover', async () => {
    globalThis.fetch = vi.fn()
      .mockResolvedValueOnce({ ok: false, status: 503, redirected: false, text: async () => '' })
      .mockResolvedValueOnce({ ok: true, status: 200, redirected: false, text: async () => '<p id="ok">ok</p>' });
    document.body.innerHTML = `
      <details data-play="lazy-details" data-play-src="/x.html" open>
        <summary>More</summary><div id="body"></div>
      </details>`;
    window.StenPlayground.register(binder);
    await tick();
    await tick();

    const retry = document.querySelector('#body button');
    expect(document.getElementById('body').textContent).toContain('could not be loaded');
    expect(document.activeElement).toBe(retry);
    retry.click();
    await tick();
    await tick();
    expect(document.getElementById('ok')).not.toBeNull();
  });

  test('repeater keeps id, for and aria-describedby paired per clone and announces changes', async () => {
    document.body.innerHTML = `
      <div data-play="repeater">
        <ul data-play-list></ul>
        <template data-play-template><li><label for="__ID__-x">Name</label>
          <input id="__ID__-x" data-play="char-count" data-play-max-graphemes="5">
          <button type="button" data-play-remove>Remove</button></li></template>
        <button type="button" data-play-add>Add</button>
      </div>`;
    window.StenPlayground.register(binder);
    const add = document.querySelector('[data-play-add]');
    add.click();
    add.click();
    await tick();

    const inputs = [...document.querySelectorAll('[data-play-list] input')];
    expect(new Set(inputs.map((i) => i.id)).size).toBe(2);
    inputs.forEach((input) => {
      expect(input.closest('li').querySelector('label').htmlFor).toBe(input.id);
      expect(input.getAttribute('aria-describedby')).toBe(`${input.id}-count`);
      expect(document.getElementById(`${input.id}-count`)).not.toBeNull();
    });
    expect(document.querySelector('[data-play="repeater"] > .visually-hidden').textContent).toBe('Item added. 2 items.');

    document.querySelector('[data-play-remove]').click();
    expect(document.querySelectorAll('[data-play-list] > li')).toHaveLength(1);
    expect(document.activeElement).toBe(add);
  });

  test('removed elements are unbound; moved elements keep their bindings', async () => {
    document.body.innerHTML = `<div id="a">${counterHtml(0, 9)}</div><div id="b"></div>`;
    window.StenPlayground.register(binder);
    const before = window.StenPlayground.stats.unbound;
    const counter = document.querySelector('[data-play="counter"]');

    document.getElementById('b').appendChild(counter);
    await tick();
    expect(window.StenPlayground.stats.unbound).toBe(before);
    counter.querySelector('[data-play-inc]').click();
    expect(document.getElementById('q').value).toBe('1');

    counter.remove();
    await tick();
    expect(window.StenPlayground.stats.unbound).toBe(before + 1);
    const input = counter.querySelector('input');
    counter.querySelector('[data-play-inc]').click();
    expect(input.value).toBe('1');
  });

  test('standalone mode runs the exemplars when DOMMutationBinder is absent', async () => {
    observer.disconnect();
    delete window.StenPlaygroundManual;
    document.body.innerHTML = counterHtml(0, 5);
    await loadBrowserScript('webroot/js/playground/StenPlayground.js');

    expect(window.StenPlayground.mode).toBe('standalone (DOMMutationBinder not loaded)');
    document.querySelector('[data-play-inc]').click();
    expect(document.getElementById('q').value).toBe('1');

    document.body.insertAdjacentHTML('beforeend', '<textarea id="t" data-play="char-count" data-play-max-graphemes="3"></textarea>');
    await tick();
    expect(document.getElementById('t-count').textContent).toBe('3 of 3 characters left');
    window.StenPlaygroundManual = true;
  });

  test('live filter folds marks and non-decomposing letters, with per-list extras', () => {
    document.body.innerHTML = `
      <input data-play="live-filter" data-play-target="#w" data-play-debounce="0" data-play-fold='{"ʔ":"\\u0027"}'>
      <ul id="w"><li data-play-filter-item>mā</li><li data-play-filter-item>Łódź</li>
      <li data-play-filter-item>ø</li><li data-play-filter-item>ʔa</li></ul>`;
    window.StenPlayground.register(binder);
    const input = document.querySelector('input');
    const items = [...document.querySelectorAll('[data-play-filter-item]')];
    const search = (text) => {
      input.value = text;
      input.dispatchEvent(new Event('input'));
      return items.filter((i) => !i.hidden).map((i) => i.textContent);
    };

    expect(search('ma')).toEqual(['mā']);
    expect(search('lodz')).toEqual(['Łódź']);
    expect(search('o')).toEqual(['Łódź', 'ø']);
    expect(search("'a")).toEqual(['ʔa']);
    expect(document.querySelector('[role="status"]').textContent).toBe('1 of 4 shown');
  });
});
