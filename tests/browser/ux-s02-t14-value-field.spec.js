import AxeBuilder from '@axe-core/playwright';
import { test, expect, seed } from './fixtures.js';

test.describe.configure({ timeout: 60_000 });

// UX-S02 T14: the representation value field is composed from DynamicFormHelper bare controls. Its label,
// help and error resolve to the control, the invalid state survives a 422, and Unicode edits round-trip.
const editorPath = `/language-dictionary/lexical-entries/${seed.entryId}/forms/${seed.formId}/edit`;
const writePath = `/language-dictionary/forms/${seed.formId}/representations/${seed.representationId}`;
const isWrite = (url) => url.pathname === writePath;
const triggerSelector = `[data-sten-key="representation-modal-trigger-${seed.representationId}"]`;
const helpText = 'Type the value exactly as written, including any special characters.';

async function waitForDocumentEvent(page, eventNames, action) {
  await page.evaluate((names) => {
    window.__t14Event = Promise.all(names.map((name) => new Promise((resolve) => {
      const source = name.startsWith('sten:') ? document : document.querySelector('#dynamicModal');
      source.addEventListener(name, resolve, { once: true });
    })));
  }, [eventNames].flat());
  await action();
  await page.evaluate(() => window.__t14Event);
}

async function openEditor(page) {
  const modal = page.locator('#dynamicModal');
  await waitForDocumentEvent(page, ['sten:modal:opened', 'shown.bs.modal'], () => page.locator(triggerSelector).click());
  await expect(modal.locator('#representation-value')).toBeVisible({ timeout: 10_000 });

  return { modal, value: modal.locator('#representation-value') };
}

async function save(page, modal, expectedStatus) {
  const response = page.waitForResponse((res) => res.request().method() !== 'GET' && isWrite(new URL(res.url())));
  if (expectedStatus === 200) {
    await waitForDocumentEvent(page, 'hidden.bs.modal', () => modal.locator('[type="submit"]').first().click());
  } else {
    await modal.locator('[type="submit"]').first().click();
  }
  expect((await response).status()).toBe(expectedStatus);
}

test('T14 the value field is labelled and described by its help, then by its error and help after a 422', async ({ loggedInPage: page }) => {
  await page.goto(editorPath);
  const { modal, value } = await openEditor(page);

  await expect(value).toHaveAccessibleName('Value');
  await expect(value).toHaveAttribute('aria-describedby', 'representation-value-help');
  await expect(value).toHaveAccessibleDescription(helpText);
  await expect(modal.locator('#representation-value-help')).toBeVisible();
  await expect(value).not.toHaveAttribute('aria-invalid', /.*/);

  await value.fill(' \u00A0 ');
  await save(page, modal, 422);

  await expect(value).toBeFocused();
  await expect(value).toHaveValue(' \u00A0 ');
  await expect(value).toHaveAttribute('aria-invalid', 'true');
  await expect(value).toHaveAttribute('aria-describedby', 'representation-value-error representation-value-help');
  const error = modal.locator('#representation-value-error');
  await expect(error).toBeVisible();
  await expect(value).toHaveAccessibleDescription(`${(await error.innerText()).trim()} ${helpText}`);
  await expect(modal.locator('#representation-value-help')).toBeVisible();

  const results = await new AxeBuilder({ page })
    .include('#dynamicModal')
    .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa'])
    .analyze();
  expect(results.violations.map((v) => v.id)).toEqual([]);
});

test('T14 a Unicode value saves and redisplays exactly', async ({ loggedInPage: page }) => {
  await page.goto(editorPath);
  const first = await openEditor(page);
  const original = await first.value.inputValue();
  const unicode = 'sx\u02B7\u0259\u0294e\u0301m\u0313 \u0101';

  await first.value.fill(unicode);
  await save(page, first.modal, 200);

  const second = await openEditor(page);
  await expect(second.value).toHaveValue(unicode);
  await second.value.fill(original);
  await save(page, second.modal, 200);
});
