# Copilot plan review v1 — UX/UI recovery (2026-12-24)

Status: Copilot read-only plan review. **Does not replace the outstanding Devin and Kilo reviews.**
Approved v2 documents were not edited; dispositions below are carried by separate amendment files.

## Reviewed state

- Branch `ai_team_digging1dec2426`, HEAD `0ea9e2b9b5a52fce608e62ff4f2203e509c5a2d0`, clean tree at review time.
- Planning handoff `cdb708cfcec044f743b72956c90d0dd87170218d` and inspected base `3353a4abfda380e911d86358d793d4b267e525d0` are ancestors.
- `0ea9e2b9` added three standalone test doubles whose classes were still also defined inline (finished by deleting the inline copies; see S00-B notes).

| Document | SHA-256 |
|---|---|
| `docs/COPILOT_ENGINEERING_PROTOCOL.md` | `067f542fb1411ce85f42f07e0f29ac0f65e5f520ccf82eb09ed42aeb62dc50f6` |
| `README.md` | `fbe67aa880085810a8c3c2f159217476f83647c13efb57697a6daa213571f294` |
| `review-packet-v1.md` | `1b9da2a54fe4c2bd8c96e9f828e972ad1aaab71bd1f388ee1dcabb2587782450` |
| `design-v2.md` (approved) | `332f7287a570221561ec5d3130a9d181f4061f680e2d13ccfad50df9122676e8` |
| `test-plan-v2.md` (approved) | `115cbbdef7bbf853c6dae7f39f4dde1f534f0dd79d08abfd059bf0e3055a16bd` |
| `slices-v2.md` (approved) | `fea33d5f9fc7f7bdcca4a769dd4b4f41762ab9366ace689c54046aa99cd0cb13` |
| `integration-handoff-v1.md` | `5dedeb1115b7c71d3435190b19b0f71f9af3a36785caa55f7ab6e59f0a46ad8b` |
| `design-tech-review-v2.md` | `a762ad8b85736dd333efa379963a6056d8d9e888e8cba99d04510ccfaeb2d315` |
| `design-ux-review-v2.md` | `2612a6d6d7d18ac0d14ac0bda88273eea7848dd6101066033e2a7a75c6ab6ad9` |
| `packet-verification-v2.md` | `f151b4a664192742d25c96e0a25eea155513e59da64478bc9fb8d2bf086078bd` |

## Findings and owner dispositions

| ID | Severity | Finding (evidence at `0ea9e2b9`) | Disposition |
|---|---|---|---|
| C1 | Critical | Representation `lock_version` is client-patchable (`FormRepresentationService.php:22` `ALLOWED_FIELDS`), never incremented, and saved with a plain `save()` (`:67`); `FormRepresentationsTable` has no version `beforeSave`. | **R05** (approved, before UX-S01) |
| C2 | Critical | Conflict redisplay sets the current version into the entity (`AppController.php:81-83`) so the redisplayed form can blindly overwrite. | R05 + UX-S01 T09 |
| C3 | Critical | `LexicalEntriesTable::beforeSave` (`:281-299`) is read-compare-save, not an atomic conditional update. | R05 pattern reference; LexicalEntries fix needs its own scope |
| M4 | Major | Missing/empty `lock_version` skips the stale check (`AppController.php:65-68`); FormProtection failure throws only in debug (`src/Controller/AppController.php:35`). | R05 (missing version rejected) + T04b inventory |
| M5 | Major | No modal ownership or read generations; constant `data-sten-key` (`edit_for_form.php:46`); global `#dynamicModal` close (`AjaxFormBinding.js:235`). | UX-S01 T07/T08 |
| M6 | Major | Unknown-write path re-enables Save in `finally` (`AjaxFormBinding.js:249-251`); no request correlation to prove outcomes. | **Correlation sub-scope approved** (`amendment-ux-s01-m6-correlation-v1.md`) |
| M7 | Major | Modal GET ignores fragment mode and renders the full layout. | UX-S01 T01 |
| M8 | Major | Validation runs before the stale check (`FormRepresentationsController.php:44-45`); 422 may lose empty submitted values. | UX-S01 T03/T04a ordering |
| M9 | Major | Plain-form fallback has no conflict continuation; Back link only (`edit_for_form.php:101`). | **In scope** (`amendment-ux-s01-m9-plain-continuation-v1.md`) |
| M10 | Major | `0ea9e2b9` duplicated classes still defined inline. | Finished: inline copies deleted |
| M11 | Major | README baseline results are historical, not current. | Superseded by S00-B evidence |
| M12 | Major | Setup was not isolated; test DB provisioning undefined. | **R01** (approved, `amendment-r01-v1.md`) |
| m13 | Minor | LanguageDictionary absent from root `phpunit.xml.dist` and `composer.json` autoload-dev (vendor autoloader adds it via plugin installer). | R02 candidate |
| m14 | Minor | JS integration script uses `--passWithNoTests`. | Gate hardening candidate |
| m15 | Minor | Focus target follows error order, not DOM order. | UX-S01 T03 |
| m16 | Minor | Modal lacks polite live region and record context in title. | UX-S01 T13 |
| m17 | Minor | `resolveAllowedTargets` allowlist too wide (both modal bodies). | UX-S01 T06 |
| m18 | Minor | Binder locations now resolved: `webroot/js/bindings/*`. | Informational |
| m19 | Minor | No per-record authorization. | T05 inventory |

