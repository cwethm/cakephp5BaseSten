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
