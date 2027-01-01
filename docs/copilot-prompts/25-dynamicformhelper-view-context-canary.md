# Prompt 25 — DynamicFormHelper View Context Canary

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making any changes.

## Goal

Add one controlled test-only view-context canary proving that active `DynamicFormHelper` can render through a CakePHP View context.

Do not wire DynamicFormHelper globally into `AppView`.

Do not add runtime template usage yet.

---

## Scope

Allowed files:

- `tests/TestCase/LemonTools/View/DynamicFormHelperContractTest.php`
- optional active test fixture/template if the project convention requires it
- `plugins/LemonTools/src/View/Helper/DynamicFormHelper.php` only if a test exposes a real helper integration issue

Do not touch:

- runtime templates
- `src/View/AppView.php`
- smoke scripts
- JavaScript
- DataTableHelper
- RowRendererHelper
- FormatterRegistry
- LanguageDictionary controllers
- deleted review-copy paths
- prompt docs

---

## Test target

Add a test that:

1. constructs a CakePHP View or uses the existing test helper pattern;
2. loads `LemonTools.DynamicForm`;
3. renders one helper output such as:
   - `hiddenControl()`
   - `textControl()`
   - or `textField()` if it exists;
4. asserts the expected markup.

This should prove helper loading/rendering in a real View context, not just direct helper method behavior.

---

## Test-first rule

Add the canary test first.

If it fails, inspect whether failure is due test setup or real helper loading issue.

Make the smallest fix only if needed.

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

Commit only test/helper files required for the canary.

Suggested commit message:

```text
Add DynamicFormHelper view context canary
```

---

## Final report

Include:

- canary added;
- view/helper load pattern used;
- whether production code changed;
- targeted/full validation results;
- files changed;
- exact commands run;
- cleanup verification;
- recommended next slice.
