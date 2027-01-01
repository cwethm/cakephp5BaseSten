# Assignment: Build, Test, and Release the LemonTools Dynamic UI Foundation

## 1. Release goal

Implement and release the first modular LemonTools dynamic-behaviour phase.

Release name:

```text
LemonTools Dynamic UI Foundation 0.1
```

This release must preserve `DOMMutationBinder` as the central client-side coordinator while extracting its behaviour into testable core modules and focused bindings.

It must progressively enhance the existing LanguageDictionary forms and endpoints.

It must not replace the tested LanguageDictionary persistence services, payload allowlists, routes, validation, semantic processing, or optimistic-locking rules.

---

# 2. Definitive feature list for the completed release

The release is complete only when all items in this section are implemented and tested.

## 2.1 DOM coordinator

`DOMMutationBinder` remains the central coordinator.

It must:

* scan the initial document;
* detect inserted DOM fragments;
* register matching behaviours;
* bind behaviours idempotently;
* permit multiple behaviours on one element;
* clean up removed components when a binding requires cleanup;
* dispatch documented `sten:*` lifecycle events;
* support explicit compatibility adapters;
* contain no domain-specific persistence or semantic logic.

## 2.2 Canonical browser contract

Support these canonical attributes:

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

Support these canonical events:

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

Event payloads must be documented and tested.

## 2.3 Core modules

Implement:

```text
ComponentRegistry
CsrfTokenProvider
RequestState
FragmentUpdater
```

## 2.4 First binding modules

Implement:

```text
ValidationFocusBinding
AjaxFormBinding
ModalBinding
DependentFieldBinding
```

The release does not yet require:

```text
PaginationBinding
FilterTokenBinding
DataTableBinding
BulkActionBinding
RowActionBinding
AudioPreviewBinding
```

Those belong to the next collection-interaction phase.

## 2.5 Fragment response contract

Support:

```text
successful save
validation failure
optimistic-lock conflict
authorization failure
not-found response
network or malformed-response failure
```

Recommended status codes:

```text
200:
    AJAX success with fragment response

302 or 303:
    ordinary non-JavaScript success redirect

422:
    validation failure

409:
    optimistic-lock conflict

403:
    authenticated but unauthorized

404:
    record absent or deliberately concealed
```

## 2.6 Progressive enhancement

The same LanguageDictionary route must support:

```text
ordinary browser request
    → full page or redirect

AJAX request
    → normalized fragment response
```

Do not create separate AJAX persistence services.

The plain forms must continue to work with JavaScript disabled.

## 2.7 First active LanguageDictionary workflow

Enhance this complete vertical slice:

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

This workflow must demonstrate:

* independent forms;
* no nested forms;
* complete backend-prepared URLs;
* route-parent ownership;
* Unicode preservation;
* language, variety, and orthography controls;
* semantic option rendering;
* semantic validation errors;
* optimistic-lock conflict handling;
* modal and full-page operation;
* server-rendered fragment replacement;
* idempotent rebinding;
* focus restoration.

## 2.8 Compatibility layer

Temporarily support only actively used legacy conventions.

Possible aliases include:

```text
.open-modal-form
.modal-trigger
data-remote-url
data-ajax-submit
lemon:* events
```

Requirements:

* inventory each active legacy consumer;
* map each legacy contract to one canonical contract;
* log a development-mode deprecation warning;
* add a planned removal stage;
* do not build compatibility for archive or dead files.

---

# 3. Explicit exclusions from this release

Do not implement during this assignment:

* ontology database support;
* RDF parsing or export;
* semantic interpretation in LemonTools;
* ORM model discovery in helpers;
* arbitrary Table aliases in browser configuration;
* generic model persistence endpoints;
* pagination enhancement;
* filter-token enhancement;
* bulk actions;
* row-action menus;
* complete DataTable migration;
* audio/media binding;
* every LanguageDictionary editor slice;
* asset upload redesign;
* domain authorization logic in JavaScript.

---

# 4. Required directory structure

Adapt to the repository’s build conventions, but use this responsibility split:

