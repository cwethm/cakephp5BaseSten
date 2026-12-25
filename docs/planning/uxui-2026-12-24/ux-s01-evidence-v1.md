# UX-S01 evidence v1 — Bounded representation recovery

Base: `2463278a`. Decisions: `amendment-ux-s01-decisions-v1.md` (G10/G11 option A). Browser gate:
`amendment-g12-browser-setup-v1.md`. All entries below are uncommitted until the owner says "commit"/"push".

## T01 / AC01 — modal GET renders only the contextual form

| Step | Command | Result |
|---|---|---|
| Red (C) | `vendor/bin/phpunit …/Slice2EditorControllerTest.php --filter 'testRepresentationModalGetReturnsContextOnlyForm\|testRepresentationFullPageGetRetainsLayoutChrome'` | `FF.` — both fragment selectors (header, query) returned the full layout (`<html>`, `<body>`, `nav`, stylesheets, nested `#dynamicModal`); full-page guard passed |
| Red (B) | `bash scripts/browser/run-browser.sh` with the controller temporarily at `HEAD` | exit 1; T01 spec: chrome inside the modal `Expected: 0, Received: 4` |
| Fix | `FormRepresentationsController::editForForm`: `disableAutoLayout()` when `prefersFragmentResponse()` | 4 lines; PATCH paths unchanged |
| Green (C) | `Slice2EditorControllerTest.php` | OK (19 tests, 221 assertions) |
| Green (B) | `bash scripts/browser/run-browser.sh` | exit 0; 2 passed (self-check, T01); cleanup dropped the DB |
| G1 | `vendor/bin/phpunit plugins/LanguageDictionary/tests/TestCase` | OK (187 tests, 762 assertions) |
| G4 | `vendor/bin/phpunit` | OK (162 tests, 469 assertions) |
| JS | `npx vitest run` | 16 files, 59 tests passed |
| G10 (option A) | `phpcs --standard=phpcs.xml` on both changed PHP files vs `git show HEAD:` copies | identical: 1 error, 2 warnings, all pre-existing in the controller; none new |
| G11 (option A) | `phpstan analyse` on the controller | No errors |
| G8/G9 | not run | The smoke GET of this page is plain mode (`ajax-forms.sh:50`), which is unchanged; running them would stop the live 8765 site |

The full-page GET keeps `#landing-header`, `#footer` and the single page-level `#dynamicModal`. The browser spec
also checks that the page has no duplicate element IDs after the modal opens.

## T02 / AC02 — valid fragment save (base `3cde8560`)

No production change was needed. All three levels passed on first run, so T02 is **characterization**, not red→green.
Each new test was shown to have teeth by a temporary mutation of a committed file, restored with `git checkout --`
and confirmed clean:

| Level | Test | Teeth check (temporary, reverted) |
|---|---|---|
| C | `Slice2EditorControllerTest::testRepresentationFragmentSavePersistsExactlyAndTouchesOnlyTheTarget` | Unescaped `display_value` in `element/Forms/representations_collection.php` → FAIL |
| J | `ModalValidationCycle.integration.test.js` › `T02 success replaces only the owning collection…` | `FragmentUpdater` `replace` nesting inside the target → FAIL (`expected 2 to be 1`) |
| B | `tests/browser/ux-s01-t02-valid-save.spec.js` | — (exercises the same server and JS paths end to end) |

What the tests check:

- **C:**
  - 200 envelope with resource `form-representation`/1/`lockVersion` 2, and exactly one collection fragment.
  - The stored value is exactly the submitted string: combining marks, double space, markup, `&`.
  - The stored `lock_version` is 2.
  - Raw rows for the sibling representation, the other form's representation and the parent form are byte-identical before and after.
  - The fragment row text equals the submitted string; the markup is escaped, so there is no `<b>`. The sibling row is present, there is no other-form row, no `<form>` and no duplicate IDs.
- **J:** the production payload shape (`replace` on the outer collection, `closeModal: true`).
  - The posted body carries the exact value and `lock_version`.
  - Only `#form-1-representations` is a new node, and it is passed to `processElement` for rebinding.
  - The properties region and the other form's region keep their node identity and HTML.
  - An unrelated typed draft survives.
  - The modal is hidden once, there are exactly 2 requests and no duplicate IDs.
- **B:** a real modal save on the seeded editor.
  - 200 response with `lockVersion` 2, and the modal is hidden.
  - The row shows the exact string with no `<b>`.
  - The properties region is untouched (same node marker, same HTML).
  - An unsaved `order_index` edit in the form editor panel survives.
  - The value persists across a page reload.

Findings:

