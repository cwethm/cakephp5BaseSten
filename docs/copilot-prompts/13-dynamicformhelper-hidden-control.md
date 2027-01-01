# Prompt 13 — DynamicFormHelper Hidden Control

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making any changes.

## Goal

Add the first tiny rendering behavior to active DynamicFormHelper:

```php
public function hiddenControl(string $field, mixed $value, array $options = []): string
```

This should render one hidden input safely and deterministically.

Run Prompt 12 first. If Prompt 12 has not been run, stop and report that render boundary discovery is required.

---

## Scope

Allowed files:

- `plugins/LemonTools/src/View/Helper/DynamicFormHelper.php`
- `tests/TestCase/LemonTools/View/DynamicFormHelperContractTest.php`

Optional only if clearly required by existing test conventions:

- a tiny test fixture/template

Do not touch:

- runtime templates
- smoke scripts
- JavaScript
- DataTableHelper
- RowRendererHelper
- FormatterRegistry
- deleted review-copy paths
- AppView
- LanguageDictionary controllers

---

## Test-first requirements

Add tests first proving:

1. `hiddenControl('name', 'Alice')` renders an `<input>` with:
   - `type="hidden"`
   - `name="name"`
   - escaped value `Alice`
2. bracket notation is preserved for the submitted name:
   - `hiddenControl('forms[0][name]', 'Root')` uses `name="forms[0][name]"`
3. DOM ID is deterministic and based on `fieldDomId()` unless overridden;
4. value is HTML-escaped;
5. blank field names throw `InvalidArgumentException`.

Run targeted tests before implementation and confirm failure.

---

## Implementation requirements

Implement only `hiddenControl()`.

Preferred behavior:

- validate field using existing normalization helpers;
- preserve the submitted field name as supplied after trim;
- use `fieldDomId($field)` for default `id`;
- allow `id` override through `$options['id']`;
- escape attributes using CakePHP helper conventions already available to helpers.

Do not add text controls.

Do not add form wrappers.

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

Commit only required helper/test files.

Suggested commit message:

```text
Add DynamicFormHelper hidden control rendering
```

---

## Final report

Include:

- behavior added;
- tests added;
- targeted failing and passing results;
- full validation results;
- exact commands run;
- files changed;
- cleanup verification;
- remaining local-only noise;
- recommended next slice.
