import { beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../helpers/loadBrowserScript.js';

describe('FragmentUpdater', () => {
  let FragmentUpdater;

  beforeEach(async () => {
    await loadBrowserScript('webroot/js/core/FragmentUpdater.js');
    FragmentUpdater = window.FragmentUpdater;
    document.body.innerHTML = '';
    window.__fragmentScriptExecuted = false;
  });

  test('replaces allowed target', () => {
    document.body.innerHTML = '<div id="target">old</div>';
    const updater = new FragmentUpdater();

    updater.applyFragment(
      {
        key: 'x',
        target: '#target',
        mode: 'replace-inner',
        html: '<span id="new">new</span>',
      },
      { allowedTargets: ['#target'] },
    );

    expect(document.querySelector('#new')?.textContent).toBe('new');
  });

  test('rejects undeclared target', () => {
    document.body.innerHTML = '<div id="target"></div>';
    const updater = new FragmentUpdater();

    expect(() => updater.applyFragment(
      { target: '#target', mode: 'replace-inner', html: 'x' },
      { allowedTargets: ['#other'] },
    )).toThrow('Undeclared fragment target: #target');
  });

  test('rejects html and body targets', () => {
    const updater = new FragmentUpdater();

    expect(() => updater.validateTarget('body', [])).toThrow('Forbidden fragment target: body');
    expect(() => updater.validateTarget('html', [])).toThrow('Forbidden fragment target: html');
  });

  test('supports approved modes replace, replace-inner, append, prepend, remove', () => {
    const updater = new FragmentUpdater();

    document.body.innerHTML = '<div id="a">old</div>';
    updater.applyFragment({ target: '#a', mode: 'replace-inner', html: '<b>inner</b>' }, { allowedTargets: ['#a'] });
    expect(document.querySelector('#a b')?.textContent).toBe('inner');

    updater.applyFragment({ target: '#a', mode: 'append', html: '<i id="appended">A</i>' }, { allowedTargets: ['#a'] });
    expect(document.querySelector('#appended')).toBeTruthy();

    updater.applyFragment({ target: '#a', mode: 'prepend', html: '<i id="prepended">P</i>' }, { allowedTargets: ['#a'] });
    expect(document.querySelector('#a')?.firstElementChild?.id).toBe('prepended');

    document.body.innerHTML = '<div id="r">replace me</div>';
    updater.applyFragment({ target: '#r', mode: 'replace', html: '<section id="replaced">done</section>' }, { allowedTargets: ['#r'] });
    expect(document.querySelector('#replaced')?.textContent).toBe('done');

    document.body.innerHTML = '<div id="rm">bye</div>';
    updater.applyFragment({ target: '#rm', mode: 'remove', html: '' }, { allowedTargets: ['#rm'] });
    expect(document.querySelector('#rm')).toBeNull();
  });

  test('does not execute script tags in fragments', () => {
    document.body.innerHTML = '<div id="target"></div>';
    const updater = new FragmentUpdater();

    updater.applyFragment(
      {
        target: '#target',
        mode: 'replace-inner',
        html: '<script>window.__fragmentScriptExecuted=true;</script><span>safe</span>',
      },
      { allowedTargets: ['#target'] },
    );

    expect(window.__fragmentScriptExecuted).toBe(false);
  });

  test('dispatches before/after events and calls rescan callback', () => {
    document.body.innerHTML = '<div id="target"></div>';
    const onAfterApply = vi.fn();
    const updater = new FragmentUpdater({ onAfterApply });
    const beforeSpy = vi.fn();
    const afterSpy = vi.fn();

    document.addEventListener('sten:fragment:beforeReplace', beforeSpy);
    document.addEventListener('sten:fragment:replaced', afterSpy);

    updater.applyFragment(
      { target: '#target', mode: 'replace-inner', html: '<div id="fresh"></div>' },
      { allowedTargets: ['#target'] },
    );

    expect(beforeSpy).toHaveBeenCalledTimes(1);
    expect(afterSpy).toHaveBeenCalledTimes(1);
    expect(onAfterApply).toHaveBeenCalledTimes(1);
  });

  test('rejects every target when no allowlist is declared', () => {
    document.body.innerHTML = '<div id="target">old</div>';
    const updater = new FragmentUpdater();

    expect(() => updater.applyFragment({ target: '#target', mode: 'replace-inner', html: 'new' }))
      .toThrow('Undeclared fragment target: #target');
    expect(() => updater.applyFragment(
      { target: '#target', mode: 'replace-inner', html: 'new' },
      { allowedTargets: [] },
    )).toThrow('Undeclared fragment target: #target');
    expect(document.querySelector('#target')?.textContent).toBe('old');
  });

  test('applies no fragment of a batch when any target is undeclared', () => {
    document.body.innerHTML = '<div id="allowed">old allowed</div><div id="other">old other</div>';
    const updater = new FragmentUpdater();

    expect(() => updater.applyAll(
      [
        { target: '#allowed', mode: 'replace-inner', html: 'new allowed' },
        { target: '#other', mode: 'replace-inner', html: 'new other' },
      ],
      { allowedTargets: ['#allowed'] },
    )).toThrow('Undeclared fragment target: #other');
    expect(document.querySelector('#allowed')?.textContent).toBe('old allowed');
    expect(document.querySelector('#other')?.textContent).toBe('old other');
  });

  test('removes inline event handlers and script URLs from fragments', () => {
    document.body.innerHTML = '<div id="target"></div>';
    const updater = new FragmentUpdater();

    updater.applyFragment(
      {
        target: '#target',
        mode: 'replace-inner',
        html: '<img id="img" src="x.png" onerror="window.__fragmentScriptExecuted=true">'
          + '<a id="js" href=" JavaScript:alert(1)" onclick="alert(2)">js</a>'
          + '<form id="f" action="vbscript:x"><button id="b" formaction="javascript:x">b</button></form>'
          + '<a id="safe" href="/language-dictionary/forms/1" title="Kept">safe</a>',
      },
      { allowedTargets: ['#target'] },
    );

    const img = document.querySelector('#img');
    expect(img?.getAttribute('src')).toBe('x.png');
    expect(img?.hasAttribute('onerror')).toBe(false);
    expect(document.querySelector('#js')?.hasAttribute('href')).toBe(false);
    expect(document.querySelector('#js')?.hasAttribute('onclick')).toBe(false);
    expect(document.querySelector('#f')?.hasAttribute('action')).toBe(false);
    expect(document.querySelector('#b')?.hasAttribute('formaction')).toBe(false);
    expect(document.querySelector('#safe')?.getAttribute('href')).toBe('/language-dictionary/forms/1');
    expect(document.querySelector('#safe')?.getAttribute('title')).toBe('Kept');
    expect(window.__fragmentScriptExecuted).toBe(false);
  });

  test('restores focus to requested target', () => {
    document.body.innerHTML = '<input id="a"><input id="b">';
    const updater = new FragmentUpdater();

    document.querySelector('#a')?.focus();
    updater.restoreFocus('#b');

    expect(document.activeElement?.id).toBe('b');
  });
});
