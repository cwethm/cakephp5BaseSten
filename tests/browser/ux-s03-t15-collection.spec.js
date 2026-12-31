import AxeBuilder from '@axe-core/playwright';
import { test as base, expect, seed } from './fixtures.js';

const test = base.extend({
  currentHeadword: async ({ loggedInPage: page }, use) => {
    // Earlier editor specs save changes to the shared canonical representation.
    await page.goto(`/language-dictionary/forms/${seed.formId}/representations/${seed.representationId}/edit`);
    const value = page.locator('#representation-value');
    await expect(value).toHaveValue(/\S/);
    await use(await value.inputValue());
  },
});

test.describe.configure({ timeout: 60_000 });

// UX-S03 T15: the lexical entry collection searches, filters and pages from the URL, refreshes results,
// count, paginator and filters together, rejects obsolete reads, keeps old results on failure and
// works without JavaScript.
const indexPath = '/language-dictionary/lexical-entries';
const isIndex = (url) => new URL(url).pathname === indexPath;
const languageName = 'Secwepemctsin';

const results = (page) => page.locator('[data-sten-collection-results]');
const status = (page) => page.locator('[data-sten-collection-status]');
const headwordCells = (page) => results(page).locator('tbody tr td:nth-child(2)');
const expectUrl = (page, predicate) => expect.poll(() => predicate(new URL(page.url()))).toBe(true);

async function search(page, { q, language }) {
  const form = page.getByRole('search', { name: 'Search lexical entries' });
  if (q !== undefined) {
    await form.getByLabel('Search headwords').fill(q);
  }
  if (language !== undefined) {
    await form.getByLabel('Language', { exact: true }).selectOption({ label: language });
  }
  await form.getByRole('button', { name: 'Search' }).click();
}

async function expectNoAxeViolations(page, state) {
  const found = await new AxeBuilder({ page })
    .include('[data-sten-collection]')
    .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa'])
    .analyze();
  expect(found.violations.map((v) => `${state}: ${v.id} ${v.nodes.map((n) => n.target.join(' ')).join(', ')}`)).toEqual([]);
}

test('T15 search, filter tokens and reload all restore from the URL without a full page load', async ({
  loggedInPage: page, currentHeadword,
}) => {
  await page.goto(indexPath);
  const unfilteredHeadwords = await headwordCells(page).allTextContents();
  await page.evaluate(() => { window.__t15SamePage = true; });
  await expectNoAxeViolations(page, 'initial');

  await search(page, { q: 'UI Smoke', language: languageName });
  await expectUrl(page, (url) => url.searchParams.get('q') === 'UI Smoke'
    && url.searchParams.get('language_id') !== null);
  await expect(headwordCells(page)).toContainText([currentHeadword]);
  await expect(status(page)).toHaveText(/^\d+ (entry matches|entries match) your search\.$/);
  expect(await page.evaluate(() => window.__t15SamePage)).toBe(true);
  await expectNoAxeViolations(page, 'filtered');

  const languageToken = page.getByRole('link', { name: `Remove language: ${languageName}` });
  await expect(page.getByRole('link', { name: 'Remove search: UI Smoke' })).toBeVisible();
  await languageToken.click();
  await expectUrl(page, (url) => url.searchParams.get('q') === 'UI Smoke' && !url.searchParams.has('language_id'));
  await expect(languageToken).toHaveCount(0);
  await expect(page.getByLabel('Language', { exact: true })).toHaveValue('');
  await expect(page.getByLabel('Search headwords')).toHaveValue('UI Smoke');
  await expect(page.locator('[data-sten-collection-heading]')).toBeFocused();
  expect(await page.evaluate(() => window.__t15SamePage)).toBe(true);

  await page.reload();
  await expect(page.getByLabel('Search headwords')).toHaveValue('UI Smoke');
  await expect(headwordCells(page)).toContainText([currentHeadword]);

  await search(page, { q: 'zz-no-such-headword' });
  await expect(status(page)).toHaveText('No entries match your search.');
  await expect(results(page).locator('table')).toHaveCount(0);
  await expectNoAxeViolations(page, 'no matches');
  await results(page).getByRole('link', { name: 'Clear search and filters' }).click();
  await expectUrl(page, (url) => url.pathname === indexPath && url.search === '');
  await expect(page.getByLabel('Search headwords')).toHaveValue('');
  await expect(headwordCells(page)).toHaveText(unfilteredHeadwords);

  await page.goBack();
  await expect(page.getByLabel('Search headwords')).toHaveValue('zz-no-such-headword');
  await expect(status(page)).toHaveText('No entries match your search.');
});