```text
plugins/LemonTools/
├── src/
│   ├── Presentation/
│   │   ├── FragmentResponse.php
│   │   ├── FeedbackSpec.php
│   │   ├── ActionPresentationSpec.php
│   │   ├── OptionPresentationSpec.php
│   │   ├── FieldPresentationSpec.php
│   │   └── FormPresentationConfig.php
│   └── View/Helper/
│       └── ModalLauncherHelper.php
│
├── webroot/js/
│   ├── DOMMutationBinder.js
│   ├── core/
│   │   ├── ComponentRegistry.js
│   │   ├── CsrfTokenProvider.js
│   │   ├── RequestState.js
│   │   └── FragmentUpdater.js
│   ├── bindings/
│   │   ├── ValidationFocusBinding.js
│   │   ├── AjaxFormBinding.js
│   │   ├── ModalBinding.js
│   │   └── DependentFieldBinding.js
│   └── compatibility/
│       ├── LegacySelectorAdapter.js
│       └── LegacyEventBridge.js
│
├── tests/
│   ├── TestCase/
│   └── js/
│       ├── unit/
│       ├── integration/
│       └── fixtures/
│
└── scripts/
    └── ui-smoke/
```

LanguageDictionary presentation adapters should remain in:

```text
plugins/LanguageDictionary/src/Presentation/
```

They must not be moved into LemonTools.

---

# 5. Common JavaScript binding contract

Every binding module must implement the same lifecycle shape.

Equivalent implementations are acceptable, but the contract must include:

```js
export class ExampleBinding {
    static key = 'example';

    matches(element) {
        return false;
    }

    bind(element, context) {
        // Bind once and return optional cleanup state.
    }

    unbind(element, context) {
        // Release direct listeners, observers, timers, or instances.
    }
}
```

The coordinator must not contain special-case code for each binding.

The context supplied to a binding should include:

```text
componentRegistry
csrfTokenProvider
requestState
fragmentUpdater
eventDispatcher
logger
developmentMode
```

---

# 6. Explicit core module contracts

## 6.1 ComponentRegistry

Required operations:

```text
registerBinding(binding)
scan(root)
bindElement(element)
unbindElement(element)
unbindTree(root)
isBound(element, bindingKey)
markBound(element, bindingKey)
```

Required behaviour:

* one element may have multiple binding keys;
* repeated scans do not duplicate listeners;
* inserted fragments are scanned;
* cleanup does not retain removed elements;
* use `WeakMap` or equivalent weak references where suitable.

## 6.2 CsrfTokenProvider

Required operations:

```text
getToken()
applyToHeaders(headers)
```

Token lookup order should be explicit, for example:

```text
meta tag
cookie
configured fallback
```

The module must not invent or cache a stale token indefinitely after the document changes.

## 6.3 RequestState

Required operations:

```text
start(requestKey, options)
finish(requestKey)
fail(requestKey, error)
isPending(requestKey)
abortRead(requestKey)
```

Rules:

```text
GET/read request:
    may be cancelled when obsolete
    may be retried only under an explicit policy

POST/PATCH/PUT/DELETE:
    prevent duplicate submission
    do not automatically retry
    do not treat browser cancellation as proof that no write occurred
```

## 6.4 FragmentUpdater

Required operations:

```text
validateTarget(selector, allowedTargets)
applyFragment(fragment, context)
applyAll(fragments, context)
restoreFocus(focusTarget)
```

Supported modes for this release:

```text
replace
replace-inner
append
prepend
remove
```

Security rules:

* same-origin responses only;
* expected content type required;
* response targets must be declared in `data-sten-allowed-targets`;
* `html`, `body`, and arbitrary global targets are forbidden unless explicitly allowed by a trusted page contract;
* script tags from returned fragments must not be executed;
* inserted content is passed back through `DOMMutationBinder.scan()`.

---

# 7. Binding contracts

## 7.1 ValidationFocusBinding

Responsibilities:

* find the first visible invalid field;
* focus it after a validation response;
* focus or announce the validation summary when no field is focusable;
* preserve accessible error relationships;
* dispatch `sten:validation:failed`.

It does not decide which fields are invalid.

## 7.2 AjaxFormBinding

Required input attributes:

```text
data-sten-component="ajax-form"
data-sten-endpoint
data-sten-refresh-target
data-sten-allowed-targets
data-sten-response-mode="fragment-json"
```

Responsibilities:

