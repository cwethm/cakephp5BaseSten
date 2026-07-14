# Prompt 21 — DynamicFormHelper Text Field Group

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making any changes.

## Goal

Add the first composed Bootstrap-style field-group renderer to active `DynamicFormHelper`:

```php
public function textField(string $field, mixed $value = '', array $options = []): string
```

This method should render a minimal Bootstrap-style text field group by composing existing active helper primitives.

Do not add a layout system.

Do not add `autoFields()`.

Do not wire this into runtime templates yet.

---

## Required prerequisite

Prompt 21A must already be complete.

Expected current active helper methods include:

* `isAvailable()`
* `normalizeFieldName()`
* `fieldPathSegments()`
* `fieldDomId()`
* `hiddenControl()`
* `textControl()`
* `labelFor()`

If `labelFor()` is missing, stop and report that Prompt 21A must be completed first.

The read-only UI/UX discovery found that active forms are Bootstrap 5 via `BootstrapUI.Form`, and labels should follow the Bootstrap convention:

```html
<label class="form-label" for="...">...</label>
```

`textControl()` currently emits raw input markup and must not be changed to default to Bootstrap classes. Bootstrap classes belong in the composed `textField()` output.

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

## UI contract

`textField()` should render one field group containing:

1. a wrapper div;
2. a label rendered through `labelFor()`;
3. a text input rendered through `textControl()`;
4. optional help text.

Default expected markup should be simple and deterministic:

* wrapper class: `mb-3`
* label class: `form-label`
* input class: `form-control`
* help text class: `form-text`

Options:

* `label` string, default derived from the last field segment, humanized simply;
* `help` string, optional;
* `id` override, passed through to both input id and label `for`;
* `class` input class override or append only if already consistent with current helper style;
* `required` boolean, optional, adds required attribute to input.

Help text behavior:

* help text must be escaped;
* help text id should be deterministic:

  * `{fieldDomId($field)}-help`
* input should receive `aria-describedby` when help text is present.

Do not implement validation error rendering yet.

Do not implement complex class merging unless tests require it.

Do not change `textControl()` default behavior.

Do not make `textControl()` default to `form-control`.

---

## Test-first requirements

Add tests first proving:

1. `textField('name', 'Alice')` renders:

   * wrapper `div` with `mb-3`;
   * label with `for="dynamic-form-name"`;
   * label class `form-label`;
   * text input with `name="name"`;
   * text input with `id="dynamic-form-name"`;
   * escaped value `Alice`;
   * input class `form-control`.

2. `textField()` uses `labelFor()` behavior:

   * bracket notation such as `forms[0][name]` uses deterministic label `for`;
   * explicit label text is escaped;
   * explicit id override is reflected in both label `for` and input `id`.

3. label defaults from last path segment:

   * `forms[0][name]` label is `Name`.

4. explicit label option works.

5. help text renders when provided:

   * escaped help text;
   * deterministic help id;
   * input `aria-describedby`.

6. required option adds `required`.

7. blank field throws `InvalidArgumentException`.

8. blank derived or explicit label behavior is deterministic and covered by tests.

Run targeted tests before implementation and confirm failure due missing `textField()`.

---

## Implementation requirements

Implement the smallest method that passes tests.

Must compose existing helpers:

* `labelFor()`
* `textControl()`
* `fieldDomId()`
* `fieldPathSegments()` if needed for default label text

Do not duplicate label rendering logic already owned by `labelFor()`.

Do not change `textControl()` default behavior.

Do not add JavaScript.

Do not add template wiring.

Escape all attribute values and text content.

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
Add DynamicFormHelper text field group
```

---

## Final report

Include:

* UI behavior added;
* confirmation `textField()` composes `labelFor()` and `textControl()`;
* confirmation `textControl()` default behavior was not changed;
* tests added;
* targeted failing and passing results;
* full validation results;
* exact commands run;
* files changed;
* cleanup verification;
* confirmation no runtime templates/AppView/smoke scripts/JS were touched;
* remaining local-only noise;
* recommended next slice.

