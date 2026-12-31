import { afterEach, beforeEach, describe, expect, test, vi } from 'vitest';
import { loadBrowserScript } from '../helpers/loadBrowserScript.js';

// UX-S03 T15: the collection refreshes results, status, form and URL together, ignores obsolete reads
// and keeps the previous results (marked not updated) when a refresh fails.
describe('CollectionRefreshBinding', () => {
  let binding;
  let fetchMock;
  let pushState;

  const page = ({ q = '', status = '2 entries.', rows = ['Headword One'], token = '' } = {}) => `
    <div data-sten-collection="lexical-entries">
      <form method="get" action="/ld/entries" role="search" data-sten-collection-form>
        <label for="q">Search headwords</label><input type="search" id="q" name="q" value="${q}">
        <select id="lang" name="language_id"><option value="">All</option><option value="1">One</option></select>
        <button type="submit" id="go">Search</button>
      </form>
      <p role="status" data-sten-collection-status>${status}</p>
      <div data-sten-collection-results>
        <h4 tabindex="-1" data-sten-collection-heading>Results</h4>
        ${token}
        <table><tbody>${rows.map((r) => `<tr><td>${r}</td></tr>`).join('')}</tbody></table>
        <ul class="pagination"><li><a id="next" href="/ld/entries?page=2">next</a></li></ul>
        <a id="view" href="/ld/entries/view/1">View</a>
      </div>
    </div>`;

  const htmlResponse = (html, ok = true) => ({ ok, status: ok ? 200 : 500, text: () => Promise.resolve(html) });
  const deferred = () => {
    let resolve;
    const promise = new Promise((r) => { resolve = r; });
    return { promise, resolve };
  };
  const flush = () => new Promise((r) => setTimeout(r, 0));
  const results = () => document.querySelector('[data-sten-collection-results]');
  const statusText = () => document.querySelector('[data-sten-collection-status]').textContent.trim();
  const rowTexts = () => [...document.querySelectorAll('[data-sten-collection-results] td')].map((td) => td.textContent);
  const click = (el, init = {}) => {
    const event = new MouseEvent('click', { bubbles: true, cancelable: true, button: 0, ...init });
    el.dispatchEvent(event);
    return event;
  };

  beforeEach(async () => {
    await loadBrowserScript('webroot/js/bindings/CollectionRefreshBinding.js');
    document.body.innerHTML = page();
    fetchMock = vi.fn();
    pushState = vi.spyOn(window.history, 'pushState').mockImplementation(() => {});
    binding = new window.CollectionRefreshBinding({ logger: { warn: vi.fn() }, fetch: fetchMock });
    binding.attach(document);
  });

  afterEach(() => {
    binding.detach(document);
    vi.restoreAllMocks();
  });

  test('submitting the search form fetches the GET URL and replaces results, status, form and history together', async () => {
    fetchMock.mockResolvedValue(htmlResponse(page({ q: 'two', status: '1 entry matches your search.', rows: ['Headword Two'] })));
    document.getElementById('q').value = '  two';
    document.getElementById('lang').value = '';

    const event = new Event('submit', { bubbles: true, cancelable: true });
    document.querySelector('form').dispatchEvent(event);
    expect(event.defaultPrevented).toBe(true);
    expect(results().getAttribute('aria-busy')).toBe('true');
    await flush();

    const requested = new URL(fetchMock.mock.calls[0][0]);
    expect(requested.pathname).toBe('/ld/entries');
    expect(requested.search).toBe('?q=++two');
    expect(rowTexts()).toEqual(['Headword Two']);
    expect(statusText()).toBe('1 entry matches your search.');
    expect(document.getElementById('q').value).toBe('two');
    expect(results().hasAttribute('aria-busy')).toBe(false);
    expect(pushState).toHaveBeenCalledWith(expect.anything(), '', requested.href);
  });

  test('pagination and token links inside the results are refreshed in place and move focus to the results heading', async () => {
    fetchMock.mockResolvedValue(htmlResponse(page({ rows: ['Page Two Row'] })));

    const event = click(document.getElementById('next'));
    expect(event.defaultPrevented).toBe(true);
    await flush();

    expect(rowTexts()).toEqual(['Page Two Row']);
    expect(document.activeElement).toBe(document.querySelector('[data-sten-collection-heading]'));
  });

  test('ignores links to other pages, modified clicks and already-handled clicks', () => {
    expect(click(document.getElementById('view')).defaultPrevented).toBe(false);
    expect(click(document.getElementById('next'), { ctrlKey: true }).defaultPrevented).toBe(false);
    expect(click(document.getElementById('next'), { button: 1 }).defaultPrevented).toBe(false);
    expect(fetchMock).not.toHaveBeenCalled();
  });

  test('an obsolete response that arrives after a newer one is discarded', async () => {
    const slow = deferred();
    const fast = deferred();
    fetchMock.mockReturnValueOnce(slow.promise).mockReturnValueOnce(fast.promise);

    click(document.getElementById('next'));
    document.querySelector('form').dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
    expect(fetchMock.mock.calls[0][1].signal.aborted).toBe(true);

    fast.resolve(htmlResponse(page({ status: 'newest', rows: ['Newest'] })));
    await flush();
    slow.resolve(htmlResponse(page({ status: 'obsolete', rows: ['Obsolete'] })));
    await flush();

    expect(rowTexts()).toEqual(['Newest']);
    expect(statusText()).toBe('newest');
    expect(pushState).toHaveBeenCalledTimes(1);
  });

  test.each([
    ['a server error', () => Promise.resolve(htmlResponse('<p>oops</p>', false))],
    ['a network error', () => Promise.reject(new TypeError('offline'))],
    ['a response without the collection', () => Promise.resolve(htmlResponse('<p>login</p>'))],
  ])('after %s the previous results stay and are marked as not updated', async (_label, respond) => {
    fetchMock.mockImplementation(respond);

    click(document.getElementById('next'));
    await flush();

    expect(rowTexts()).toEqual(['Headword One']);
    expect(results().dataset.stale).toBe('true');
    expect(results().hasAttribute('aria-busy')).toBe(false);
    expect(statusText()).toBe('Results could not be updated. Showing previous results.');
    expect(pushState).not.toHaveBeenCalled();
  });

  test('a later successful refresh clears the not-updated mark', async () => {
    fetchMock.mockRejectedValueOnce(new TypeError('offline')).mockResolvedValueOnce(htmlResponse(page({ rows: ['Fresh'] })));

    click(document.getElementById('next'));
    await flush();
    click(document.getElementById('next'));
    await flush();

    expect(rowTexts()).toEqual(['Fresh']);
    expect(results().hasAttribute('data-stale')).toBe(false);
  });

  test('browser history navigation reloads the collection for the current URL without pushing', async () => {
    fetchMock.mockResolvedValue(htmlResponse(page({ q: 'back', rows: ['From History'] })));
    window.history.replaceState(null, '', '/ld/entries?q=back');

    window.dispatchEvent(new PopStateEvent('popstate'));
    await flush();

    expect(new URL(fetchMock.mock.calls[0][0]).search).toBe('?q=back');
    expect(rowTexts()).toEqual(['From History']);
    expect(document.getElementById('q').value).toBe('back');
    expect(pushState).not.toHaveBeenCalled();
  });

  test('a refresh redirected to the login page keeps the previous results and offers sign-in', async () => {
    fetchMock.mockResolvedValue({
      ok: true,
      status: 200,
      redirected: true,
      url: `${window.location.origin}/login?redirect=%2Fld%2Fentries`,
      text: () => Promise.resolve('<form action="/login"><input name="password"></form>'),
    });

    click(document.getElementById('next'));
    await flush();

    expect(rowTexts()).toEqual(['Headword One']);
    expect(results().dataset.stale).toBe('true');
    expect(statusText()).toMatch(/^Your session has ended\. Showing previous results\./);
    const signIn = document.querySelector('[data-sten-collection-status] a[data-sten-sign-in]');
    expect(signIn.getAttribute('href')).toBe('/login');
    expect(signIn.target).toBe('_blank');
    expect(pushState).not.toHaveBeenCalled();
  });

  test('detaching one root keeps history navigation working for the roots still attached', async () => {
    const other = document.createElement('div');
    binding.attach(other);
    binding.detach(other);
    fetchMock.mockResolvedValue(htmlResponse(page({ q: 'still', rows: ['Still Attached'] })));
    window.history.replaceState(null, '', '/ld/entries?q=still');

    window.dispatchEvent(new PopStateEvent('popstate'));
    await flush();

    expect(fetchMock).toHaveBeenCalledTimes(1);
    expect(rowTexts()).toEqual(['Still Attached']);
  });
});
