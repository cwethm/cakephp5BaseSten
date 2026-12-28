import AxeBuilder from '@axe-core/playwright';
import { test, expect, seed } from './fixtures.js';

test.describe.configure({ timeout: 60_000 });

// UX-S01 T13: the representation modal is a named, contained dialog whose focus and announcements are
// predictable from the keyboard, with zero axe WCAG 2.1 A/AA violations in every recovery state.
const editorPath = `/language-dictionary/lexical-entries/${seed.entryId}/forms/${seed.formId}/edit`;
const writePath = `/language-dictionary/forms/${seed.formId}/representations/${seed.representationId}`;
const isWrite = (url) => url.pathname === writePath;
const triggerSelector = `[data-sten-key="representation-modal-trigger-${seed.representationId}"]`;

async function waitForModalEvent(page, eventNames, action) {
  await page.evaluate((names) => {
    window.__t13ModalEvent = Promise.all(names.map((name) => new Promise((resolve) => {
      const source = name.startsWith('sten:') ? document : document.querySelector('#dynamicModal');
      source.addEventListener(name, resolve, { once: true });
    })));
  }, [eventNames].flat());
  await action();
  await page.evaluate(() => window.__t13ModalEvent);
}

async function openEditor(page, { keyboard = false } = {}) {
  const trigger = page.locator(triggerSelector);
  const modal = page.locator('#dynamicModal');
  // Content can load before Bootstrap finishes showing; Escape is ignored while the modal is still transitioning.
  await waitForModalEvent(page, ['sten:modal:opened', 'shown.bs.modal'], async () => {
    if (keyboard) {
      await trigger.focus();
      await page.keyboard.press('Enter');
    } else {
      await trigger.click();
    }
  });
  await expect(modal.locator('#representation-value')).toBeVisible({ timeout: 10_000 });

  return { trigger, modal, value: modal.locator('#representation-value') };
}

async function expectNoAxeViolations(page, state) {
  const results = await new AxeBuilder({ page })
    .include('#dynamicModal')
    .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa'])
    .analyze();
  expect(results.violations.map((v) => `${state}: ${v.id} ${v.nodes.map((n) => n.target.join(' ')).join(', ')}`)).toEqual([]);
}

async function expectUniqueIdsAndResolvedReferences(page) {
  const problems = await page.evaluate(() => {
    const issues = [];
    const counts = new Map();
    document.querySelectorAll('[id]').forEach((el) => counts.set(el.id, (counts.get(el.id) || 0) + 1));
    counts.forEach((count, id) => { if (count > 1) issues.push(`duplicate id ${id} x${count}`); });
    const modal = document.querySelector('#dynamicModal');
    modal.querySelectorAll('label[for]').forEach((label) => {
      if (!document.getElementById(label.htmlFor)) issues.push(`label for missing ${label.htmlFor}`);
    });
    modal.querySelectorAll('[aria-describedby], [aria-labelledby]').forEach((el) => {
      ['aria-describedby', 'aria-labelledby'].forEach((attr) => {
        (el.getAttribute(attr) || '').split(/\s+/).filter(Boolean).forEach((ref) => {
          if (!document.getElementById(ref)) issues.push(`${attr} missing ${ref}`);
        });
      });
    });

    return issues;
  });
  expect(problems).toEqual([]);
}

async function expectTabContained(page, container) {
  const controls = container.locator('a[href], button, input, select, textarea')
    .and(container.locator(':visible:not(:disabled):not([tabindex="-1"])'));
  const first = controls.first();
  const last = controls.last();
  await last.focus();
  await expect(last).toBeFocused();
  await page.keyboard.press('Tab');
  await expect(first).toBeFocused();
  await page.keyboard.press('Shift+Tab');
  await expect(last).toBeFocused();
}

