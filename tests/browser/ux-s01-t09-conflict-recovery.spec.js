import { test, expect, seed } from './fixtures.js';

// UX-S01 T09: a real lock conflict blocks the stale Save and offers compare, reapply and discard recovery.
const editorPath = `/language-dictionary/lexical-entries/${seed.entryId}/forms/${seed.formId}/edit`;
const isRepresentationWrite = (url) => url.pathname
  === `/language-dictionary/forms/${seed.formId}/representations/${seed.representationId}`;

async function waitForModalEvent(page, eventName, action) {
  await page.evaluate((name) => {
    window.__t09ModalEvent = new Promise((resolve) => {
      document.querySelector('#dynamicModal').addEventListener(name, resolve, { once: true });
    });
  }, eventName);
  await action();
  await page.evaluate(() => window.__t09ModalEvent);
}

async function openEditor(page) {
  const trigger = page.locator(`[data-sten-key="representation-modal-trigger-${seed.representationId}"]`);
  const modal = page.locator('#dynamicModal');
  await waitForModalEvent(page, 'shown.bs.modal', () => trigger.click());
  await expect(modal.locator('#representation-value')).toBeVisible({ timeout: 10_000 });

  return { modal, value: modal.locator('#representation-value') };
}

async function saveFromOtherTab(page, text) {
  const other = await page.context().newPage();
  await other.goto(editorPath);
  const { modal, value } = await openEditor(other);
  await value.fill(text);
  await waitForModalEvent(other, 'hidden.bs.modal', () => modal.locator('[type="submit"]').first().click());
  await other.close();
}

async function produceConflict(page, draft, concurrent) {
  await page.goto(editorPath);
  const { modal, value } = await openEditor(page);
  await value.fill(draft);
  await saveFromOtherTab(page, concurrent);

  const conflictResponse = page.waitForResponse((response) => response.request().method() !== 'GET'
    && isRepresentationWrite(new URL(response.url())));
  await modal.locator('[type="submit"]').first().click();
  expect((await conflictResponse).status()).toBe(409);

  const summary = modal.locator('#representation-conflict-summary');
  await expect(summary).toBeFocused();

  return { modal, summary };
}

const storedCell = (page) => page.locator(`#representation-${seed.representationId} td`).first();

test('T09 a stale save is blocked; Compare and Back keep the draft; Reapply saves it onto the current version', async ({ loggedInPage: page }) => {
  const { modal, summary } = await produceConflict(page, 't09 my draft', 't09 their change');

  await expect(summary).toContainText('Nothing has been saved.');
  await expect(modal.locator('[type="submit"]').first()).toBeDisabled();

  await page.keyboard.press('Escape');
  const confirmation = modal.getByRole('alertdialog');
  await expect(confirmation).toBeVisible();
  await page.keyboard.press('Escape');
  await expect(confirmation).toHaveCount(0);
  await expect(modal).toBeVisible();

  await modal.getByRole('button', { name: 'Compare current version' }).click();
  const comparison = modal.locator('[data-sten-conflict-comparison]');
  await expect(comparison.getByRole('columnheader', { name: 'Your submitted draft' })).toBeVisible();
  await expect(comparison.getByRole('columnheader', { name: 'Current server version' })).toBeVisible();
  await expect(comparison).toContainText('t09 my draft');
  await expect(comparison).toContainText('t09 their change');

  await comparison.locator('[data-sten-comparison-action="back"]').click();
  await expect(summary).toBeFocused();
  await expect(modal.locator('#representation-value')).toHaveValue('t09 my draft');

  await modal.getByRole('button', { name: 'Reapply draft to fresh form' }).click();
  const value = modal.locator('#representation-value');
  await expect(value).toBeFocused();
  await expect(value).toHaveValue('t09 my draft');
  await expect(modal.locator('#representation-conflict-summary')).toHaveCount(0);
  await expect(modal.locator('[type="submit"]').first()).toBeEnabled();

  await waitForModalEvent(page, 'hidden.bs.modal', () => modal.locator('[type="submit"]').first().click());
  await expect(storedCell(page)).toHaveText('t09 my draft', { useInnerText: false });
});

test('T09 Discard my draft loads the current version and closes without asking', async ({ loggedInPage: page }) => {
  const { modal } = await produceConflict(page, 't09 discarded draft', 't09 kept change');

  await modal.getByRole('button', { name: 'Discard my draft and use current' }).click();
  const confirmation = modal.getByRole('alertdialog', { name: 'Discard your draft and use the current version?' });
  await expect(confirmation.getByRole('button', { name: 'Keep my draft' })).toBeFocused();
  await confirmation.getByRole('button', { name: 'Discard my draft' }).click();

  await expect(modal.locator('#representation-value')).toHaveValue('t09 kept change');
  await expect(modal.locator('[type="submit"]').first()).toBeEnabled();

  await waitForModalEvent(page, 'hidden.bs.modal', () => page.keyboard.press('Escape'));
  await expect(modal.getByRole('alertdialog')).toHaveCount(0);
  await page.reload();
  await expect(storedCell(page)).toHaveText('t09 kept change', { useInnerText: false });
});
