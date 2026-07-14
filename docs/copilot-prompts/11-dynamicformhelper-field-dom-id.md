# Prompt 11 — DynamicFormHelper Field DOM ID

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making any changes.

## Goal

Add one tiny active-path-only DynamicFormHelper utility:

```php
public function fieldDomId(string $field): string
```

This method should produce a deterministic DOM-safe ID from a field path.

Do not add rendering behavior.

Do not add form-generation architecture.

---

## Current checkpoint

Expected previous DynamicFormHelper methods:

- `isAvailable(): bool`
- `normalizeFieldName(string $field): string`
- `fieldPathSegments(string $field): array`

If `fieldPathSegments()` does not exist yet, stop and report that Prompt 10 must run first.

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

1. `fieldDomId('name')` returns `dynamic-form-name`;
2. `fieldDomId('forms.0.name')` returns `dynamic-form-forms-0-name`;
3. `fieldDomId('forms[0][name]')` returns `dynamic-form-forms-0-name`;
4. surrounding whitespace is ignored;
5. blank input throws `InvalidArgumentException`.

Run the targeted test before implementation and confirm it fails because the method is missing.

---

## Implementation requirements

Implement only the minimal method.

Preferred implementation:

- call `fieldPathSegments($field)`;
- join the segments with `-`;
- prefix with `dynamic-form-`.

Do not introduce rendering behavior.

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
Add DynamicFormHelper field DOM IDs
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
