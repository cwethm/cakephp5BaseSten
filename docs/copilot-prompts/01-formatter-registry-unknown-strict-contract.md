# Prompt 01 — FormatterRegistry Unknown Formatter Strict Contract

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making any changes.

## Goal

Add one narrow registry-side contract proving that `FormatterRegistry` rejects unknown formatter names with `InvalidArgumentException`.

This slice documents the strict-versus-permissive formatter boundary explicitly:

- `FormatterRegistry` is strict for validated/config-driven flows.
- `DataFormatterTrait` is permissive and safely falls back to escaped raw output when helpers are used directly.

Do not broaden this slice into callable formatters, PresentationConfig, DynamicFormHelper, or JavaScript cleanup.

---

## Current checkpoint

Previous formatter work confirmed:

- `DataFormatterTrait` safely handles unknown formatter names by returning the raw value.
- The caller escapes the raw value.
- `DataTableHelperContractTest.php` covers helper-side fallback behavior.
- `FormatterRegistry.php` remains the strict formatter surface.
- `scripts/check-review-copy-test-boundary.sh` passes with no test references to the review-copy staging tree.

Remaining local-only noise must not be committed:

- `check-start-server-stale-recovery.sh`
- `COPILOT_ENGINEERING_PROTOCOL.md`
- `copilot-prompts`
- `helpers`

---

## Scope

Allowed files:

- `plugins/LemonTools/src/Config/FormatterRegistry.php`
- `tests/TestCase/LemonTools/Config/FormatterRegistryTest.php`

Do not touch:

- `DataFormatterTrait.php`
- `DataTableHelper.php`
- `DynamicFormHelper`
- legacy review-copy staging tree
- PresentationConfig
- JavaScript
- smoke scripts
- LanguageDictionary controllers

---

## Required investigation

Before editing:

1. Inspect `FormatterRegistry.php`.
2. Inspect `FormatterRegistryTest.php`.
3. Confirm current behavior when resolving an unknown formatter name.
4. Confirm exact exception class and message currently produced.
5. Do not invent new behavior if strict rejection already exists.

---

## Test-first rule

Add the smallest registry test proving that an unknown formatter name throws `InvalidArgumentException`.

Run the targeted test before changing production code.

If the test already passes, make no production code change and commit only the added coverage.

---

## Validation

Run targeted tests first:

1. `composer run test -- tests/TestCase/LemonTools/Config/FormatterRegistryTest.php`
2. `composer run test -- tests/TestCase/LemonTools/View/DataTableHelperContractTest.php`
3. `./scripts/check-review-copy-test-boundary.sh`

Then run the full gate:

4. `composer run test`
5. `npm run test:lemon-tools:integration`
6. `npx vitest run plugins/LemonTools/tests/js/integration/WholePageRoundRobin.integration.test.js`
7. `bash scripts/ui-smoke/run-all.sh`

Verify cleanup:

- no listener remains on port `8765`
- `scripts/ui-smoke/.server.pid` is absent

---

## Commit

Commit only files required for this slice.

## Final report

Include:

- strict registry behavior confirmed
- exception class and message behavior
- tests added or updated
- whether production code changed
- files changed
- exact commands/results
- boundary guard result
- confirmation that the legacy review-copy staging tree, `DynamicFormHelper`, and `DataFormatterTrait` were not touched
- cleanup verification
- recommended next slice
