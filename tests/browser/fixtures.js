import { test as base, expect } from '@playwright/test';

export const seed = {
  entryId: 900001,
  formId: 900001,
  representationId: 900001,
};

export const test = base.extend({
  loggedInPage: async ({ page }, use) => {
    await page.goto('/login');
    const form = page.locator('#loginForm');
    await form.locator('[name="Users[email]"]').fill(process.env.UI_SMOKE_LOGIN_USER || 'admin');
    await form.locator('[name="Users[password]"]').fill(process.env.UI_SMOKE_LOGIN_PASSWORD || '123456');
    await Promise.all([
      page.waitForURL((url) => !url.pathname.endsWith('/login')),
      form.locator('[type="submit"]').first().click(),
    ]);
    await use(page);
  },
});

export { expect };