* serialize the existing server-rendered form;
* preserve FormProtection fields;
* include the CSRF header;
* preserve `_method` overrides;
* prevent duplicate submission;
* disable or mark the submit control as busy;
* send the request;
* distinguish 200, 409, 422, 403, and 404;
* call `FragmentUpdater`;
* keep submitted values after validation failure;
* dispatch lifecycle events;
* never infer domain field names.

## 7.3 ModalBinding

Required input attributes:

```text
data-sten-component="modal-trigger"
data-sten-endpoint
data-sten-response-mode
data-sten-allowed-targets
```

Responsibilities:

* load a server-rendered form;
* place it in the modal shell;
* scan the inserted modal content;
* preserve the full-page URL as a non-JavaScript fallback;
* keep the modal open after validation failure;
* close after a successful save when instructed;
* restore focus to the originating trigger or supplied target;
* contain no save or model-loading logic.

## 7.4 DependentFieldBinding

Required input attributes:

```text
data-sten-component="dependent-field"
data-sten-endpoint
data-sten-source-field
data-sten-target-field
```

Responsibilities:

* perform a read-only request when the source changes;
* cancel obsolete read requests;
* replace only the prepared option set;
* preserve the current option when still valid;
* display an unavailable/loading/error state;
* never query LanguageDictionary Tables directly;
* never decide whether a language/variety/orthography combination is valid.

---

# 8. Server-side presentation objects

Implement immutable presentation objects or equivalent typed DTOs.

## OptionPresentationSpec

```text
value
label
description
disabled
deprecated
attributes
```

The value is opaque and may be:

```text
integer
UUID
URI string
ordinary string
```

## ActionPresentationSpec

```text
key
label
complete URL
HTTP method
mode
allowed refresh targets
fallback URL
confirmation text
already-authorized visibility state
```

## FormPresentationConfig

```text
key
action URL
HTTP method
field specs
submit label
lock-version field name
allowed refresh targets
validation summary target
success focus target
```

LemonTools must not calculate parent IDs, model aliases, or authorization.

---

# 9. LanguageDictionary PHP tests

Add the tests under:

```text
plugins/LanguageDictionary/tests/TestCase
```

## 9.1 Rendered form-contract tests

For every enhanced form, assert:

* exact form action;
* expected HTTP method or `_method`;
* exactly one intended form;
* no nested forms;
* CSRF/FormProtection hidden fields exist where expected;
* `lock_version` exists for update forms;
* route parent ID is not an editable field;
* expected field names are present;
* child collection fields are absent;
* modal and full-page rendering use the same field names.

Required forms:

```text
Form edit
Representation add
Representation edit
Form Property add
Form Property edit
```

## 9.2 Submit-payload tests

Submit the exact payload produced by each rendered form.

Assert:

```text
valid payload:
    saves only the intended record

unexpected nested fields:
    rejected or ignored according to the documented contract

submitted parent ID:
    cannot re-parent the record

Unicode:
    preserved exactly

semantic invalid value:
    returns field error

stale lock_version:
    returns conflict

missing field:
    differs correctly from explicit empty value
```

## 9.3 Response-mode tests

For every enhanced route, test both modes.

### Plain mode

```text
GET form:
    200 HTML

successful submit:
    302 or 303 redirect

validation failure:
    HTML form redisplayed with submitted values
```

### AJAX mode

Send:

```text
Accept: application/json
X-Requested-With: XMLHttpRequest
```

Assert:

```text
success:
    200
    success=true
    expected fragment target
    expected focus target

validation:
    422
    kind=validation
    form fragment present

conflict:
    409
    kind=conflict

ownership failure:
    404 or 403 according to policy
```

## 9.4 Fragment fidelity tests

Parse returned fragments with `DOMDocument` and `DOMXPath`.

Assert:

* no nested forms;
* no duplicate element IDs;
* target wrapper ID is correct;
* newly returned controls retain canonical `data-sten-*` attributes;
* new lock version is present after successful update;
* submitted values remain after 422;
* semantic errors attach to the correct field.

---

# 10. JavaScript test system

First inspect:

```text
package.json
existing npm scripts
existing Jest/Vitest/Mocha configuration
existing jsdom or browser-test dependencies
```

Use the repository’s current JavaScript test framework.

When no suitable framework exists, add:

```text
Vitest
jsdom
```

Do not add multiple competing test frameworks.

