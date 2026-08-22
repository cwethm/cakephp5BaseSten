# Prompt 30 — DynamicFormHelper-Owned Representation Lookup Fragment

## Status

Design complete. Do not implement yet.

Slice 9 currently ends `NOT READY FOR RELEASE`. This prompt may run only after:

1. the blocking Slice 9 gates are resolved;
2. the full gate is rerun;
3. the release decision is `READY FOR RELEASE`; and
4. the user explicitly approves this slice.

Read and follow:

- `docs/COPILOT_ENGINEERING_PROTOCOL.md`
- `docs/plans/lemon-tools-restructure-mvp.md`
- `docs/reports/lemon-tools-slice9-release-report-2026-08-22.md`
- `docs/design/lemon-tools-dynamicformhelper-ux-contract.md`

Run this prompt by itself. Do not start a later slice.

## Goal

Add the first active DynamicFormHelper-owned production fragment as an isolated,
read-only representation lookup.

The lookup is a sibling of the existing form editor controls. It must not
replace or enter an existing FormProtection-bound POST/PATCH form.

This is a GET-only vertical slice:

```text
GET /language-dictionary/forms/{formId}/representation-lookup
```

Plain requests render a complete lookup page. Fragment requests return only the
normalized lookup-results fragment.

## Why this is the safe first adoption

- GET has no write side effect.
- CakePHP FormProtection does not need to sign lookup fields.
- No existing signed field set changes.
- The lookup has its own route, controller, template, and result element.
- DynamicFormHelper owns every lookup input.
- The controller owns query construction and domain data.
- Existing form, representation, and property write paths stay unchanged.
- Without JavaScript, the lookup remains a normal navigable GET form.

## Explicit non-goals

Do not:

- modify a control inside `form_editor_panel.php`;
- modify a control inside a representation/property modal form;
- enable DynamicFormHelper globally;
- disable FormProtection for any write route;
- add POST, PATCH, PUT, or DELETE behavior;
- create or update a database record;
- add arbitrary model/table aliases to request data;
- add semantic/domain lookup logic to LemonTools;
- replace the existing representations collection;
- add pagination, bulk actions, or saved filters;
- restore deleted Admin or review-copy files;
- fix unrelated Slice 9 failures in this slice.

## Proposed user workflow

On the form editor page, outside every existing `<form>`:

1. The user enters optional representation text.
2. The user optionally selects a representation type.
3. The user submits the GET form.
4. With JavaScript, only the lookup-results region updates.
5. Without JavaScript, the browser navigates to the standalone lookup page with
   the same inputs and results.
6. A result links to or focuses the existing representation row; it does not
   edit or save the representation.

The initial page may omit lookup results until requested. Empty filters return
the form's representations up to the result limit.

## Route and controller boundary

Add one numeric, GET-only route:

```text
/language-dictionary/forms/{formId}/representation-lookup
```

Use a dedicated controller/action, for example:

```text
FormRepresentationLookupsController::indexForForm(int $formId)
```

The controller must:

- load the form by the route ID;
- enforce existing server-side access policy;
- return 404 for a missing or hidden form;
- accept only `q` and `representation_type`;
- trim `q` and reject values longer than 100 characters;
- validate `representation_type` against controller-supplied choices;
- constrain every representation query by `form_id`;
- use bound query values rather than string-built SQL;
- order deterministically;
- limit results to 50;
- supply presentation-ready scalar data to the view;
- use the existing response-mode contract;
- never accept a model/table/column name from the request.

No LemonTools helper may query the database.

## Rendering boundary

Create separate elements for:

```text
LanguageDictionary.FormRepresentationLookups/lookup_form
LanguageDictionary.FormRepresentationLookups/lookup_results
```

The standalone action template composes both elements in the normal layout.
The form editor mounts the same lookup form/result component as a sibling of
the existing editor and collection elements.

Load `LemonTools.DynamicForm` only in the new rendering boundary. Do not
uncomment the global helper registration in `AppView`.

