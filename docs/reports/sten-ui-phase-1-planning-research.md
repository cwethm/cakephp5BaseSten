# STEN UI Toolkit Phase 1 — Planning and Research Report

**Date:** 2026-06-12  
**Status:** Draft — for design discussion  
**Scope:** Research and planning only. No code changes are authorised by this document.

---

## 1. Executive Summary

The STEN project has real, concrete UI rendering needs: DataTables with configurable columns and
action menus, modal AJAX forms driven by Lemon/OntoLex schema metadata, progressive DOM
enhancement via `DOMMutationBinder.js`, and Bootstrap-based helpers. A **carefully bounded** UI
toolkit plugin could reduce duplication, make conventions explicit, and prepare the ground for the
Lemon/OntoLex domain tools without tangling them together.

**The proposed architecture is promising in principle but carries significant risks if Phase 1 is
allowed to scope-creep.** The existing codebase already contains multiple half-finished
abstractions (backed-out helper methods still in source as comments, duplicated logic across
`DynamicFormHelper` and `DataTableHelper`, and a 1319-line `DOMMutationBinder.js` that performs
DOM binding, AJAX form submission, bulk actions, dependent selects, modal launching, asset
management, and audio playback in a single static class). Adding another layer on top of an
already stratified foundation without first stabilising the existing layer is a known failure
pattern.

**Main recommendation:** Build a very small Phase 1 that does exactly three things well — a
plugin skeleton with documented config defaults, a standard helper response packet convention, and
a working `ActionMenuRegistry` with one matching JavaScript module. Everything else should wait
until Phase 1 is merged, reviewed, and tested in a real view.

---

## 2. Current STEN Architecture Summary

### CakePHP Helpers (LemonTools plugin)

The `cakephp-lemon-tools-main` plugin contains the following helpers relevant to UI rendering:

| Helper | Purpose | Notes |
|---|---|---|
| `DataTableHelper` | Renders Bootstrap-compatible DataTables from entity collections and a `presentationConfig` array | Uses `ConfigTrait`, `DataFormatterTrait`; loads config from disk or from the calling view |
| `DynamicFormHelper` | Generates form fields driven by `presentationConfig` and LemonSchemaService lookups | Integrates `OptionResolverService`, `LemonSchemaService`, `RdfGraphService`; complex initialisation |
| `ModalLauncherHelper` | Emits Bootstrap modal trigger buttons | Lightweight; delegates to `DOMMutationBinder.js` for content loading |
| `RowRendererHelper` | Renders individual table rows | Status unclear; partially commented out code in related files |
| `FieldFactoryHelper` | Intended factory for field widgets | Appears early-stage |
| `ToastManagerHelper` / `ValidationFeedbackHelper` | Notification utilities | Appear functional but lightly tested |
| `ValueSetHelper` | Renders attribute-value pairs | Likely domain-specific |
| `DataAccordionListHelper` | Accordion-style list rendering | Appears domain-specific |

### Bootstrap Templates

Templates use Bootstrap 5 conventions (grid, cards, modals, `btn-group`, `badge`, etc.) and
FontAwesome icons. No documented token or theme layer exists. CSS class strings are hardcoded in
helper `$_defaultConfig` arrays.

### `DOMMutationBinder.js`

A 1319-line static class that acts as the application's primary JavaScript orchestration layer.
Responsibilities currently bundled into a single class:

- `MutationObserver`-based DOM scanning (`scanDocument`, `matchElement`)
- DataTable row action binding (`[data-action]` buttons)
- AJAX form submission (`setupAjaxFormSubmitListener`, `bindModalFormSubmit`)
- Modal content loading (`loadModalContent`)
- Bulk action handling (`setupBulkActionListener`)
- Dependent select cascading (`setupDependentSelects`, `populateWidget`)
- Asset attachment/detachment buttons
- Audio preview playback
- Dependency checking (`checkDependencies`, `data-deps` attribute)
- CSRF token retrieval
- URL template resolution (`:id`, `:model`, `:context` tokens)
- Toast notification display

The file contains a meaningful amount of commented-out jQuery-era code, indicating a migration
in progress. The `LastQuery` map and `_fetchControllers` WeakMap are module-level globals.

### DataTable Rendering

