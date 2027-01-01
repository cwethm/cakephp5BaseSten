import { test, expect, seed } from './fixtures.js';

// UX-S01 T08: dirty, saving and outcome-unknown editors are guarded against dismissal and transfer.
// The 15 s outcome-unknown threshold is covered with short timers in the unit and integration tests.
const editorPath = `/language-dictionary/lexical-entries/${seed.entryId}/forms/${seed.formId}/edit`;
const isRepresentationWrite = (url) => url.pathname
  === `/language-dictionary/forms/${seed.formId}/representations/${seed.representationId}`;

async function waitForModalEvent(page, eventName, action) {
  await page.evaluate((name) => {
    window.__t08ModalEvent = new Promise((resolve) => {
      document.querySelector('#dynamicModal').addEventListener(name, resolve, { once: true });
    });
  }, eventName);
  await action();
  await page.evaluate(() => window.__t08ModalEvent);
}

function recordWrites(page) {
  const writes = [];
  page.on('request', (request) => {
    if (request.method() !== 'GET' && isRepresentationWrite(new URL(request.url()))) {
      writes.push(request.url());
    }
  });

  return writes;
}

async function openEditor(page) {
  const trigger = page.locator(`[data-sten-key="representation-modal-trigger-${seed.representationId}"]`);
  const modal = page.locator('#dynamicModal');
  await waitForModalEvent(page, 'shown.bs.modal', () => trigger.click());
  await expect(modal.locator('#representation-value')).toBeVisible({ timeout: 10_000 });

  return { trigger, modal, value: modal.locator('#representation-value') };
}

test('T08 a dirty editor asks before closing; Keep editing keeps the draft and Discard writes nothing', async ({ loggedInPage: page }) => {
  await page.goto(editorPath);
  const writes = recordWrites(page);
  const { trigger, modal, value } = await openEditor(page);
  const stored = await value.inputValue();

  await value.fill(`${stored} t08 draft`);
  await page.keyboard.press('Escape');

  const confirmation = modal.getByRole('alertdialog', { name: 'Discard unsaved changes?' });
  await expect(confirmation).toBeVisible();
  await expect(confirmation.getByRole('button', { name: 'Keep editing' })).toBeFocused();
  await expect(modal).toBeVisible();

  await page.keyboard.press('Escape');
  await expect(confirmation).toHaveCount(0);
  await expect(value).toBeFocused();
  await expect(value).toHaveValue(`${stored} t08 draft`);

  await modal.getByRole('link', { name: 'Back to Form' }).click();
  await expect(confirmation).toBeVisible();
  await waitForModalEvent(page, 'hidden.bs.modal', () => confirmation.getByRole('button', { name: 'Discard local changes' }).click());

  await expect(modal).toBeHidden();
  await expect(trigger).toBeFocused();
  expect(new URL(page.url()).pathname).toBe(editorPath);
  expect(writes).toHaveLength(0);
});

test('T08 a clean editor closes from X without asking and returns focus to its trigger', async ({ loggedInPage: page }) => {
  await page.goto(editorPath);
  const { trigger, modal } = await openEditor(page);

  await waitForModalEvent(page, 'hidden.bs.modal', () => modal.locator('.btn-close').click());

  await expect(modal).toBeHidden();
  await expect(trigger).toBeFocused();
});

test('T08 a pending save freezes the editor and cannot be dismissed until it ends', async ({ loggedInPage: page }) => {
  await page.goto(editorPath);
  let release;
  const released = new Promise((resolve) => { release = resolve; });
  await page.route(isRepresentationWrite, async (route) => {
    if (route.request().method() === 'GET') {
      await route.continue();
      return;
    }
    const response = await route.fetch();
    await released;
    await route.fulfill({ response });
  });
  const { modal, value } = await openEditor(page);

  await value.fill('t08 pending save');
  await modal.locator('[type="submit"]').first().click();
  await expect(value).toBeDisabled();
  await expect(modal.locator('[type="submit"]').first()).toBeDisabled();
  await expect(modal.locator('[data-sten-request-status]')).toHaveText('Saving; the request may already be processing.');

  await page.keyboard.press('Escape');
  await page.waitForTimeout(400);
  await expect(modal).toBeVisible();
  await expect(modal.getByRole('alertdialog')).toHaveCount(0);

  await waitForModalEvent(page, 'hidden.bs.modal', async () => release());
  await expect(modal).toBeHidden();
  await expect(page.locator(`#representation-${seed.representationId} td`).first())
    .toHaveText('t08 pending save', { useInnerText: false });
});
