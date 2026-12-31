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

## T04 / AC04 — legitimate stale conflicts vs integrity failures (base `0b7cc97d`)

All T04 checks are C level, as the test plan specifies. Each test posts a form **issued by a real GET** (parsed from the rendered fragment, `_Token` included), keeping one CSRF cookie across the GET and POST like a browser does. The response mode is sent as the `X-Sten-Response-Mode` header because the FormProtection hash covers the URL.

| Test | Red (HEAD production code) | Fix |
|---|---|---|
| T04a `testIssuedSameVersionFormsConflictOnSecondSaveAndPreserveDraft` | Green at HEAD; characterizes R05 (`2463278a`) | none |
| T04b `testProtectedFieldTamperingIsAnIntegrityFailureNotAConflict` (changed `lock_version`, injected `form_id`, missing `_Token` × fragment/plain × debug on/off = 12 cases) | All 12 red: debug → CakePHP exception page (HTML, not JSON); production → **302** redirect with flash | The LanguageDictionary `AppController` overrides `validationFailureCallback` with `integrityFailureResponse()` |
| T04c `testOverlappingSameVersionSaveReturnsConflictAndPreservesDraft` (a `Model.beforeFind` hook commits the other editor's write after the read, before the write) | Green at HEAD; characterizes R05. The service-level proof remains `FormRepresentationServiceTest::testOverlappingSameVersionWriteLosesWithoutEffects` | none |

What the tests check:

- **T04a:** the first save of two same-version issued forms returns 200. The second returns 409 `kind` `conflict`, `closeModal=false`, the conflict summary, and the draft (with a combining mark) redisplayed exactly. The stored row equals the state after the first save, with `lock_version` 2.
- **T04b, all modes:** 400 (never 409 or 302) and the raw row is unchanged.
  - **Fragment:** exactly `{"success":false,"kind":"integrity","message":"This form has expired or was changed. Reload it and try again.","errors":{},"fragments":[]}`.
  - **Plain:** an HTML page with the message, one `Reload form` link to the reverse-routed GET URL (`/language-dictionary/forms/1/representations/1/edit`) and a Back note. The draft is **not** echoed.
- **T04c:** 409 conflict, draft preserved, stored value equals the other editor's commit at `lock_version` 2.

Decisions and findings for owner review:

- **Integrity override is LanguageDictionary-only** (decision §4). The app-wide callback in `src/Controller/AppController.php` is unchanged. CSRF failures keep CakePHP's 403.
- **Reload URL** is reverse-routed from the current route's named elements with `_method` GET, falling back to positional pass arguments and then to the request path.
- **Security finding (pre-existing, outside this slice):** in debug mode, CakePHP's exception page dumps stack-frame arguments, including the request's server environment (secret-bearing environment variables). Before this change, any FormProtection failure on a debug-mode site, such as the live 8765 dev site, rendered that page. LanguageDictionary no longer does. Other plugins and the app still do. Recommend a separate decision: keep debug off on any shared or exposed host, or apply the same callback app-wide.
- **Client handling of the 400** (keep the draft, don't resend) belongs to T11.

| Gate | Result |
|---|---|
| G1 | OK (204 tests, 971 assertions) |
| G4 | OK (162 tests, 469 assertions) |
| JS | 17 files, 66 tests passed |
| G12 | exit 0; 4 passed; cleanup dropped the DB and restored `.ui-smoke.env` |
| G10 (option A) | No findings on changed lines. `AppController` 3 findings (lines 174/240/245) are pre-existing lines shifted by the insert; new template and test changes are clean |
| G11 (option A) | `phpstan analyse` on `AppController`: no errors |
| G8/G9 | Not run (would stop the live 8765 site) |

## T05 / AC05 — protected forms, access failures and concealed records (base `8c31c94b`)

| Test | Red (HEAD production code) | Fix |
|---|---|---|
| C `testRepresentationFormKeepsSecurityPayloadAndParentIdsNoneditable` | Green at HEAD (characterization): one form posting to the edit URL with `_method=PATCH`, `_csrfToken`, `_Token[fields]`, `_Token[unlocked]` and `lock_version`. The editable names are exactly the six user fields; there are no `id`, `form_id`, `lexical_entry_id` or `form[...]` inputs | none |
| C `testMissingAndWrongParentRepresentationsAreConcealedAs404` (missing / wrong parent × GET / PATCH × fragment / plain × debug on / off = 16 cases) | All 16 red: fragment mode returned HTML, not JSON. Plain mode leaked internals (`form_representations`, `RecordNotFound`) | `editForForm` uses `first()` and returns `unavailableResponse()` (404) |
| C `testMissingCsrfTokenIsATerminal403WithoutMutation` (fragment / plain) | Green at HEAD (characterization): CakePHP's CSRF 403, no write, draft not echoed | none |
| C `RepresentationAccessControlTest::testPermittedEditorReceivesTheForm` | Green at HEAD | none |
| C `…testSignedInEditorWithoutPermissionGets403WithoutDisclosureOrMutation` (GET / PATCH × fragment / plain) | Plain: **302** to `accessDenied`, and **the PATCH was saved**. Fragment: Usermgmt `echo`s JSON and calls `exit`, ending the PHP process ("Premature end of PHP process") | LanguageDictionary `AppController` `Controller.startup` listener (priority 1) |
| C `…testSignedOutRequestIsASessionFailureNotAFragment` (GET / PATCH × fragment / plain) | Plain GET green (inventory: 302 to `/login?redirect=…`). Plain PATCH: **the row was saved** before the redirect. Fragment: `echo` / `exit` | Same listener: fragment 401; plain keeps the same login redirect but stops the action |
| J `AccessFailureHandling.integration.test.js`: a write answered with a 400/401/403/404 envelope | 4 red: treated as success (`sten:request:success` fired, fragments applied, modal closable) | `AjaxFormBinding`: any status ≥ 400 other than 409/422 throws; `sten:request:error` carries `status` and `payload` |
| J: a write answered with login HTML | Green at HEAD (non-JSON content type is rejected) | none |
| J: a modal read answered with a redirect, 401, 403 or 404 | Redirect red (the login page was inserted into the modal); 401/403/404 green | `ModalBinding.loadModalContent` rejects `response.redirected` |

The access tests register stub `Usermgmt.UserGroups` and `Usermgmt.Users` tables that answer the permission and user lookups. The rest of `UserAuthComponent` runs unchanged. Usermgmt keeps its switches in process-wide constants, and other controller tests define them as "permissions off".

**Proposed contracts for owner review** (decisions §3 order: CSRF → sign-in/permission → FormProtection → lookup → validation → write). Every envelope has exactly these keys: `success:false`, `kind`, `message`, `errors:{}`, `fragments:[]`.

| Case | Fragment mode | Plain mode |
|---|---|---|
| Signed out | 401 `kind:"session"`, "Your session has ended. Sign in again, then reload the form." | 302 to `/login?redirect=…` (unchanged URL); the action no longer runs |
| No permission | 403 `kind:"forbidden"`, "You do not have permission to do this." | 403 page (`templates/Error/access_denied.php`) |
| Missing record or wrong parent | 404 `kind:"not_found"`, "This item is unavailable." | 404 page (`templates/Error/unavailable.php`) |
| Missing CSRF token | CakePHP 403 (unchanged) | CakePHP 403 (unchanged) |

Inventory, unchanged: Ajax requests that do not ask for fragments (legacy callers) keep Usermgmt's `echo` / `exit` JSON. "Hidden" records do not exist for representations, so that case is N/A.

Findings and decisions for owner review:

- **Security finding (pre-existing, app-wide, HIGH): unauthenticated and unauthorized writes are saved.** `UserAuthComponent::startup()` calls `$controller->redirect()` but neither returns the response nor stops the event (`plugins/Usermgmt/src/Controller/Component/UserAuthComponent.php:47-51, 235, 258`). CakePHP therefore runs the action before sending the redirect. The Authentication middleware is commented out (`src/Application.php:85`), so this is the only gate. LanguageDictionary is now protected by its own listener; every other controller is still exposed. Recommend a separate, reviewed Usermgmt fix (`startup()` returns the redirect response) with tests.
- **Changed existing test:** `plugins/LemonTools/tests/js/unit/bindings/AjaxFormBinding.test.js` "handles HTTP %i response without throwing" (403/404) waited for `sten:request:success`. It now waits for `sten:request:error` and asserts that success is never fired. This is the T05 contract change. The test still checks one fetch and no thrown error.
- **Test data fix:** the `FormRepresentations` fixture fills `representation` but not `value`, so the new non-disclosure checks seed distinctive stored values first. Otherwise they would compare against an empty string.
- **Refactor:** the T04 integrity envelope now uses the shared `failureEnvelope()`. The output is identical (the T04 tests are unchanged and green).
- **User-visible messages for these failures** (showing the envelope message, a sign-in link, keeping the modal open) belong to T11. T05 only guarantees that nothing is applied, closed, resent or lost.

| Gate | Result |
|---|---|
| G1 | OK (233 tests, 1259 assertions) |
| G4 | OK (162 tests, 469 assertions) |
| JS | 18 files, 75 tests passed |
| G12 | exit 0; 4 passed; port 8766 released |
| G10 (option A) | 0 findings on changed or new lines (6 pre-existing findings elsewhere in the touched files) |
| G11 (option A) | `phpstan analyse` on `AppController` and `FormRepresentationsController`: no errors |
| G8/G9 | Not run (would stop the live 8765 site) |

## T06 / AC06 — response negotiation, fragment target allowlist and escaping (base `626c1bce`)

| Test | Red (HEAD production code) | Fix |
|---|---|---|
| C `testRecognizedResponseModeSelectorsChooseTheMode` (11 selector combinations, GET edit form) | 2 red: the legacy alias `fragment-json` (in the query, and in the header) returned a full page | Shared `LanguageDictionary\Http\ResponseModeResolver`: `fragment-json` is an alias for `fragment` |
| C `testConflictingOrUnsupportedResponseModeIsRejectedBeforeLookupOrWrite` (6 selector pairs × GET missing record / PATCH existing row) | All 12 red: a 404, a 200 page or a 302, and PATCH wrote the row | `Controller.startup` listener (priority 20, after access and FormProtection) returns 400 `kind:"bad_request"`, "Unsupported or conflicting response mode.", before lookup or write |
| C `testIntegrityFailureIsDecidedBeforeResponseModeResolution` (`?response_mode=xml`, missing security token) | Green at HEAD (characterization): integrity 400, no `bad_request`, no draft, no write | none; the new listener skips when an earlier check already answered |
| C `testRedisplayedDraftMarkupIsEscaped` (fragment / plain) | Fragment green. **Plain red:** the 409 page's `<title>` contained the raw draft `<img src=x onerror=…><script>…` (reflected XSS through the submitted value) | `templates/FormRepresentations/edit_for_form.php:9` wraps the title in `h()` |
| U `FragmentUpdater`: empty or missing allowlist rejects every target | Red: any non-`html`/`body` target was accepted | `validateTarget` requires the target to be in a non-empty allowlist |
| U `FragmentUpdater.applyAll`: one undeclared target applies nothing | Red: earlier fragments were applied before the bad one threw | `applyAll` validates the whole batch (`validateFragment`) before applying |
| U `FragmentUpdater`: strips `on*` attributes and `javascript:`/`vbscript:` URLs (`href`, `src`, `action`, `formaction`, `xlink:href`; mixed case, leading whitespace and control characters) | Red: only `<script>` elements were removed | `createSanitizedFragment` removes those attributes; safe `href`/`title`/`src` stay |
| J `FragmentSafety.integration.test.js`: a 200 response naming an allowed and an undeclared target | Red: the allowed target was updated | Same `applyAll` fix; the binding reports `sten:request:error`, no success, the draft stays |
| J: a 409 redisplay whose draft contains markup | Green at HEAD (characterization): value kept as literal text, no `img`/`script` inserted | none |
| J: a trigger with `data-mode="plain"` | Green at HEAD (characterization): still sends `X-Sten-Response-Mode: fragment` and no `response_mode` query. `data-mode` is the modal's display mode, not a response mode | none |

Contract (decisions §3): selectors are compared case-insensitively after trimming; empty counts as absent; a non-string query value is unsupported. Absent/absent → plain; equal → that mode; different recognized values or any unsupported value → 400 envelope. `AppController::prefersFragmentResponse()` and `ResponseModeComponent::isFragmentMode()` now share the resolver. LemonTools `FragmentResponseComposer`/`FragmentResponseComponent` are unchanged (out of scope).

Findings and decisions for owner review:

- **Choice made:** when the mode selectors are invalid but an earlier check fails (sign-in, permission, integrity), that earlier failure wins and is answered in plain mode, because the order puts mode resolution after those checks. Only requests that pass them get the 400 `bad_request`.
- **Security finding (pre-existing, fixed for this view):** the representation edit page put the submitted value into `<title>` without escaping, and the layout (`templates/layout/default.php:5`) prints `fetch('title')` raw. **Follow-up:** the same unescaped title pattern exists in `Languages/edit`, `Forms/edit_for_entry`, `Forms/edit`, `Dictionaries/edit` and `LexicalEntries/edit`. These are outside UX-S01 and were not changed.
- **Test harness fix (new test only):** the first J run failed on "Missing CSRF token" because the new suite lacked the `csrfToken` meta tag the other suites add. Adding it exposed the real red above.
- No existing test was changed.

| Gate | Result |
|---|---|
| G1 | OK (259 tests, 1388 assertions) |
| G4 | OK (162 tests, 469 assertions) |
| JS | 19 files, 81 tests passed |
| G12 | exit 0; 4 passed; port 8766 released |
| G10 (option A) | 0 findings on changed or new lines |
| G11 (option A) | `phpstan analyse` on `ResponseModeResolver`, `AppController`, `ResponseModeComponent`: no errors |
| G8/G9 | Not run (would stop the live 8765 site) |

## T07 / AC06–07 — read generations, one handler per element, exact dirty baseline (base `394e9e88`)

| Test | Red (HEAD production code) | Fix |
|---|---|---|
| U `ModalBinding read generations`: a read that resolves or rejects after dismissal (`hide.bs.modal`, which Cancel, X, Escape and backdrop all fire) | 2 red: the read had no abort signal, and its response was still written into the closed modal | `ModalBinding`: every read gets a generation and an `AbortController`. `hide.bs.modal`, `hidden.bs.modal` and any newer read invalidate it. An obsolete response or failure changes nothing: no DOM change, no `sten:modal:opened`/`error`, no callback, no log |
| U: an obsolete A read that resolves or rejects after B loaded | 2 red: A was not aborted, and A's late response replaced B | Same |
| U: a current read still reports its own failure | Green at HEAD (characterization) | none |
| U `FormDirtyState` (13 cases): whitespace, differently composed Unicode, emptying and filling, textarea line breaks, checkbox, single and multi select, radio; hidden security/version fields, `_method`, checkbox companions, buttons and presentation-only changes are not edits; a missing baseline or form counts as dirty | All red: no dirty comparison existed | New `webroot/js/core/FormDirtyState.js` (`capture`, `isDirty`), loaded by `templates/layout/default.php` |
| J `ModalOwnership.integration.test.js`: double scan and attach, reopen, collection replacement after a save | Green at HEAD (characterization): one GET per click, one write per Save | none |
| J: dirty state follows the loaded editor | Red: `isDirty` did not exist | `ModalBinding` captures the baseline after the form is hydrated and bound; `isDirty()` compares the modal's current form with it; closing clears it |
| J: a dismissed read that arrives after the editor was reopened | Red: the obsolete form ("Obsolete", `lock_version` 1) replaced the fresh one | Read generations |
| B `ux-s01-t07-modal-ownership.spec.js`: Escape while loading, then the held read is released | Red: the stale form (with a marker) appeared in the closed modal | Read generations |
| B: Escape while loading, reopen, release the held read, then Save | Red: the stale form replaced the new editor. Green: the new editor and its draft stay; exactly one write; the row shows the saved value | Read generations |

The J red/green checks swapped in the HEAD `ModalBinding.js`, kept the new `FormDirtyState.js`, and restored the file afterwards. The B red run used the same swap on the isolated `ld_browser_*` database.

Findings and decisions for owner review:

- **Choice made:** the baseline is taken after the loaded form is hydrated and bound, because that is the state the user first sees. Because the baseline is kept per modal session and compared with whatever form is in the modal, a later 422 redisplay keeps the original baseline (design §4.1). Conflict and reapply baselines belong to T09.
- **Choice made:** `FormDirtyState.isDirty` treats an unknown baseline as dirty (the safe answer for a confirmation). `ModalBinding.isDirty()` returns false when no editor form is open.
- **Not in T07:** the "Loading editor" title and disabled Save while loading (design §4.1 table), and any confirmation prompt. The prompts are T08; the loading title will be raised with T08/T13.
- **Test harness fix (new test only):** the J tests first attached a new `AjaxFormBinding` to `document.body` in each test. `document.body` survives between tests, so the third test saw three listeners and three writes. Each test now uses its own root element.
- **Layout indentation:** `templates/layout/default.php` is indented with tabs, which PHPCS flags on almost every line. The added line uses spaces so that it adds no finding (G10 option A).
- No existing test was changed.

| Gate | Result |
|---|---|
| G1 | OK (259 tests, 1388 assertions) |
| G4 | OK (162 tests, 469 assertions) |
| JS | 21 files, 102 tests passed |
| G12 | exit 0; 6 passed; database dropped, `.ui-smoke.env` restored |
| G10 (option A) | 0 findings on the changed layout line |
| G11 (option A) | No PHP source changed |
| G8/G9 | Not run (would stop the live 8765 site) |

## T08 / AC07–08 — dismissal, transfer and pending-write guards (base `b11d5265`)

| Test | Red (HEAD production code) | Fix |
|---|---|---|
| U `ModalBinding dismissal guard`: the loading title is "Loading editor" and no Save exists while loading | Red: the title was "Loading..." | `loadModalContent` uses "Loading editor" for form mode; other modes keep "Loading..." |
| U: closing a clean editor closes it and focuses the trigger | Green at HEAD (characterization) | none |
| U: closing a dirty editor (any `hide.bs.modal`: Cancel, X, Escape, backdrop) is refused and shows an `alertdialog` named "Discard unsaved changes?" with a description; Keep editing is focused, both buttons are `type="button"`, the editor body is `inert` | Red: the modal closed and the draft was lost | `ModalBinding.onModalHide` cancels the hide and opens an in-modal confirmation |
| U: the in-editor "Back to Form" link is a guarded dismissal, not a navigation | Red: the link navigated away | `data-sten-modal-cancel` on the link; `ModalBinding` intercepts it inside the modal and requests a hide through the same guard |
| U: Keep editing, or a second dismissal while the confirmation is open, keeps the draft and returns focus to the previous control | Red | The last focused editor control is tracked with `focusin`, because Bootstrap's jQuery hide handler blurs it first |
| U: Discard local changes sends nothing, leaves the collection unchanged, closes and focuses the trigger | Red | `discardLocalChanges` clears the draft, baseline and write state, then allows one hide |
| U: opening B from a dirty A asks first; Keep editing never reads B; Discard loads B | Red: B replaced A immediately | `handleModalTrigger` guard with a pending "open" action |
| U: while a save is in flight, closing and opening B are refused with a status explanation; after the save ends, closing works | Red | Write state follows `sten:request:start`, `success`, `error`, `unknown` and `orphaned` for the modal's own form |
| U: an outcome-unknown editor cannot close without confirmation; the message says the changes "may or may not have been saved" | Red | Same guard; outcome-unknown always asks, even when the values are unchanged |
| U: after a saved response, closing does not ask | Green at HEAD (characterization) | The saved values become the new baseline |
| U `AjaxFormBinding pending writes`: during a save every editable control is disabled (already disabled controls stay disabled afterwards), the form is `aria-busy` with `data-sten-request-state="submitting"`, a polite `role="status"` says "Saving; the request may already be processing.", and a second submit sends nothing | Red: only the submit button was disabled | `freezeForm` runs after the `FormData` is taken; controls are released as soon as any response arrives |
| U: fake timers — nothing at 14 999 ms; at 15 000 ms the state is `unknown`, `sten:request:unknown` fires once, the decisions §1 message is shown, the draft stays, Save stays disabled, the request is not aborted or resent; a late response then resolves normally | Red | `unknownAfterMs` option, default 15 000 |
| U: a response whose form was removed from the page applies no fragment, does not close the modal, dispatches no success or error, and dispatches `sten:request:orphaned` | Red: the late fragments were applied and the modal was hidden | Orphan check before any processing; `closeModal` only hides a modal that contains the form (or whose form was replaced by its own response) |
| J `PendingWrite.integration.test.js`: a pending save blocks close and open-B; its response then closes the modal | Red | All of the above |
| J: outcome-unknown → Discard → open B → A's late 422 (with body and collection fragments, `closeModal`, focus target) | Red: A's fragments replaced B | Orphan check |
| B `ux-s01-t08-dismissal-guard.spec.js`: dirty Escape → confirmation with Keep focused → Escape returns to the field with the draft → "Back to Form" → Discard closes, focuses the trigger, stays on the page and sends no write | Red | All of the above |
| B: a clean editor closes from X and focuses the trigger | Green at HEAD (characterization) | none |
| B: a held PATCH disables the field and Save, shows the saving status, Escape does not close; releasing the response closes and the row shows the saved value | Red | Freeze and write-state guard |

The U/J red checks swapped in the HEAD `ModalBinding.js` and `AjaxFormBinding.js`; the B red run also swapped in the HEAD template, on the isolated `ld_browser_*` database. All files were restored afterwards.

Findings and decisions for owner review:

- **Conflict between documents, decided by decisions §1:** design-v2 §4.1 says an outcome-unknown editor has "no discard-and-close shortcut", but decisions §1 says that until M6 "the only way out is to discard the draft deliberately after a confirmation". T08 follows decisions §1: closing an outcome-unknown editor always shows the confirmation, and only "Discard local changes" closes it. The request keeps running and its late response is ignored.
- **Choice made:** the in-editor "Back to Form" link is treated as Cancel inside the modal. On the full page it still navigates.
- **Choice made:** controls are released as soon as a response arrives, before fragments are applied, so the response's focus target can receive focus. Releasing in `finally` broke the existing independent-components focus test.
- **Not in T08:** the "Check current record" action (T10/T11), user messages for terminal failures (T11), and announcements tested with assistive technology (T13). The 15 s threshold is not tested in the browser; the unit test uses fake timers and the integration test uses 20 ms.
- No existing test was changed.

| Gate | Result |
|---|---|
| G1 | OK (259 tests, 1388 assertions) |
| G4 | OK (162 tests, 469 assertions) |
| JS | 22 files, 119 tests passed |
| G12 | exit 0; 9 passed; database dropped, `.ui-smoke.env` restored |
| G10 (option A) | 0 findings on the changed template line (107); the only finding is on unchanged line 106 |
| G11 (option A) | No PHP source changed |
| G8/G9 | Not run (would stop the live 8765 site) |

## T09 / AC09 — conflict recovery: compare, reapply and discard (base `9fac786f`)

| Test | Red (HEAD production code) | Fix |
|---|---|---|
| C `testConflictFragmentBlocksSaveAndOffersLabelledRecovery`: the 409 fragment form carries `data-sten-conflict="true"`, `data-sten-current-url` (the GET edit route) and `data-sten-draft-version="1"`; `lock_version` stays 1 and the draft is escaped; Save is `disabled`; the `role="alert"` summary has `tabindex="-1"` and says "Your draft was based on version 1. Nothing has been saved."; three `type="button"` actions are labelled "Compare current version", "Reapply draft to fresh form" and "Discard my draft and use current"; no duplicate IDs | Red: no recovery markup and Save enabled | The controller passes `conflictRecovery` for 409 fragments; `edit_for_form.php` renders the recovery markup and attributes |
| C `testReapplyNeedsFreshIssuedFormAndSecondConflictKeepsLatestDraft`: a fresh GET issues lock 2 and a new form token; a save with that form succeeds once; a second stale save returns a conflict carrying `data-sten-draft-version="2"` | Red only at the version-2 attribute; the server contract before it already held | Same |
| C `testPlainConflictKeepsSaveAndHasNoScriptOnlyRecovery`: the plain (non-fragment) 409 page keeps Save and has no script-only buttons | Green at HEAD (characterization) | none; plain-form recovery is T12 |
| J `ConflictRecovery.integration.test.js`: a conflict blocks the stale Save (submit sends nothing) and dismissal always asks, even with an unchanged draft, saying "another editor changed this record" | Red | `AjaxFormBinding` ignores submits of a `data-sten-conflict` form; `ModalBinding` tracks a `conflict` write state and guards it like outcome-unknown |
| J: Compare makes one fragment GET of the edit route and shows a table (Field / Your submitted draft / Current server version) with escaped text, "Your draft was based on version 1. The current server version is 2.", focus on its heading and the form hidden; Back to draft restores the form, focuses the summary, and changes neither draft nor baseline | Red | New `ConflictRecoveryBinding` |
| J: Reapply loads a fresh form (lock 2, new token), copies only editable draft fields, focuses the first copied field, says "Nothing has been saved yet. Review the reapplied draft, then choose Save.", keeps a read-only "Your submitted draft" summary and baselines on the fresh values; Save is a single write with lock 2; a second 409 returns to conflict with draft version 2 and no automatic retry | Red | `ModalBinding.replaceEditorContent` and `ConflictRecoveryBinding.reapply` |
| J: Discard asks "Discard your draft and use the current version?" with "Keep my draft" focused; Keep makes no read; a failed read keeps the draft and says "The current version could not be loaded. Your draft is unchanged."; a successful read shows a clean current form and closing no longer asks | Red | `ConflictRecoveryBinding.confirmDiscard` / `useCurrent` and custom confirmation text in `ModalBinding.openConfirmation` |
| J: a held Reapply read arriving after a confirmed discard-close changes nothing | Green with the stub binding (no read is made); kept as a guard | Reads are ignored if the form is disconnected or the modal's read generation changed |
| B `ux-s01-t09-conflict-recovery.spec.js`: a real conflict (second tab saves first) → 409, Save disabled, summary focused; Escape asks, Escape keeps; Compare shows both versions; Back keeps the draft; Reapply gives an enabled fresh form; Save closes and the row shows the draft | Red: summary was not focused | All of the above, wired in `DOMMutationBinder` and the layout |
| B: Discard my draft → confirmation with Keep focused → Discard shows the current value; Escape closes without asking; after reload the stored value is the other editor's | Red: summary was not focused | Same |

The C red checks ran against HEAD production code. The J red check swapped in the HEAD `ModalBinding.js`, `AjaxFormBinding.js`, `DOMMutationBinder.js`, an empty stub binding and the HEAD template/controller/layout; the B red run used the same HEAD files without the binding, on the isolated `ld_browser_*` database. All files were restored afterwards.

Findings and decisions for owner review:

- **Choice made:** fresh reads reuse the existing GET edit route in fragment mode (`X-Sten-Response-Mode: fragment`). No new endpoint was added.
- **Choice made:** Reapply copies only editable, named, visible controls; hidden fields, buttons, `_*` tokens and `lock_version` come from the fresh form. A select missing the draft's option gets that option appended. No change events are fired, so dependent fields do not reload and overwrite the copied values.
- **Choice made:** a conflicted editor always asks before closing, like outcome-unknown, even when the draft equals the stored values.
- **Choice made:** the conflict summary got `tabindex="-1"` so the response's focus target can actually receive focus.
- **Not in T09:** plain-form (no-JavaScript) compare/reapply (T12); announcements tested with assistive technology (T13); the 409 page outside the modal is unchanged.
- No existing test was changed.

| Gate | Result |
|---|---|
| G1 | OK (262 tests, 1443 assertions) |
| G4 | OK (162 tests, 469 assertions) |
| JS | 23 files, 124 tests passed |
| G12 | exit 0; 11 passed; database dropped, `.ui-smoke.env` restored |
| G10 (option A) | 0 findings on changed lines (template, controller, controller test, layout) |
| G11 (option A) | `FormRepresentationsController.php`: no errors |
| G8/G9 | Not run (would stop the live 8765 site) |

## T10a / AC06 — outcome-unknown read-only check, without write correlation (base `9a84b2be`)

**Scope split.** T10 requires "correlated authoritative terminal evidence" (M6). M6 needs a schema change (a column or a
write-log table), and the M6 amendment requires explicit owner approval for it. The owner was asked and was unavailable,
so no migration was added. T10a below covers everything that does not need correlation. T10b (M6 correlation) was
first blocked on the storage decision; the owner then approved a new write-log table ("do a new table"), see T10b below.

| Test | Red (HEAD production code) | Fix |
|---|---|---|
| C `testEditorNamesReadOnlyCurrentRecordUrlAndCheckingNeverMutates`: every editor fragment form carries `data-sten-current-url` (its GET edit route) without `data-sten-conflict`; two reads leave the stored row identical | Red: the URL was only on conflict forms | `edit_for_form.php` puts the URL on every form; conflict-only attributes are unchanged |
| J `UnknownOutcomeCheck.integration.test.js`: outcome-unknown shows one `type="button"` "Check current record"; Save stays disabled; no conflict/reapply actions; nothing is read or resent | Red: no check action | `ConflictRecoveryBinding.onUnknown` adds the action on `sten:request:unknown` for forms inside its roots |
| J (×4): a successful check — stored value differs, matches the draft, newer version holding the draft, newer version holding another value — always shows the same inconclusive result: heading "Current saved record" (focused), table Field / Your draft / Current saved record, "Your draft was based on version 1. The current saved version is N.", "This check cannot tell whether your save was applied…"; no buttons in the result; draft kept, Save disabled, state stays `unknown`, closing still asks | Red | `ConflictRecoveryBinding.checkCurrent`: one fragment GET, no reconcile or reapply |
| J (×3): a check failing by 500, sign-in redirect or network error keeps the draft and says "The current record could not be loaded. Your draft is unchanged. You can check again."; a recheck works | Red | `readCurrent` takes a failure message and a still-wanted predicate |
| J: the save's own late response removes the check; a check read arriving after it changes nothing and moves no focus | Red | `AjaxFormBinding` release removes `[data-sten-unknown-recovery]`; the check is applied only while the form is still `unknown` |
| J: a check read held across discard → open B never mutates, focuses or announces in B | Red | Disconnected-form and read-generation guards; pending reads are tracked per form |
| B `ux-s01-t10-unknown-outcome-check.spec.js`: a real save is held at the network; Playwright's clock skips 15 s; the check fails once (aborted read) with the recheck message, then succeeds with the focused heading and the inconclusive text; Save stays disabled; Escape asks with "may or may not have been saved"; releasing the save closes the editor and the row shows the value; exactly one write was sent | Red: no check action | All of the above |

The J and B red runs swapped in the HEAD `AjaxFormBinding.js`, `ConflictRecoveryBinding.js` and template; the B run used
the isolated `ld_browser_*` database. All files were restored afterwards.

Findings and decisions for owner review:

- **Decided by delegation (owner unavailable):** outcome-unknown keeps decisions §1 behaviour (Option A): closing asks,
  and "Discard local changes" closes. Test-plan-v2 T10 says "no discard-close"; that row is superseded by decisions §1
  until M6 lands.
- **Decided by delegation (owner unavailable), later resolved:** no schema change in T10a. The owner then chose the
  write-log table for M6 (T10b).
- **Choice made:** the check result never offers reapply, reconcile or Save, because without correlation no value or
  version proves either outcome.
- **Not in T10a:** committed / not-committed reconciliation and fresh-form reapply after an unknown outcome (T10b/M6);
  network/5xx/malformed write failures entering unknown immediately (T11); announcements tested with assistive
  technology (T13).
- No existing test was changed.
- **Revised in T10b (same uncommitted tests):** the J ×4 rows with a newer version now set the mock server to report
  no correlation, because with M6 a newer version without this save's identifier proves "not committed". The B test
  was split into pending / committed / not-committed cases.

| Gate | Result |
|---|---|
| G1 | OK (263 tests, 1454 assertions) |
| G4 | OK (162 tests, 469 assertions) |
| JS | 24 files, 134 tests passed |
| G12 | exit 0; 12 passed; database dropped, `.ui-smoke.env` restored |
| G10 (option A) | 0 findings on changed lines (template, controller test) |
| G11 (option A) | No PHP source changed |
| G8/G9 | Not run (would stop the live 8765 site) |

## T10b / AC06 + M6 — write correlation: committed / not-committed outcome of an unknown save (base `9a84b2be`)

**Owner decision:** M6 storage is a new write-log table ("do a new table").

**Design.**
- **Table.** Migration `20261225100000_CreateFormRepresentationWrites` creates `form_representation_writes`:
  `id`, `form_representation_id`, `write_id` (varchar 64, unique), `resulting_lock_version`, `created`. It is
  reversible (`down` drops the table).
- **Recording a save.** An enhanced save sends `X-Sten-Write-Id`, a fresh `crypto.randomUUID()` for each attempt, only
  on forms that carry `data-sten-current-url`.
  - The server checks it against `/^[A-Za-z0-9-]{16,64}$/` before any write. A malformed id returns a 400
    `bad_request` envelope.
  - If the id is absent, no row is written, so plain forms are unchanged.
  - The row is inserted inside the same transaction that claims the version and saves. A committed save therefore
    always has its row, and a save that didn't commit never has one.
- **Outcome check.** The same authorized GET edit route, with `?write_id=&version=`, so authorization and concealment
  are unchanged. The controller reads the representation (current version) first, then the write row:
  - row found → `committed` with the resulting version;
  - no row and current version > the version the draft was based on → `not_committed`. That save can never apply,
    because its version claim can no longer match.
  - otherwise → `pending`.
  - Malformed parameters are ignored.
  - The result is rendered as `data-sten-write-outcome` / `data-sten-write-resulting-version` on the form.
- **Client.**
  - **Committed:** the editor is replaced with the current record, and the status reads "Your save was applied as
    version R." If the record changed again afterwards, it adds "The record has since changed; this editor shows the
    current version C."
  - **Not committed:** "Your save was not applied" (focused) with the comparison table, plus Reapply draft / Discard
    (the T09 flows).
  - **Pending, no correlation, or contradictory evidence** (committed, but current version < resulting): the T10a
    inconclusive result.
- **Request keys.** `AjaxFormBinding` now records which form holds each request key. A proven outcome dispatches
  `sten:request:resolved`, which frees the key so the next Save works while the original request is still hanging.
  A late answer only settles the key while its own form still holds it, so it can't clear a newer save's key.

| Test | Red (HEAD production code) | Fix |
|---|---|---|
| C `testWriteIdentifierIsStoredOnlyWithTheCommittedWrite`: a saved PATCH with an id stores one row (rep, resulting version 2); a stale PATCH with another id → 409, no row; a malformed id → 400 `bad_request`, row unchanged | Red: no table / 409 instead of 400 | Service `update(..., $writeId)` inserts in the transaction; controller validates the header |
| C `testEditorReadReportsCorrelatedWriteOutcomeWithoutMutating`: committed (also when version is far behind), not committed, pending, wrong representation, invalid id/version/none → no attributes, missing representation → 404 without echoing the id; no row or write-count change | Red: no attributes | `FormRepresentationService::writeOutcome`, `requestedWriteOutcome`, template attributes |
| J: every save sends a fresh valid id; the check asks with `write_id` and `version` | Red | `AjaxFormBinding` id/header; `checkCurrent` query |
| J: committed → editor reconciled to version 2, Save enabled, status, focus on value; the late response is orphaned; the next Save is sent | Red | `reconcileCommitted`, `sten:request:resolved`, key ownership |
| J: committed then superseded → current version 3 shown with the superseded note | Red | `reconcileCommitted` |
| J: contradictory committed evidence stays inconclusive | Green at HEAD (the inconclusive result was already the default); kept as a guard | — |
| J: not committed → focused heading, table, Reapply/Discard; Reapply gives a fresh form whose save sends the draft with the new version; Discard (confirmed) shows the current version | Red | `checkCurrent` not-committed panel; `onClick` accepts `data-sten-write-outcome-state="not_committed"` |
| B pending: as T10a, but the save is held **before** it reaches the server; the check has no buttons | Red | All of the above |
| B committed: the server commits and the response is held; the check reconciles ("Your save was applied as version N."); the late answer changes nothing; Escape closes without asking; after reload the row shows the draft | Red | All of the above |
| B not committed: our save is held before the server; another tab saves; check → "Your save was not applied" → Reapply → Save stores the draft; releasing the stale save gets 409 and changes nothing | Red | All of the above |

The red runs swapped in the HEAD `AjaxFormBinding.js`, `ConflictRecoveryBinding.js`, service, controller and template
(C 2/2 failed, B 3/3 failed). The J red result is from before the bindings changed (5 failed, the contradictory guard
passed). All files were restored.

Database handling:
- The test DB `cakephp_test` was migrated with `-c test`; rollback and re-migrate were checked there with `--no-lock`.
- `scripts/browser/run-browser.sh` now migrates the isolated `ld_browser_*` copy with `--no-lock`, so browser runs
  never rewrite the tracked lock file.
- **The dev DB `cakephp_app` was migrated** so the live 8765 site can record saves. This updated the tracked
  `schema-dump-default.lock`, as earlier migration commits did.

Findings and decisions for owner review:

- **Existing test file changed (additive):** `Slice2EditorControllerTest::$fixtures` gains
  `plugin.LanguageDictionary.FormRepresentationWrites`. No existing assertion changed.
- **Behaviour change:** a malformed `X-Sten-Write-Id` now returns 400 before any write. An absent header behaves as
  before.
- **Choice made:** a save proven not committed releases its request key and offers Reapply/Discard. It is not resent
  automatically.
- **Follow-ups:**
  - No retention or pruning of `form_representation_writes` yet.
  - The page's representation list is not refreshed after a committed reconcile (same as T09 discard); a reload
    shows it.
  - After a T08 discard-close of an unknown save, reopening the same editor still can't save until the hung request
    ends. This is unchanged here; resolving the key on discard needs a decision.
- **G12 note:** one full run made at the same time as G1/G4 had 5 failures, including "page crashed" (resource
  contention). The same suite run alone passed 14/14. The table records the solo run.

| Gate | Result |
|---|---|
| G1 | OK (265 tests, 1493 assertions) |
| G4 | OK (162 tests, 469 assertions) |
| JS | 24 files, 140 tests passed |
| G12 | exit 0; 14 passed; database dropped, `.ui-smoke.env` restored |
| G10 (option A) | 0 findings on changed lines (controller, service, template, migration, fixture, controller test) |
| G11 (option A) | PHPStan: no errors (controller, service, migration) |
| G8/G9 | Not run (would stop the live 8765 site) |

## T11 / AC02/05/06/07 — request failures keep the draft and require safe recovery (base `a283e7be`)

**Scope.** T11 handles read failures separately from write failures. It never inserts a login/error response as
editor HTML, replays a failed write, or reuses stale form-security fields.

| Test | Red (T10 HEAD) | Fix |
|---|---|---|
| J `RequestFailureRecovery.integration.test.js` (×4): network rejection, 500, malformed/non-JSON success response, or a redirect away from sign-in immediately enters `unknown`; Save remains disabled, the draft is retained, and M6 check is read-only | Red: no immediate unknown transition for the original three cases; the later redirect qualification test guards against treating every redirect as a pre-write rejection | `AjaxFormBinding` routes ambiguous transport/server/protocol failures through the T10 unknown state; request key stays held |
| J: if fragment application fails after changing the displayed lock version, outcome check still uses the originally submitted version | Red: used the changed version (`2`, expected `1`) | Capture the version with the submitted `FormData` and retain it for correlation |
| J: a protected-form 400 preserves the draft, blocks Save and offers a fresh GET; only after the returned form is populated with the editable draft can the user choose Save | Red: no rejected state or recovery | `rejectWrite` displays the envelope message as text, disables Save; `reloadRejected` reissues authorization/security fields and copies editable fields only |
| J (×2): write 403/404 preserves draft, gives a generic message without response-body disclosure, blocks blind resend; fresh GET enables a deliberate save | Red | Terminal `rejected` state and authorized fresh-form recovery; 403 offers sign-in in a new tab |
| J: an authentication redirect is handled as a pre-write session rejection; login HTML is never inserted | Red | Redirect maps to the terminal session message, sign-in link and fresh-form action |
| J (×3): outcome-check read 400/403/404 keeps the draft and removes the same-request retry action; 403/404 do not disclose response body | Red | `readCurrent` distinguishes rejected requests from transient failures; unknown write remains guarded |
| J: initial modal read 503 offers a safe GET retry; 400/403/404 do not; redirected login HTML is not inserted | Red | `ModalBinding` renders status-specific guidance; only network/5xx/malformed reads get Retry; previous content is restored and marked stale with Save disabled |
| B (×3): network abort, 500, malformed successful write response each immediately becomes unknown; one write only, draft retained, check inconclusive | Red | Same handling in a real browser against the isolated database |
| B: 400 integrity failure followed by fresh editor and explicit Save persists once | Red | Fresh security fields plus deliberate reapplication |
| B (×2): 403/404 response bodies are concealed; draft remains; no write is retried; fresh GET is required | Red | Status-specific failure panel and reload action |
| B: first editor GET 503 is not inserted; explicit Retry performs a second GET and loads the editor | Red | Transient-only read retry |

**Existing test expectations updated for the T11 contract.** `AjaxFormBinding.test.js` now expects malformed and network
write outcomes to remain pending/unknown, rather than settled errors. `AccessFailureHandling.integration.test.js`
expects a failed read to retain the already displayed editor marked stale, not erase it. The T10 redirect-read test no
longer offers a retry of the same unauthorized request.

J tests were run red against T10 code (15 failed), then green. The correlation-version regression was also run red against
the pre-fix implementation (`2`, expected `1`), then green. The T11 browser tests were run red against T10 production
bindings (7 failed), then green. No PHP, migration, fixture, database, or server configuration was changed.

| Gate | Result |
|---|---|
| G1 | OK (265 tests, 1493 assertions) |
| G4 | OK (162 tests, 469 assertions) |
| JS | 25 files, 157 tests passed |
| G12 | exit 0; 21 passed; isolated database dropped, `.ui-smoke.env` restored |
| G10/G11 | No PHP files changed |
| G8/G9 | Not run (would stop the live 8765 site) |

## T12 / AC07 — native validation and conflict recovery (base `fe24651b`)

Plain validation now returns 422 and retains the draft. A stale write returns 409 with the current
record, the escaped draft, and a separately protected reapply form carrying the current version.
Reapply is a deliberate new submission; another intervening edit causes another conflict. Discard
and Back use local routes, and the page warns that leaving may lose unsaved changes.

The controller tests cover validation, escaped drafts, current values, fresh protection and version,
an actual reapply, a second conflict, and unchanged parent and sibling records. The browser tests use
JavaScript-disabled pages. Both browser tests failed against the baseline (200 instead of 409/422)
and passed against the patch.

| Check | Result |
|---|---|
| LanguageDictionary PHPUnit | 271 tests passed, 1575 assertions |
| Root PHPUnit | 174 tests passed, 523 assertions |
| JavaScript | 25 files, 157 tests passed |
| Browser | 23 tests passed in a network-isolated container using synthetic data; the existing G12 wrapper was not run |
| G10 | Full gate fails: 99 errors and 170 warnings; equivalent baseline comparison found no new findings |
| G11 | Full gate fails: 56 findings, identical to the equivalent baseline |
| G8/G9 | Not run; existing setup copies an application database and cleanup is not safely scoped |

The PHP and browser runs used separate disposable MySQL containers with no published ports and
restricted task-only accounts. The browser suite ran with external network access disabled. These
results do not waive the remaining full-gate failures or constitute approval to start another slice.

## Isolated gate runner — G8/G9/G12 before T13 (base `76f20b45`)

`scripts/test-db/run-isolated-gates.sh` runs PHPUnit, G8, G9, and G12 inside a disposable,
non-root container with no published ports and only an internal bridge route. It verifies the
database server identity, task-only grants, and bootstrap hashes before every gate. The browser
database is imported from a reviewed synthetic seed rather than copied from an application database.
Smoke listeners are owned and stopped by the runner, and Chromium is denied connections to the smoke
origin and database port.

The G8 stale-lock case previously expected the debug text ``Tampered field `lock_version` ``. It now
expects the approved T05/T11 integrity contract, HTTP 400 with `"kind":"integrity"`, with user approval.

| Check | Result |
|---|---|
| LanguageDictionary PHPUnit (isolated) | 271 tests passed, 1575 assertions |
| Root PHPUnit (isolated) | 231 tests passed, 735 assertions |
| JavaScript | 91 unit and 66 integration tests passed |
| Runner infrastructure tests | 57 tests passed, 212 assertions |
| G8 | Pass: plain, AJAX valid/invalid, stale-lock 400 + `kind:integrity`, wrong-parent 404, port guard, stop cleanup |
| G9 | Pass: order, role, and canonical persistence each changed and restored |
| G12 | Pass: 23 tests passed |
| G10 | Full gate still fails on the baseline (99 errors, 170 warnings); 0 new diagnostics; new runner files clean |
| G11 | Full gate still fails on the baseline (56 findings); 0 new diagnostics; new runner files clean |

All disposable databases, accounts, containers, the bridge network, and the image were removed afterwards,
and removal was verified.

## T13 — Representation editor accessibility

The modal is named with the record value as text. It makes the background inert, focuses the heading
while loading, and moves to the first editable control or the recovery summary once loaded. Tab and
Shift+Tab stay inside the dialog or the discard confirmation. Closing returns focus to the owner;
successful saves are announced in a polite live region outside the dialog. Validation has one error
alert. The editor page uses responsive table containers so wide collection cells do not make the
page scroll sideways while the dialog is open.

Existing field IDs were retained: only one editor is mounted, and the browser checks assert
document-wide ID uniqueness and resolved label/help/error references after opening, repeated 422
replacement, and reopening after a save.

| Check | Result |
|---|---|
| JavaScript | 166 tests passed across 25 files |
| G8/G9 | Both passed on the final candidate in the isolated environment; one earlier G8 start failed closed on listener identity and passed on rerun |
| G10 | Same baseline totals: 99 errors and 170 warnings; changed templates add no diagnostics |
| G11 | Same baseline total: 56 findings at level 8; T13 changes no class source in the analysed paths |
| G12 | All 31 cases passed across two runs: 23 existing cases in the full run, then all 8 T13 cases after replacing repeated Tab loops with direct keyboard wrap checks and increasing the T13 timeout. No application changes between these runs. |

Chromium reported zero axe WCAG 2.1 A/AA violations in the open, validation, conflict, and
outcome-unknown dialog states. At 320 px and at 640 px (the agreed 200% zoom emulation), the
page and dialog had no horizontal overflow and the visible controls were reachable. The isolated
databases, accounts, containers, network, and runtime image were removed and their removal verified.

### Manual screen-reader sign-off (pending; not a G12 gate)

**2026-12-28: Manual sign-off was blocked: no test representation available.**
The Codespace database had no form representations to edit, so the manual NVDA and VoiceOver
checks were not run. This was a test-data blocker, not an accessibility failure.

**2026-12-31: The owner reported that the T13 form and representation interface worked as expected.**
The disposable review Codespace is available. This records a functional check only; no results
for the NVDA or VoiceOver checklist have been recorded, so manual accessibility sign-off is pending.

Run once per release candidate with NVDA/Chrome on Windows and VoiceOver/Safari on macOS. Record
the release candidate, tester, OS/browser/screen-reader versions, and pass/fail for each item:

- Open with the keyboard. Hear the record-specific dialog name and loading status; confirm focus
  moves from the heading to the first editable control and Tab/Shift+Tab cannot reach the background.
- Submit an invalid draft. Hear one validation alert and the linked message when focus moves to the
  invalid field. Repeat with a conflict and an unknown save; verify the recovery message and action.
- Press Escape on a dirty draft. Verify that focus starts on Keep editing, stays within the
  confirmation, and returns to the editor when keeping the draft.
- Close a clean editor and save an updated record. Verify focus returns to the owner and the save
  announcement is heard after the dialog closes.
- Read a representation value containing non-English characters (glottal stops, combining marks,
  superscripts). Record whether the text is pronounced or spelled acceptably.

### Deferred screen-reader follow-ups (not yet observed; recorded 2026-12-28)

No NVDA or VoiceOver results have been recorded, so these items are risks found by code review, not
confirmed failures. Check them during the manual sign-off and fix confirmed issues in a later slice.

| # | Risk | Likely symptom | Possible mitigation |
|---|------|----------------|---------------------|
| SR1 | Representation values have no `lang` attribute (title, table cells, value field, comparison). | Dictionary words read with the English voice; special characters spelled out or skipped. | Add `lang` from the representation's language/variety. **Needs a decision** on the language-code source (BCP 47 / ISO 639-3 / private-use subtags). |
| SR2 | `announceOutside()` sets the save message while focus returns to the owner button; identical repeat messages are not cleared first. | VoiceOver drops "Representation saved"; NVDA reads it late; a second identical save is silent. | Clear the region, then set the text after a short delay (≈150 ms) following focus restore. |
| SR3 | Loading focuses the heading, announces "Loading editor", then moves focus to the first control. | Dialog name cut off or read twice; loading status never heard. | Keep focus on the heading until content loads, or drop the separate loading status when loading is fast. |
| SR4 | The conflict summary is both `role="alert"` and focused; the hidden validation alert is inserted by HTML replacement while focus moves to the field. | NVDA reads the conflict message twice; VoiceOver/Safari ignores the replaced validation alert. | Use either focus or `role="alert"` for the conflict summary, not both; announce validation through a persistent live region. |
| SR5 | Safari's `aria-modal` support has been inconsistent, and focus lands on a control rather than the dialog. | VoiceOver does not announce entering the dialog. | Confirm in testing; if needed, focus the dialog container first. |
| SR6 | The discard confirmation is an `alertdialog` nested inside the dialog. | NVDA skips the description; VoiceOver arrow-key reading reaches the inert editor. | Confirm in testing; if needed, move the confirmation out of the dialog DOM. |
| SR7 | Everything outside the dialog except the announcer is `inert` while it is open. | Existing flash toasts are silent while the editor is open. | Route toasts raised during the dialog through the announcer. |

### Release follow-up: screen-reader CI runners (owner action, recorded 2026-12-28)

**TODO (owner):** set up GitHub-hosted runners to automate the screen-reader checks before relying
on them for a release. Until then, the manual NVDA and VoiceOver sign-off above remains required.

- NVDA: `windows-latest` with `guidepup/setup-action`, Playwright using the real Chrome channel
  (`channel: 'chrome'`), not bundled Chromium, so it matches the agreed NVDA/Chrome combination.
- VoiceOver: `macos-latest` with `guidepup/setup-action`. Playwright drives WebKit, not Safari, so
  either drive Safari directly with `@guidepup/guidepup` or amend decisions §2 to accept WebKit for
  automated runs while keeping Safari for the manual check.
- Serve the app to the runners from disposable isolated data only (macOS runners have no Docker);
  never point at live services or data. Keep any SSH key in GitHub secrets, scoped to the isolated host.
- Start as a non-blocking, on-demand or release-branch job (macOS minutes cost 10x, Windows 2x on
  private repositories). Pronunciation (SR1) and overall listening experience stay manual.
