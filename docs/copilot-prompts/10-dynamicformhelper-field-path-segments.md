# Prompt 10 — DynamicFormHelper Field Path Segments

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making any changes.

## Goal

Add one tiny active-path-only DynamicFormHelper utility:

```php
public function fieldPathSegments(string $field): array
```

This method should split a normalized field path into deterministic segments.

Do not add rendering behavior.

Do not add form-generation architecture.

---

## Current checkpoint

Recent completed work:

- `f8a0464d` — `Remove historical review-copy code tree`
- `d64f52c0` — `Add DynamicFormHelper field-name normalization`
- `f24dc373` — `Add full workflow smoke orchestrator wrapper`

Current active helper:

- `plugins/LemonTools/src/View/Helper/DynamicFormHelper.php`

Current active tests:

- `tests/TestCase/LemonTools/View/DynamicFormHelperContractTest.php`

Current DynamicFormHelper API:

- `isAvailable(): bool`
- `normalizeFieldName(string $field): string`

Deleted review-copy paths must not be referenced.

---

## Scope

Allowed files:

- `plugins/LemonTools/src/View/Helper/DynamicFormHelper.php`
- `tests/TestCase/LemonTools/View/DynamicFormHelperContractTest.php`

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

1. `fieldPathSegments('name')` returns `['name']`;
2. `fieldPathSegments('forms.0.name')` returns `['forms', '0', 'name']`;
3. `fieldPathSegments('forms[0][name]')` returns `['forms', '0', 'name']`;
4. surrounding whitespace is ignored;
5. blank input throws `InvalidArgumentException` through existing normalization behavior.

Run the targeted test before implementation and confirm it fails because the method is missing.

---

## Implementation requirements

Implement only the minimal method.

Preferred implementation:

- call `normalizeFieldName($field)`;
- split the normalized result on `.`;
- return non-empty segments in order.

Do not add broad parsing architecture.

Do not add dependencies.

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

Commit only the helper and contract test files.

Suggested commit message:

```text
Add DynamicFormHelper field path segments
```

---

## Final report

Include:

- behavior added;
- tests added;
- targeted failing result before implementation;
- targeted passing result after implementation;
- full validation results;
- files changed;
- exact commands run;
- cleanup verification;
- confirmation deleted review-copy paths were not referenced;
- remaining local-only noise;
- recommended next slice.
