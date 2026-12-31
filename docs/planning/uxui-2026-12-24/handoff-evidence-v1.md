# Branch handoff evidence and independent review (v1)

Branch `ai_team_digging1dec2426`. Merge base with `main`: `3353a4ab`.
**Gated commit: `05a8e21dab0322fbd7c7ba0d18da82a83081ca7f`.** It is `f91b9701` plus the review fixes below. The commit that adds this record changes documentation only.
Recorded 2026-12-31 for the slices-v2 §7 / `integration-handoff-v1.md` handoff step.

## Scope

31 commits on top of `3353a4ab` were reviewed (178 files, +30,717 lines):

| Slice | Commits |
| --- | --- |
| Planning and amendments | `cdb708cf`, `2385494c`, `ae09edec`, `50212c97`, `b2921df3` |
| R01 test DB, R05 locking, G12 browser gate | `1dbb79b4`, `2463278a`, `442a40bb`, `626c1bce`, `e9fc83a1`, `0ea9e2b9` |
| UX-S01 T01–T13 | `3cde8560` … `f06ba2f8` |
| S-SEC | `5557aa8e`, `fe24651b` |
| UX-S02 T14 | `ea5e30b5` |
| Dictionary / Lemon add flow and legacy-data migrations | `5866e90e` |
| UX-S03 T15, F1 | `c94de0c6`, `3a44e5a1` |
| Return-to-list after view, edit and delete | `f91b9701` |
| Handoff review fixes (this record) | `05a8e21d` |

32 commits on top of `3353a4ab`. The 31 reviewed commits changed 178 files (+30,717 lines); `05a8e21d` touches another 11 files.

`origin/main` (`63023730`) is 3 commits ahead: LemonTools CanaryController ("lingerers") and docs merges. `git merge-tree` reports a clean merge.

Versions: PHP 8.3.23, CakePHP 5.3.6, PHPUnit 11.5.56, Node 20.18.1, Vitest 2.1.x.

## Independent reviews

Three read-only code-review agents each covered a different part of the branch.

### UX-S01/S02 representation editor (`2463278a..ea5e30b5`)

| Finding | Severity | Disposition |
| --- | --- | --- |
| A failed enhanced save (5xx, malformed body or network error) left its request key held even after discard. Every representation editor shared the key `representation-form`, so Save silently stopped working everywhere until the page was reloaded. | High | **Fixed.** The editor key is now per representation (`representation-form-<id>`). A discarded, already-answered outcome-unknown form gives up its key at the next submit. The outcome-unknown form itself still keeps its key while it stays on the page, which keeps the T08/T10 contract. Regression test: `PendingWrite.integration.test.js` "after a 500 leaves A outcome-unknown, discarding it lets a reopened A save again". It fails without the fix. |

Also reviewed with no significant issues: R05 locking, M6 correlation, status mapping, draft preservation, escaping, modal generations, the dismissal guard, and conflict recovery.

### S-SEC and test infrastructure

| Finding | Severity | Disposition |
| --- | --- | --- |
| The non-isolated `run-browser.sh`, `ui-smoke/setup.sh` and `playwright.config.js` select the database only through `DB_DATABASE`. An inherited `DATABASE_URL` would override that and point them at the live database. | Medium (conditional) | **Open follow-up.** `DATABASE_URL` is not set in this Codespace. The scripts are hash-pinned by `IsolatedRunnerTest`, so the fix needs approved new hashes. The isolated runner already refuses `DATABASE_URL`. |
| The legacy smoke `start-server.sh` treats the auto-started dev server on :8765 as a stale smoke listener and kills it. | Low | **Open follow-up.** Same hash-pinning constraint. Workaround: use the isolated runner (port 8766). |

The S-SEC `UserAuthComponent::startup` fix had no significant issues.

### Dictionary, migrations, UX-S03 and list return (`5866e90e`, `c94de0c6`, `3a44e5a1`, `f91b9701`)

