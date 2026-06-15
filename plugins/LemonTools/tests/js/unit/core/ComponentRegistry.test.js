import { beforeEach, describe, expect, test } from 'vitest';
import { loadBrowserScript } from '../helpers/loadBrowserScript.js';

describe('ComponentRegistry', () => {
  let ComponentRegistry;

  beforeEach(async () => {
    await loadBrowserScript('webroot/js/core/ComponentRegistry.js');
    ComponentRegistry = window.ComponentRegistry;
    document.body.innerHTML = '';
  });

  test('binds a matching element once and repeated scan does not duplicate binding', () => {
    const registry = new ComponentRegistry();
    let count = 0;

    registry.registerBinding({
      key: 'only-once',
      selector: '.js-item',
      bind: () => {
        count += 1;
      },
    });

    document.body.innerHTML = '<div class="js-item"></div>';

    registry.scan(document);
    registry.scan(document);

    expect(count).toBe(1);
  });

  test('one element may receive multiple independent binding keys', () => {
    const registry = new ComponentRegistry();
    const calls = [];

    registry.registerBinding({
      key: 'alpha',
      selector: '.js-item',
      bind: () => calls.push('alpha'),
    });
    registry.registerBinding({
      key: 'beta',
      selector: '.js-item',
      bind: () => calls.push('beta'),
    });

    document.body.innerHTML = '<div class="js-item"></div>';
    registry.scan(document);

    expect(calls).toEqual(['alpha', 'beta']);
  });

  test('inserted subtree can be scanned and removed subtree can be unbound', () => {
    const registry = new ComponentRegistry();
    let bound = 0;
    let unbound = 0;

    registry.registerBinding({
      key: 'dynamic',
      selector: '.dynamic-item',
      bind: () => {
        bound += 1;
      },
      unbind: () => {
        unbound += 1;
      },
    });

    const container = document.createElement('div');
    container.innerHTML = '<div class="dynamic-item"></div>';

    registry.scan(container);
    expect(bound).toBe(1);

    registry.unbindTree(container);
    expect(unbound).toBe(1);
  });

  test('invalid binding registration fails clearly', () => {
    const registry = new ComponentRegistry();

    expect(() => registry.registerBinding({})).toThrow('Invalid binding: selector and bind() are required.');
  });
});
