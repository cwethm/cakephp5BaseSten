# LemonTools v2 — DataTablePresentationConfig: Format Specification Plan

**Status:** Planning only — no code written.
**Date:** 2026-06-12
**Scope:** Specification of the `DataTablePresentationConfig` array contract, the global default config arrays required, and the plugin bootstrap plan for a clean LemonTools v2.

---

## Part 1 — Problems With the Current Config Format

Before proposing the new format, these are the structural issues in the existing
`TableDefinitions/*.php` files and `DataTableHelper` that the new design must resolve:

1. **`contains` is a data concern, not a presentation concern.** It belongs in the
   Controller query, not the view-layer config. Its presence here creates a leaky
   abstraction that mixes ORM with rendering.

2. **`context_model` and `context_domain` are redundant and inconsistently named.**
   Two keys express one concept. Sometimes one is a class name, sometimes a URI prefix.

3. **`dataTableName` and `model` overlap.** `model` is the CakePHP alias; `dataTableName`
   is the JS namespace key. When they are different it is confusing; when they are the same
   it is redundant. Only one should be required; the other should be derived.

4. **`rowActions` is a flat array mixing action identity, routing, and styling.**
   Icon class, confirmation text, URL template, modal flag, CSS class, and action name
   all live in one node with no schema. Adding a new action attribute requires touching
   every table config that uses that action.

5. **No authorization context.** Buttons are rendered unconditionally. The config has no
   place to express "only render this action for users with role X."

6. **Formatters are defined in two places.** The helper has `_defaultConfig['formatters']`
   and columns also carry formatter options. There is no canonical formatter registry.

7. **`tableId` is orphaned.** It appears in `FormsTable.php` but is never referenced by
   the helper.

8. **No versioning or schema identifier.** There is no way to detect that a config file
   was written against an older format version and needs migration.

---

## Part 2 — Proposed Config Format (Primary Proposal)

### 2.1 — Design Principles

- **One source of truth per concern.** Model identity lives at the table level. Column
  rendering rules live in column nodes. Action structure lives in a named registry.
- **Inference over repetition.** Every key that can be safely derived from another key
  should default to that derived value.
- **Additive, not replacing.** Per-table config adds to or overrides a global default
  config. Nothing needs to be repeated that is already covered by defaults.
- **Helpers emit HTML only.** No `contains`, no ORM hints, no authentication tokens in
  presentation config.

---

### 2.2 — Config Key Catalogue

#### Mandatory Keys

These two keys MUST be present. Without them the helper cannot produce correct routing
or meaningful output.

| Key | Type | Why mandatory |
|-----|------|---------------|
| `model` | `string` | CakePHP model alias. Drives routing, `data-model` on `<table>`, and config-file lookup by convention. Cannot be inferred. |
| `columns` | `array` | At minimum one visible column definition. A table with zero columns is not a table. |

---

#### Routing & Identity Keys

These resolve where actions point and what JS needs to read from `data-*` attributes.

| Key | Type | Mandatory | Default | Notes |
|-----|------|-----------|---------|-------|
| `plugin` | `string\|null` | No | `null` | CakePHP plugin name. `null` means main app. Emitted as `data-plugin` on `<table>`. |
| `controller` | `string\|null` | No | `Inflector::pluralize($model)` | Explicit controller override. Rarely needed; derive from model by convention. |
| `dataTableName` | `string\|null` | No | `Inflector::underscore($model)` | JS namespace key. Derives from `model` unless two tables on the same page share a model. Only set explicitly in that collision case. |

**Reasoning for deriving `dataTableName`:** the current codebase sets it manually in
every file. In 100% of cases it is just the snake_case of `model`. Making it derived
eliminates a common copy-paste error source.

---

#### Presentation & Layout Keys

| Key | Type | Mandatory | Default | Notes |
|-----|------|-----------|---------|-------|
| `tableClass` | `string` | No | `'table table-striped table-bordered table-sm'` | Bootstrap table classes. Override per table when needed. |
| `wrapperClass` | `string` | No | `'table-responsive'` | CSS class on the outer `<div>`. Use `'table-responsive'` by default for mobile. |
| `emptyMessage` | `string` | No | `__('No records found.')` | Translatable. Shown when `$data` is empty. |
| `rowClass` | `string\|callable\|null` | No | `null` | Optional CSS class on each `<tr>`. Callable receives `($entity)` and returns a string. |

---

#### Column Definitions (`columns`)

Each entry is keyed by the **field name** (or a virtual key for computed/associated columns).

**Column node keys:**

