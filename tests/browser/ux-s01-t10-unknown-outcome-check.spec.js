import { test, expect, seed } from './fixtures.js';

// UX-S01 T10 + M6: a save with no answer after 15 s offers a read-only check. The server's record of this
// save's write identifier proves committed or not committed; otherwise the check stays inconclusive.
// The 15 s wait is skipped with Playwright's clock; the save itself is really held at the network.
const editorPath = `/language-dictionary/lexical-entries/${seed.entryId}/forms/${seed.formId}/edit`;
const writePath = `/language-dictionary/forms/${seed.formId}/representations/${seed.representationId}`;
const isRepresentationWrite = (url) => url.pathname === writePath;
const isCurrentRecordRead = (url) => url.pathname === `${writePath}/edit`;

async function waitForModalEvent(page, eventName, action) {
  await page.evaluate((name) => {
    window.__t10ModalEvent = new Promise((resolve) => {
      document.querySelector('#dynamicModal').addEventListener(name, resolve, { once: true });
    });
  }, eventName);
  await action();
  await page.evaluate(() => window.__t10ModalEvent);
}

async function openEditor(page) {
  const trigger = page.locator(`[data-sten-key="representation-modal-trigger-${seed.representationId}"]`);
  const modal = page.locator('#dynamicModal');
  await waitForModalEvent(page, 'shown.bs.modal', () => trigger.click());
  const value = modal.locator('#representation-value');
  await expect(value).toBeVisible({ timeout: 10_000 });

  return { modal, value, save: modal.locator('[type="submit"]').first() };
}

/**
 * Holds the first save either before it reaches the server (`commit: false`) or after the server has
 * committed it (`commit: true`); later saves pass straight through.
 */
async function holdFirstSave(page, { commit }) {
  const writes = [];
  let release;
  const released = new Promise((resolve) => { release = resolve; });
  await page.route(isRepresentationWrite, async (route) => {
    if (route.request().method() === 'GET') {
      await route.continue();
      return;
    }
    writes.push(route.request().headers()['x-sten-write-id'] || '');
    if (writes.length > 1) {
      await route.continue();
      return;
    }
    if (commit) {
      const response = await route.fetch();
      await released;
      await route.fulfill({ response });
      return;
    }
    await released;
    await route.continue();
  });

  return { writes, release };
}

async function startUnknownSave(page, draft, options) {
  await page.clock.install();
  await page.goto(editorPath);
  const held = await holdFirstSave(page, options);
  const editor = await openEditor(page);
  await editor.value.fill(draft);
  await editor.save.click();
  await expect(editor.save).toBeDisabled();

  return { ...held, ...editor };
}

async function becomeUnknown(page, modal) {
  await page.clock.fastForward(15_000);
  await expect(modal.locator('[data-sten-request-status]')).toContainText('may or may not have been saved');
  const check = modal.getByRole('button', { name: 'Check current record' });
  await expect(check).toBeVisible();

  return check;
}

async function saveFromOtherTab(page, text) {
  const other = await page.context().newPage();
  await other.goto(editorPath);
  const { modal, value, save } = await openEditor(other);
  await value.fill(text);
  await waitForModalEvent(other, 'hidden.bs.modal', () => save.click());
  await other.close();
}

const storedCell = (page) => page.locator(`#representation-${seed.representationId} td`).first();

test('T10 a pending save: the check never resends, stays inconclusive and keeps the draft', async ({ loggedInPage: page }) => {
  const { modal, value, save, writes, release } = await startUnknownSave(page, 't10 pending draft', { commit: false });
  const check = await becomeUnknown(page, modal);
  expect(writes[0]).toMatch(/^[A-Za-z0-9-]{16,64}$/);

  await page.route(isCurrentRecordRead, (route) => route.abort(), { times: 1 });
  await check.click();
  await expect(modal.locator('[data-sten-recovery-status]'))
    .toHaveText('The current record could not be loaded. Your draft is unchanged. You can check again.');
  await expect(value).toHaveValue('t10 pending draft');

  await check.click();
  const result = modal.locator('[data-sten-current-check]');
  await expect(result.getByRole('heading', { name: 'Current saved record' })).toBeFocused();
  await expect(result.getByRole('columnheader', { name: 'Your draft' })).toBeVisible();
  await expect(result).toContainText('This check cannot tell whether your save was applied');
  await expect(result.getByRole('row').filter({ hasText: 't10 pending draft' })).toHaveCount(1);
  await expect(result.getByRole('button')).toHaveCount(0);
  await expect(save).toBeDisabled();
  await expect(value).toHaveValue('t10 pending draft');
  expect(writes).toHaveLength(1);

  await page.keyboard.press('Escape');
  const confirmation = modal.getByRole('alertdialog');
  await expect(confirmation).toContainText('may or may not have been saved');
  await confirmation.getByRole('button', { name: 'Keep editing' }).click();
  await expect(modal).toBeVisible();

  await waitForModalEvent(page, 'hidden.bs.modal', async () => release());
  await expect(storedCell(page)).toHaveText('t10 pending draft', { useInnerText: false });
  expect(writes).toHaveLength(1);
});

test('T10 a committed save reconciles the editor to the saved version; its late answer changes nothing', async ({ loggedInPage: page }) => {
  const { modal, value, save, writes, release } = await startUnknownSave(page, 't10 committed draft', { commit: true });
  const check = await becomeUnknown(page, modal);

  await check.click();
  await expect(modal.locator('[data-sten-recovery-status]')).toHaveText(/^Your save was applied as version \d+\.$/);
  await expect(value).toHaveValue('t10 committed draft');
  await expect(value).toBeFocused();
  await expect(save).toBeEnabled();
  await expect(modal.locator('[data-sten-current-check], [data-sten-unknown-recovery]')).toHaveCount(0);

  release();
  await page.waitForTimeout(500);
  await expect(modal).toBeVisible();
  await expect(value).toHaveValue('t10 committed draft');

  await waitForModalEvent(page, 'hidden.bs.modal', () => page.keyboard.press('Escape'));
  await page.reload();
  await expect(storedCell(page)).toHaveText('t10 committed draft', { useInnerText: false });
  expect(writes).toHaveLength(1);
});

test('T10 a save proven not committed keeps the draft; Reapply saves it onto the current version', async ({ loggedInPage: page }) => {
  const { modal, value, save, writes, release } = await startUnknownSave(page, 't10 lost draft', { commit: false });
  await saveFromOtherTab(page, 't10 their change');
  const check = await becomeUnknown(page, modal);

  await check.click();
  const result = modal.locator('[data-sten-current-check]');
  await expect(result.getByRole('heading', { name: 'Your save was not applied' })).toBeFocused();
  await expect(result).toContainText('t10 their change');
  await expect(result).not.toContainText('This check cannot tell');
  await expect(save).toBeDisabled();

  await result.getByRole('button', { name: 'Reapply draft to fresh form' }).click();
  await expect(modal.locator('[data-sten-reapplied-draft]')).toBeVisible();
  await expect(value).toHaveValue('t10 lost draft');
  await expect(save).toBeEnabled();

  await waitForModalEvent(page, 'hidden.bs.modal', () => save.click());
  await expect(storedCell(page)).toHaveText('t10 lost draft', { useInnerText: false });
  expect(writes).toHaveLength(2);

  const stale = page.waitForResponse((response) => response.request().method() !== 'GET'
    && isRepresentationWrite(new URL(response.url())));
  release();
  expect((await stale).status()).toBe(409);
  await page.reload();
  await expect(storedCell(page)).toHaveText('t10 lost draft', { useInnerText: false });
});