test('T13 keyboard open names the dialog, focuses the first control, traps Tab and returns focus on Escape', async ({ loggedInPage: page }) => {
  await page.setViewportSize({ width: 1280, height: 800 });
  await page.goto(editorPath);
  const { trigger, modal } = await openEditor(page, { keyboard: true });

  await expect(modal).toHaveAttribute('role', 'dialog');
  await expect(modal).toHaveAttribute('aria-modal', 'true');
  await expect(modal).toHaveAttribute('aria-labelledby', 'dynamicModalLabel');
  await expect(page.getByRole('dialog', { name: /^Edit Representation: .+/ })).toBeVisible();
  await expect(modal.locator('.btn-close')).toHaveAccessibleName('Close');
  await expect(modal.locator('#representation-type-id')).toBeFocused();
  await expect(page.locator('body')).not.toHaveAttribute('aria-busy', 'true');
  await expect(page.locator('#dynamicModalAnnouncer')).toHaveCount(1);
  expect(await page.locator('#dynamicModalAnnouncer').evaluate((el) => el.closest('#dynamicModal') === null)).toBe(true);
  expect(await trigger.evaluate((el) => el.closest('[inert]') !== null)).toBe(true);

  await expectNoAxeViolations(page, 'open');
  await expectUniqueIdsAndResolvedReferences(page);
  await expectTabContained(page, modal);

  await waitForModalEvent(page, 'hidden.bs.modal', () => page.keyboard.press('Escape'));
  await expect(trigger).toBeFocused();
  await expect(page.locator('[inert]')).toHaveCount(0);
});

test('T13 a dirty dismissal keeps focus inside the confirmation', async ({ loggedInPage: page }) => {
  await page.goto(editorPath);
  const { modal, value } = await openEditor(page);
  await value.fill('t13 dirty draft');

  await page.keyboard.press('Escape');
  const confirmation = modal.getByRole('alertdialog');
  await expect(confirmation).toBeVisible();
  await expect(confirmation.getByRole('button', { name: 'Keep editing' })).toBeFocused();
  await expectTabContained(page, confirmation);
  await page.keyboard.press('Escape');
  await expect(confirmation).toHaveCount(0);
  await expect(value).toHaveValue('t13 dirty draft');
});

test('T13 validation shows one alert, focuses the invalid control and keeps references resolvable', async ({ loggedInPage: page }) => {
  await page.goto(editorPath);
  const { modal, value } = await openEditor(page);
  await value.fill('   ');
  const response = page.waitForResponse((res) => res.request().method() !== 'GET' && isWrite(new URL(res.url())));
  await modal.locator('[type="submit"]').first().click();
  expect((await response).status()).toBe(422);

  await expect(value).toBeFocused();
  await expect(value).toHaveAttribute('aria-invalid', 'true');
  await expect(modal.getByRole('alert')).toHaveCount(1);
  await expectNoAxeViolations(page, 'validation');
  await expectUniqueIdsAndResolvedReferences(page);

  await value.fill(' \t ');
  const secondResponse = page.waitForResponse((res) => res.request().method() !== 'GET' && isWrite(new URL(res.url())));
  await modal.locator('[type="submit"]').first().click();
  expect((await secondResponse).status()).toBe(422);
  await expect(value).toHaveValue(' \t ');
  await expect(value).toBeFocused();
  await expectUniqueIdsAndResolvedReferences(page);
});

test('T13 the conflict state focuses its summary and passes axe', async ({ loggedInPage: page }) => {
  await page.goto(editorPath);
  const { modal, value } = await openEditor(page);
  await value.fill('t13 conflict draft');

  const other = await page.context().newPage();
  await other.goto(editorPath);
  const otherEditor = await openEditor(other);
  await otherEditor.value.fill('t13 concurrent change');
  await waitForModalEvent(other, 'hidden.bs.modal', () => otherEditor.modal.locator('[type="submit"]').first().click());
  await other.close();

  const response = page.waitForResponse((res) => res.request().method() !== 'GET' && isWrite(new URL(res.url())));
  await modal.locator('[type="submit"]').first().click();
  expect((await response).status()).toBe(409);
  await expect(modal.locator('#representation-conflict-summary')).toBeFocused();
  await expectNoAxeViolations(page, 'conflict');
  await expectUniqueIdsAndResolvedReferences(page);
  await expectTabContained(page, modal);
});