| Key | Type | Mandatory | Default | Notes |
|-----|------|-----------|---------|-------|
| `label` | `string` | No | `Inflector::humanize($field)` | Column header text. Translatable. |
| `visible` | `bool` | No | `true` | `false` hides column from output entirely. Used for `id` which is needed for routing but not display. |
| `sortable` | `bool` | No | `false` | Emits `data-sortable="true"` on `<th>`. |
| `class` | `string` | No | `null` | CSS class on both `<th>` and `<td>`. |
| `headerClass` | `string` | No | `null` | CSS class on `<th>` only. |
| `cellClass` | `string` | No | `null` | CSS class on `<td>` only. Overrides `class` on the cell. |
| `formatter` | `string\|callable\|null` | No | `null` | Named formatter key (`'date'`, `'badge'`, `'boolean'`, `'link'`, `'media'`) or a PHP callable. |
| `formatterOptions` | `array` | No | `[]` | Options passed to the formatter. Format depends on the formatter. |
| `type` | `string\|null` | No | `null` | Hint to `DynamicFormHelper` for the edit form. Not used by `DataTableHelper` directly. |
| `width` | `string\|null` | No | `null` | Optional `style="width:…"` on `<th>`. Use sparingly; prefer CSS. |

**Why no `options` key at the column level?** The current format puts formatter options
inside an `options` sub-array. That name clashes with select-field option lists. The new
format uses `formatterOptions` specifically for formatter configuration.

---

#### Action Menu Keys

The current `rowActions` array is replaced by a two-step model:

1. `actionSet` — a **string name** referencing a named set in the global `ActionRegistry`.
   This is the primary way to assign actions to a table.
2. `rowActions` — an **inline override array** for tables that need actions not in any
   named registry set, or that need to override a specific action in a named set.
   When both are present, `rowActions` merges on top of the named set.

| Key | Type | Mandatory | Default | Notes |
|-----|------|-----------|---------|-------|
| `actionSet` | `string\|null` | No | `'default'` when `rowActions` is not empty; `null` when `rowActions` is also null/empty | Named set from the global ActionRegistry. |
| `rowActions` | `array\|null` | No | `null` | Inline per-action overrides. Merged on top of the named set after lookup. |
| `actionsColumnLabel` | `string` | No | `''` (empty — no header text) | Label on the Actions `<th>`. Empty by convention so headers stay compact. |
| `actionsColumnClass` | `string` | No | `'sten-actions-col'` | CSS class on the actions column `<th>` and `<td>`. |

**Why keep `rowActions` at all if there is `actionSet`?** Because some tables have one
unusual action that does not belong in any named registry (e.g., a "Publish" action on an
editorial table). Forcing every one-off customisation into the registry creates registry
bloat. The merge pattern keeps the registry clean for the common cases and allows inline
specificity where needed.

**Row Action node keys (inside `rowActions`):**

| Key | Type | Mandatory | Default | Notes |
|-----|------|-----------|---------|-------|
| `label` | `string` | No | `ucfirst($actionName)` | Button label. Translatable. |
| `icon` | `string` | No | From `ActionIconRegistry[$actionName]` | Bootstrap Icons class string, e.g. `'bi bi-eye'`. |
| `class` | `string` | No | From `ActionRegistry[$actionName]['class']` | CSS classes on the button/link. |
| `url` | `array\|null` | No | Built from `plugin`/`controller`/`action` + `:id` | Explicit CakePHP URL array. Only set when routing cannot be inferred. |
| `modal` | `bool` | No | `false` | If `true`, action triggers modal load via `ModalController`. |
| `confirm` | `string\|null` | No | `null` | Confirmation prompt text. Presence triggers a JS confirm before executing. |
| `method` | `string` | No | `'GET'` for view; `'POST'` for delete | HTTP method hint emitted as `data-method`. |
| `disabled` | `bool\|callable` | No | `false` | If callable, receives `($entity)` and returns bool. Used for conditional disabling. |

**Note on `url`:** The PHP helper emits the URL as `data-url-template` with `:id` as a
placeholder. The entity ID is NOT substituted at render time — that is the JS side's job
using `<tr data-row-id>`. This eliminates the per-button ID repetition identified in the
analysis.

---

#### Bulk Action Keys

| Key | Type | Mandatory | Default | Notes |
|-----|------|-----------|---------|-------|
| `bulkActions` | `array\|bool` | No | `false` | `false` = disabled. `true` = use `defaultBulkActions` config. Array = explicit list. |

**Bulk action node keys:**

