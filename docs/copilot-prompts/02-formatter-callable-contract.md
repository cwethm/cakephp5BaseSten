# Prompt 02 — Callable Formatter Contract

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making any changes.

## Goal

Add one narrow active formatter contract for callable formatter behavior.

This slice should prove exactly how active helper/config code handles callable formatters without redesigning the formatter system.

Do not run DynamicFormHelper work, PresentationConfig work, or JavaScript cleanup in this slice.

---

## Scope

Allowed active target areas:

- `plugins/LemonTools/src/Config/FormatterRegistry.php`
- `plugins/LemonTools/src/View/Helper/Trait/DataFormatterTrait.php`
- `tests/TestCase/LemonTools/Config/FormatterRegistryTest.php`
- `tests/TestCase/LemonTools/View/DataTableHelperContractTest.php`

Do not touch:

- legacy review-copy staging tree
- `DynamicFormHelper`
- DOMMutationBinder
- Fragment classes
- smoke scripts
- LanguageDictionary controllers

---

## Required investigation

Before editing:

1. Inspect callable formatter behavior in `FormatterRegistry.php`.
2. Inspect callable formatter behavior in `DataFormatterTrait.php`.
3. Inspect existing formatter tests.
4. Determine whether callable support currently exists, is partial, or is intentionally unsupported.
5. Identify the smallest safe contract.

If intended callable behavior is ambiguous, stop and report options instead of choosing.

---

## Test-first rule

Add the smallest failing test first.

Acceptable contracts include one of:

- valid callable formatter is executed and escaped safely;
- invalid callable formatter is rejected by `FormatterRegistry`;
- helper-side callable behavior is intentionally unsupported and falls back safely;
- callable formatter cannot bypass escaping expectations.

Only change implementation after the failing test proves the gap.

---

## Implementation constraints

Do not redesign formatter architecture.

Do not add dependencies.

Do not add a new formatter API.

Do not change unknown formatter behavior from the prior slices.

---

## Validation

Run:

1. `composer run test -- tests/TestCase/LemonTools/Config/FormatterRegistryTest.php`
2. `composer run test -- tests/TestCase/LemonTools/View/DataTableHelperContractTest.php`
3. `./scripts/check-review-copy-test-boundary.sh`
4. `composer run test`
5. `npm run test:lemon-tools:integration`
6. `npx vitest run plugins/LemonTools/tests/js/integration/WholePageRoundRobin.integration.test.js`
7. `bash scripts/ui-smoke/run-all.sh`

Verify cleanup:

- no listener on port `8765`
- `.server.pid` absent

---

## Commit

Commit only files required for this callable formatter slice.

## Final report

Include:

- callable formatter behavior chosen
- why it matches current code/project direction
- tests added/updated
- whether production code changed
- files changed
- exact commands/results
- boundary guard result
- confirmation review-copy and DynamicFormHelper were untouched
- recommended next slice