Required npm scripts:

```json
{
  "scripts": {
    "test:lemon-tools:unit": "vitest run plugins/LemonTools/tests/js/unit",
    "test:lemon-tools:integration": "vitest run plugins/LemonTools/tests/js/integration",
    "test:lemon-tools": "npm run test:lemon-tools:unit && npm run test:lemon-tools:integration"
  }
}
```

Adjust syntax to the installed framework.

---

# 11. JavaScript unit tests

## ComponentRegistry

Test:

```text
binds a matching element once
repeated scan does not duplicate binding
one element receives multiple independent bindings
inserted subtree is scanned
removed subtree is unbound
cleanup does not retain removed elements
unknown component token fails safely
```

## CsrfTokenProvider

Test:

```text
reads meta token
reads cookie fallback
adds header for unsafe method
does not add header unnecessarily to same-origin GET
fails clearly when unsafe request lacks token
```

## RequestState

Test:

```text
tracks pending request
prevents duplicate unsafe submission
finishes successfully
records failure
cancels obsolete GET
does not automatically retry PATCH
does not conflate two component keys
```

## FragmentUpdater

Test:

```text
replaces allowed target
rejects undeclared target
rejects body/html target
supports each approved mode
does not execute script tags
dispatches before/after events
rescans inserted fragment
restores focus
```

## ValidationFocusBinding

Test:

```text
focuses first invalid visible control
skips disabled/hidden control
falls back to validation summary
dispatches validation event
```

## AjaxFormBinding

Test:

```text
serializes hidden FormProtection fields
preserves _method
injects CSRF header
prevents double submit
handles success fragments
handles validation response
handles conflict response
handles malformed JSON
restores submit state
```

## ModalBinding

Test:

```text
loads server form
preserves fallback href
scans inserted form
keeps modal open after 422
closes modal after successful response instruction
restores trigger focus
```

## DependentFieldBinding

Test:

```text
requests options after source change
cancels obsolete GET
updates only target select
preserves still-valid selection
clears invalid selection
shows loading state
shows failure state
```

---

# 12. Multi-module interaction tests

Individual unit tests are not enough.

Create interaction tests that import and run multiple modules in one jsdom document.

## Interaction test A: repeated binding

Components:

```text
DOMMutationBinder
ComponentRegistry
AjaxFormBinding
ValidationFocusBinding
```

Scenario:

1. scan form;
2. scan it again;
3. submit once;
4. verify one network request;
5. return 422;
6. replace form;
7. verify replacement is bound once;
8. submit again;
9. verify exactly one additional request.

## Interaction test B: modal validation cycle

Components:

```text
ModalBinding
AjaxFormBinding
FragmentUpdater
ValidationFocusBinding
```

Scenario:

1. open Representation edit modal;
2. server returns form;
3. modal content is scanned;
4. submit invalid value;
5. server returns 422;
6. modal body is replaced;
7. modal stays open;
8. first invalid field receives focus;
9. corrected submit returns success;
10. collection fragment is replaced;
11. modal closes;
12. focus moves to updated Representation summary.

## Interaction test C: dependent fields inside replaced modal

Components:

```text
ModalBinding
DependentFieldBinding
FragmentUpdater
ComponentRegistry
```

Scenario:

1. open Representation modal;
2. change Language;
3. varieties load;
4. change Variety;
5. orthographies load;
6. validation response replaces modal form;
7. new fields are rebound;
8. dependent fields still perform exactly one request per change.

## Interaction test D: conflict handling

Components:

```text
AjaxFormBinding
RequestState
FragmentUpdater
ValidationFocusBinding
```

Scenario:

1. submit stale `lock_version`;
2. receive 409;
3. do not replace unrelated collection;
4. keep modal/form open;
5. announce conflict;
6. enable refresh/review action;
7. do not automatically retry.

## Interaction test E: two independent components

Render two Forms on one page.

Verify:

* editing Form A refreshes only Form A;
* Form B remains unchanged;
* request keys do not collide;
* focus target belongs to Form A;
* no duplicate global handlers occur.

---

# 13. Round-robin interaction policy

Do not test every mathematical combination of modules.

Use risk-based pairwise and workflow testing.

Every binding must have:

```text
unit test in isolation
at least one integration test with its direct dependency
at least one full workflow test where it is used
```

