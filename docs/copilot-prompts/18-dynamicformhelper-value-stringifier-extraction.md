# Prompt 18 — DynamicFormHelper Value Stringifier Extraction

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making any changes.

## Goal

Extract the now-shared DynamicFormHelper value-stringification behavior into one private method, but only if at least two render methods need it.

This should be a tiny internal refactor with no behavior change.

---

## Required prerequisite

Only run this after Prompt 17 has added a second render method such as `textControl()`.

If only `hiddenControl()` exists, stop and report that extraction is premature.

---

## Current assumptions

- `sten5-project-review-copy` has been deleted.
- DynamicFormHelper exists in active `plugins/LemonTools`.
- Review-copy paths must not be referenced.
- Future helper work must be active-path-only.
- Keep slices tiny, test-first, and fully validated.

Expected render methods:

- `hiddenControl()`
- `textControl()` or another second renderer

Prompt 15 already documented value-stringification behavior:

- `null` → empty string
- scalar values cast to string
- booleans follow PHP string cast behavior:
  - `true` → `"1"`
  - `false` → `""`
- non-scalar values → JSON string

---

## Scope

Allowed files:

- `plugins/LemonTools/src/View/Helper/DynamicFormHelper.php`
- `tests/TestCase/LemonTools/View/DynamicFormHelperContractTest.php`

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

---

## Investigation

Before editing:

1. inspect `hiddenControl()`;
2. inspect the second render method;
3. confirm duplicated value-stringification behavior exists;
4. confirm existing tests already cover stringification for both methods or add missing tests first.

If duplication is not real, stop and report.

---

## Test-first rule

If text-control stringification coverage is missing, add tests first.

Run targeted tests before implementation and confirm current behavior.

This refactor should not require a failing test unless adding missing coverage reveals a gap.

---

## Implementation requirements

Extract a private method such as:

```php
private function stringifyValue(mixed $value): string
```

Behavior must remain unchanged.

Refactor render methods to call the private method.

Do not change public API.

Do not alter escaping behavior.

Do not add new rendering behavior.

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

Verify cleanup:

```bash
if lsof -iTCP:8765 -sTCP:LISTEN -Pn >/dev/null 2>&1; then
  echo 'PORT_8765_LISTENING=yes'
  lsof -iTCP:8765 -sTCP:LISTEN -Pn
else
  echo 'PORT_8765_LISTENING=no'
fi

if [ -f scripts/ui-smoke/.server.pid ]; then
  echo '.server.pid_exists=yes'
  cat scripts/ui-smoke/.server.pid
else
  echo '.server.pid_exists=no'
fi
```

---

## Commit

Commit only helper/test files.

Suggested commit message:

```text
Extract DynamicFormHelper value stringification
```

---

## Final report

Include:

- duplication found;
- tests added or confirmed;
- private method extracted;
- behavior unchanged confirmation;
- targeted/full validation results;
- cleanup verification;
- exact commands run;
- files changed;
- remaining local-only noise;
- recommended next slice.