`DataTableHelper::create()` accepts entity collections and a `presentationConfig` array. Config
can come from a disk file (via `ConfigTrait::loadConfig()`), from the view, or from a runtime
override. `array_replace_recursive` merges the layers. Column formatters (`date`, `boolean`,
`badge`) live in `$_defaultConfig`. Row actions are rendered as `data-action` / `data-url` button
HTML.

The `DataPresentationBehavior` (model-layer) can infer column config from schema types. The
`dataTableName` identifier is the canonical key for config lookup (not the legacy `tableId`).

### Dynamic Modal Forms

AJAX modal forms are loaded via `ModalLauncherHelper`-generated buttons and
`DOMMutationBinder.loadModalContent()`. The server returns a partial view (no layout). The
`ModalFormComponent` handles server-side save and returns a JSON response. `DynamicFormHelper`
renders fields inside the modal partial, consulting `LemonSchemaService` for RDF-class-aware
field definitions.

### Lemon/OntoLex-Informed Form Fields

`DynamicFormHelper` loads `LemonSchemaService` and `RdfGraphService` during `initialize()`.
Fields are generated with knowledge of `range_class`, `cardinality_min/max`, `rdf_datatype`, and
`domain_class` from the `LemonAttribute` entity. `LemonSchemaBehavior` adds server-side
validation rules. `LemonValidatorService` and `LemonComplianceService` perform further
entity-level validation.

### Current Duplication and Fragmentation

- `DataTableHelper` and `DynamicFormHelper` both define overlapping `$_defaultConfig` arrays
  with formatters and tableClass.
- Backup files (`DynamicFormHelperBUJul12-pm2025.php`, `DynamicFormHelperNEWbuJuly12.php`)
  coexist with the live file, indicating iterative development without version-control discipline.
- `RowRendererHelper` and `FieldFactoryHelper` exist but their interfaces are not clearly
  documented or tested.
- `DOMMutationBinder.js` mixes concerns at a level that makes it difficult to extract, test, or
  replace individual behaviours.

---

## 3. Similar Architecture Patterns Reviewed

### Server-Rendered HTML with Progressive JavaScript Enhancement

**What works well:** The server produces complete, valid HTML. JavaScript only adds interactivity.
Screen readers, search engines, and users with JavaScript disabled get a working page. This is
the pattern STEN already uses for most views.

**What goes wrong:** The enhancement layer starts to assume the shape of the server HTML and
embeds brittle CSS selector dependencies. When the server changes a class name, the JavaScript
breaks silently. This is already visible in `DOMMutationBinder.js`, which couples selector
strings (`[data-datatable]`, `.data-table-row-actions [data-action]`, etc.) directly to the
handler registry.

**Warning signs:** Adding new `data-*` attributes to fix edge cases without a written spec;
keeping fallback jQuery selectors alongside vanilla JS selectors.

---

### Helper/Component-Based Server Rendering (CakePHP, Rails, Django forms)

**What works well:** Consistent HTML generation, one place to fix a CSS class, testable in
isolation. CakePHP's `Helper` class and the existing `DataTableHelper` follow this pattern well.

**What goes wrong:** Helpers accumulate feature flags (`'useModalEdit' => true`,
`'bulkActions' => true`). Over time each flag combination becomes its own implicit variant. The
helper's `presentationConfig` array becomes an informal schema that nobody fully understands.

**Warning signs:** More than one layer of `array_replace_recursive`; nested config keys that
override nested config keys; helper methods with more than 10 parameters or a config array that
accepts 20+ keys.

---

### Schema-Driven Form Generation

**What works well:** In systems where the schema is stable and simple (flat relational schemas,
small number of field types), generating forms from metadata reduces boilerplate dramatically.
Projects like Django Admin, ActiveAdmin (Rails), and Sonata (Symfony) are successful examples.

**What goes wrong:** As soon as an individual form needs a custom layout, custom validation
message, a composite widget, or a conditional field, the schema-driven path must be bypassed.
Every bypass adds a custom override path, and the system develops two parallel ways to do
everything. In an OntoLex/RDF context, the schema is more complex than a relational one and the
cardinality/range rules change by RDF class — this makes the override surface even larger.

