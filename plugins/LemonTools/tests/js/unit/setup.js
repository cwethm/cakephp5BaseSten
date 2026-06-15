import { afterEach } from 'vitest';

afterEach(() => {
  document.body.innerHTML = '';
  document.head.querySelectorAll('meta[name="csrfToken"]').forEach((node) => node.remove());
  document.cookie = 'csrfToken=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/';
  window.__fragmentScriptExecuted = false;
});
