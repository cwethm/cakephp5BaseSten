# LemonTools Dynamic UI Foundation 0.1
## Slice 0 Baseline and Contract Freeze Report

## Status
This report starts execution of the approved sliced plan and records the baseline required before implementation.

## Scope confirmed for first implementation vertical
The first active workflow to enhance is:

```text
Lexical Entry editor
    ↓
Forms collection
    ↓
Form edit
    ↓
Representations collection
    ↓
Representation add/edit
    ↓
Form Properties collection
    ↓
Form Property add/edit
```

## Current route inventory for first workflow
From LanguageDictionary route configuration:

- `GET /language-dictionary/lexical-entries/{entryId}/edit`
- `GET /language-dictionary/lexical-entries/{entryId}/forms/{formId}/edit`
- `PATCH /language-dictionary/lexical-entries/{entryId}/forms/{formId}`
- `GET /language-dictionary/forms/{formId}/representations/{representationId}/edit`
- `PATCH /language-dictionary/forms/{formId}/representations/{representationId}`
- `GET /language-dictionary/forms/{formId}/properties/add`
- `GET /language-dictionary/forms/{formId}/properties`
- `POST /language-dictionary/forms/{formId}/properties`
- `GET /language-dictionary/forms/{formId}/properties/{assignmentId}/edit`
- `PATCH /language-dictionary/forms/{formId}/properties/{assignmentId}`
- `DELETE|POST /language-dictionary/forms/{formId}/properties/{assignmentId}`

Reference:
- `plugins/LanguageDictionary/config/routes.php`

## Existing form-contract evidence already present in tests
The current backend is already enforcing independent form boundaries for this workflow:

- Slice 2 controller contract checks:
  - no nested forms
  - scoped actions
  - expected fields present
  - child/nested payload fields absent
  - route-parent ownership
  - Unicode preservation in representation value updates
- Form Property contract checks:
  - scoped add/edit form shape
  - parent ownership rejection for wrong route parent

References:
- `plugins/LanguageDictionary/tests/TestCase/Controller/Slice2EditorControllerTest.php`
- `plugins/LanguageDictionary/tests/TestCase/Controller/FormPropertyAssignmentsControllerTest.php`
- `plugins/LanguageDictionary/tests/TestCase/Service/FormRepresentationServiceTest.php`
- `plugins/LanguageDictionary/tests/TestCase/Service/FormPropertyAssignmentServiceTest.php`

## Active legacy binder contracts (non-archive active paths)
Current active legacy contracts detected:

### Selectors/attributes
- `.modal-trigger`
- `.open-modal-form` (from helper output class default)
- `data-remote-url`
- `data-url`
- `data-mode`
- `data-ajax-submit="true"`
- `data-data-table-name`

### Event names
- `lemon:rowAction`
- `lemon:bulkAction`
- `dependent:beforeLoad`
- `dependent:afterLoad`
- `dependent:error`
- `datatable:*`

### Active producers/consumers found
- `plugins/LemonTools/src/View/Helper/ModalLauncherHelper.php`
- `webroot/js/DOMMutationBinder.js`

Note:
- Additional old modal-loader files exist under `webroot/js/_core/` but are not currently included in the default layout script includes.
- Archive/copy folders were intentionally excluded from compatibility scope.

## Canonical contract target (approved)
Target canonical browser contract for this release:

```text
data-sten-component
data-sten-key
data-sten-endpoint
data-sten-refresh-target
data-sten-allowed-targets
data-sten-mode
data-sten-response-mode
data-sten-focus-target
```

And canonical event family:

```text
sten:component:bound
sten:request:start
sten:request:success
sten:request:error
sten:fragment:beforeReplace
sten:fragment:replaced
sten:validation:failed
sten:conflict
sten:modal:opened
sten:modal:closed
sten:modal:saved
```

## Compatibility mapping baseline
Initial required mapping for active consumers:

- `.modal-trigger` -> `data-sten-component="modal-trigger"`
- `.open-modal-form` -> `data-sten-component="modal-trigger"`
- `data-remote-url` -> `data-sten-endpoint`
- `data-url` -> `data-sten-endpoint`
- `data-mode` -> `data-sten-mode`
- `data-ajax-submit="true"` -> `data-sten-component="ajax-form"`
- `lemon:rowAction` -> canonical action event bridge (exact canonical action event to be finalized in Slice 1 event schema)
- `lemon:bulkAction` -> canonical action event bridge (deferred binding module in later phase)

Compatibility policy for this release:
- support active legacy contracts only
- emit development warnings
- do not support archive/dead contracts

## JavaScript framework baseline decision
Repository inspection result:
- no app-level `package.json` at repository root
- no existing Vitest/Jest/Playwright config in app root

Decision for this release:
- add a single JS test framework at app level when implementation begins
- default choice: Vitest + jsdom
- do not add competing framework alongside it

## Runtime integration baseline
Current app layout includes:
- `/js/_core/csrf-token.js`
- `/js/_core/toast-manager.js`
- `/js/DOMMutationBinder.js`

References:
- `templates/layout/default.php`
- `src/View/AppView.php`

## Fragment response baseline
Contract freeze for release implementation:

- success: `200`, normalized fragment envelope
- validation: `422`, `kind=validation`
- optimistic lock conflict: `409`, `kind=conflict`
- unauthorized: `403`
- missing/hidden: `404`

Plain mode must continue unchanged with full-page rendering and redirect semantics.

## Quality baseline at Slice 0 start
Most recent validated status (from current project state):

- LanguageDictionary PHPUnit: passing
- LemonInterop PHPUnit: passing
- Root PHPUnit suite: passing
- PHPCS LanguageDictionary scope: passing with warnings only, no blocking errors
- PHPStan LanguageDictionary scope (`--memory-limit=1G`): passing

## Risks identified before Slice 1 coding
- Current binder is monolithic and contains mixed concerns.
- Legacy event and selector contracts are broad and inconsistent.
- Event naming currently mixes `lemon:*`, `dependent:*`, and `datatable:*` families.
- Potential hidden dependencies in unbundled legacy scripts under `webroot/js/_core/` require explicit non-goals for this release.

## Slice 1 readiness statement
Slice 0 contract freeze is sufficiently defined to begin Slice 1 implementation.

## Next implementation actions
1. Add typed presentation DTOs in LemonTools (`FragmentResponse`, `FeedbackSpec`, `OptionPresentationSpec`, `ActionPresentationSpec`, `FieldPresentationSpec`, `FormPresentationConfig`).
2. Add normalized fragment response integration points in LanguageDictionary for the first vertical forms.
3. Add initial PHP tests for response-mode dual behavior (plain + AJAX) on first workflow routes.
4. Add JS toolchain baseline (Vitest + jsdom) only once and wire scripts required by the approved plan.
