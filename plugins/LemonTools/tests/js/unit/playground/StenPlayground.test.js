import { beforeEach, describe, expect, test } from 'vitest';
import { loadBrowserScript } from '../helpers/loadBrowserScript.js';

const flush = () => new Promise((resolve) => setTimeout(resolve, 0));

describe('StenPlayground exemplars on a ComponentRegistry-backed binder', () => {
  let binder;

  beforeEach(async () => {
    await loadBrowserScript('webroot/js/core/ComponentRegistry.js');
    await loadBrowserScript('webroot/js/playground/StenPlayground.js');

    const registry = new window.ComponentRegistry();
    binder = {
      handlers: {},
      componentRegistry: registry,
      processElement(el) {
        registry.scan(el);
      },
    };
    new MutationObserver((mutations) => {
      mutations.forEach((m) => m.addedNodes.forEach((n) => {
        if (n.nodeType === Node.ELEMENT_NODE) {
          binder.processElement(n);
        }
      }));
    }).observe(document.body, { childList: true, subtree: true });
  });

  const counterHtml = (value = 0) => `
    <div data-play="counter" data-play-min="0" data-play-max="2">
      <button type="button" data-play-dec>-</button><output data-play-value>${value}</output>
      <button type="button" data-play-inc>+</button>
    </div>`;

  test('registers handlers and binds existing elements once, even after rescans', () => {
    document.body.innerHTML = counterHtml(0);
    window.StenPlayground.register(binder);
    binder.processElement(document.body);
    binder.processElement(document.body);

    expect(Object.keys(binder.handlers)).toContain('[data-play="counter"]');
    document.querySelector('[data-play-inc]').click();
    expect(document.querySelector('[data-play-value]').textContent).toBe('1');
  });

  test('counter respects bounds and disables buttons', () => {
    document.body.innerHTML = counterHtml(1);
    window.StenPlayground.register(binder);
    const inc = document.querySelector('[data-play-inc]');
    inc.click();
    expect(document.querySelector('[data-play-value]').textContent).toBe('2');
    expect(inc.disabled).toBe(true);
  });

  test('char count counts code points and links aria-describedby', () => {
    document.body.innerHTML = '<textarea id="n" maxlength="10" data-play="char-count">āb</textarea>';
    window.StenPlayground.register(binder);
    const status = document.getElementById('n-count');
    expect(status.textContent).toBe('8 of 10 characters left');
    expect(document.getElementById('n').getAttribute('aria-describedby')).toBe('n-count');
  });

  test('disclosure hides the panel on bind and toggles aria-expanded', () => {
    document.body.innerHTML = '<button type="button" data-play="disclosure" aria-controls="p">x</button><div id="p">y</div>';
    window.StenPlayground.register(binder);
    const button = document.querySelector('button');
    expect(document.getElementById('p').hidden).toBe(true);
    button.click();
    expect(button.getAttribute('aria-expanded')).toBe('true');
    expect(document.getElementById('p').hidden).toBe(false);
  });

  test('repeater clones are bound by the observer, with unique ids', async () => {
    document.body.innerHTML = `
      <div data-play="repeater">
        <ul data-play-list></ul>
        <template data-play-template><li><input id="__ID__-x" maxlength="5" data-play="char-count">
          <button type="button" data-play-remove>Remove</button></li></template>
        <button type="button" data-play-add>Add</button>
      </div>`;
    window.StenPlayground.register(binder);
    const add = document.querySelector('[data-play-add]');
    add.click();
    add.click();
    await flush();

    const inputs = [...document.querySelectorAll('[data-play-list] input')];
    expect(new Set(inputs.map((i) => i.id)).size).toBe(2);
    inputs.forEach((input) => {
      expect(document.getElementById(`${input.id}-count`).textContent).toBe('5 of 5 characters left');
    });

    document.querySelector('[data-play-remove]').click();
    expect(document.querySelectorAll('[data-play-list] > li')).toHaveLength(1);
    expect(document.activeElement).toBe(add);
  });

  test('live filter ignores accents and reports the count', () => {
    document.body.innerHTML = `
      <input data-play="live-filter" data-play-target="#w">
      <ul id="w"><li data-play-filter-item>mā</li><li data-play-filter-item>façade</li></ul>`;
    window.StenPlayground.register(binder);
    const input = document.querySelector('input');
    input.value = 'ma';
    input.dispatchEvent(new Event('input'));
    const items = document.querySelectorAll('[data-play-filter-item]');
    expect(items[0].hidden).toBe(false);
    expect(items[1].hidden).toBe(true);
    expect(document.querySelector('[role="status"]').textContent).toBe('1 of 2 shown');
  });
});