**Warning signs:** `autoFields()` accepting an ever-growing list of per-field override keys;
template files referencing `$this->DynamicForm->autoFields()` in one template and hand-coding
fields in the next; validation logic duplicated between the schema service and the form layer.

---

### Action/Menu Registries

**What works well:** A registry that maps action names (`'edit'`, `'delete'`, `'view_modal'`) to
config objects (URL template, HTTP method, icon, label, confirmation prompt, permissions check)
makes action menus consistent and replaceable. The server emits `data-action="edit"` and
`data-url="/.../:id"` and the client resolves the rest from the registry.

**What goes wrong:** Registry entries accumulate until they become domain-specific and the
"registry" is really a routing table duplicated from the server. Action names start to encode
state (`'edit-if-owner'`, `'delete-confirmed-only-admin'`). Authorization logic migrates into
JavaScript.

**Warning signs:** Registry entries with `if (user.role === ...)` checks; more than 15–20
distinct action keys; server and client definitions of the same action getting out of sync.

---

### Component Factories

**What works well:** A `FieldFactory` that selects the correct widget (text input, select, date
picker, file upload) based on a field type string is clean if the type set is small and stable.

**What goes wrong:** The factory accumulates special cases until it is effectively a `switch`
statement on a string with 30+ cases. Factories that return HTML strings are hard to test and
hard to override for a single field. Factories that accept both config arrays and entity instances
conflate concerns.

**Warning signs:** Factory method signature accepting more than 3–4 parameters; factory
delegating to another factory; calling `new` inside a factory for objects that need context.

---

### UI Decorators

**What works well:** A thin decorator (e.g., adding ARIA attributes to an existing HTML widget)
is safe and composable. Each decorator has one job.

**What goes wrong:** Decorators start to emit entire HTML structures and become coupled to each
other's output. "Decorator" becomes a synonym for "wrapper that rewrites everything."

---

### Recursive Renderers

**What works well:** In tree-structured data (category trees, nested comments) a recursive
renderer is appropriate and reduces duplication.

**What goes wrong:** Recursive renderers applied to non-tree data add unnecessary complexity.
Unbounded recursion on data from the database is a performance and security risk. In a
OntoLex/Lemon context, property hierarchies can in theory be recursive — but in practice the
rendered views are always bounded by RDF class context.

**Warning signs:** A recursive renderer being used for flat lists "for consistency"; depth not
bounded in the renderer; rendering logic calling back into the database.

---

### DOM Mutation Binding

**What works well:** `MutationObserver` + selector-handler registry is a clean way to attach
behaviour to dynamically added DOM nodes. `DOMMutationBinder.js` already uses this pattern
successfully for the core cases.

**What goes wrong:** The handler registry grows to cover too many concerns (see current state of
`DOMMutationBinder.js`). The registry becomes an implicit application framework. Handlers start
to have dependencies on each other's initialisation order. Adding a `register()` API to let
external modules add handlers is useful — but if it is done without a defined contract it
becomes another informal API that callers must read the source to understand.

---

### Data-Driven Rendering Pipelines

**What works well:** A declared pipeline (fetch → format → render → enhance) makes each stage
replaceable and testable.

**What goes wrong:** The pipeline adds layers that cannot be easily inspected in a browser
developer console. Error messages say "pipeline stage 3 failed" rather than naming the function.
Pipelines built speculatively before the rendering needs are fully understood end up with stages
that are empty pass-throughs.

---

## 4. Success Patterns

The following practices consistently succeed in similar projects.

### Small Explicit Contracts

Define what a config array must contain (required keys, allowed values, documented defaults)
before writing any helper that consumes it. Write a PHP docblock or a dedicated value object.
`DataTableHelper`'s `presentationConfig` currently has no published schema; adding one would
immediately reduce integration errors.

### Narrow First Milestones

Deliver one helper that works correctly in one view. Validate it with a real test against real
fixture data. Merge it. Then add the next thing. Do not build a framework and then try to
integrate it.

### Testable Helpers

CakePHP helpers can be unit-tested by instantiating them with a test `View`. The existing
`DataTableHelperTest` demonstrates this. New helpers in Phase 1 must have tests that assert
correct HTML output for at least the happy path and one edge case.

### Minimal HTML with Clear Metadata

