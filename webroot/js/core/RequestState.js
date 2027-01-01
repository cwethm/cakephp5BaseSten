(function () {
  'use strict';

  class RequestState {
    constructor() {
      this.pending = new Map();
      this.readControllers = new Map();
      this.errors = new Map();
    }

    start(requestKey, options = {}) {
      const key = String(requestKey || '');
      if (key === '') {
        throw new Error('requestKey is required.');
      }

      const method = String(options.method || 'GET').toUpperCase();
      const isRead = ['GET', 'HEAD'].includes(method);

      if (!isRead && this.isPending(key)) {
        return { accepted: false, reason: 'duplicate-unsafe-request' };
      }

      if (isRead && options.abortObsolete) {
        this.abortRead(key);
      }

      const startedAt = Date.now();
      this.pending.set(key, {
        method,
        startedAt,
      });
      this.errors.delete(key);

      const state = {
        accepted: true,
        startedAt,
      };

      if (isRead && options.useAbortController !== false) {
        const controller = new AbortController();
        this.readControllers.set(key, controller);
        state.signal = controller.signal;
      }

      return state;
    }

    finish(requestKey) {
      const key = String(requestKey || '');
      this.pending.delete(key);
      this.readControllers.delete(key);
      this.errors.delete(key);
    }

    fail(requestKey, error) {
      const key = String(requestKey || '');
      this.errors.set(key, error || new Error('Request failed.'));
      this.pending.delete(key);
      this.readControllers.delete(key);
    }

    isPending(requestKey) {
      const key = String(requestKey || '');
      return this.pending.has(key);
    }

    abortRead(requestKey) {
      const key = String(requestKey || '');
      const controller = this.readControllers.get(key);
      if (controller) {
        controller.abort();
      }
      this.readControllers.delete(key);
      this.pending.delete(key);
    }

    getError(requestKey) {
      const key = String(requestKey || '');
      return this.errors.get(key) || null;
    }
  }

  window.RequestState = RequestState;
})();