| Key | Type | Mandatory | Default | Notes |
|-----|------|-----------|---------|-------|
| `label` | `string` | No | `ucfirst($actionName)` | Button label. |
| `url` | `array` | Yes (for non-standard routes) | `['action' => $actionName . 'Multiple']` | CakePHP URL array. |
| `class` | `string` | No | `'btn-secondary'` | CSS classes on the button. |
| `confirm` | `string\|null` | No | `null` | Confirmation prompt before executing. |

---

#### RDF / Ontology Context Keys

These are domain-specific to the LemonTools/LanguageDictionary use case. They are
isolated into a dedicated sub-array to prevent key-name pollution at the top level.

| Key | Type | Mandatory | Default | Notes |
|-----|------|-----------|---------|-------|
| `rdf` | `array\|null` | No | `null` | Container for all ontology hints. Absence = no RDF context used. |
| `rdf.class` | `string` | No | `null` | RDF class URI or short name (e.g. `'LexicalEntry'`). |
| `rdf.domain` | `string` | No | `null` | Domain URI prefix (e.g. `'http://lemon-model.net/lemon#'`). |
| `rdf.property` | `string\|null` | No | `null` | Column-level: the lemon property this column maps to. |

**Why a sub-array?** The current flat `context_model` / `context_domain` keys pollute the
top-level namespace and create ambiguity (is `context_domain` a URL? a class name?).
Namespacing them under `rdf` makes them optional and obvious.

---

### 2.3 — Summary: Mandatory vs. Defaulted

```
MANDATORY (helper throws if absent):
  ├── model        (string)
  └── columns      (non-empty array)

STRONGLY RECOMMENDED (warned if absent in debug mode):
  ├── plugin       (affects routing correctness)
  └── actionSet    (if the table needs any actions)

FULLY DEFAULTED (safe to omit):
  ├── controller        → Inflector::pluralize(model)
  ├── dataTableName     → Inflector::underscore(model)
  ├── tableClass        → 'table table-striped table-bordered table-sm'
  ├── wrapperClass      → 'table-responsive'
  ├── emptyMessage      → __('No records found.')
  ├── rowClass          → null
  ├── actionsColumnLabel → ''
  ├── actionsColumnClass → 'sten-actions-col'
  ├── bulkActions       → false
  ├── rowActions        → null
  ├── actionSet         → null
  └── rdf               → null

  Column-level defaults:
  ├── label             → Inflector::humanize(fieldName)
  ├── visible           → true
  ├── sortable          → false
  ├── formatter         → null (raw escaped value)
  ├── formatterOptions  → []
  └── type              → null
```

---

## Part 3 — Global Default Config Arrays Required

The plugin needs three global default arrays. These live in the plugin's bootstrap or a
dedicated `config/lemon_tools.php` file.

### 3.1 — `$tableDefaults`

The baseline merged into every table config before per-table values are applied.

```
tableClass        → 'table table-striped table-bordered table-sm'
wrapperClass      → 'table-responsive'
emptyMessage      → __('No records found.')
bulkActions       → false
actionSet         → null
rowActions        → null
rdf               → null
actionsColumnLabel → ''
actionsColumnClass → 'sten-actions-col'
```

### 3.2 — `$columnDefaults`

Merged into every column node inside `columns` before per-column values are applied.

```
visible           → true
sortable          → false
formatter         → null
formatterOptions  → []
type              → null
class             → null
headerClass       → null
cellClass         → null
width             → null
```

### 3.3 — `$formatterRegistry`

Named formatters available to any column via `formatter: 'name'`. Each entry defines a
callable or a rendering strategy.

```
'date'        → format Y-m-d, uses PHP date(), respects timezone
'datetime'    → format Y-m-d H:i, as above
'boolean'     → bi-check-circle text-success / bi-x-circle text-danger icons
'badge'       → <span class="badge bg-secondary">…</span>, class overridable via formatterOptions.class
'link'        → <a href="…">…</a>, url/text from formatterOptions
'media'       → thumbnail preview via MediaAttachmentHelper::renderPreview()
'truncate'    → truncates at formatterOptions.length (default 80), adds title attribute with full value
'currency'    → number_format with formatterOptions.decimals, formatterOptions.symbol
```

**Why a registry?** Currently formatters are partially in `_defaultConfig['formatters']`
and partially as `method_exists($this, $formatter)` checks on the helper itself. The
registry decouples formatter definition from the helper class. Third-party code or
domain plugins can register additional formatters without subclassing the helper.

### 3.4 — `$actionRegistry` (ActionRegistry)

Named action sets referenced by `actionSet` in table config. Each set is a keyed array
of action nodes. The registry is shared between PHP (for authorization-gated rendering)
and JavaScript (for icon/label/confirm lookup by action name).

