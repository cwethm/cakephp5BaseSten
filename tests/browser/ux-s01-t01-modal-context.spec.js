import { test, expect, seed } from './fixtures.js';

// UX-S01 T01: the representation modal holds exactly one contextual form and no page chrome.
test('T01 modal GET renders only the contextual form', async ({ loggedInPage: page }) => {
  const editorUrl = `/language-dictionary/lexical-entries/${seed.entryId}/forms/${seed.formId}/edit`;
  await page.goto(editorUrl);

  await expect(page.locator('#landing-header')).toHaveCount(1);
  await expect(page.locator('#footer')).toHaveCount(1);

  await page.locator(`[data-sten-key="representation-modal-trigger-${seed.representationId}"]`).click();

  const modal = page.locator('#dynamicModal');
  await expect(modal).toBeVisible();
  await expect(modal.locator('.form-representations')).toHaveCount(1, { timeout: 10_000 });

  await expect(modal.locator('form')).toHaveCount(1);
  await expect(modal.locator(`form[action*="/language-dictionary/forms/${seed.formId}/representations/${seed.representationId}"]`)).toHaveCount(1);
  await expect(modal.locator('form form')).toHaveCount(0);
  await expect(modal.locator('#landing-header, #footer, #dynamicModal, nav, header, footer')).toHaveCount(0);

  await expect(page.locator('#dynamicModal')).toHaveCount(1);
  await expect(page.locator('#landing-header')).toHaveCount(1);
  await expect(page.locator('#footer')).toHaveCount(1);

  const duplicateIds = await page.evaluate(() => {
    const counts = {};
    document.querySelectorAll('[id]').forEach((el) => { counts[el.id] = (counts[el.id] || 0) + 1; });
    return Object.keys(counts).filter((id) => counts[id] > 1);
  });
  expect(duplicateIds).toEqual([]);
});
