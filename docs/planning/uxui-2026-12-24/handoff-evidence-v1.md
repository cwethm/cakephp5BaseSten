# Branch handoff evidence and independent review (v1)

Branch `ai_team_digging1dec2426`. `origin/main` (`63023730`) is merged in, so the merge base with `main` is now `63023730`.
**Original gated commit: `1142d906b8ea1c56a52729eaccbae9e05a294a52`.** Every gate G1–G12 ran on it (see [Gates on `1142d906`](#gates-on-1142d906)). See [Headword and Forms display follow-up](#headword-and-forms-display-follow-up) for the latest tested revision.
Recorded 2026-12-31 for the slices-v2 §7 / `integration-handoff-v1.md` handoff step. The first version gated `05a8e21d`; that section is kept below as history.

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
| Handoff review fixes | `05a8e21d` |
| Live-data migrations and InnoDB conversion | `76f9eb9d`, `fc22dcc3` (docs: `0fb515e3`, `0f39d031`) |
| Devin review fixes | `f31f4377` |
| Script safety (Kilo item 5) | `9baaeda2` |
| Merge of `origin/main` and canary hardening | `74fce961`, `02bfa7a2`, `1142d906` |

At `1142d906` the branch is 43 commits ahead of `origin/main` (42 plus the merge) and 0 behind: 190 files, +32,034/−312. The 31 originally reviewed commits changed 178 files (+30,717 lines).

**Do not squash.** Merge with the per-slice commits intact so a slice can be reverted on its own. `5866e90e` (Dictionary/Lemon add flow plus the legacy-data migrations) is large and touches data, so ask for it to be reviewed on its own.

Versions: PHP 8.3.23, CakePHP 5.3.6, PHPUnit 11.5.56, Node 20.18.1, Vitest 2.1.9, Playwright 1.49.1. The PHPUnit in `vendor/` is 11.5.56 and now matches `composer.lock`, so the earlier `vendor/` drift is fixed.

## Independent reviews

Three read-only code-review agents each covered a different part of the branch. They were run as part of this work, so they are a self-check, not independent review; the external reviews are listed under [External review feedback](#external-review-feedback).

### UX-S01/S02 representation editor (`2463278a..ea5e30b5`)

| Finding | Severity | Disposition |
| --- | --- | --- |
| A failed enhanced save (5xx, malformed body or network error) left its request key held even after discard. Every representation editor shared the key `representation-form`, so Save silently stopped working everywhere until the page was reloaded. | High | **Fixed.** The editor key is now per representation (`representation-form-<id>`). A discarded, already-answered outcome-unknown form gives up its key at the next submit. The outcome-unknown form itself still keeps its key while it stays on the page, which keeps the T08/T10 contract. Regression test: `PendingWrite.integration.test.js` "after a 500 leaves A outcome-unknown, discarding it lets a reopened A save again". It fails without the fix. |

Also reviewed with no significant issues: R05 locking, M6 correlation, status mapping, draft preservation, escaping, modal generations, the dismissal guard, and conflict recovery.

### S-SEC and test infrastructure

| Finding | Severity | Disposition |
| --- | --- | --- |
| The non-isolated `run-browser.sh`, `ui-smoke/setup.sh` and `playwright.config.js` select the database only through `DB_DATABASE`. An inherited `DATABASE_URL` would override that and point them at the live database. | Medium (conditional) | **Fixed in `9baaeda2`.** `run-browser.sh`, `ui-smoke/setup.sh`, `ui-smoke/start-server.sh` and `playwright.config.js` refuse to run when `DATABASE_URL` or `DATABASE_TEST_URL` is set. New `run-browser.sh` and `setup.sh` hashes were approved by the owner and appended in `IsolatedRunnerTest`. Tests: `testLegacySmokeSetupRefusesDatabaseUrlOverrides`, `testLegacyBrowserModeRefusesDatabaseUrlOverrides`; all four cases fail on the previous scripts. |
| The legacy smoke `start-server.sh` treats the auto-started dev server on :8765 as a stale smoke listener and kills it. | Low | **Fixed in `9baaeda2`.** A listener only counts as a stale smoke server if its environment has `APP_ENV=smoke`, which is how `start-server.sh` starts its own; the dev server has the same command line but no `APP_ENV`. Run against the real dev server, the script refused ("already in use") and the dev site kept answering HTTP 200. `check-start-server-port-guard.sh` now uses a dev-server-shaped listener and asserts it survives; `check-start-server-stale-recovery.sh` starts its stale listener with `APP_ENV=smoke` and still passes. |

The S-SEC `UserAuthComponent::startup` fix had no significant issues.

### Dictionary, migrations, UX-S03 and list return (`5866e90e`, `c94de0c6`, `3a44e5a1`, `f91b9701`)

| Finding | Severity | Disposition |
| --- | --- | --- |
| If a form or representation save *throws* during Add Entry, the MyISAM `lexical_entries` row survives the rollback, and the cleanup only ran on `false`. | Medium | **Fixed.** The cleanup now also runs on `Throwable`, then rethrows. Regression test: `Slice2EditorControllerTest::testAddLexicalEntryRemovesMyIsamEntryWhenCanonicalFormSaveThrows`. It switches the table to MyISAM and fails without the fix. The cleanup only compensates, so migration `20261231180000_ConvertLexicalEntriesToInnoDb` now converts the table to InnoDB, making Add Entry a real transaction. It has been applied to live `cakephp_app` (see live-data-changes-v1.md §5). |
| Edit Cancel and the view's List Entries link replay a page that may no longer exist, which gives a 404. | Low | **Fixed.** All three return paths use `clampedListUrl()`. Test: `testEditAndViewListLinksClampAPageThatNoLongerExists`, which fails without the fix. |
| The index lists and searches `name`/`display_headword`, and the Forms list on an entry reads a legacy spelling. Both can be stale after a representation edit. | Low | **Fixed in follow-up.** The index reads the canonical written representation at query time for display, search and sorting, while retaining legacy names as search aliases. Entry view and edit show the current written representation for each form. No migration is needed. |
| The backfill skips entries that have forms but no canonical form. | Low | **No action.** On `cakephp_app` there are 0 such entries and 0 entries without a canonical form. |

## External review feedback

### Kilo.ai

| Item | Resolution |
| --- | --- |
| 1. Review fixes not on the branch | **Resolved.** `05a8e21d` is an ancestor of the pushed head; `FormRepresentations/edit_for_form.php` uses the per-representation key `representation-form-<id>`. |
| 2. MyISAM undermines the atomic-save claims | **Resolved.** Live engine inventory in [live-data-changes-v1.md](live-data-changes-v1.md) §5: of 32 LanguageDictionary tables only `lexical_entries` was MyISAM. `20261231180000_ConvertLexicalEntriesToInnoDb` (`fc22dcc3`) converted it after a backup. Rechecked at `1142d906`: `lexical_entries`, `forms`, `form_representations` and `form_representation_writes` are all InnoDB in `cakephp_app`. Production must be checked the same way before deploying. |
| 3. Live data changed with one-off SQL | **Resolved.** Migrations `20261231120000`–`170000` (`76f9eb9d`) reproduce the changes; the exact SQL, backup locations, replay rehearsal and production decision are in [live-data-changes-v1.md](live-data-changes-v1.md). |
| 4. Gates not rerun on the final code (G8, G9, G12) | **Resolved, not isolated.** Every gate ran on `1142d906`, including G8, G9 and G12 for the first time on one SHA. The isolated runner (`scripts/test-db/run-isolated-gates.sh`) still needs administrator provisioning and has never run, so G8/G9 used the legacy scripts on :8765 (dev server stopped for the run) and G12 used the non-isolated `run-browser.sh` on :8766. |
| 5. Scripts that can hit the live database; :8765 kill | **Resolved** in `9baaeda2` (see S-SEC and test infrastructure above). |
| Merge `main` and test the result | **Done.** `74fce961` merges `63023730`. The full gates ran on the merge result. |
| Canary route reachable in production | **Fixed in `02bfa7a2`.** The route is connected only when `debug` is on, and `CanaryController` now extends `AppController`, so the UserAuth guard applies (it previously extended Cake's base `Controller`). LemonTools plugin routes are off (`config/plugins.php`), so there is no other path. Tests: `testDynamicFormCanaryIsGuardedByUserAuth` (guest gets 302 to `/login`) and `testDynamicFormCanaryIsNotRoutedWithoutDebug` (404); both fail on `main`'s code. On the dev site a guest now gets 302 to `/login` instead of 200. |
| Don't squash; review `5866e90e` on its own | Recorded under Scope. |
| Name the accessibility gap | See [Not covered by this record](#not-covered-by-this-record): AC07 (UX-S01) and F2 (UX-S03) are **not fully met**. |
| Index not refreshed after a representation edit | Fixed in follow-up (see the Dictionary review table). |
| Attachments cleanup | Open, as a separate DAM data-cleanup task with a migration; not part of this PR. |
| Write-log pruning | Open follow-up: nothing prunes `form_representation_writes`. Releasing the request key when a stuck save is discarded is partly done (`05a8e21d`). |

### Devin.ai

| Finding | Resolution |
| --- | --- |
| Review fixes not pushed | **Resolved**, as Kilo item 1. Vitest now runs 178 tests. |
| G12 stale | **Resolved.** G12 passed on `1142d906`. |
| Stray `s-sec-formatting.patch` at the repository root | **Removed** in `f31f4377`. |
| Concurrent `is_preferred` race (Medium) | **Fixed in `f31f4377`.** `writeIfVersionMatches()` now locks the parent form (`SELECT … FOR UPDATE`) and checks for an existing preferred representation inside the transaction. Test: `FormRepresentationServiceTest::testConcurrentPreferredEditsOfOneFormCannotBothCommit` uses a second connection; it fails without the fix. |
| MyISAM cleanup scope (Low) | **Fixed in `f31f4377`.** The `Throwable` cleanup is wrapped so a cleanup failure is logged and the original exception rethrown. Test: `Slice2EditorControllerTest::testAddLexicalEntryReportsSaveFailureWhenOrphanCleanupAlsoFails`; it fails without the fix. `forms` is InnoDB in `cakephp_app`; other legacy databases (production) must be checked before deploying. |
| `CollectionRefreshBinding` edge cases (Low) | **Fixed in `f31f4377`.** A 401/403 or a redirect to `/login` keeps the previous results and shows "Your session has ended" with a sign-in link that opens in a new tab. The shared `popstate` listener is reference-counted across roots. Tests: "a refresh redirected to the login page keeps the previous results and offers sign-in" and "detaching one root keeps history navigation working for the roots still attached"; both fail without the fix. |
| One-off live SQL changes | **Resolved**, as Kilo item 3. |
| `DATABASE_URL` override in non-isolated scripts | **Resolved** in `9baaeda2`. |

## Gates on `1142d906`

Run on 2026-12-31 in the main checkout at `1142d906` with a clean tree (only the untracked, never-committed `docs/designElements/`). `DATABASE_URL` and `DATABASE_TEST_URL` unset, `XDEBUG_MODE=off`, `DB_TEST_DATABASE=cakephp_test`. Gate definitions: [test-plan-v1.md](test-plan-v1.md) §4.

| Gate | Result |
| --- | --- |
| G1 LanguageDictionary PHPUnit | OK, 294 tests, 1,870 assertions |
| G2 LemonInterop PHPUnit | OK, 23 tests, 158 assertions |
| G3 `tests/TestCase/LemonTools` (includes `CanaryControllerTest`) | OK, 111 tests, 257 assertions |
| G4 root PHPUnit | OK, 241 tests, 770 assertions |
| G5 Vitest unit | 12 files, 110 tests passed |
| G6 Vitest integration | 14 files, 68 tests passed; `WholePageRoundRobin.integration.test.js` ran 1 test |
| G7 review-copy boundary | `[boundary-check] PASS` |
| G8 `scripts/ui-smoke/run-all.sh` | exit 0, `[ui-smoke] all smoke cases passed.` (port-guard and stop-server checks included) |
| G9 `scripts/ui-smoke/run-full-workflow.sh` | exit 0; the three persistence workflows passed; 25 HTTP checks, 0 mismatches |
| G10 PHPCS | The whole plugin trees still have findings that predate this branch (exit 3). None of the 70 PHP files changed since `63023730` has more findings than at `63023730`. |
| G11 PHPStan level 8 | The whole `src` trees report 55 errors vs 56 at `63023730` (exit 1, pre-existing). In the 10 changed `src` files: 29 vs 30, 0 new findings. |
| G12 Playwright (`scripts/browser/run-browser.sh`, Chromium headless shell 1148) | **37 passed** (2.1 min), `UI_SMOKE_SOURCE_DB` = seed-only copy (see G12 data source) |

Also run: `check-start-server-stale-recovery.sh` passed.

Notes on this run:

- G8 and G9 had never run before. They need `127.0.0.1:8765`, so the dev server was stopped for the run and restarted afterwards (HTTP 200). Both wrote only to the `scratch_repro` smoke database.
- G8/G9 first failed because the container's Python had no `json` module (`extract-form.py`). Installing the Debian package `libpython3.11-stdlib` fixed it; nothing in the repository changed.
- On the original 8 GB Codespace (about 0.9 GB free, no swap), G12 failed 14/37 with "Target crashed"/"Page crashed" and some runs were sent SIGTERM. After the owner resized the Codespace to 16 GB, the same SHA passed 37/37, and free memory never dropped below 11.9 GB during the run. Run G12 on a machine with enough free memory.

## Gates on `05a8e21d` (history)

Superseded by the run on `1142d906` above.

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
- NVDA/VoiceOver sign-off: postponed by the owner. **AC07 (UX-S01) and F2 (UX-S03) are therefore not fully met**; automated axe and keyboard checks pass, but T13 is not complete. The PR description must say so.
- Moving English glosses to senses: deferred by the owner.
- Attachments: 282 rows point at missing assets, and `model` values are mixed. In `cakephp_app` 2,919 rows use `LexicalEntries`, 10 use `LanguageDictionary.LexicalEntries` and 1 uses `Words`. `LexicalEntriesTable`'s `Attachments` association filters on `'Words'`, so it finds only that one row. Which name to standardise on is an open owner decision; the cleanup belongs in a separate DAM data-cleanup task with a migration.
- Open follow-ups: pruning `form_representation_writes`; provisioning and running the isolated runner.
- Live `cakephp_app` data changes in this session (`äö`→`x`, language merge, missing languages assigned, 4 empty forms trashed, language 5 abbreviation, attachments 7930–7933) were one-off SQL. They are now reproduced by LanguageDictionary migrations `20261231120000`–`170000`. The exact SQL, backups, rehearsal results and production decision are in [live-data-changes-v1.md](live-data-changes-v1.md).
- Human approval naming an exact SHA is still required before the PR is merged. The original gate run was on `1142d906`; the latest tested revision is listed below. Later commits that change only this record do not need the gates rerun.

## Headword and Forms display follow-up

On 2026-12-31, the owner confirmed in the browser that the Forms list showed
the new spelling after saving a written representation and returning to the
entry. After editing a canonical form, Lexical Entries also displayed the new
headword and found it by search. The earlier G1–G12 record does not cover these
code changes.

G12 was rerun on 2026-12-31 in a clean detached checkout, using
`scripts/browser/run-browser.sh` with a disposable source containing no
lexical entries before the runner seeded its fixture. The development server
on port 8765 remained up and answered HTTP 200 after the run.

| Commit | G12 result |
| --- | --- |
| `f7169c98338060f20154dcfe22bd8e456b5ab913` | **33 passed, 4 failed.** T15 expected the original fixture headword after an earlier representation test changed it. The list showed the new value correctly. |
| `6f3adf9c362750785631b2657d1cd7abcae9e499` | **37 passed** (1.7 min), `[browser] PASS`. T15 now reads the expected headword from the representation editor, searches for it, and compares the cleared list with its initial page rather than assuming the fixture is on page one. |

### G1–G11 follow-up on `6f3adf9c`

Run on 2026-12-31 in a clean detached checkout with a disposable MySQL test
database. The G10/G11 comparisons used `1142d906` with the same dependencies.

| Gate | Result |
| --- | --- |
| G1 LanguageDictionary PHPUnit | **Passed:** 296 tests, 1,888 assertions |
| G2 LemonInterop PHPUnit | **Passed:** 23 tests, 158 assertions |
| G3 LemonTools PHPUnit subset | **Passed:** 111 tests, 257 assertions |
| G4 root PHPUnit | **Passed:** 241 tests, 770 assertions |
| G5 Vitest unit | **Passed:** 12 files, 110 tests |
| G6 Vitest integration | **Passed:** 14 files, 68 tests, including 1 WholePageRoundRobin test |
| G7 review-copy boundary | **Passed:** no test files reference the review copy |
| G8/G9 HTTP smoke and persistence workflows | **Passed** in a clean detached checkout, using the legacy runner and a disposable smoke database. The port-guard and cleanup checks ran, and all three form persistence workflows passed. The dev server was briefly paused for port 8765 and returned HTTP 200 after restart. |
| G10 PHPCS | Exit 3: 99 errors and 167 warnings, unchanged from `1142d906`; no new findings. |
| G11 PHPStan level 8 | Exit 1: 55 findings, unchanged from `1142d906`; no new findings. |

Merge approval for tested revision `6f3adf9c362750785631b2657d1cd7abcae9e499`
is still outstanding. Manual NVDA/VoiceOver sign-off remains deferred.
