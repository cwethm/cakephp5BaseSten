# Prompt 17 — DynamicFormHelper Text Control Rendering

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making any changes.

## Goal

Add the second tiny rendering behavior to active DynamicFormHelper:

```php
public function textControl(string $field, mixed $value = '', array $options = []): string
```

This should render one text input safely and deterministically.

Only run this after Prompt 16 orphan template cleanup is complete or explicitly reported as safe to skip.

---

## Current checkpoint

Expected completed prerequisites:

- `normalizeFieldName()`
- `fieldPathSegments()`
- `fieldDomId()`
- `hiddenControl()`
- Prompt 15 documented `hiddenControl()` value-stringification behavior
- Prompt 16 cleaned up or conclusively classified the orphan modal template

Current assumptions:

- `sten5-project-review-copy` has been deleted.
- DynamicFormHelper exists in active `plugins/LemonTools`.
- Review-copy paths must not be referenced.
- Future helper work must be active-path-only.
- Keep slices tiny, test-first, and fully validated.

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

## Test-first requirements

Add tests first proving:

1. `textControl('name', 'Alice')` renders an `<input>` with:
   - `type="text"`
   - `name="name"`
   - deterministic default id `dynamic-form-name`
   - escaped value `Alice`

2. bracket notation is preserved for submitted name:
   - `textControl('forms[0][name]', 'Root')` uses `name="forms[0][name]"`

3. default DOM ID is deterministic:
   - `forms[0][name]` uses `id="dynamic-form-forms-0-name"`

4. explicit id override works:
   - `$options['id']`

5. class option is rendered if provided:
   - `$options['class']`

6. value is HTML-escaped.

7. blank field names throw `InvalidArgumentException`.

Run the targeted test before implementation and confirm it fails because the method is missing.

---

## Implementation requirements

Implement only `textControl()`.

Preferred behavior:

- validate the field using existing helpers;
- preserve the submitted field name after trim;
- default `id` via `fieldDomId($field)`;
- allow explicit `id` override;
- allow `class` option;
- escape all rendered attributes;
- use the same value-stringification behavior as `hiddenControl()`.

If duplication with `hiddenControl()` becomes obvious, do **not** extract yet unless the extraction is tiny and fully covered. Prefer minimal implementation first. Extraction is the next prompt.

Do not add labels.

Do not add error rendering.

Do not add wrappers.

Do not add modal behavior.

Do not add JavaScript.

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
Add DynamicFormHelper text control rendering
```

---

## Final report

Include:

- behavior added;
- tests added;
- targeted failing/passing results;
- whether value stringification was duplicated or reused;
- full validation results;
- cleanup verification;
- exact commands run;
- files changed;
- remaining local-only noise;
- recommended next slice.