Use a plain GET `<form>` shell. DynamicFormHelper must render all inputs:

```text
q                    DynamicFormHelper::textField()
representation_type DynamicFormHelper::labelFor() +
                    DynamicFormHelper::selectControl()
```

No CakePHP `FormHelper::control()` may render a lookup field.

Suggested contract:

```html
<section
  id="form-{formId}-representation-lookup"
  data-sten-component="representation-lookup"
>
  <form
    method="get"
    action="/language-dictionary/forms/{formId}/representation-lookup"
    data-sten-component="ajax-form"
    data-sten-key="representation-lookup-{formId}"
    data-sten-response-mode="fragment"
    data-sten-refresh-target="#form-{formId}-representation-lookup-results"
    data-sten-allowed-targets="#form-{formId}-representation-lookup-results"
  >
    ...
  </form>
  <div
    id="form-{formId}-representation-lookup-results"
    aria-live="polite"
    aria-atomic="true"
  >
    ...
  </div>
</section>
```

IDs must be derived from the server-resolved numeric form ID, never copied from
an arbitrary selector in request data.

The editor template insertion must occur after an existing FormHelper `end()`
boundary. A rendered-page assertion must prove there is no nested form.

## Plain response contract

A plain GET returns HTML and status 200:

```text
Content-Type: text/html
one GET form
escaped current query values
escaped representation results
normal page layout
```

Invalid query input returns status 422 and the same page with accessible error
feedback and focusable summary. It must not redirect and must not query with an
invalid representation type.

## Fragment response contract

Fragment mode is requested by either:

```text
response_mode=fragment
X-Sten-Response-Mode: fragment
```

Successful response:

```json
{
  "success": true,
  "kind": "success",
  "message": "Representation lookup complete.",
  "resource": {
    "type": "form-representation-lookup",
    "id": "{formId}"
  },
  "fragments": [
    {
      "key": "representation-lookup-results",
      "target": "#form-{formId}-representation-lookup-results",
      "mode": "replace",
      "html": "..."
    }
  ],
  "state": {
    "closeModal": false,
    "focusTarget": "#form-{formId}-representation-lookup-results"
  },
  "errors": [],
  "warnings": []
}
```

Invalid input returns 422 with:

```text
success=false
kind=validation
the same allowlisted result target
escaped error HTML
field errors in errors
```

Do not return the full application layout inside `fragments[].html`.

## Required AjaxFormBinding GET contract

The current canonical AJAX form path always sends `FormData` as a request body.
Fetch does not permit a body on GET/HEAD. This slice therefore requires a
test-first, general GET correction.

For GET/HEAD:

- serialize successful form fields into `URLSearchParams`;
- merge them with existing action query parameters;
- send no request body;
- do not add CSRF headers;
- use `RequestState.start()` with `abortObsolete: true`;
- pass the returned `AbortSignal` to `fetch`;
- treat `AbortError` as an expected cancellation, not a request failure;
- restore the submit button busy state after success, validation, error, or
  cancellation.

For unsafe methods:

- preserve the current `FormData` body;
- preserve CSRF headers and hidden FormProtection fields;
- preserve duplicate-write suppression;
- preserve the no-automatic-retry rule.

Do not special-case the representation lookup URL inside the JavaScript module.

## Test-first sequence

Write tests before production code. Confirm each new test fails for the
intended reason.

### 1. AjaxFormBinding unit tests

Add failing tests that prove:

- GET fields are encoded in the URL;
- existing action query parameters are preserved;
- GET sends no body;
- GET uses the request-state signal;
- a newer same-key GET aborts the older request;
- `AbortError` does not emit `sten:request:error`;
- busy state is cleared after abort;
- PATCH/POST behavior is unchanged;
- unsafe writes are still not retried.

### 2. LanguageDictionary controller tests

Add failing integration tests for:

