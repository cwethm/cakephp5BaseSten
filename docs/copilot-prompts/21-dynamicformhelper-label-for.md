# Prompt 21A — DynamicFormHelper Label Renderer

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making any changes.

## Goal

Add the smallest Bootstrap-5-aligned UI/UX renderer to active `DynamicFormHelper`:

```php
public function labelFor(string $field, string $text, array $options = []): string
```

This should render one safe deterministic label:

```html
<label class="form-label" for="dynamic-form-name">Name</label>
```

This slice comes before `textField()` because the UI/UX discovery found that labels are the safest first Bootstrap-aligned composition primitive.

Do not add field groups.

Do not change `textControl()`.

Do not add `autoFields()`.

Do not wire this into runtime templates.

---

## Discovery basis

The read-only UI/UX discovery found:

* active forms are dominated by `$this->Form->control()` through `BootstrapUI.Form`;
* Bootstrap 5 is the target;
* labels are normally emitted as `<label class="form-label">`;
* `textControl()` currently emits raw input markup and should not be changed to default Bootstrap classes because existing contracts expect no class by default;
* composed field-level Bootstrap markup should start with smaller primitives;
* `labelFor()` is safer than jumping directly to `textField()`;
* allowed implementation files are:

  * `plugins/LemonTools/src/View/Helper/DynamicFormHelper.php`
  * `tests/TestCase/LemonTools/View/DynamicFormHelperContractTest.php`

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

`labelFor()` should:

1. validate `$field` using existing field helpers;
2. default `for` to `fieldDomId($field)`;
3. render class `form-label` by default;
4. escape label text;
5. support explicit `id` or `for` override only if the test defines it clearly;
6. reject blank field names with `InvalidArgumentException`;
7. reject blank label text with `InvalidArgumentException`, unless there is a clear reason to allow empty labels.

Default output example:

```html
<label for="dynamic-form-name" class="form-label">Name</label>
```

Attribute ordering should follow the helper’s current deterministic style.

Do not add required markers yet.

Do not add help text.

Do not add wrapper markup.

---

## Test-first requirements

Add tests first proving:

1. `labelFor('name', 'Name')` renders a label with:

   * `for="dynamic-form-name"`
   * `class="form-label"`
   * escaped text `Name`

2. bracket notation uses deterministic DOM id:

   * `labelFor('forms[0][name]', 'Name')` uses `for="dynamic-form-forms-0-name"`

3. label text is escaped.

4. explicit `for` override works, if supported.

5. explicit class option works, if supported.

6. blank field throws `InvalidArgumentException`.

7. blank label text throws `InvalidArgumentException`.

Run targeted tests before implementation and confirm failure due missing `labelFor()`.

---

## Implementation requirements

Implement only `labelFor()`.

Prefer existing helper methods:

* `fieldDomId()`
* `normalizeFieldName()` indirectly through `fieldDomId()`

Escape all attributes and text.

Do not change `textControl()`.

Do not add `textField()` yet.

Do not add JavaScript.

Do not add template wiring.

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
Add DynamicFormHelper label renderer
```

---

## Final report

Include:

* UI behavior added;
* tests added;
* targeted failing and passing results;
* full validation results;
* exact commands run;
* files changed;
* cleanup verification;
* confirmation no runtime templates/AppView were touched;
* remaining local-only noise;
* recommended next slice.

Recommended next slice should be the revised `textField()` prompt, using `labelFor()` plus `textControl()` composition.
