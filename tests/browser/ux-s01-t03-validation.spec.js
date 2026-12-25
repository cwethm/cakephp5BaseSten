import { test, expect, seed } from './fixtures.js';

// UX-S01 T03: a 422 keeps the modal open with the exact draft, a linked error and focus on the invalid control.
test('T03 invalid modal save keeps the draft, links the error and focuses the control', async ({ loggedInPage: page }) => {
  const editorUrl = `/language-dictionary/lexical-entries/${seed.entryId}/forms/${seed.formId}/edit`;
  const draft = '  \u00a0\t ';
  await page.goto(editorUrl);

  const row = page.locator(`#representation-${seed.representationId} td`).first();
  const storedBefore = await row.textContent();

  await page.locator(`[data-sten-key="representation-modal-trigger-${seed.representationId}"]`).click();
  const modal = page.locator('#dynamicModal');
  const value = modal.locator('#representation-value');
  await expect(value).toBeVisible({ timeout: 10_000 });
  await value.fill(draft);

  const [response] = await Promise.all([
    page.waitForResponse((res) => res.request().method() !== 'GET'
      && res.url().includes(`/language-dictionary/forms/${seed.formId}/representations/${seed.representationId}`)),
    modal.locator('[type="submit"]').first().click(),
  ]);
  expect(response.status()).toBe(422);

  await expect(modal).toBeVisible();
  await expect(modal.locator('form')).toHaveCount(1);
  await expect(value).toHaveValue(draft);
  await expect(value).toHaveAttribute('aria-invalid', 'true');
  await expect(value).toBeFocused();

  const describedBy = (await value.getAttribute('aria-describedby')) || '';
  expect(describedBy.trim()).not.toBe('');
  const error = page.locator(`#${describedBy.trim().split(/\s+/)[0]}`);
  await expect(error).toBeVisible();
  await expect(error).toHaveText('Please provide a representation value.');
  await expect(modal.getByText('Please provide a representation value.')).toHaveCount(1);
  expect(await modal.locator('[role="alert"], [aria-live="assertive"]').count()).toBeLessThanOrEqual(1);

  await page.goto(editorUrl);
  await expect(page.locator(`#representation-${seed.representationId} td`).first()).toHaveText(storedBefore ?? '', { useInnerText: false });
});