Emit only the `data-*` attributes that `DOMMutationBinder.js` (or its successor) actually reads.
Each `data-*` attribute must be documented: what it is named, what values it accepts, which
JavaScript handler reads it, and what happens if it is absent. This documentation belongs in the
plugin `README` alongside the PHP code that emits the attribute.

### Server-Side Validation and Authorization

All validation and authorization must happen on the server. JavaScript may show validation
feedback but must never be the only enforcement layer. The `LemonSchemaBehavior` and
`LemonValidatorService` already enforce this for Lemon data — the same discipline must apply to
generic UI helpers.

### Progressive Enhancement

Every interactive feature should degrade gracefully if JavaScript fails to load. Row action
buttons should be real anchor links (`<a href="...">`) that also work as `data-action` trigger
points. Modal forms should have a non-modal fallback URL.

### Accessibility from the Beginning

ARIA roles (`role="menu"`, `role="menuitem"`, `aria-label`, `aria-expanded`) must be emitted by
the server helpers, not added later by JavaScript. Keyboard navigation for menus and modals must
be part of the definition of "done" for Phase 1, not a later patch. Bootstrap 5 handles much of
this for modals, but action menus rendered as `<div>` elements do not inherit ARIA automatically.

### Clear Separation Between Generic UI Tools and Lemon/OntoLex Domain Tools

A button helper does not need to know what an `ontolex:LexicalEntry` is. A field renderer for
`rdf_datatype = xsd:language` does need to know. These concerns must live in different files,
different namespaces, and ideally different plugins. This boundary must be defined in Phase 1 even
if only the generic side is implemented.

---

## 5. Common Pitfalls and Failure Modes

### Universal Renderer Becoming Too Magical

A helper that can render "any" entity type based on metadata alone requires every possible
rendering variation to be expressible in config. In practice, teams add `'renderCallback'`
escape hatches, and the universal renderer becomes a framework that wraps the framework. Avoid
building a universal renderer in Phase 1.

### Helpers Becoming Domain-Specific Dumping Grounds

`DataTableHelper` already receives `presentationConfig` arrays that include `rdf_class` keys.
If this continues, the helper will need to import `LemonSchemaService` directly — breaking the
intended boundary. Define the boundary explicitly and enforce it in code review.

### JavaScript Inference Becoming Fragile

`DOMMutationBinder.js` already infers the table name from `data-data-table-name`, the row ID
from `data-row-id`, the action URL from `data-url` with `:id`/`:model`/`:context` tokens, and
fallback actions from `data-fallback-action`. This is a viable pattern when documented. It
becomes fragile when new inference rules are added without updating the documentation and without
a test that verifies the inference for known inputs.

### `data-*` Attributes Becoming an Undocumented Language

The current codebase uses `data-action`, `data-url`, `data-model`, `data-context`,
`data-context-domain`, `data-row-id`, `data-datatable`, `data-datatable-name`,
`data-datatable-add-row`, `data-remote-url`, `data-ajax-submit`, `data-deps`,
`data-fallback-action`, and `data-sound-url`. This is already a significant vocabulary. New
attributes must be listed in a `DATA_ATTRIBUTES.md` document before they are emitted.

### Client-Side Authorization Mistakes

Hiding or showing action buttons based on JavaScript-held user role information is a security
defect. The server must suppress the button HTML entirely if the action is not permitted for the
current user. JavaScript may optimise the display (e.g. hide a delete button after a successful
delete) but must never be the authority for whether an action is permitted.

### Schema-Driven Forms Becoming Impossible to Override

If `DynamicFormHelper::autoFields()` is the only way to render a Lemon form, templates that need
one non-standard field must either fork the entire form or hack the config. Ensure that
`autoFields()` can be called for a subset of fields, and that individual `renderField($name,
$options)` calls are always available as an escape hatch.

### Recursive Rendering Becoming Hard to Debug

Any helper that calls itself (or calls another helper that calls back) must have a depth limit
and clear error output when the limit is reached. Without this, a misconfigured `range_class`
that points to itself causes infinite recursion in production.

### Too Many Design Patterns Before There Is a Concrete Need