```
'default' → [
    'view'   → label=View, icon=bi bi-eye, class=btn-outline-secondary, modal=false, method=GET
    'edit'   → label=Edit, icon=bi bi-pencil, class=btn-outline-primary, modal=false, method=GET
    'delete' → label=Delete, icon=bi bi-trash, class=btn-outline-danger, method=POST, confirm=…
]

'viewOnly' → [
    'view'   → same as above
]

'modalEdit' → [
    'view'   → label=View, modal=true, method=GET
    'edit'   → label=Edit, modal=true, method=GET
    'delete' → label=Delete, method=POST, confirm=…
]

'editorial' → [
    'view'   → as default
    'edit'   → as default
    'review' → label=Review, icon=bi bi-check2-circle, class=btn-outline-success, method=POST
    'delete' → as default
]
```

The PHP `ActionRegistry` class is a simple keyed array provider with a `get(string $name)`
method. It is not a service — no constructor injection needed. Plugins register additional
sets by calling `ActionRegistry::register(name, array)` in their plugin bootstrap.

---

## Part 4 — Alternative Proposal

### 4.1 — The "Config Object" Alternative

Instead of a plain PHP associative array, the config could be a typed **value object**
(`DataTableConfig`) with named properties and a fluent builder API:

```
DataTableConfig::forModel('LexicalEntries')
    ->plugin('LanguageDictionary')
    ->column('name', label: 'Canonical', sortable: true)
    ->column('part_of_speech', label: 'POS', formatter: 'badge')
    ->actionSet('default')
    ->bulkDelete()
    ->build()
```

**Advantages over the plain array:**
- IDE auto-completion for all keys — no more typos like `rowAction` vs `rowActions`
- Compile-time type safety via PHP 8.1 named arguments
- No need to memorize key names; the builder API self-documents
- Invalid combinations can be caught in `build()` before rendering
- The output of `build()` is still a plain array — fully backward compatible with the
  Helper's `create()` method if desired

**Disadvantages:**
- Adds a builder class to learn and maintain
- Config files become PHP code, not pure data arrays — harder to serialize/cache as JSON
  if needed later
- Slightly more verbose for trivial tables with one or two columns

**Verdict:** The builder is the more correct long-term design. However it is a higher
initial investment. For a ground-up plugin rewrite it is worth adopting from day one
rather than retrofitting. The plain array format from Part 2 should be considered the
**serialized representation** that the builder emits, not the primary authoring interface.

---

### 4.2 — The "Schema-First" Alternative

Instead of a PHP config file per model, derive the column list automatically from the
**database schema** (via `Schema\TableSchema`) and the **RDF ontology** (via
`LemonSchemaService`), then allow a thin override file to set labels, formatters, and
visibility.

The override file would only need to specify what differs from the auto-derived defaults:

```php
// config/TableDefinitions/LexicalEntriesTable.php (schema-first version)
return [
    'model'   => 'LexicalEntries',
    'plugin'  => 'LanguageDictionary',
    'columns' => [
        'id'             => ['visible' => false],
        'name'           => ['label' => 'Canonical', 'sortable' => true],
        'part_of_speech' => ['formatter' => 'badge'],
        // All other columns auto-derived from schema; hidden by default
    ],
    'actionSet' => 'default',
];
```

**Advantages:**
- Minimal config for tables with straightforward column types
- Schema changes propagate automatically (new columns appear hidden, not crashing)
- Reduces boilerplate for tables with many columns

**Disadvantages:**
- Auto-derived columns are hidden by default, which means new columns silently disappear
  until a developer notices — arguably worse than a crash
- Makes config harder to audit (what will the table actually show is not visible in the
  file alone)
- Requires the schema and RDF services to be available at config-load time

**Verdict:** A useful technique for developer tooling (e.g., a `bake` command that
generates the initial config from schema). Not suitable as the primary authoring model
because it sacrifices explicitness for brevity.

---

## Part 5 — Plugin Bootstrap Plan (LemonTools v2 from Scratch)

This is the build sequence, not a timeline. Each phase should be completed and tested
before the next begins.

### Phase 0 — Structural Decisions (Planning, no code)

- [ ] Decide: builder API (Part 4.1) or plain arrays (Part 2) as the authoring interface
- [ ] Decide: single plugin (`LemonTools`) or split into `LemonPresentation` (Helpers) and
      `LemonDomain` (Schema/RDF/Interop services)
