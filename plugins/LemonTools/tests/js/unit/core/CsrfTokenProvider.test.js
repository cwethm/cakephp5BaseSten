import { beforeEach, describe, expect, test } from 'vitest';
import { loadBrowserScript } from '../helpers/loadBrowserScript.js';

describe('CsrfTokenProvider', () => {
  let CsrfTokenProvider;

  beforeEach(async () => {
    await loadBrowserScript('webroot/js/core/CsrfTokenProvider.js');
    CsrfTokenProvider = window.CsrfTokenProvider;
    document.body.innerHTML = '';
    document.head.querySelectorAll('meta[name="csrfToken"]').forEach((node) => node.remove());
  });

  test('reads token from meta tag first', () => {
    const meta = document.createElement('meta');
    meta.setAttribute('name', 'csrfToken');
    meta.setAttribute('content', 'meta-token-1');
    document.head.appendChild(meta);

    const provider = new CsrfTokenProvider();
    expect(provider.getToken()).toBe('meta-token-1');
  });

  test('reads cookie fallback when meta token is missing', () => {
    document.cookie = 'csrfToken=cookie-token-2';

    const provider = new CsrfTokenProvider();
    expect(provider.getToken()).toBe('cookie-token-2');
  });

  test('adds CSRF header for unsafe method', () => {
    const meta = document.createElement('meta');
    meta.setAttribute('name', 'csrfToken');
    meta.setAttribute('content', 'meta-token-3');
    document.head.appendChild(meta);

    const provider = new CsrfTokenProvider();
    const headers = {};

    provider.applyToHeaders(headers, 'POST');

    expect(headers['X-CSRF-Token']).toBe('meta-token-3');
  });

  test('does not add CSRF header for safe GET method', () => {
    const provider = new CsrfTokenProvider({ fallbackToken: 'fallback-token' });
    const headers = {};

    provider.applyToHeaders(headers, 'GET');

    expect(headers['X-CSRF-Token']).toBeUndefined();
  });

  test('throws for unsafe method when token is missing', () => {
    const provider = new CsrfTokenProvider({ fallbackToken: null });

    expect(() => provider.applyToHeaders({}, 'PATCH')).toThrow('Missing CSRF token for unsafe request.');
  });
});