- **Audit:** LanguageDictionary has no audit mechanism (`grep -ri audit plugins/LanguageDictionary/src config` finds nothing), so the only legitimate side effect is the version increment. The plan's "audit effects" are therefore asserted as none.
- **Datetimes:** `Usermgmt` `UserAuthComponent:138` calls `date_default_timezone_set` per request, so ORM datetime reads after a request shift (+05:30 in tests). This is not a data change. The C test compares raw SQL rows for that reason. It's pre-existing and out of scope; noted for anyone writing before/after ORM comparisons.
- **Focus (T13):** the success `focusTarget` `#representation-1` is a `<tr>` without `tabindex`. Focus after close is a T13 item and is not asserted here.

| Gate | Result |
|---|---|
| Focused C | OK (1 test, 28 assertions) |
| G1 | OK (188 tests, 790 assertions) |
| G4 | OK (162 tests, 469 assertions) |
| JS | 16 files, 60 tests passed |
| G12 | `bash scripts/browser/run-browser.sh` exit 0; 3 passed; cleanup dropped the DB and restored `.ui-smoke.env` |
| G10 (option A) | `phpcs --standard=phpcs.xml` on the changed test file: clean |
| G11 | No PHP source changed |
| G8/G9 | Not run; no production change, and running them would stop the live 8765 site |

## T03 / AC03 — 422 keeps the draft, links errors and focuses the owner's first invalid control (base `f9ad650c`)

Red first at every level that changed behaviour:

| Level | Test | Red (HEAD production code) | Fix |
|---|---|---|---|
| C | `Slice2EditorControllerTest::testRepresentationValidationRedisplaysSubmittedValuesWithLinkedErrors` (whitespace-only with NBSP; 259 × `ā`) | NBSP-only value **saved with 200**; the too-long value got 422 but the form showed the **stored** value, not the draft | Controller blank check uses `/\A[\s\p{Z}]*\z/u`; `edit_for_form.php` redisplays the submitted `value` string |
| U | `ValidationFocusBinding.test.js` (new, 5 tests) | Server hint followed instead of the first invalid control in document order; the summary fallback **focused another component's invalid control** | Owner root = connected form, else the first fragment target; searches only inside it; first focusable invalid control in DOM order, then hint, then error fields, then summary |
| J | `ModalValidationCycle` › `T03 validation keeps the draft…` | With HEAD's binding, focus went to `representation-value` instead of the earlier invalid `representation-language-id` | Same binding fix |
| B | `tests/browser/ux-s01-t03-validation.spec.js` | `Expected: 422, Received: 200` (NBSP draft saved) | Same controller/template fix |

What the tests check:

- **C:**
  - 422 response, `kind` `validation`, `closeModal=false`.
  - One complete form showing every submitted value exactly: the draft, unchecked `is_preferred` and `lock_version` 1.
  - The value control has `aria-invalid="true"` and an `aria-describedby` pointing to one unique element whose text is the error message. The message appears once, with at most one alert or assertive region.
  - No duplicate IDs, and the raw row is unchanged.
- **B:**
  - The modal stays open with one form and the exact NBSP draft.
  - Focus is on the value control, which has `aria-invalid`, and the linked error is visible with the exact text, once.
  - At most one alert.
  - After a reload, the stored value is unchanged.

Decisions and deferrals for owner review:

- **Unicode-blank values are rejected (validation change).** A value made only of whitespace or `\p{Z}` (e.g. NBSP) is now treated as blank, matching the existing "Please provide a representation value" rule, which `trim()` missed.
- **Dirty baseline deferred to T07/T08.** "Original dirty baseline survives" can't be tested yet: there is no client-side dirty tracking (`grep -rn "dirty\|baseline" webroot/js/bindings webroot/js/core` finds nothing). It is deferred to T07/T08, which introduce dirty comparison, and must be asserted across a 422 replacement there.
- **Announcement deferred to T13.** The 422 fragment currently has no alert or live region at all, so errors are not announced. T03 only asserts "no duplicate" (≤1). The single error alert belongs to T13.

| Gate | Result |
|---|---|
| G1 | OK (190 tests, 834 assertions) |
| G4 | OK (162 tests, 469 assertions) |
| JS | 17 files, 66 tests passed |
| G12 | exit 0; 4 passed; cleanup dropped the DB and restored `.ui-smoke.env` |
| G10 (option A) | No findings on changed lines: controller 3 (lines 89/198/281), template 1 (line 106) are pre-existing; test file clean |
| G11 (option A) | `phpstan analyse` on the controller: no errors |
| G8/G9 | Not run (would stop the live 8765 site). Plain mode shares the template and blank-check change; T12 covers plain 422 |
