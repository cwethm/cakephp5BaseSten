(function () {
  'use strict';

  class CsrfTokenProvider {
    constructor(options = {}) {
      this.metaSelector = options.metaSelector || 'meta[name="csrfToken"]';
      this.cookieName = options.cookieName || 'csrfToken';
      this.fallbackToken = options.fallbackToken || null;
    }

    getToken() {
      const metaToken = this.readMetaToken();
      if (metaToken) {
        return metaToken;
      }

      const cookieToken = this.readCookieToken();
      if (cookieToken) {
        return cookieToken;
      }

      return this.fallbackToken;
    }

    applyToHeaders(headers, method = 'GET') {
      const normalizedMethod = String(method || 'GET').toUpperCase();
      const unsafe = !['GET', 'HEAD', 'OPTIONS', 'TRACE'].includes(normalizedMethod);

      if (!unsafe) {
        return headers;
      }

      const token = this.getToken();
      if (!token) {
        throw new Error('Missing CSRF token for unsafe request.');
      }

      headers['X-CSRF-Token'] = token;
      return headers;
    }

    readMetaToken() {
      const node = document.querySelector(this.metaSelector);
      const token = node ? node.getAttribute('content') : null;

      return token && token.trim() !== '' ? token.trim() : null;
    }

    readCookieToken() {
      const pairs = document.cookie ? document.cookie.split(';') : [];

      for (const pair of pairs) {
        const [rawKey, ...rest] = pair.split('=');
        const key = decodeURIComponent(String(rawKey || '').trim());
        if (key !== this.cookieName) {
          continue;
        }

        const value = decodeURIComponent(rest.join('=').trim());
        return value !== '' ? value : null;
      }

      return null;
    }
  }

  window.CsrfTokenProvider = CsrfTokenProvider;
})();