Before multiple bindings are added to one production view, run a page interaction matrix:

| Module A         | Module B           | Required combined test          |
| ---------------- | ------------------ | ------------------------------- |
| Modal            | AJAX Form          | modal submit lifecycle          |
| AJAX Form        | Validation Focus   | 422 handling                    |
| AJAX Form        | Fragment Updater   | successful replacement          |
| Fragment Updater | Component Registry | rebound inserted content        |
| Modal            | Dependent Field    | dependent controls inside modal |
| Request State    | AJAX Form          | duplicate-submit prevention     |
| Request State    | Dependent Field    | obsolete GET cancellation       |

Add a new matrix row whenever two modules share:

```text
the same element
the same event
the same request
the same fragment
the same focus target
```

---

# 14. Deterministic HTTP smoke-test harness

Network smoke tests supplement PHPUnit. They do not replace PHP integration tests or JavaScript tests.

## 14.1 Required files

Create:

```text
scripts/ui-smoke/
├── setup.sh
├── start-server.sh
├── stop-server.sh
├── wait-for-server.sh
├── extract-form.py
├── assert-http.sh
├── language-dictionary-plain.sh
├── language-dictionary-ajax.sh
└── run-all.sh
```

## 14.2 Test environment

The smoke tests must:

* run only against a dedicated test/smoke database;
* refuse to run against production;
* create deterministic records;
* write generated IDs to `.ui-smoke.env`;
* preserve a cookie jar;
* clean up test data or use a disposable database.

Generated variables:

```bash
BASE_URL=http://127.0.0.1:8765
ENTRY_ID=...
FORM_ID=...
REPRESENTATION_ID=...
PROPERTY_ASSIGNMENT_ID=...
COOKIE_JAR=/tmp/sten-ui-smoke.cookies
```

The setup process must use the project’s actual migration/fixture conventions.

Do not invent undocumented CakePHP commands. Inspect the repository first.

## 14.3 Form extractor

`extract-form.py` must:

* select a form by ID or action;
* collect hidden inputs;
* preserve `_Token` fields;
* preserve `_method`;
* preserve checked controls;
* preserve selected options;
* permit command-line field overrides;
* output URL-encoded data suitable for `curl`.

Example:

```bash
python3 scripts/ui-smoke/extract-form.py \
  --html /tmp/form.html \
  --form-id representation-edit-form \
  --set 'value=st̓exelcemc' \
  --set 'lock_version=4' \
  > /tmp/form.payload
```

---

# 15. Example HTTP assertion helper

Create `scripts/ui-smoke/assert-http.sh` with functions equivalent to:

```bash
#!/usr/bin/env bash

set -euo pipefail

assert_status() {
    local expected="$1"
    local actual="$2"

    if [[ "$actual" != "$expected" ]]; then
        echo "Expected HTTP $expected but received $actual" >&2
        exit 1
    fi
}

assert_contains() {
    local file="$1"
    local expected="$2"

    if ! grep -Fq "$expected" "$file"; then
        echo "Expected output not found:" >&2
        echo "$expected" >&2
        echo "Response was:" >&2
        cat "$file" >&2
        exit 1
    fi
}

assert_not_contains() {
    local file="$1"
    local unexpected="$2"

    if grep -Fq "$unexpected" "$file"; then
        echo "Unexpected output found:" >&2
        echo "$unexpected" >&2
        exit 1
    fi
}
```

---

# 16. Plain HTTP smoke tests

Example test structure:

```bash
#!/usr/bin/env bash

set -euo pipefail

source scripts/ui-smoke/.ui-smoke.env
source scripts/ui-smoke/assert-http.sh

response=/tmp/sten-form-edit.html
headers=/tmp/sten-form-edit.headers

status="$(
    curl \
        --silent \
        --show-error \
        --cookie-jar "$COOKIE_JAR" \
        --cookie "$COOKIE_JAR" \
        --dump-header "$headers" \
        --output "$response" \
        --write-out '%{http_code}' \
        "$BASE_URL/language-dictionary/lexical-entries/$ENTRY_ID/forms/$FORM_ID/edit"
)"

assert_status 200 "$status"
assert_contains "$response" 'name="lock_version"'
assert_contains "$response" 'data-sten-component'
assert_not_contains "$response" 'form_representations['
assert_not_contains "$response" 'form_property_assignments['
```

