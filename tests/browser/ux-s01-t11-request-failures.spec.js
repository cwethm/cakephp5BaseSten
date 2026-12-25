import { test, expect, seed } from './fixtures.js';

// UX-S01 T11: failed reads are retried only when safe; ambiguous writes stay unknown; terminal pre-write
// rejections preserve the draft and require a newly issued editor before another deliberate Save.
const editorPath = `/language-dictionary/lexical-entries/${seed.entryId}/forms/${seed.formId}/edit`;
const writePath = `/language-dictionary/forms/${seed.formId}/representations/${seed.representationId}`;
const isWrite = (url) => url.pathname === writePath;
const isEditorRead = (url) => url.pathname === `${writePath}/edit`;

async function waitForModalEvent(page, eventName, action) {
  await page.evaluate((name) => {
    window.__t11ModalEvent = new Promise((resolve) => {
      document.querySelector('#dynamicModal').addEventListener(name, resolve, { once: true });
    });
  }, eventName);
  await action();
  await page.evaluate(() => window.__t11ModalEvent);
}

async function openEditor(page) {
  const trigger = page.locator(`[data-sten-key="representation-modal-trigger-${seed.representationId}"]`);
  const modal = page.locator('#dynamicModal');
  await waitForModalEvent(page, 'shown.bs.modal', () => trigger.click());
  const form = modal.locator(`#representation-form-${seed.representationId}`);
  await expect(form).toBeVisible({ timeout: 10_000 });

  return { modal, form, value: form.locator('[name="value"]'), save: form.locator('[type="submit"]').first() };
}

const storedCell = (page) => page.locator(`#representation-${seed.representationId} td`).first();

for (const failure of ['network', 'server', 'malformed']) {
  test(`T11 an ambiguous ${failure} write failure enters unknown immediately and never resends`, async ({ loggedInPage: page }) => {
    await page.goto(editorPath);
    const writes = [];
    await page.route(isWrite, async (route) => {
      if (route.request().method() === 'GET') {
        await route.continue();
        return;
      }
      writes.push(route.request().headers()['x-sten-write-id'] || '');
      if (failure === 'network') {
        await route.abort();
      } else if (failure === 'server') {
        await route.fulfill({
          status: 500,
          contentType: 'application/json',
          body: JSON.stringify({ success: false, kind: 'server_error', message: 'Temporary failure.' }),
        });
      } else {
        await route.fulfill({
          status: 200,
          contentType: 'text/html',
          body: '<form id="login-form">Sign in</form>',
        });
      }
    });

    const { modal, form, value, save } = await openEditor(page);
    await value.fill(`t11 ${failure} draft`);
    await save.click();

    await expect(form).toHaveAttribute('data-sten-request-state', 'unknown');
    await expect(save).toBeDisabled();
    await expect(value).toHaveValue(`t11 ${failure} draft`);
    await expect(modal.locator('#login-form')).toHaveCount(0);
    await expect(modal.getByRole('button', { name: 'Check current record' })).toBeVisible();
    expect(writes).toHaveLength(1);
    expect(writes[0]).toMatch(/^[A-Za-z0-9-]{16,64}$/);

    await modal.getByRole('button', { name: 'Check current record' }).click();
    const result = modal.locator('[data-sten-current-check]');
    await expect(result).toContainText('This check cannot tell whether your save was applied');
    await expect(value).toHaveValue(`t11 ${failure} draft`);
    await expect(save).toBeDisabled();
    expect(writes).toHaveLength(1);
  });
}