- route accepts GET only;
- plain GET renders the standalone page;
- fragment mode works by query parameter;
- fragment mode works by header;
- fragment HTML contains no layout/header/navigation/footer;
- only the expected result target is returned;
- `q` filters only within the route form;
- representation type is allowlisted;
- Unicode query text is escaped and returned safely;
- overlong query returns 422;
- invalid representation type returns 422;
- missing/wrong form returns 404;
- result count is capped at 50;
- no write occurs;
- the editor page has no nested forms after mounting the component;
- existing FormProtection-bound forms retain their hidden token fields.

### 3. Rendering ownership tests

Prove the new form:

- is method GET;
- uses canonical `data-sten-*` attributes;
- has exactly one allowlisted result target;
- renders the expected DynamicFormHelper IDs/classes/help association;
- contains no FormHelper security token because it is read-only;
- contains escaped field values and results;
- has `aria-live` results and accessible error feedback.

Do not assert only on CSS classes that both helpers could produce. Assert
DynamicFormHelper's deterministic `dynamic-form-*` IDs and explicit contract.

### 4. JavaScript integration test

Add a round-trip test:

1. bind the lookup form;
2. submit GET filters;
3. assert URL serialization and no request body;
4. return a normalized fragment payload;
5. replace only the result region;
6. rebind without duplicate listeners;
7. rapidly resubmit and prove the obsolete GET is aborted;
8. assert no unrelated editor component changes.

### 5. HTTP smoke

Add non-secret smoke cases:

```text
plain representation lookup:
GET endpoint?q=...
expected 200
expected escaped result marker

fragment representation lookup:
GET endpoint?q=...
X-Sten-Response-Mode: fragment
expected 200
expected "kind":"success"
expected result target

invalid representation type:
GET endpoint?representation_type=not-allowed
X-Sten-Response-Mode: fragment
expected 422
expected "kind":"validation"
```

Cleanup requirements remain:

```text
no listener on port 8765
scripts/ui-smoke/.server.pid absent
```

## Required commands

Run focused tests first:

```bash
vendor/bin/phpunit plugins/LanguageDictionary/tests/TestCase/Controller/FormRepresentationLookupsControllerTest.php
npx vitest run plugins/LemonTools/tests/js/unit/bindings/AjaxFormBinding.test.js
npx vitest run plugins/LemonTools/tests/js/integration/RepresentationLookup.integration.test.js
```

Then run the complete gate:

```bash
vendor/bin/phpunit plugins/LanguageDictionary/tests/TestCase
vendor/bin/phpunit plugins/LemonInterop/tests/TestCase
vendor/bin/phpunit tests/TestCase/LemonTools
vendor/bin/phpunit
npm run test:lemon-tools
scripts/check-review-copy-test-boundary.sh
scripts/ui-smoke/run-all.sh
scripts/ui-smoke/run-full-workflow.sh
vendor/bin/phpcs plugins/LemonTools plugins/LanguageDictionary
vendor/bin/phpstan analyse plugins/LemonTools/src plugins/LanguageDictionary/src
```

Run the automated browser workflow when it exists. At minimum, verify the
plain GET and enhanced GET paths with keyboard-only operation.

If any full gate command fails, stop. Do not call the slice complete and do not
continue to a later prompt.

## Security assertions

The final report must explicitly confirm:

- no write method was added;
- no FormProtection-bound form was changed;
- no FormProtection component was disabled;
- no arbitrary model/table/column input exists;
- no client-side authorization decision exists;
- no cross-origin request is permitted;
- only the server-derived result target is accepted;
- no unsafe retry exists;
- result and query output is escaped;
- no nested form exists.

## Required final report

Report:

```text
Tests added
Code changed
Commands run with exact counts
Plain and fragment HTTP evidence
Progressive-enhancement evidence
Accessibility evidence
Security boundary confirmation
FormProtection regression evidence
Files created/modified/deleted/moved
Remaining risks
```

End with exactly one:

```text
SLICE COMPLETE
SLICE NOT COMPLETE
```

Do not proceed after the report. Wait for explicit approval.
