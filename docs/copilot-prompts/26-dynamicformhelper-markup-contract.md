# Prompt 26 — DynamicFormHelper Markup Contract

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making any changes.

## Goal

Add one markup contract test that documents the expected UI structure for DynamicFormHelper’s field-group output.

This should act as a safety rail before future UI changes.

Do not add new helper behavior unless the contract exposes a real gap.

---

## Scope

Allowed files:

- `tests/TestCase/LemonTools/View/DynamicFormHelperContractTest.php`
- `plugins/LemonTools/src/View/Helper/DynamicFormHelper.php` only if a test reveals a genuine gap

Do not touch:

- runtime templates
- AppView
- smoke scripts
- JavaScript
- DataTableHelper
- RowRendererHelper
- FormatterRegistry
- LanguageDictionary controllers
- deleted review-copy paths
- prompt docs

---

## Contract target

If `textField()` exists, add a focused contract test for its full expected markup:

- wrapper class;
- label;
- input;
- help text if provided;
- escaped values;
- deterministic ids;
- `aria-describedby` if help text exists.

Prefer semantic assertions over a brittle full-string snapshot unless existing project style favors full-string expected markup.

If `textField()` does not exist, stop and report that Prompt 21 must run first.

---

## Test-first rule

Add the contract test first.

If current output already matches, commit test only.

If current output fails because of a small real gap, make the smallest helper change.

Do not redesign markup.

---

## Validation

Run targeted test:

```bash
composer run test -- tests/TestCase/LemonTools/View/DynamicFormHelperContractTest.php
```

Then run full gate:

```bash
./scripts/check-review-copy-test-boundary.sh
composer run test
npm run test:lemon-tools:integration
npx vitest run plugins/LemonTools/tests/js/integration/WholePageRoundRobin.integration.test.js
bash scripts/ui-smoke/run-all.sh
```

Verify cleanup.

---

## Commit

Commit only test/helper files.

Suggested commit message:

```text
Document DynamicFormHelper field markup contract
```

---

## Final report

Include:

- markup contract added;
- whether production helper changed;
- targeted/full validation results;
- files changed;
- exact commands run;
- cleanup verification;
- recommended next slice.