| Finding | Severity | Disposition |
| --- | --- | --- |
| If a form or representation save *throws* during Add Entry, the MyISAM `lexical_entries` row survives the rollback, and the cleanup only ran on `false`. | Medium | **Fixed.** The cleanup now also runs on `Throwable`, then rethrows. Regression test: `Slice2EditorControllerTest::testAddLexicalEntryRemovesMyIsamEntryWhenCanonicalFormSaveThrows`. It switches the table to MyISAM and fails without the fix. The cleanup only compensates, so migration `20261231180000_ConvertLexicalEntriesToInnoDb` now converts the table to InnoDB, making Add Entry a real transaction. It has been applied to live `cakephp_app` (see live-data-changes-v1.md §5). |
| Edit Cancel and the view's List Entries link replay a page that may no longer exist, which gives a 404. | Low | **Fixed.** All three return paths use `clampedListUrl()`. Test: `testEditAndViewListLinksClampAPageThatNoLongerExists`, which fails without the fix. |
| The index lists and searches `name`/`display_headword`. View shows the canonical representation, so the list can be stale after a representation edit. | Low | **Open follow-up.** This matches the approved UX-S03 contract. Keeping `display_headword` in sync is a product decision. |
| The backfill skips entries that have forms but no canonical form. | Low | **No action.** On `cakephp_app` there are 0 such entries and 0 entries without a canonical form. |

## Gates on `05a8e21d`

All gates ran in a clean detached worktree of `05a8e21d` with a real copy of `vendor/`. Composer autoloading resolved app classes to the worktree, not the main checkout. Environment: `DATABASE_URL` and `DATABASE_TEST_URL` unset, `DB_TEST_DATABASE=cakephp_test`.

| Gate | Result |
| --- | --- |
| LanguageDictionary PHPUnit (`plugins/LanguageDictionary/tests/TestCase`) | OK, 292 tests, 1,864 assertions |
| Root PHPUnit (`vendor/bin/phpunit`) | OK, 234 tests, 740 assertions |
| Vitest (`plugins/LemonTools/tests/js`) | OK, 26 files, 176 tests |
| PHPCS, changed files vs base | 60 changed PHP files; none above its base count |
| PHPStan level 8, changed `src` files vs base | 128 vs 130 at base: 0 new findings, 2 base findings fixed |
| G12 Playwright browser gate (`scripts/browser/run-browser.sh`, Chromium headless shell 1148) | **37 passed**, with seed-only entry data (see below) |

### G12 data source

The UX-S03 evidence ran G12 on the isolated runner with no live data. `ux-s03-t15-collection.spec.js:71` and `:146` expect the seeded "UI Smoke Entry" on the first unfiltered page. The non-isolated `run-browser.sh` copies `cakephp_app` into the browser database by default; that copy has about 8,000 entries ordered by id, which puts the seed (id 900001) on the last page.

| Run | Source data | Result |
| --- | --- | --- |
| `05a8e21d`, full suite | full `cakephp_app` copy | 35 passed; 2 T15 failures at `:71` and `:146` |
| `c94de0c6` (T15's own commit), T15 spec | full `cakephp_app` copy | the same 2 failures at the same lines; 2 passed |
| `05a8e21d`, full suite | `cakephp_app` copy with `lexical_entries` emptied (`UI_SMOKE_SOURCE_DB`); seed only | **37 passed** |

The same two tests fail on T15's own commit, so these failures come from the data source and predate the review fixes. Follow-up: make the T15 spec independent of the unfiltered first page, or make the non-isolated runner default to seed-only data. The temporary source and browser databases were dropped after each run.

## Not covered by this record

- Copilot, Devin and Kilo reviews (`integration-handoff-v1.md`): pending their operators.
- NVDA/VoiceOver sign-off (UX-S03 F2, UX-S01 T13): postponed by the owner.
- Moving English glosses to senses: deferred by the owner.
- Attachments: 282 rows point at missing assets, and `model` values are mixed (`LexicalEntries`, `LanguageDictionary.LexicalEntries`, `Words`).
- Live `cakephp_app` data changes in this session (`äö`→`x`, language merge, missing languages assigned, 4 empty forms trashed, language 5 abbreviation, attachments 7930–7933) were one-off SQL. They are now reproduced by LanguageDictionary migrations `20261231120000`–`170000`. The exact SQL, backups, rehearsal results and production decision are in [live-data-changes-v1.md](live-data-changes-v1.md).
- Human approval naming an exact SHA is still required before the PR is merged. The code gates above ran on `05a8e21d`. The data migrations (`76f9eb9d`) and the `lexical_entries` InnoDB conversion came later and were checked separately: both PHPUnit suites passed on them, and they were rehearsed as described in live-data-changes-v1.md. Approval must therefore name the branch head that contains them, not `05a8e21d`.