Then submit the exact generated form payload:

```bash
python3 scripts/ui-smoke/extract-form.py \
    --html "$response" \
    --form-id "form-edit-$FORM_ID" \
    --set 'order_index=3' \
    > /tmp/sten-form-edit.payload

status="$(
    curl \
        --silent \
        --show-error \
        --location=false \
        --cookie-jar "$COOKIE_JAR" \
        --cookie "$COOKIE_JAR" \
        --data-binary @/tmp/sten-form-edit.payload \
        --dump-header /tmp/sten-form-submit.headers \
        --output /tmp/sten-form-submit.body \
        --write-out '%{http_code}' \
        "$BASE_URL/language-dictionary/lexical-entries/$ENTRY_ID/forms/$FORM_ID"
)"

case "$status" in
    302|303)
        ;;
    *)
        echo "Expected redirect but received HTTP $status" >&2
        cat /tmp/sten-form-submit.body >&2
        exit 1
        ;;
esac
```

Expected plain-form output:

```text
HTTP 302 or 303
Location contains the lexical-entry editor URL
```

---

# 17. AJAX HTTP smoke tests

Send:

```bash
-H 'Accept: application/json'
-H 'X-Requested-With: XMLHttpRequest'
```

## Validation failure

Submit an invalid empty Representation value.

Expected:

```text
HTTP 422
"success":false
"kind":"validation"
```

Example assertions:

```bash
assert_status 422 "$status"
assert_contains "$response" '"success":false'
assert_contains "$response" '"kind":"validation"'
assert_contains "$response" 'representation-edit-form'
```

## Successful save

Expected:

```text
HTTP 200
"success":true
target "#form-{FORM_ID}-representations"
closeModal true
```

Assertions:

```bash
assert_status 200 "$status"
assert_contains "$response" '"success":true'
assert_contains "$response" "\"target\":\"#form-$FORM_ID-representations\""
assert_contains "$response" '"closeModal":true'
```

## Semantic failure

Submit:

```text
property:
    lexinfo:number

value:
    lexinfo:noun
```

Expected:

```text
HTTP 422
"kind":"validation"
invalid controlled-value message
```

## Optimistic-lock conflict

Submit the previous lock version after one successful update.

Expected:

```text
HTTP 409
"success":false
"kind":"conflict"
```

## Ownership failure

Request a Representation using the wrong Form parent.

Expected:

```text
HTTP 404 or documented 403
```

The expected policy must be written into the test, not accepted as either without explanation.

---

# 18. Optional real-browser test

Curl verifies HTTP contracts but cannot execute JavaScript.

After jsdom interaction tests pass, add one real-browser workflow using the repository’s existing browser framework.

When none exists, add Playwright only for the full workflow stage.

Required browser scenario:

```text
open Lexical Entry editor
open Representation modal
trigger invalid submission
verify modal remains open
verify first invalid field receives focus
correct value
change Language and verify dependent options
submit successfully
verify modal closes
verify Representation summary changes
open Form Property modal
select grammatical number
submit successfully
verify property summary appears
```

Run the same workflow without JavaScript through PHPUnit/HTTP smoke tests.

---

# 19. Slice-by-slice implementation plan

## Slice 0 — Audit and contract freeze

Deliver:

* active binder inventory;
* legacy selector/event inventory;
* endpoint inventory;
* current form-contract inventory;
* JavaScript test-framework decision;
* smoke database strategy;
* approved fragment response schema.

Tests:

```text
existing PHP suites remain green
no production changes yet
```

Exit condition:

```text
Every active legacy contract has an identified consumer and replacement.
```

## Slice 1 — Server response and presentation contracts

Deliver:

```text
FragmentResponse
FeedbackSpec
OptionPresentationSpec
ActionPresentationSpec
FieldPresentationSpec
FormPresentationConfig
```

Add LanguageDictionary response-mode tests.

Exit condition:

```text
The same endpoint returns full-page/redirect behaviour normally and
the normalized fragment envelope for AJAX.
```

## Slice 2 — Core browser modules

Deliver:

```text
ComponentRegistry
CsrfTokenProvider
RequestState
FragmentUpdater
DOMMutationBinder coordinator skeleton
```

Add unit tests for each.

