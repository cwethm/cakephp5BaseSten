import { test, expect, seed } from './fixtures.js';

const editPath = `/language-dictionary/forms/${seed.formId}/representations/${seed.representationId}/edit`;
const writePath = `/language-dictionary/forms/${seed.formId}/representations/${seed.representationId}`;
const parentPath = `/language-dictionary/lexical-entries/${seed.entryId}/forms/${seed.formId}/edit`;

test('T12 native conflict compares the current record and deliberately reapplies the draft', async ({ browser, loggedInPage }) => {
  const context = await browser.newContext({
    javaScriptEnabled: false,
    storageState: await loggedInPage.context().storageState(),
  });

  try {
    const first = await context.newPage();
    const second = await context.newPage();
    await first.goto(editPath);
    await second.goto(editPath);

    const oldVersion = Number(await second.locator('#representation-lock-version').inputValue());
    await first.locator('#representation-value').fill('T12 current value');
    await Promise.all([
      first.waitForURL((url) => url.pathname === parentPath),
      first.locator(`#representation-form-${seed.representationId} button[type="submit"]`).click(),
    ]);

    await second.locator('#representation-value').fill('T12 <b>my draft</b>');
    const [conflict] = await Promise.all([
      second.waitForResponse((response) => new URL(response.url()).pathname === writePath
        && response.request().method() === 'POST'),
      second.locator(`#representation-form-${seed.representationId} button[type="submit"]`).click(),
    ]);
    expect(conflict.status()).toBe(409);
    await expect(second.locator('[data-sten-current-value]')).toHaveText('T12 current value');
    await expect(second.locator('[data-sten-draft-value]')).toHaveText('T12 <b>my draft</b>');
    await expect(second.locator('[data-sten-draft-value] b')).toHaveCount(0);
    await expect(second.locator('#representation-reapply-lock-version')).toHaveValue(String(oldVersion + 1));
    await expect(second.locator('#representation-reapply-value')).toHaveValue('T12 <b>my draft</b>');
    await expect(second.getByRole('link', { name: 'Back to Form' }))
      .toHaveAttribute('href', `${parentPath}#representations`);
    await expect(second.getByRole('link', { name: 'Discard my changes and use current' }))
      .toHaveAttribute('href', editPath);

    const current = await context.newPage();
    await current.goto(editPath);
    await expect(current.locator('#representation-value')).toHaveValue('T12 current value');
    await current.close();

    await Promise.all([
      second.waitForURL((url) => url.pathname === parentPath),
      second.locator('#representation-reapply-form button[type="submit"]').click(),
    ]);
    await second.goto(editPath);
    await expect(second.locator('#representation-value')).toHaveValue('T12 <b>my draft</b>');
  } finally {
    await context.close();
  }
});

test('T12 native validation keeps the unsaved draft and warns before leaving', async ({ browser, loggedInPage }) => {
  const context = await browser.newContext({
    javaScriptEnabled: false,
    storageState: await loggedInPage.context().storageState(),
  });

  try {
    const page = await context.newPage();
    await page.goto(editPath);
    await page.locator('#representation-value').fill('   ');
    const [response] = await Promise.all([
      page.waitForResponse((result) => new URL(result.url()).pathname === writePath
        && result.request().method() === 'POST'),
      page.locator(`#representation-form-${seed.representationId} button[type="submit"]`).click(),
    ]);
    expect(response.status()).toBe(422);
    await expect(page.locator('#representation-value')).toHaveValue('   ');
    await expect(page.getByText('Unsaved changes may be lost if you leave this page.')).toBeVisible();
  } finally {
    await context.close();
  }
});
