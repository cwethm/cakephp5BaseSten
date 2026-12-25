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