Exit condition:

```text
An inserted fragment is safely replaced and bound exactly once.
```

## Slice 3 — AJAX form and validation

Deliver:

```text
ValidationFocusBinding
AjaxFormBinding
```

Integrate one Form edit page without a modal.

Tests:

```text
PHP payload tests
JS unit tests
JS combined tests
plain curl submit
AJAX curl submit
```

Exit condition:

```text
Form edit works with and without JavaScript.
```

## Slice 4 — Modal workflow

Deliver:

```text
ModalBinding
rewritten ModalLauncherHelper
modal shell
```

Integrate Representation add/edit.

Tests:

```text
modal lifecycle integration
422 validation cycle
success fragment replacement
focus restoration
no duplicate submit
```

Exit condition:

```text
Representation add/edit uses the same backend endpoints in modal and
full-page modes.
```

## Slice 5 — Dependent fields

Deliver:

```text
DependentFieldBinding
LanguageDictionary option endpoints or prepared option fragments
```

Integrate:

```text
Language
Language Variety
Orthography
```

Tests:

```text
obsolete GET cancellation
option preservation
invalid option clearing
modal fragment rebind
```

Exit condition:

```text
Dependent controls continue working after modal validation replacement.
```

## Slice 6 — Semantic Form properties

Integrate:

```text
Form Property add/edit
LemonInterop-prepared semantic options
semantic errors and warnings
```

Tests:

```text
plural accepted for grammatical number
noun rejected
opaque URI values round-trip
warnings render separately from errors
```

Exit condition:

```text
LemonTools renders semantic fields without importing LemonInterop.
```

## Slice 7 — Compatibility bridge

Deliver only the actively required mappings.

Tests:

```text
legacy selector activates canonical binding once
legacy event maps to canonical event once
development warning emitted
canonical markup emits no warning
```

Exit condition:

```text
Migrated and unmigrated pages can coexist without duplicate handlers.
```

## Slice 8 — Whole-page round-robin test

Assemble:

```text
Lexical Entry shell
Forms
Representations
Form Properties
```

Run all interaction tests together.

Test:

* multiple Forms;
* multiple modal triggers;
* simultaneous component instances;
* repeated fragment replacements;
* validation then success;
* conflict handling;
* dependent fields;
* compatibility and canonical components on one page;
* no duplicate requests;
* no duplicate IDs;
* no cross-component refresh.

Exit condition:

```text
All first-release bindings coexist correctly on one real editor page.
```

## Slice 9 — Release hardening

Latest executed gate:
`docs/reports/lemon-tools-slice9-release-report-2026-08-22.md`
(`NOT READY FOR RELEASE`).

Run:

`tests/TestCase/LemonTools` is an isolated diagnostic subset of the root
`tests/TestCase` suite. It is kept here for fast LemonTools-specific feedback,
not as additional coverage.

```bash
vendor/bin/phpunit plugins/LanguageDictionary/tests/TestCase
vendor/bin/phpunit plugins/LemonInterop/tests/TestCase
vendor/bin/phpunit tests/TestCase/LemonTools
vendor/bin/phpunit
npm run test:lemon-tools
scripts/ui-smoke/run-all.sh
vendor/bin/phpcs plugins/LemonTools plugins/LanguageDictionary
vendor/bin/phpstan analyse plugins/LemonTools/src plugins/LanguageDictionary/src
```

Also run the real-browser workflow when configured.

Exit condition:

```text
Every quality gate passes and the release report is complete.
```

---

# 20. Master Codespace test script

Create:

```text
scripts/test-lemon-tools-foundation.sh
```

Equivalent behaviour:

```bash
#!/usr/bin/env bash

set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"

echo "== LanguageDictionary PHP tests =="
vendor/bin/phpunit plugins/LanguageDictionary/tests/TestCase

echo "== LemonInterop PHP tests =="
vendor/bin/phpunit plugins/LemonInterop/tests/TestCase

echo "== LemonTools PHP tests (diagnostic subset of root) =="
vendor/bin/phpunit tests/TestCase/LemonTools

echo "== Root PHP tests =="
vendor/bin/phpunit

echo "== LemonTools JavaScript tests =="
npm run test:lemon-tools

echo "== HTTP smoke tests =="
scripts/ui-smoke/run-all.sh

echo "== Coding standards =="
vendor/bin/phpcs \
    plugins/LemonTools/src \
    plugins/LemonTools/tests \
    plugins/LanguageDictionary/src \
    plugins/LanguageDictionary/tests

echo "== Static analysis =="
vendor/bin/phpstan analyse \
    plugins/LemonTools/src \
    plugins/LanguageDictionary/src

echo "All LemonTools Dynamic UI Foundation checks passed."
```

