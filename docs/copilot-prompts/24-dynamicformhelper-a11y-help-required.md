 # Prompt 24 — DynamicFormHelper Accessibility Hardening

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making any changes.

## Goal

Harden the accessibility contract for active `DynamicFormHelper` after the UI renderer slices.

This is primarily a test-hardening slice.

Prompt 21 already added `textField()` with:

* label rendering through `labelFor()`;
* optional help text;
* deterministic help id;
* `aria-describedby`;
* `required` support.

Prompt 22 and Prompt 23 may have added `selectControl()` and `checkboxControl()`.

This slice should confirm and lock down accessibility behavior, not invent a broader form system.

Do not add validation error rendering yet.

Do not add JavaScript.

Do not wire runtime templates.

---

## Scope

Allowed files:

* `plugins/LemonTools/src/View/Helper/DynamicFormHelper.php`
* `tests/TestCase/LemonTools/View/DynamicFormHelperContractTest.php`

Do not touch:

* runtime templates
* `src/View/AppView.php`
* smoke scripts
* JavaScript
* `DataTableHelper`
* `RowRendererHelper`
* `ModalLauncherHelper`
* `ToastManagerHelper`
* `FormatterRegistry`
* LanguageDictionary controllers
* vendor BootstrapUI
* prompt docs
* deleted review-copy paths

---

## Required investigation

Before editing, inspect current `DynamicFormHelper` and its contract tests.

Identify which methods currently exist:

* `labelFor()`
* `textControl()`
* `textField()`
* `selectControl()`, if Prompt 22 has run
* `checkboxControl()`, if Prompt 23 has run

Then identify any missing accessibility test coverage.

If the current behavior is already correct, add tests only.

Only change production helper code if the new tests expose a real, narrow accessibility gap.

---

## Accessibility contract to verify

### `labelFor()`

Verify:

1. label text is escaped;
2. `for` is deterministic by default;
3. `class="form-label"` is present by default;
4. blank label text is rejected.

### `textField()`

Verify:

1. label `for` matches input `id`;
2. help text id is deterministic:

   * `{fieldDomId($field)}-help`
3. help text is escaped;
4. input includes `aria-describedby` when help text exists;
5. input does not include `aria-describedby` when help text is absent;
6. `required` is present when requested;
7. `required` is absent by default;
8. explicit `id` override updates:

   * label `for`;
   * input `id`;
   * help text id;
   * `aria-describedby`.

### `selectControl()`, if present

Verify:

1. default class is `form-select`;
2. explicit `id` is respected;
3. selected option is deterministic;
4. option labels and values are escaped.

Do not add `selectField()` in this slice.

### `checkboxControl()`, if present

Verify:

1. checkbox id is deterministic;
2. checked state is deterministic;
3. hidden fallback remains before checkbox;
4. class is `form-check-input`.

Do not add checkbox label/group behavior in this slice.

---

## Test-first requirements

Add missing tests first.

Run targeted tests before any production change.

Acceptable outcomes:

1. Tests pass immediately:

   * commit tests only.

2. Tests fail because of a real narrow accessibility gap:

   * make the smallest production change required;
   * rerun targeted tests;
   * then run the full gate.

3. Tests fail because the prompt assumes a method that has not been added yet:

   * remove that assumption from this slice;
   * do not implement unrelated missing methods.

---

## Implementation rules

Do not redesign markup.

Do not change `textControl()` default output unless required to preserve already-existing `textField()` accessibility behavior.

Do not add:

* validation error rendering;
* `invalid-feedback`;
* `is-invalid`;
* `selectField()`;
* `checkboxField()`;
* layout systems;
* `autoFields()`;
* modal behavior;
* JavaScript.

Keep this slice narrow.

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

Suggested commit message if tests only:

```text
Harden DynamicFormHelper accessibility contracts
```

Suggested commit message if helper code also changes:

```text
Fix DynamicFormHelper accessibility contract gaps
```

---

## Final report

Include:

* which methods existed at start;
* accessibility gaps found;
* whether this was tests-only or included helper changes;
* tests added;
* targeted failing and passing results;
* full validation results;
* exact commands run;
* files changed;
* cleanup verification;
* confirmation no runtime templates/AppView/smoke scripts/JS were touched;
* remaining local-only noise;
* recommended next slice.
