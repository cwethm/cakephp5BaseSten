import { test, expect, seed } from './fixtures.js';

// UX-S01 T07: a read invalidated by dismissal or a newer read never reaches the modal.
const isRepresentationRead = (url) => url.pathname
  === `/language-dictionary/forms/${seed.formId}/representations/${seed.representationId}/edit`;

async function holdFirstRead(page) {
  let release;
  const released = new Promise((resolve) => { release = resolve; });
  let finished;
  const done = new Promise((resolve) => { finished = resolve; });
  let calls = 0;

  await page.route(isRepresentationRead, async (route) => {
    calls += 1;
    if (calls !== 1) {
      await route.continue();
      return;
    }
    try {
      const response = await route.fetch();
      const body = (await response.text()).replace('</form>', '<p id="stale-a-marker">stale</p></form>');
      await released;
      await route.fulfill({ response, body });
    } catch {
      // The page aborted the obsolete read; there is nothing left to deliver.
    } finally {
      finished();
    }
  });

  return {
    release: async () => {
      release();
      await done;
    },
  };
}

async function waitForModalEvent(page, eventName, action) {
  await page.evaluate((name) => {
    window.__t07ModalEvent = new Promise((resolve) => {
      document.querySelector('#dynamicModal').addEventListener(name, resolve, { once: true });
    });
  }, eventName);
  await action();
  await page.evaluate(() => window.__t07ModalEvent);
}

test('T07 a read dismissed while loading never fills the closed modal', async ({ loggedInPage: page }) => {
  await page.goto(`/language-dictionary/lexical-entries/${seed.entryId}/forms/${seed.formId}/edit`);
  const held = await holdFirstRead(page);
  const trigger = page.locator(`[data-sten-key="representation-modal-trigger-${seed.representationId}"]`);
  const modal = page.locator('#dynamicModal');

  await waitForModalEvent(page, 'shown.bs.modal', () => trigger.click());
  await waitForModalEvent(page, 'hidden.bs.modal', () => page.keyboard.press('Escape'));
  await held.release();
  await page.waitForTimeout(300);

  await expect(modal).toBeHidden();
  await expect(page.locator('#stale-a-marker')).toHaveCount(0);
  await expect(modal.locator('#representation-value')).toHaveCount(0);
});

test('T07 reopening while an obsolete read is pending keeps the new editor and writes once', async ({ loggedInPage: page }) => {
  await page.goto(`/language-dictionary/lexical-entries/${seed.entryId}/forms/${seed.formId}/edit`);
  const held = await holdFirstRead(page);
  const writes = [];
  page.on('request', (request) => {
    if (request.method() !== 'GET' && request.url().includes(`/representations/${seed.representationId}`)) {
      writes.push(request.url());
    }
  });
  const trigger = page.locator(`[data-sten-key="representation-modal-trigger-${seed.representationId}"]`);
  const modal = page.locator('#dynamicModal');
  const value = modal.locator('#representation-value');

  await waitForModalEvent(page, 'shown.bs.modal', () => trigger.click());
  await waitForModalEvent(page, 'hidden.bs.modal', () => page.keyboard.press('Escape'));
  await waitForModalEvent(page, 'shown.bs.modal', () => trigger.click());
  await expect(value).toBeVisible({ timeout: 10_000 });
  await value.fill('t07 fresh editor');

  await held.release();
  await page.waitForTimeout(300);
  await expect(page.locator('#stale-a-marker')).toHaveCount(0);
  await expect(value).toHaveValue('t07 fresh editor');

  const [response] = await Promise.all([
    page.waitForResponse((res) => res.request().method() !== 'GET'
      && res.url().includes(`/representations/${seed.representationId}`)),
    modal.locator('[type="submit"]').first().click(),
  ]);
  expect(response.status()).toBe(200);
  await expect(modal).toBeHidden();
  expect(writes).toHaveLength(1);
  await expect(page.locator(`#representation-${seed.representationId} td`).first())
    .toHaveText('t07 fresh editor', { useInnerText: false });
});
