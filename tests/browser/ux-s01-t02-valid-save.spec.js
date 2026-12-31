import { test, expect, seed } from './fixtures.js';

// UX-S01 T02: a valid modal save persists exactly and refreshes only the owning collection.
test('T02 valid modal save persists exactly and refreshes only the owner', async ({ loggedInPage: page }) => {
  const editorUrl = `/language-dictionary/lexical-entries/${seed.entryId}/forms/${seed.formId}/edit`;
  const saved = 'k\u0313w\u00e9  <b>t7</b> & \u0101\u0331';
  await page.goto(editorUrl);

  const collectionSelector = `#form-${seed.formId}-representations`;
  const propertiesSelector = `#form-${seed.formId}-properties`;
  const editorDraft = page.locator(`#form-${seed.formId}-editor [name="order_index"]`);
  await editorDraft.fill('7');
  const propertiesBefore = await page.locator(propertiesSelector).innerHTML();
  await page.evaluate((selector) => { document.querySelector(selector).dataset.t02Marker = 'kept'; }, propertiesSelector);

  await page.locator(`[data-sten-key="representation-modal-trigger-${seed.representationId}"]`).click();
  const modal = page.locator('#dynamicModal');
  await expect(modal).toBeVisible();
  const value = modal.locator('#representation-value');
  await expect(value).toBeVisible({ timeout: 10_000 });
  await value.fill(saved);

  const [response] = await Promise.all([
    page.waitForResponse((res) => res.request().method() !== 'GET'
      && res.url().includes(`/language-dictionary/forms/${seed.formId}/representations/${seed.representationId}`)),
    modal.locator('[type="submit"]').first().click(),
  ]);
  expect(response.status()).toBe(200);
  const payload = await response.json();
  expect(payload.success).toBe(true);
  expect(payload.resource).toMatchObject({ type: 'form-representation', id: seed.representationId, lockVersion: 2 });

  await expect(modal).toBeHidden();
  const row = page.locator(`#representation-${seed.representationId} td`).first();
  await expect(row).toHaveText(saved, { useInnerText: false });
  await expect(page.locator(`#representation-${seed.representationId} b`)).toHaveCount(0);
  await expect(page.locator(collectionSelector)).toHaveCount(1);

  await expect(page.locator(propertiesSelector)).toHaveAttribute('data-t02-marker', 'kept');
  expect(await page.locator(propertiesSelector).innerHTML()).toBe(propertiesBefore);
  await expect(editorDraft).toHaveValue('7');

  await page.goto(editorUrl);
  await expect(page.locator(`#representation-${seed.representationId} td`).first()).toHaveText(saved, { useInnerText: false });
});
