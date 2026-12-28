# LemonTools DynamicFormHelper — UX Contract

Status: active-path-only. The single source of truth is
`plugins/LemonTools/src/View/Helper/DynamicFormHelper.php`, verified by
`tests/TestCase/LemonTools/View/DynamicFormHelperContractTest.php`.
Deleted review-copy paths are not part of active source and must not be
referenced.

The helper is **not** loaded globally. `src/View/AppView.php` keeps the
`LemonTools.DynamicForm` load commented out; consumers load it explicitly
(`$view->loadHelper('LemonTools.DynamicForm')`), as proven by the view-context
canary test.

## Public methods

| Method | Kind | Purpose |
| --- | --- | --- |
| `isAvailable(): bool` | introspection | bootstrap canary, always `true` |
| `normalizeFieldName(string $field): string` | field utility | trim + bracket→dot normalization, rejects blank |
| `fieldPathSegments(string $field): array` | field utility | dot-split segments of the normalized name |
| `fieldDomId(string $field): string` | field utility | deterministic DOM id |
| `hiddenControl(string $field, mixed $value, array $options = []): string` | bare control | hidden input |
| `textControl(string $field, mixed $value = '', array $options = []): string` | bare control | text input (no default class) |
| `labelFor(string $field, string $text, array $options = []): string` | bare control | `form-label` label |
| `textField(string $field, mixed $value = '', array $options = []): string` | composed group | label + text input + optional help in `div.mb-3` |
| `selectControl(string $field, array $choices, mixed $selected = null, array $options = []): string` | bare control | `form-select` select |
| `checkboxControl(string $field, bool $checked = false, array $options = []): string` | bare control | hidden `0` fallback + `form-check-input` checkbox |

## Bootstrap 5 / BootstrapUI alignment

The app renders standard forms through `BootstrapUI.Form` (friendsofcake/
bootstrap-ui 5.x) against Bootstrap 5.3. DynamicFormHelper output follows the
same visual conventions so its fragments blend with BootstrapUI-rendered forms:

- labels: `class="form-label"`;
- text inputs (composed): `class="form-control"`;
- selects: `class="form-select"`;
- checkboxes: `class="form-check-input"`;
- field-group wrapper: `class="mb-3"`;
- help text: `class="form-text"`.

Bootstrap classes are defaults on `labelFor()`, `selectControl()`,
`checkboxControl()`, and the composed `textField()`. The bare `textControl()`
intentionally renders **no** class by default (contract-locked); `form-control`
is applied by `textField()` composition.

## Escaping rules

Every attribute value and every text node is escaped with CakePHP `h()`:
submitted names, values, ids, classes, label text, help text, option values,
and option labels. Non-scalar values are stringified before escaping (see
below). There is no raw-HTML pass-through option.

## Field-name normalization

- `normalizeFieldName()` trims, rejects blank names with
  `InvalidArgumentException`, and converts bracket notation to dot notation
  (`forms[0][name]` → `forms.0.name`); dot notation passes through unchanged.
- All render methods validate the field through this rule.
- The **submitted** `name` attribute always preserves the original (trimmed)
  notation — bracket names stay bracket names in the markup.

Value stringification (shared private `stringifyValue()`): `null` → empty
string; scalars → PHP string cast (`true` → `"1"`, `false` → `""`);
non-scalars → JSON.

## DOM id generation

`fieldDomId()` returns `dynamic-form-` + the normalized path segments joined
with `-` (`forms[0][name]` → `dynamic-form-forms-0-name`). Every control uses
it as the default `id`; an explicit `$options['id']` overrides it.

## Accessibility conventions

- **Labels** — `labelFor()` emits
  `<label for="{fieldDomId}" class="form-label">`; blank label text is
  rejected. In `textField()` the label `for` always equals the input `id`,
  including under an `id` override. Default label text is derived from the
  last field segment, humanized (`user_name` → "User name").
- **Help text** — rendered as `<div id="{id}-help" class="form-text">`; the
  help id derives from the *resolved* input id, so overrides propagate.
- **`aria-describedby`** — added to the input only when help text exists and
  always equals the help div id.
- **Required** — `required` renders as a bare attribute only when
  `$options['required']` is truthy; absent by default.
- **Checkbox fallback** — `checkboxControl()` always emits a hidden input with
  value `0` before the checkbox so unchecked state submits deterministically.
- **`textControl()` composition options** (UX-S02) — optional, appended after
  `required` in this order, and omitted when falsy so default output is
  byte-for-byte unchanged:
  - `aria-invalid` → `aria-invalid="true"` when truthy;
  - `maxlength` → positive integer (`null`, `0`, `''` omitted; any other
    non-positive-integer throws `InvalidArgumentException`);
  - `lang` → escaped BCP 47 tag when non-empty.
  `textField()` ignores these options and its markup contract is frozen.

## Bare controls vs composed field groups

- Bare controls (`hiddenControl`, `textControl`, `labelFor`, `selectControl`,
  `checkboxControl`) render exactly one concern with no wrapper.
- Composed groups (`textField`) assemble bare controls and own the layout
  classes. Composition rules: groups must reuse the bare primitives (no
  duplicated rendering logic) and Bootstrap defaults belong at the group
  level unless the bare control's class is part of its own contract
  (`form-select`, `form-check-input`).

## Intentionally not implemented

- `autoFields()` (the legacy entity-dump renderer; its orphan template was
  removed);
- a broad layout/column system;
- modal generation (see `ModalLauncherHelper`);
- JavaScript behavior of any kind;
- global AppView loading;
- broad runtime template wiring — the only consumer is the UX-S02 canary,
  `plugins/LanguageDictionary/templates/element/FormRepresentations/value_field.php`
  (representation `value` only), which loads the helper explicitly, composes
  `labelFor()` + `textControl()`, and registers `value` with FormProtection
  itself (`getFormProtector()?->addField('value')`) because bare controls do
  not;
- validation error rendering (`invalid-feedback` / `is-invalid`) — consumers
  render errors with FormHelper's `error` template and pass `aria-invalid` /
  `aria-describedby` (error id, then help id) into `textControl()`.

Each of these requires its own future prompt slice with test-first coverage.

## Testing and validation expectations

- Every behavior above is covered by
  `tests/TestCase/LemonTools/View/DynamicFormHelperContractTest.php`,
  including a byte-exact `textField()` markup contract and a view-context
  canary that loads the helper through a real CakePHP `View`.
- Changes to the helper follow the protocol in
  `docs/COPILOT_ENGINEERING_PROTOCOL.md`: failing test first, smallest
  implementation, then the full regression gate
  (`./scripts/check-review-copy-test-boundary.sh`, `composer run test`,
  `npm run test:lemon-tools:integration`, the WholePageRoundRobin vitest run,
  and `bash scripts/ui-smoke/run-all.sh`) with port-8765/PID cleanup checks.