Do not suppress failures.

Document pre-existing environment warnings separately.

---

# 21. Release acceptance checklist

```text
[ ] DOMMutationBinder remains the coordinator
[ ] Core modules are separate and tested
[ ] Bindings implement a common lifecycle
[ ] Repeated scanning is idempotent
[ ] Removed nodes are cleaned up
[ ] Multiple bindings coexist on one element
[ ] Canonical data-sten-* contract is documented
[ ] Canonical sten:* event payloads are documented
[ ] CSRF works for unsafe AJAX requests
[ ] FormProtection fields survive serialization
[ ] Unsafe submissions cannot double-submit
[ ] Obsolete read requests can be cancelled
[ ] Unsafe writes are never automatically retried
[ ] Fragment targets are allowlisted
[ ] Inserted fragments are rebound
[ ] Script tags from fragments are not executed
[ ] Validation failure returns 422
[ ] Optimistic-lock conflict returns 409
[ ] Plain forms continue to work
[ ] Modal forms use the same endpoints
[ ] Representation Unicode survives
[ ] Language/Variety/Orthography controls work
[ ] Semantic URI options round-trip unchanged
[ ] LemonTools imports no LemonInterop namespace
[ ] LemonTools queries no LanguageDictionary Table
[ ] No arbitrary model alias enters UI transport
[ ] Two Forms coexist without cross-refresh
[ ] Compatibility aliases bind only once
[ ] PHP tests pass
[ ] JavaScript unit tests pass
[ ] JavaScript interaction tests pass
[ ] HTTP smoke tests pass
[ ] Browser workflow passes where configured
[ ] PHPCS passes
[ ] PHPStan passes
```

---

# 22. Required final report

Collect and include all of the following.

## Repository state

```text
branch
commit before work
commit after work
PHP version
CakePHP version
Node version
npm version
test framework versions
```

## Files

```text
created files
modified files
deleted files
moved files
```

## Active compatibility inventory

For each legacy selector or event:

```text
legacy contract
active consumers
canonical replacement
warning behaviour
planned removal slice
```

## Public contracts

Document:

```text
data-sten-* attributes
sten:* events and detail payloads
fragment response schema
binding lifecycle
presentation DTOs
```

## PHP integration

List:

```text
LanguageDictionary routes enhanced
controller actions changed
response-mode logic
presentation adapters
rendered form contracts
payload tests
```

## JavaScript implementation

List:

```text
core modules
bindings
compatibility modules
coordinator changes
cleanup behaviour
request behaviour
```

## Test results

Report exact commands and counts:

```text
LanguageDictionary PHPUnit
LemonInterop PHPUnit
LemonTools PHPUnit
root PHPUnit
JavaScript unit tests
JavaScript integration tests
HTTP smoke tests
browser tests
PHPCS
PHPStan
```

Include:

```text
tests
assertions
failures
errors
skipped
duration
```

## HTTP smoke evidence

For each request report:

```text
method
URL pattern
expected status
actual status
expected response string
whether it matched
```

Do not include secrets, complete session cookies, or CSRF tokens.

## Interaction matrix

Report each tested module pair and workflow.

## Accessibility evidence

Report:

```text
validation focus
modal focus restoration
aria-live feedback
busy-state announcement
keyboard operation
```

## Security boundary confirmation

Confirm:

```text
no arbitrary model loading
no client-side authorization decision
no semantic interpretation in LemonTools
no unallowlisted fragment target
no automatic retry of unsafe writes
no nested forms
```

## Known limitations

List remaining work explicitly.

Expected deferred areas:

```text
pagination
filter tokens
DataTable interactions
bulk actions
row actions
audio/media binding
remaining LanguageDictionary editor slices
```

## Release decision

Finish with one of:

```text
READY FOR RELEASE

NOT READY FOR RELEASE
```

When not ready, list each blocking gate.