test('T11 a protected-form 400 retains the draft until a fresh form is loaded and deliberately saved', async ({ loggedInPage: page }) => {
  await page.goto(editorPath);
  const writes = [];
  await page.route(isWrite, async (route) => {
    if (route.request().method() === 'GET') {
      await route.continue();
      return;
    }
    writes.push(route.request().headers()['x-sten-write-id'] || '');
    if (writes.length === 1) {
      await route.fulfill({
        status: 400,
        contentType: 'application/json',
        body: JSON.stringify({
          success: false,
          kind: 'integrity',
          message: 'This form has expired or was changed. Reload it and try again.',
          errors: {},
          fragments: [],
        }),
      });
      return;
    }
    await route.continue();
  });

  const { modal, value, save } = await openEditor(page);
  await value.fill('t11 integrity recovery draft');
  await save.click();

  const rejected = modal.locator('[data-sten-request-error]');
  await expect(rejected).toContainText('This form has expired or was changed');
  await expect(value).toHaveValue('t11 integrity recovery draft');
  await expect(save).toBeDisabled();
  expect(writes).toHaveLength(1);

  await rejected.getByRole('button', { name: 'Reload form and reapply draft' }).click();
  const freshValue = modal.locator(`#representation-form-${seed.representationId} [name="value"]`);
  const freshSave = modal.locator(`#representation-form-${seed.representationId} [type="submit"]`).first();
  await expect(freshValue).toHaveValue('t11 integrity recovery draft');
  await expect(freshSave).toBeEnabled();
  await expect(modal.locator('[data-sten-recovery-status]')).toContainText('Your draft is still unsaved');
  expect(writes).toHaveLength(1);

  await waitForModalEvent(page, 'hidden.bs.modal', () => freshSave.click());
  await expect(storedCell(page)).toHaveText('t11 integrity recovery draft', { useInnerText: false });
  expect(writes).toHaveLength(2);
  expect(writes[0]).not.toBe(writes[1]);
});

for (const [status, message] of [
  [403, 'Your session or permissions have changed'],
  [404, 'This item is unavailable'],
]) {
  test(`T11 a write ${status} retains the draft, conceals the response body and offers fresh-form recovery`, async ({ loggedInPage: page }) => {
    await page.goto(editorPath);
    let writes = 0;
    await page.route(isWrite, async (route) => {
      if (route.request().method() === 'GET') {
        await route.continue();
        return;
      }
      writes += 1;
      await route.fulfill({
        status,
        contentType: 'text/html',
        body: '<html><body>private server detail</body></html>',
      });
    });

    const { modal, value, save } = await openEditor(page);
    await value.fill(`t11 status ${status} draft`);
    await save.click();

    const rejected = modal.locator('[data-sten-request-error]');
    await expect(rejected).toContainText(message);
    await expect(rejected).not.toContainText('private server detail');
    await expect(value).toHaveValue(`t11 status ${status} draft`);
    await expect(save).toBeDisabled();
    expect(writes).toBe(1);

    await rejected.getByRole('button', { name: 'Reload form and reapply draft' }).click();
    const freshValue = modal.locator(`#representation-form-${seed.representationId} [name="value"]`);
    const freshSave = modal.locator(`#representation-form-${seed.representationId} [type="submit"]`).first();
    await expect(freshValue).toHaveValue(`t11 status ${status} draft`);
    await expect(freshSave).toBeEnabled();
    expect(writes).toBe(1);
  });
}

test('T11 an initial editor read retries a transient failure but does not insert the failure body', async ({ loggedInPage: page }) => {
  await page.goto(editorPath);
  let reads = 0;
  await page.route(isEditorRead, async (route) => {
    reads += 1;
    if (reads === 1) {
      await route.fulfill({ status: 503, contentType: 'text/html', body: '<html>private failure</html>' });
      return;
    }
    await route.continue();
  });

  const trigger = page.locator(`[data-sten-key="representation-modal-trigger-${seed.representationId}"]`);
  const modal = page.locator('#dynamicModal');
  await waitForModalEvent(page, 'shown.bs.modal', () => trigger.click());
  const retry = modal.getByRole('button', { name: 'Retry loading editor' });
  await expect(retry).toBeVisible();
  await expect(modal).not.toContainText('private failure');
  await retry.click();
  await expect(modal.locator(`#representation-form-${seed.representationId}`)).toBeVisible();
  expect(reads).toBe(2);
});
