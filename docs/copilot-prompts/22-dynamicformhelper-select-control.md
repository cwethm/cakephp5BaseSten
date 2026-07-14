# Prompt 22 — DynamicFormHelper Select Control

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making any changes.

## Goal

Add a small active-path-only select renderer:

```php
public function selectControl(string $field, array $choices, mixed $selected = null, array $options = []): string
```

This method should render one safe deterministic `<select>`.

Do not add field groups.

Do not add JavaScript.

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

`selectControl()` should render:

- `<select name="..." id="..." class="form-select">`
- `<option value="...">...</option>`

Expected behavior:

1. preserves submitted field name after trim;
2. default id from `fieldDomId()`;
3. default class `form-select`;
4. supports selected option;
5. escapes option values and labels;
6. supports blank option through `$options['empty']`;
7. supports explicit `id`;
8. supports explicit class override only if already consistent with current helper conventions;
9. rejects blank field name.

Choice format:

- simple associative array:
  - `['a' => 'Alpha', 'b' => 'Beta']`

Do not support option groups yet.

Do not support multi-select yet.

---

## Test-first requirements

Add tests first proving:

1. basic select renders with name, id, class;
2. choices render as escaped options;
3. selected option receives `selected`;
4. blank option renders when `empty` is provided;
5. bracket notation name is preserved;
6. deterministic id uses `fieldDomId()`;
7. explicit id override works;
8. blank field throws `InvalidArgumentException`.

Run targeted tests before implementation and confirm failure due missing `selectControl()`.

---

## Implementation requirements

Implement the smallest method that passes tests.

Prefer existing helper methods:

- `fieldDomId()`
- `normalizeFieldName()` for validation only

Escape attributes and option labels.

Do not add wrappers or labels.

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
Add DynamicFormHelper select control rendering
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