YAGNI (You Aren't Gonna Need It) applies strongly to design patterns. A Factory is useful when
there are at least three concrete types that need to be created interchangeably. A Registry is
useful when there are at least three independent registrants from different parts of the codebase.
A Director/Builder is useful when the construction sequence is genuinely complex and varies by
caller. Do not implement Abstract Factory, Composite, Chain of Responsibility, Decorator, or
Director in Phase 1 without a concrete current use case.

### Copilot/AI-Generated Code Expanding Scope Beyond Reviewable Limits

This report itself was generated by a Copilot agent. The risk of AI-assisted development is that
large volumes of plausible-looking code are produced faster than human reviewers can evaluate
them. Phase 1 must be small enough that a single developer can read every line in under an hour.
PRs that exceed this size should be split before review, regardless of how they were generated.

---

## 6. Design Pattern Evaluation

### Factory

**Useful for Phase 1?** Marginally.  
**Where:** `FieldFactoryHelper` already exists as a placeholder. A factory that maps
`['type' => 'text']`, `['type' => 'select']`, `['type' => 'date']` to the correct `FormHelper`
call is reasonable.  
**Boundary:** The factory must not accept RDF types directly. Map RDF types to generic types
upstream (in a service), then pass generic types to the factory.  
**Implement now or defer?** Defer unless `DynamicFormHelper` tests show concrete duplication that
a factory would eliminate. Do not build speculatively.

---

### Abstract Factory

**Useful for Phase 1?** No.  
**Where:** Would only be needed if there are two or more families of widgets (e.g. Bootstrap 5
and a hypothetical alternative). No evidence this is needed now.  
**Defer.**

---

### Decorator

**Useful for Phase 1?** Small-scope only.  
**Where:** Adding ARIA attributes or `data-deps` annotations to an existing button widget is a
decorator use case.  
**Boundary:** Decorators must not re-emit the entire element. They must accept and return a
consistent data structure, not an HTML string.  
**Defer** full Decorator pattern. Use a simple `$options` merge in the helper for Phase 1.

---

### Adapter

**Useful for Phase 1?** Yes, specifically for `LemonSchemaService` → generic field config.  
**Where:** A thin adapter that translates `LemonAttribute` metadata into a generic `presentationConfig` field definition. This exists informally in `DynamicFormHelper` already. Making it explicit as a method or small class would clarify the boundary.  
**Boundary:** The adapter lives in the domain layer, not in the generic UI toolkit.  
**Implement now** as a method on the schema service or a dedicated `LemonFieldConfigAdapter`
class, but only if `DynamicFormHelper` has concrete tests that exercise it. Otherwise defer.

---

### Composite

**Useful for Phase 1?** No.  
**Where:** Only relevant if rendering a recursive tree of UI components. Not a Phase 1 need.  
**Defer.**

---

### Chain of Responsibility

**Useful for Phase 1?** No.  
**Where:** Could be used for a config resolution chain (view config → file config → defaults).
`array_replace_recursive` already handles this adequately.  
**Defer.**

---

### Strategy

**Useful for Phase 1?** Yes, implicitly.  
**Where:** Column formatters in `DataTableHelper` (`'formatter' => 'date'`, `'formatter' =>
'boolean'`) are already a strategy pattern. The strategy is selected by string name, not by
class injection — that is acceptable for Phase 1.  
**Boundary:** Do not add a Strategy interface or DI container in Phase 1. String-keyed formatter
map in `$_defaultConfig` is sufficient.  
**Already partially implemented.** Keep the existing approach.

---

### Registry / Singleton Registry

**Useful for Phase 1?** Yes.  
**Where:** `ActionMenuRegistry` — a PHP class that maps action names to config arrays (label,
icon, URL template, HTTP method, confirmation). A matching JavaScript module reads the emitted
`data-action` attributes and resolves them.  
**Boundary:** The registry must not store user identity, request state, or authorization logic.
Those belong on the server at render time.  
**Implement in Phase 1.** This is the highest-value pattern for Phase 1 because it addresses a
concrete current pain: action button config is duplicated across every `presentationConfig` array.

---

### Template Method

**Useful for Phase 1?** Yes, conservatively.  
**Where:** `DataTableHelper::_renderTable()` is implicitly a Template Method — it calls
`_renderHeader`, `_renderRow`, `_renderActions` in sequence. Making this explicit (protected
methods that subclasses can override) is safe and useful.  
**Boundary:** Do not expose a public override API in Phase 1. Protected methods are enough.  
**Already partially implemented.** Keep the existing pattern.

---

### Director / Builder

**Useful for Phase 1?** No.  
**Where:** A `UiDirector` would orchestrate helper, JavaScript module, and config interactions.
This is speculative until Phase 1 components are stable enough to need orchestration.  
**Defer.** Specify the interface in documentation only. Do not implement.

---

## 7. Proposed Architecture Boundary

### Generic UI Toolkit

The generic layer must work independently of any linguistic or ontological domain. It should be
usable for a user management table, a file asset list, or a vocabulary index equally well.

**Belongs in the generic toolkit:**

- `ActionMenuRegistry` — action name → config mapping (label, icon, URL template, HTTP method,
  confirmation)
- `DataTableHelper` — table rendering from entity collection + `presentationConfig`
- Config defaults and merging conventions (`ConfigTrait`)
- Standard helper response packet (consistent JSON shape for AJAX responses)
- Bootstrap card, button, modal trigger, badge, accordion helpers
- `ModalLauncherHelper`
- Toast/notification utilities
- Formatters for primitive types (date, boolean, badge, truncated text)
- `DOMMutationBinder.js` registration API (`register(selector, handler)`)
- One `action-menu.js` module that reads `data-action` and resolves from a client-side registry

**Does not belong in the generic toolkit:**

- Any reference to `ontolex:`, `lexinfo:`, `rdf_class`, `domain_class`, or `range_class`
- `LemonSchemaService`, `RdfGraphService`, `LemonValidatorService`
- Field rendering that depends on RDF datatype or cardinality rules
- `DynamicFormHelper::autoFields()` (this is a domain-layer convenience, not a generic helper)
- Ontology import commands

---

### Lemon/OntoLex Domain Layer

The domain layer consumes the generic toolkit and adds linguistic and ontological knowledge.

**Belongs in the domain layer (separate plugin or clearly separated namespace):**

- `LemonSchemaService` and `RdfGraphService`
- Field config adapters that translate `LemonAttribute` metadata into `presentationConfig`
  fragments
- `DynamicFormHelper::autoFields()` (or a replacement that delegates field selection to an
  adapter)
- `LemonSchemaBehavior`, `LemonValidatorService`, `LemonComplianceService`
- Cardinality validation rules
- RDF class-aware column formatters (e.g. a column that links to an `ontolex:Form` record)
- Attribute-value panel helpers that understand Lemon property hierarchies
- Cluster table helpers that understand form/sense/entry relationships

### What Must Not Be Mixed

The generic toolkit must not import from the domain layer's namespace. The domain layer may
import from the generic toolkit. A PR that adds an `ontolex:` reference to `DataTableHelper` or
`ActionMenuRegistry` must be rejected at review.

This boundary is not merely organisational — it prevents the generic toolkit from becoming
untestable without a running RDF triplestore.

---

## 8. Recommended Phase 1 Scope

Phase 1 must be small enough to review in a single sitting and merge without touching existing
working templates.

### What Phase 1 Should Include

1. **Plugin skeleton** — `StenUiTools` (or an agreed name). `Plugin.php`, `composer.json` entry,
   namespace declaration, directory structure, and a `README.md` stub.

2. **Config defaults class** — A `StenUiDefaults` class (or constants file) that centralises the
   current scattered `$_defaultConfig` values: table CSS class, formatter icon HTML, default row
   actions. This replaces the duplicated arrays in `DataTableHelper` and `DynamicFormHelper`.

3. **Standard helper response packet** — A documented array shape (or lightweight value object)
   for AJAX responses: `['success' => bool, 'message' => string, 'row' => [...], 'errors' =>
   [...]]`. `ModalFormComponent` already returns ad-hoc JSON; Phase 1 makes this consistent.

4. **`ActionMenuRegistry`** — A PHP class that maps action name strings to config. A matching
   JavaScript object (`StenActionMenuRegistry`) that the client uses to resolve `data-action`
   buttons. The server registers default actions (`'view'`, `'edit'`, `'delete'`,
   `'view_modal'`); plugins may add custom actions.

5. **Minimal `StenDataTableHelper`** — A thin wrapper (or updated `DataTableHelper`) that reads
   actions from `ActionMenuRegistry` instead of from inline `rowActions` config. This reduces the
   `presentationConfig` schema surface.

6. **One `action-menu.js` module** — Reads `data-action` on buttons inside
   `.data-table-row-actions`, resolves label/icon/confirmation from `StenActionMenuRegistry`,
   handles click events for `delete` and `view_modal`. Replaces the inline handler in
   `DOMMutationBinder.js`. Registered via `DOMMutationBinder.register()` if that hook exists; if
   not, Phase 1 adds the `register()` API to `DOMMutationBinder.js`.

7. **Tests** — Unit tests for `ActionMenuRegistry` (PHP), unit tests for `StenDataTableHelper`
   (PHP), and QUnit or Jest tests for `action-menu.js`.

8. **Documentation** — `DATA_ATTRIBUTES.md` listing every `data-*` attribute emitted by Phase 1.
   Updated `README.md`. An implementation report in `docs/reports/`.

### What Phase 1 Must Not Include

- Templates migration or modification of existing working templates
- `DynamicFormHelper` refactor
- `UiDirector` or Builder pattern implementation
- Lemon/OntoLex field config adapters
- Recursive renderers
- Abstract Factory, Composite, Decorator, or Chain of Responsibility implementations
- jQuery removal (separate task, not Phase 1)
- Any change to `DOMMutationBinder.js` that is not strictly the `register()` API addition
- New AJAX endpoints or controller changes
- New database migrations or model changes

---

## 9. Suggested Implementation Sequence

Each step should produce a reviewable PR by itself.

1. **Create plugin skeleton only.** Directory structure, `Plugin.php`, `composer.json` entry,
   namespace, empty `README.md`. Verify the plugin loads. Stop.

2. **Add `StenUiDefaults` config class only.** Move the duplicated `$_defaultConfig` values from
   `DataTableHelper` and `DynamicFormHelper` into it. Update those helpers to reference it.
   Existing tests must still pass. Stop.

3. **Add standard helper response packet.** Document the array shape. Update
   `ModalFormComponent` to use it. Add a test. Stop.

4. **Add `ActionMenuRegistry` (PHP only).** Register the four default actions. Add a test for
   `getAction()` and `register()`. Stop.

5. **Add minimal tests for `StenDataTableHelper`.** Make the helper read `rowActions` from
   `ActionMenuRegistry`. Tests must cover the happy path and missing action graceful fallback.
   Stop.

6. **Add `DOMMutationBinder.register()` hook** (if not already present). Add a brief test that
   a handler registered via `register()` is called when a matching element is added to the DOM.
   Stop.

7. **Add `action-menu.js` module.** Implement click handling for `delete` and `view_modal`
   actions. Register via `DOMMutationBinder.register()`. Add JavaScript tests. Stop.

8. **Write `DATA_ATTRIBUTES.md` and update `README.md`.** Every attribute emitted in steps 1–7
   must be documented. Stop.

9. **Write implementation report.** Record what was built, what was deferred, and what the next
   recommended step is. Stop.

---

## 10. Quality Gates

Phase 1 is not acceptable for merge unless all of the following are true.

| Gate | Criterion |
|---|---|
| No mass migration | Zero existing working templates are modified |
| No deletion | No existing working PHP, JS, or template file is deleted |
| Tests pass | All existing tests pass; Phase 1 tests pass |
| No inline JavaScript | Helper methods do not emit `<script>` tags |
| No unsafe `innerHTML` | No `element.innerHTML = userSuppliedData` without sanitisation |
| No client-side-only validation | All validation also enforced on the server |
| No client-side-only authorization | All authorization also enforced on the server |
| No universal renderer | No helper claims to render "any" entity type |
| `data-*` attributes documented | Every new `data-*` attribute listed in `DATA_ATTRIBUTES.md` |
| Documented response packet | AJAX response shape documented and consistently used |
| Implementation report included | `docs/reports/` entry describing what was built |
| Boundary enforced | No `ontolex:`, `lemon:`, or RDF references in generic toolkit files |

---

## 11. Open Questions for Design Discussion

These questions should be answered by the development team before implementation begins.

### Plugin Name and Ownership

- What is the plugin named? `StenUiTools`, `StenKit`, `BaseStenUi`, or another name?
- Who owns the plugin? Is it a standalone Packagist package or bundled in this repository?
- Does the plugin replace `cakephp-lemon-tools` or complement it?

### Authorization Integration

- How does `ActionMenuRegistry` know which actions to emit for the current user?
- Should action config include a `'permission'` key that the helper checks against ACL?
- Or should the template suppress button HTML before calling the helper?

### Multiple Tables Per Page

- `DOMMutationBinder.js` uses `data-datatable-name` to distinguish tables. Can two tables on the
  same page have different `ActionMenuRegistry` configurations?
- Is there a need for a page-level registry override, or is the global registry enough?

### Named Action Menu Presets

- Should `ActionMenuRegistry` support named presets (e.g. `'readonly'` → view only,
  `'full'` → view/edit/delete)?
- Or should `presentationConfig['rowActions']` remain the declaration point?

### jQuery Removal

- Is removing jQuery (used in `bindModalFormSubmit`) a Phase 1 task or a separate initiative?
- The `plugins/cakephp-dom-mutation-binder-js-main/DOMMutationBinder.js` still contains jQuery
  calls. The production `webroot/js/DOMMutationBinder.js` appears to have migrated away. Is the
  plugin copy authoritative or a backup?

### Lemon/OntoLex Validation — Same Plugin or Separate?

- Should `LemonSchemaBehavior` and `LemonValidatorService` remain in `cakephp-lemon-tools` or
  move to a new plugin that depends on the generic toolkit?
- If they stay in `cakephp-lemon-tools`, what prevents the generic toolkit from accidentally
  depending on it?

### DOMMutationBinder Inference Limits

- How much inference should `DOMMutationBinder.js` be allowed to do from `data-*` attributes?
- The current `:id`/`:model`/`:context` URL template resolution is reasonable. Is adding URL
  generation from route names acceptable, or does that belong on the server?
- Should there be a documented list of what `checkDependencies` recognises?

### UiDirector — Phase 1 or Later?

- The problem statement mentions a `UiDirector` orchestration layer. Should Phase 1 define its
  interface in a design document, or defer the question entirely?
- Recommendation: defer entirely. A Director is only valuable once the components it would direct
  are stable. Specifying it now introduces premature constraints.

### Backup Files

- `DynamicFormHelperBUJul12-pm2025.php` and similar backup files should be removed or moved to
  a `/tmp` or `archive/` directory. Leaving them in the source tree creates confusion about which
  file is canonical. This is not a Phase 1 task but should be addressed before the first Phase 1
  PR is opened.

---

## 12. Final Recommendation

### What to Build First

1. Plugin skeleton + config defaults class
2. Standard helper response packet
3. `ActionMenuRegistry` (PHP + JavaScript)
4. `StenDataTableHelper` reading from registry
5. Tests and `DATA_ATTRIBUTES.md`

This is enough for one small, reviewable PR series. The result will be a concrete, working
reduction in duplication without touching any existing template.

### What to Postpone

- `DynamicFormHelper` refactor — needs its own design discussion about the field override API
- `UiDirector` / Builder — defer until Phase 1 components are stable
- Lemon/OntoLex field config adapters — domain layer; out of scope for generic toolkit Phase 1
- jQuery removal — valuable but a separate initiative; do not block Phase 1 on it
- Composite, Abstract Factory, Decorator, Chain of Responsibility patterns — no concrete need
  demonstrated yet
- Recursive renderers — not needed until a tree-structured view is being built

### What to Avoid Entirely

- A universal renderer for "any" entity type
- Client-side authorization or client-side-only validation
- `data-*` attributes without a written spec
- AI-generated PRs that exceed one hour of human review time
- Merging backup files (`*BU*.php`) into the active source tree
- Adding Lemon/OntoLex dependencies to the generic UI toolkit

### What Requires Human Design Discussion Before Coding

- Plugin name and repository location
- Authorization model for `ActionMenuRegistry`
- Whether the domain validation layer stays in `cakephp-lemon-tools` or moves
- The exact interface for the `DOMMutationBinder.register()` API (selector string, callback
  signature, options)
- Whether Phase 1 also includes a `DOMMutationBinder.js` decomposition or defers that

---

*This report was produced by a Copilot research agent. All recommendations are advisory. Human
reviewers should verify assumptions about the current codebase state before acting on this
report.*
