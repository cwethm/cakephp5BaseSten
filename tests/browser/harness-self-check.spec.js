import { test, expect, seed } from './fixtures.js';

test('harness self-check: logs in and opens the representation modal', async ({ loggedInPage: page }) => {
  await page.goto(`/language-dictionary/lexical-entries/${seed.entryId}/forms/${seed.formId}/edit`);

  await page.locator(`[data-sten-key="representation-modal-trigger-${seed.representationId}"]`).click();

  const modal = page.locator('#dynamicModal');
  await expect(modal).toBeVisible();
  await expect(modal.locator('form')).toHaveCount(1, { timeout: 10_000 });
});