- [ ] Decide: `ActionRegistry` as a static class or a CakePHP `Service` injected via DI
- [ ] Define the full `$actionRegistry` named sets needed (at minimum: `default`,
      `viewOnly`, `modalEdit`, `editorial`)
- [ ] Define the full `$formatterRegistry` names needed
- [ ] Confirm which formatters are pure PHP (no Helper dependency) and which require
      the CakePHP `HtmlHelper` — this determines where they can be unit-tested

### Phase 1 — Config Layer

Deliver in this order so each piece can be unit-tested before building on it:

1. `DataTableConfig` value object (or plain array schema validator if builder deferred)
2. `ColumnConfig` value object (or array defaults merger)
3. `ActionRegistry` with the four named sets
4. `FormatterRegistry` with the eight named formatters
5. `TableConfigLoader` v2 — loads from file, merges with model's `getPresentationConfig()`,
   applies `$tableDefaults` and `$columnDefaults`, validates mandatory keys

### Phase 2 — DataTableHelper v2

Build methods in this order (each individually testable):

1. `_renderTable()` — table wrapper with correct `data-*` attributes, no row content yet
2. `_renderHeader()` — columns from config; bulk checkbox if enabled
3. `_renderRow()` — cells with formatter dispatch; NO action rendering yet
4. `_formatValue()` — delegates to `FormatterRegistry`; never uses `method_exists`
5. `_renderActionCell()` — emits `<div class="sten-action-menu" data-actions="…">` only;
   no URLs, no icons — those are the JS side's responsibility
6. `_renderBulkActions()` — panel below table; uses `ActionRegistry` for button config
7. `create()` — public entry point; calls `TableConfigLoader`, merges, validates, delegates

### Phase 3 — DOMMutationBinder Action Menu Module

Deliver as a standalone module file (`webroot/js/modules/action-menu.js`) registered
with `DOMMutationBinder.register()`:

1. `ActionRegistry` JS mirror — matches PHP `ActionRegistry` named sets
2. `UrlBuilder` — reads `data-plugin`, `data-model` from `<table>`; reads `data-row-id`
   from `<tr>`; builds CakePHP-convention URL
3. `DropdownRenderer` — produces Bootstrap 5 dropdown HTML from action array
4. The `.sten-action-menu` handler — wires the above three together
5. Keyboard accessibility — `aria-label` on trigger, `role="menuitem"` on items

### Phase 4 — Authorization Integration

1. `ActionAuthContext` — a simple PHP value object passed into `DataTableHelper::create()`
   alongside the config. Contains a callable `$canDo(string $action, $entity): bool`.
2. `_renderActionCell()` filters actions through `$canDo` before emitting `data-actions`
3. `ModalController::form()` checks authorization before loading any model
4. Unit tests: auth callable returning false should produce empty `data-actions`

### Phase 5 — Testing Foundation

Establish before any template integration:

1. `DataTableHelperTest` — one test class per render method; uses fixture entities
2. `ActionRegistryTest` — all named sets return expected structure
3. `TableConfigLoaderTest` — mandatory key validation; merge priority order
4. `FormatterRegistryTest` — each named formatter with representative input/output pairs
5. JS: Vitest suite for `UrlBuilder`, `DropdownRenderer`, and the action-menu handler

### Phase 6 — Template Migration

Migrate existing templates one by one, in dependency order:

1. Thin modal templates first (already closest to target state)
2. `LexicalEntries/index.php` (most complete existing config file)
3. `Forms/index.php`
4. Remaining plugin index templates
5. Remove `sten5-project-review-copy/` from repository after migration verified

---

## Part 6 — Open Decisions That Must Be Made Before Phase 1

| Decision | Option A | Option B | Impact |
|----------|----------|----------|--------|
| Config authoring interface | Plain PHP arrays (Part 2) | Builder API (Part 4.1) | High — affects every TableDefinitions file |
| `contains` in config | Remove entirely; put in Controller | Keep as an optional hint used by `TableConfigLoader` but ignored by Helper | Medium — affects query layer |
| `ActionRegistry` location | Static class in Helper layer | CakePHP Service registered in plugin bootstrap | Low — testability difference |
| JS action URL building | Built client-side from CakePHP conventions | Server emits URL template with `:id` token into `data-url-template` | Medium — affects how non-standard routes are handled |
| `dataTableName` uniqueness enforcement | Derived automatically; collision = developer error | Require explicit value whenever two tables on a page share a model | Low — edge case |
| Formatter callable signature | `callable($value, array $options, $entity): string` | `callable($entity, string $field, array $options): string` | High — all formatter callables must match |

---

*End of planning document. No files in the application have been modified.*