test('T15 an obsolete slow response never overwrites a newer result', async ({ loggedInPage: page, currentHeadword }) => {
  await page.goto(indexPath);
  let releaseSlow;
  const slowGate = new Promise((resolve) => { releaseSlow = resolve; });
  await page.route((url) => isIndex(url) && url.searchParams.get('q') === 'zz-slow', async (route) => {
    const response = await route.fetch();
    await slowGate;
    await route.fulfill({ response }).catch(() => {});
  });

  await search(page, { q: 'zz-slow' });
  await search(page, { q: currentHeadword });
  await expect(headwordCells(page)).toContainText([currentHeadword]);
  releaseSlow();
  await page.waitForTimeout(300);

  await expect(headwordCells(page)).toContainText([currentHeadword]);
  await expect(page.getByLabel('Search headwords')).toHaveValue(currentHeadword);
  await expectUrl(page, (url) => url.searchParams.get('q') === currentHeadword);
});

test('T15 a failed refresh keeps the previous results and says they were not updated', async ({
  loggedInPage: page, currentHeadword,
}) => {
  await page.goto(`${indexPath}?q=UI+Smoke`);
  await page.route((url) => isIndex(url) && url.searchParams.get('q') === 'zz-fail', (route) => route.fulfill({
    status: 500,
    contentType: 'text/html',
    body: '<p>Server error</p>',
  }));

  await search(page, { q: 'zz-fail' });
  await expect(status(page)).toHaveText('Results could not be updated. Showing previous results.');
  await expect(results(page)).toHaveAttribute('data-stale', 'true');
  await expect(results(page)).not.toHaveAttribute('aria-busy', /.*/);
  await expect(headwordCells(page)).toContainText([currentHeadword]);
  await expectUrl(page, (url) => url.searchParams.get('q') === 'UI Smoke');
});

test('T15 search, tokens and clearing work without JavaScript', async ({ browser, loggedInPage, currentHeadword }) => {
  const context = await browser.newContext({
    javaScriptEnabled: false,
    storageState: await loggedInPage.context().storageState(),
  });

  try {
    const page = await context.newPage();
    await page.goto(indexPath);
    const unfilteredHeadwords = await headwordCells(page).allTextContents();
    await Promise.all([
      page.waitForURL((url) => url.searchParams.get('q') === 'UI Smoke'),
      search(page, { q: 'UI Smoke', language: languageName }),
    ]);
    await expect(headwordCells(page)).toContainText([currentHeadword]);
    await expect(page.getByLabel('Language', { exact: true })).toHaveValue(/^\d+$/);

    await Promise.all([
      page.waitForURL((url) => !url.searchParams.has('q') && url.searchParams.has('language_id')),
      page.getByRole('link', { name: 'Remove search: UI Smoke' }).click(),
    ]);
    await expect(page.getByLabel('Search headwords')).toHaveValue('');

    await Promise.all([
      page.waitForURL((url) => url.searchParams.get('q') === 'zz-no-such-headword'),
      search(page, { q: 'zz-no-such-headword' }),
    ]);
    await expect(status(page)).toHaveText('No entries match your search.');
    await Promise.all([
      page.waitForURL((url) => url.pathname === indexPath && url.search === ''),
      page.getByRole('link', { name: 'Clear search and filters' }).click(),
    ]);
    await expect(headwordCells(page)).toHaveText(unfilteredHeadwords);
  } finally {
    await context.close();
  }
});