test('T13 the unknown state passes axe and keeps focus inside the dialog', async ({ loggedInPage: page }) => {
  await page.goto(editorPath);
  await page.route(isWrite, (route) => (route.request().method() === 'GET' ? route.continue() : route.abort()));
  const { modal, value } = await openEditor(page);
  await value.fill('t13 unknown draft');
  await modal.locator('[type="submit"]').first().click();

  await expect(modal.locator('form').first()).toHaveAttribute('data-sten-request-state', 'unknown');
  expect(await modal.evaluate((el) => el.contains(document.activeElement))).toBe(true);
  await expectNoAxeViolations(page, 'unknown');
  await expectTabContained(page, modal);
});

test('T13 a successful save focuses the record action and announces outside the dialog', async ({ loggedInPage: page }) => {
  await page.goto(editorPath);
  const { modal, value } = await openEditor(page);
  const original = await value.inputValue();
  await value.fill(`${original} t13`);

  await waitForModalEvent(page, 'hidden.bs.modal', () => modal.locator('[type="submit"]').first().click());
  await expect(page.locator(triggerSelector)).toBeFocused();
  await expect(page.locator('#dynamicModalAnnouncer')).not.toHaveText('');

  const reopened = await openEditor(page);
  await expectUniqueIdsAndResolvedReferences(page);
  await reopened.value.fill(original);
  await waitForModalEvent(page, 'hidden.bs.modal', () => reopened.modal.locator('[type="submit"]').first().click());
  await expect(page.locator(triggerSelector)).toBeFocused();
});

for (const width of [320, 640]) {
  test(`T13 at ${width}px the dialog has no horizontal scroll and every control is reachable`, async ({ loggedInPage: page }) => {
    await page.setViewportSize({ width, height: 800 });
    await page.goto(editorPath);
    const { modal } = await openEditor(page);

    const overflow = await page.evaluate(() => {
      const modalEl = document.querySelector('#dynamicModal');
      const content = modalEl.querySelector('.modal-content');
      const body = modalEl.querySelector('.modal-body');
      return {
        page: document.documentElement.scrollWidth - document.documentElement.clientWidth,
        overflowing: Array.from(document.body.querySelectorAll('*'))
          .filter((el) => el.getBoundingClientRect().right > window.innerWidth)
          .slice(0, 15).map((el) => `${el.tagName}#${el.id}.${el.getAttribute('class') || ''}`),
        modal: modalEl.scrollWidth - modalEl.clientWidth,
        content: content.scrollWidth - content.clientWidth,
        body: body.scrollWidth - body.clientWidth,
        right: content.getBoundingClientRect().right - window.innerWidth,
      };
    });
    expect(overflow.page, overflow.overflowing.join(', ')).toBeLessThanOrEqual(0);
    expect(overflow.modal).toBeLessThanOrEqual(0);
    expect(overflow.content).toBeLessThanOrEqual(0);
    expect(overflow.body).toBeLessThanOrEqual(0);
    expect(overflow.right).toBeLessThanOrEqual(0);

    const controls = modal.locator('input:not([type="hidden"]), select, textarea, button');
    const total = await controls.count();
    for (let i = 0; i < total; i += 1) {
      const control = controls.nth(i);
      if (!(await control.isVisible())) continue;
      await control.scrollIntoViewIfNeeded();
      const box = await control.boundingBox();
      expect(box.x).toBeGreaterThanOrEqual(0);
      expect(box.x + box.width).toBeLessThanOrEqual(width + 1);
    }
    await expectNoAxeViolations(page, `${width}px`);
  });
}
