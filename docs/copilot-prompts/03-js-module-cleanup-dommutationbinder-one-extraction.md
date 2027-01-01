# Prompt 03 — JS Module Cleanup: One DOMMutationBinder Extraction

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making any changes.

## Goal

Execute a narrowly rewritten Prompt 1.8 — JavaScript Module Cleanup.

Extract exactly one small responsibility from active `DOMMutationBinder.js` into an active JS module, with test-first coverage and no behavior change.

Do not broaden this into a JavaScript redesign.

---

## Scope

Allowed files:

- `webroot/js/DOMMutationBinder.js`
- existing active files under `webroot/js/bindings/`
- new active module under `webroot/js/` only if necessary
- active JS tests under `plugins/LemonTools/tests/js/`

Do not touch:

- legacy review-copy staging tree
- PHP helpers
- formatter registry
- DynamicFormHelper
- smoke startup/cleanup scripts
- Fragment classes
- LanguageDictionary controllers

---

## Required investigation

Before editing:

1. Inspect `DOMMutationBinder.js`.
2. Inspect active binding modules.
3. Inspect JS tests for DOMMutationBinder, row actions, modal binding, and WholePageRoundRobin.
4. Identify one responsibility that is:
   - already tested or easy to test;
   - self-contained;
   - not architecture-defining;
   - safe to extract without behavior change.

Examples of acceptable candidates:

- context alias normalization;
- dataset URL/context merging;
- duplicate binding guard;
- event name compatibility mapping.

If no safe extraction exists, stop and report instead of refactoring.

---

## Test-first rule

Add or strengthen the smallest JS test that proves the selected responsibility before extraction.

Run the targeted JS test before implementation.

Only extract after the test is in place.

---

## Implementation constraints

Do not:

- rewrite DOMMutationBinder wholesale
- change public event names
- change selectors
- change AJAX behavior
- add dependencies
- convert unrelated code to classes/modules
- alter smoke tests unless directly necessary

One responsibility only.

---

## Validation

Run:

1. targeted JS test
2. `npm run test:lemon-tools:integration`
3. `npx vitest run plugins/LemonTools/tests/js/integration/WholePageRoundRobin.integration.test.js`
4. `composer run test`
5. `bash scripts/ui-smoke/run-all.sh`

Verify cleanup:

- no listener on `8765`
- `.server.pid` absent

---

## Commit

Commit only files required for this JS cleanup slice.

## Final report

Include:

- responsibility extracted
- why it was safe
- tests added/updated
- files changed
- exact commands/results
- confirmation no review-copy/PHP helper work occurred
- cleanup verification
- recommended next slice