## Additional gate finding (S00-B)

- G4 `ApplicationTest::testServePortIsAvailableForLocalStartup` required port 8765 to be free, while the owner states the container should serve the site on 8765 via `composer run serve`. **Resolved (owner-approved item 4, 2026-12-25):** `postStartCommand` now starts `COMPOSER_PROCESS_TIMEOUT=0 nohup composer run serve` in the background (Composer's default 300 s script timeout would otherwise kill it), logging to `logs/serve.log`. The verifier became `testServePortIsFreeOrServedByThisApp` (free port, or byte-identical `webroot/js/bindings/AjaxFormBinding.js` served from 8765), plus `testDevcontainerStartsServeInBackgroundWithoutTimeout` (red before the config change).

## External review reconciliation (2026-12-25)

Kilo reviewed the catch-up prompt, not this report. Devin produced an independent plan review (D-01..D-09)
at the same HEAD `0ea9e2b9` with identical v2 hashes. Neither reviewed the uncommitted R01/item-4 patch,
so the external patch review is still **outstanding**.

| External | Maps to | New (source-verified) | Disposition |
|---|---|---|---|
| Devin D-01 | C1, C3 | — | R05 |
| Devin D-02 | C2 | — | R05 + UX-S01 T09 |
| Devin D-03 | M7 | `ModalBinding.js:355` inserts fetched HTML via `innerHTML` | UX-S01 T01 (fragment contract must define script handling) |
| Devin D-04 | m17 | `prefersFragmentResponse` does not reject conflicting selectors | UX-S01 T06 (freeze D03 rejection contract) |
| Devin D-05 | M4 | `debug=false` FormProtection failure is a flash + 302 redirect, not 400 (`src/Controller/AppController.php:36-44`) | UX-S01 T04b/T11 |
| Devin D-06 | M5, M6 | — | UX-S01 + M6 correlation sub-scope |
| Devin D-07 | M9 | — | M9 amendment |
| Devin D-08 | m16 | **N1** `.btn-close` lacks `aria-label` (`templates/element/dynamic_modal.php:6`); **N2** fixed field IDs (`edit_for_form.php:53-96`) collide when two instances exist; **N3** validation redisplay copies every raw payload key onto the entity (`FormRepresentationsController.php:187-191`), redisplay only, not persisted | N1/N2 UX-S01 T13; N3 **proposed** R05 addition, pending owner approval (redisplay limited to `ALLOWED_FIELDS`, never echo client `lock_version`) |
| Devin D-09 | m13, m14, M12 | CI matrix runs SQLite; R01 is MySQL-only | R02 |
| Kilo #5 | R01, m13, C3 | **N4** `DynamicFormHelper` renders fields via `sprintf` (`plugins/LemonTools/src/View/Helper/DynamicFormHelper.php:53-104`), so FormProtection does not sign them | UX-S02 prerequisite |
| Kilo #6 | C3/R05, M6 | — | R05 requires conditional `UPDATE … WHERE lock_version = ?`; M6 amendment defines the request id |
| Kilo #3 | M10 | — | Helpers are the standalone R03/test-double classes; inline duplicates deleted |
| Kilo #4 | — | — | Only v2 docs plus the 2026-12-25 amendments are current; v1 files are historical |
