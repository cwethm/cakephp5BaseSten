# UX-S03 evidence v1 — Lexical entry collection minimal path

Base: `ea5e30b5`. Plan: design-v2 AC09, user-needs U05/U06, slices-v2 §6, test-plan-v2 T15.
Committed 2026-12-31 on the owner's instruction.

## Decisions (owner approved the recommendation, 2026-12-28)

- **Collection:** Lexical Entries index (`/language-dictionary/lexical-entries`). No existing simple filter or
  collection endpoint existed (every LD index only paginated, and `DataTableHelper` is an unused stub), so the filter
  is built in the index template and controller, not in `DataTableHelper`. Non-goals kept: no bulk actions, saved
  filters, advanced sorting or DataTable rewrite. The existing column sort links are unchanged.
- **URL contract:** `?q=&language_id=&page=`. `q` is a trimmed string capped at 255 characters; a non-string is
  ignored. `language_id` must be the id of a listed language, otherwise it is ignored and not echoed. Submitting the
  form drops `page` (back to page 1); paginator links keep `q` and `language_id`. An out-of-range page keeps Cake's
  default 404.
- **Search:** case-insensitive contains match on the legacy `name` **or** `display_headword`, with `%`, `_` and `\`
  escaped so they match literally. The Headword cell (and the delete confirmation) shows `name`, falling back to
  `display_headword`.
- **Markup:** a plain `GET` form (`role="search"`, "Search lexical entries") with "Search headwords" and "Language"
  (All languages + languages ordered by name). Hooks: `[data-sten-collection]` root, `[data-sten-collection-form]`,
  a persistent `role="status"` `[data-sten-collection-status]` outside the replaceable
  `[data-sten-collection-results]` region (heading, tokens, table, paginator, empty states).
- **Tokens:** one link per active value with the accessible name "Remove search: {q}" / "Remove language: {name}".
  Each removes only its own parameter (and `page`). "Clear all" appears with results.
- **Empty states:** "No lexical entries yet." + "Create the first lexical entry" when the table is empty; "No entries
  match your search." + "Clear search and filters" when filters exclude everything. The unfiltered existence query
  runs only for a filtered empty page.
- **Enhancement (`webroot/js/bindings/CollectionRefreshBinding.js`):** delegated on `document`. Handles the form
  submit and plain left-clicks on links inside the results region that point back to the same collection path
  (tokens, clear, pagination, sort). It fetches the GET URL, then replaces the results region, copies the status text
  and syncs the form values from the server response, and calls `pushState`; `popstate` reloads without pushing.
  - Obsolete reads: each refresh aborts the previous request and carries a sequence number; any response that is not
    the latest is discarded.
  - Failure (HTTP error, network error, or a response without the collection): the previous results stay, get
    `data-stale="true"`, and the status says "Results could not be updated. Showing previous results.".
    `aria-busy` is set only while a request is in flight.
  - If the trigger was inside the replaced region, focus moves to the "Results" heading (`tabindex="-1"`).
- **Paginator accessibility fix (local):** BootstrapUI renders disabled previous/next as `href`-less links with an
  `aria-label` (axe `aria-prohibited-attr`) and hides their text. This index passes per-call templates that render
  them as `<span aria-disabled="true">` text. F1 later moved this into the app-wide paginator config.
- **Test data:** the shared browser seed is unchanged; the browser spec uses the seeded "UI Smoke Entry" and its
  language, and pagination/multi-language cases are covered by PHP integration tests that insert their own rows.

## T15 results (isolated remote runner, no live or codespace data)

| Step | Result |
|---|---|
| Red — HEAD controller, template, binder, layout; binding removed; new tests | PHP 7 of 7 failed; vitest 9 of 9 failed; browser 4 of 4 failed |
| Green — `LexicalEntriesCollectionControllerTest.php` | OK (7 tests, 106 assertions) |
| Green — `CollectionRefreshBinding.test.js` | 9 passed |
| Green — `ux-s03-t15-collection.spec.js` | 4 passed; `--repeat-each 3` 12 passed (search/filter/tokens/reload/back with axe clean in initial, filtered and no-match states; obsolete slow response discarded; failure keeps previous results; no-JavaScript search, token removal and clear) |
| LanguageDictionary PHPUnit | OK (282 tests, 1773 assertions) |
| Root PHPUnit | OK (234 tests, 740 assertions) |
| JavaScript | 108 unit and 67 integration tests passed |
| G8 / G9 | Pass |
| G12 | 37 passed |
| G10 | 0 new diagnostics; the 3 remaining line-length warnings in `index.php` are the pre-existing View/Edit/counter lines |
| G11 | 56 findings, equal to baseline; 0 new |

Two failures found during green runs were fixed before the results above: a spec selector ambiguity (`Language`
also matched the "Remove language" token, now `exact`), and the BootstrapUI disabled-paginator axe violation above.

All disposable databases, accounts, containers, the bridge network and the image were removed afterwards, and removal
was verified.

## Follow-ups

- **F1 (done 2026-12-31):** the disabled previous/next templates are now set once in the `BootstrapUI.Paginator`
  helper config in `src/View/AppView.php`, so every paginated index renders them as inactive text; the per-call
  templates were removed from the Lexical Entries index. `testOtherIndexesRenderDisabledPrevNextAsText` covers the
  Languages index.
- **F2:** the per-release NVDA/VoiceOver manual check should include the collection: the status announcement after a
  refresh, the token names, and focus landing on "Results" after a token, clear or page link.
