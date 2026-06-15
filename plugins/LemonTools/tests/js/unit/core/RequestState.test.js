import { beforeEach, describe, expect, test } from 'vitest';
import { loadBrowserScript } from '../helpers/loadBrowserScript.js';

describe('RequestState', () => {
  let RequestState;

  beforeEach(async () => {
    await loadBrowserScript('webroot/js/core/RequestState.js');
    RequestState = window.RequestState;
  });

  test('tracks pending request and finishes successfully', () => {
    const state = new RequestState();

    const started = state.start('req-1', { method: 'GET' });
    expect(started.accepted).toBe(true);
    expect(state.isPending('req-1')).toBe(true);

    state.finish('req-1');
    expect(state.isPending('req-1')).toBe(false);
  });

  test('prevents duplicate unsafe submissions', () => {
    const state = new RequestState();

    const first = state.start('write-1', { method: 'POST' });
    const second = state.start('write-1', { method: 'POST' });

    expect(first.accepted).toBe(true);
    expect(second.accepted).toBe(false);
    expect(second.reason).toBe('duplicate-unsafe-request');
  });

  test('records failure and stores error', () => {
    const state = new RequestState();
    state.start('req-fail', { method: 'PATCH' });

    const error = new Error('boom');
    state.fail('req-fail', error);

    expect(state.isPending('req-fail')).toBe(false);
    expect(state.getError('req-fail')).toBe(error);
  });

  test('aborts obsolete read request', () => {
    const state = new RequestState();
    const started = state.start('read-1', { method: 'GET', useAbortController: true });

    expect(started.signal).toBeDefined();
    expect(started.signal.aborted).toBe(false);

    state.abortRead('read-1');

    expect(started.signal.aborted).toBe(true);
    expect(state.isPending('read-1')).toBe(false);
  });

  test('does not conflate independent request keys', () => {
    const state = new RequestState();

    state.start('component-a', { method: 'POST' });
    state.start('component-b', { method: 'POST' });

    expect(state.isPending('component-a')).toBe(true);
    expect(state.isPending('component-b')).toBe(true);

    state.finish('component-a');

    expect(state.isPending('component-a')).toBe(false);
    expect(state.isPending('component-b')).toBe(true);
  });
});
