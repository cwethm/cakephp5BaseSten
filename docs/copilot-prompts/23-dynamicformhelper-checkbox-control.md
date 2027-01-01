# Prompt 23 — DynamicFormHelper Checkbox Control

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making any changes.

## Goal

Add a small active-path-only checkbox renderer:

```php
public function checkboxControl(string $field, bool $checked = false, array $options = []): string
```

This should render a checkbox with hidden fallback so unchecked values submit deterministically.

Do not add field groups beyond the minimal checkbox markup.

Do not wire runtime templates.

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
- prompt docs

---

## UI contract

`checkboxControl()` should render:

1. hidden fallback input:
   - `type="hidden"`
   - same submitted name
   - value `0`

2. checkbox input:
   - `type="checkbox"`
   - same submitted name
   - default value `1`
   - deterministic id from `fieldDomId()`
   - class `form-check-input`

3. checked state when `$checked === true`.

Options:

- `id` override;
- `value` override for checked value;
- `class` override or append only if consistent with existing helper convention.

Do not add a label in this method unless tests clearly define it.

Do not add wrapper div yet unless discovery requires it.

---

## Test-first requirements

Add tests first proving:

1. hidden fallback renders before checkbox;
2. unchecked checkbox has no checked attribute;
3. checked checkbox has checked attribute;
4. bracket notation name is preserved for both hidden and checkbox inputs;
5. deterministic id works;
6. explicit id override works;
7. value override works;
8. blank field throws `InvalidArgumentException`.

Run targeted tests before implementation and confirm failure due missing `checkboxControl()`.

---

## Implementation requirements

Implement the smallest method that passes tests.

Use existing helper methods for validation and ID.

Escape all attributes.

Do not add JavaScript.

Do not add label/wrapper behavior unless required by tests.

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

Commit only helper/test files.

Suggested commit message:

```text
Add DynamicFormHelper checkbox control rendering
```

---

## Final report

Include:

- behavior added;
- tests added;
- targeted failing/passing results;
- full validation results;
- files changed;
- exact commands run;
- cleanup verification;
- recommended next slice.
