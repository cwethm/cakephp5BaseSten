# LemonTools UI/UX and Presentation Infrastructure Plan

**Status:** Revised canonical planning document
**Target:** CakePHP 5.x
**Module name:** `LemonTools` during transition; consider renaming to `StenPresentation` after dependent plugins migrate
**Primary purpose:** STEN-wide, domain-neutral presentation and browser interaction infrastructure

---

## 1. Executive Decision

`LemonTools` should become the STEN-wide UI/UX and presentation-infrastructure plugin.

It should define how data is:

- described for presentation;
- normalized into stable presentation contracts;
- rendered as tables, cards, lists, accordions, forms, modals, badges, and feedback elements;
- enhanced through declarative `data-*` attributes;
- updated through safe AJAX and fragment-replacement workflows;
- rebound after dynamic DOM insertion;
- tested for rendering, form fidelity, accessibility, and interaction behaviour.

It should **not** define what OntoLex, Lemon, LexInfo, RDF, dictionary entries, media assets, or user-management records mean.

Those responsibilities belong to other modules:

| Module | Responsibility |
|---|---|
| `LemonTools` / future `StenPresentation` | Generic presentation configuration, rendering, modal shells, AJAX UI conventions, DOM binding, feedback, and reusable interaction patterns |
| `LemonInterop` | Ontology registries, semantic field definitions, RDF mapping, RDF import/export, RDF validation, semantic constraints, and CakePHP-to-RDF adapters |
| `LanguageDictionary` | Languages, dictionaries, lexical entries, forms, representations, senses, definitions, examples, relations, search, editorial workflow, and domain templates |
| `DigitalAssetManager` | Assets, versions, storage, previews, attachment lifecycle, upload processing, and media-domain authorization |
| `Usermgmt` | Users, roles, permissions, authentication-facing UI, and user-domain actions |

The presentation module may render definitions, options, validation findings, and action specifications supplied by these modules. It must not discover or calculate their domain meaning itself.

---

## 2. Why the Current Plan Must Change

The existing planning material combines three different systems:

1. reusable presentation infrastructure;
2. Lemon/RDF semantic interoperability;
3. domain-specific dictionary and asset-management interfaces.

That combination has produced direct dependencies such as:

- presentation helpers querying `LanguageDictionary` tables;
- `DynamicFormHelper` consulting Lemon schema services;
- RDF services living beside table-rendering helpers;
- asset fetchers and media-specific helpers living in a generic UI plugin;
- modal controllers accepting model information rather than receiving a safe, prepared modal definition;
- presentation configuration carrying both display instructions and semantic model rules.

These dependencies prevent the UI toolkit from being independently reusable and make the execution path difficult to test.

The revised architecture establishes this rule:

> Domain and semantic modules prepare typed presentation specifications. LemonTools validates and renders those specifications without interpreting the underlying business domain.

---

## 3. Scope of LemonTools

### 3.1 In Scope

LemonTools owns:

- immutable presentation-configuration contracts;
- configuration defaults, loading, normalization, validation, and compatibility warnings;
- table, card, list, accordion, field, modal, toast, loading, and validation-summary renderers;
- generic value extraction from entities, arrays, DTOs, and other iterable data;
- formatter and widget registries;
- generic row-action and bulk-action presentation;
- safe URL-template resolution from supplied values;
- generic modal and AJAX response envelopes;
- declarative DOM behaviour conventions;
- `DOMMutationBinder` and its generic feature bindings;
- AJAX form submission, pagination, filtering-state synchronization, and fragment replacement;
- filter-token presentation and removal behaviour;
- progressive enhancement and non-JavaScript fallbacks;
- accessibility, escaping, and frontend state conventions;
- testing utilities for form contracts and presentation contracts;
- extension interfaces through which other plugins provide formatters, widgets, options, actions, and presentation profiles.

### 3.2 Out of Scope

LemonTools does not own:

- ontology tables or Lemon-model definition tables;
- RDF graphs, triples, namespaces, classes, predicates, domains, or ranges;
- RDF import, export, validation, or compliance decisions;
- LexInfo option discovery;
- semantic cardinality or domain/range enforcement;
- lexical-entry, form, sense, definition, or translation rules;
- database querying or search-query construction;
- authorization decisions;
- asset storage, upload processing, thumbnail generation, or media ownership;
- arbitrary ORM model loading from user-controlled request values;
- domain-specific controllers or complete domain editing pages;
- domain-specific category trees unless implemented as a generic tree renderer receiving prepared nodes;
- persistence of PresentationConfig records during the initial phases.

### 3.3 No Required Database Tables

The UI/UX module should initially have no application-domain tables.

Presentation definitions should come from:

- PHP configuration files;
- immutable configuration objects;
- provider classes in consuming plugins;
- controller-prepared runtime context;
- explicit helper arguments.

A database-backed presentation editor can be considered later as an optional package. It must not be required for the core rendering pipeline.

---

## 4. Dependency Rules

The dependency direction must remain one-way:

```text
LanguageDictionary ─┬─> LemonTools
                    ├─> LemonInterop
                    └─> DigitalAssetManager

LemonInterop ────────> shared CakePHP/framework contracts only
LemonTools ──────────> shared CakePHP/framework contracts only
DigitalAssetManager ─> LemonTools only for optional presentation extensions
```

Hard rules:

- LemonTools must not import `LanguageDictionary\...`.
- LemonTools must not import `LemonInterop\...`.
- LemonTools must not import RDF libraries.
- LemonInterop must not import LemonTools helpers, Bootstrap classes, templates, or JavaScript modules.
- A consuming plugin may register presentation extensions with LemonTools.
- A consuming plugin may translate LemonInterop semantic definitions into LemonTools presentation specifications.
- LemonTools receives already-authorized actions and already-filtered options. It does not determine whether the user is allowed to use them.

Architecture tests should enforce these namespace boundaries.

---

## 5. Current Code Ownership and Required Changes

The following map is based on the current LemonTools source and the responsibilities described in the existing planning documents.

### 5.1 Retain and Refactor in LemonTools

| Current class | Revised responsibility |
|---|---|
| `TableConfigLoader` | Rename to `PresentationConfigLoader`; load config sources, then return a normalized immutable object |
| `DataPresentationBehavior` | Retain only if it exposes generic presentation profiles; otherwise replace with `PresentationConfigProviderInterface` |
| `DataTableHelper` | Orchestrate rendering only |
| `DataAccordionListHelper` | Render generic accordion/list specifications |
| `RowRendererHelper` | Render normalized rows; no model lookup |
| `DataFormatterTrait` | Replace progressively with a formatter registry and formatter classes |
| `DynamicFormHelper` | Render prepared `FieldPresentationSpec` objects; remove schema and option discovery |
| `FieldFactoryHelper` | Render repeatable-field controls and server-fragment triggers |
| `ModalLauncherHelper` | Render declarative modal triggers |
| `ModalFormComponent` | Shape generic modal/fragment responses; do not perform arbitrary model persistence |
| `ModalController` | Restrict to registered modal definitions or remove in favour of domain-owned endpoints |
| `ToastManagerHelper` | Render generic feedback |
| `ToastManagerJSHelper` | Prefer declarative markup/events; retain compatibility wrapper temporarily |
| `ValidationFeedbackHelper` | Render accessible server-side and client-enhanced validation feedback |
| `PluginHelperLoaderTrait` | Retain only where CakePHP helper registration genuinely requires it |
| `ConfigTrait` | Consolidate duplicate copies and delegate to the config loader |
| `LemonToolsPlugin` | Register UI services, helpers, assets, optional generic routes, and extension registries |

### 5.2 Move to LemonInterop

| Current class | Reason |
|---|---|
| `LemonComplianceService` | Semantic validation |
| `LemonExporterService` | RDF serialization |
| `LemonMappingService` | Semantic model mapping |
| `LemonRelationshipService` | Semantic relationship rules |
| `LemonSchemaService` | Ontology/schema interpretation |
| `LemonSchemaBehavior` | Semantic persistence and validation |
| `ComplianceCommand` | Semantic CLI concern |
| `FixReportCommand` | Semantic compliance concern |
| `MappingValidatorCommand` | Mapping validation |
| `RelationshipCommand` | Semantic relationship processing |
| `ValidateOneCommand` | Semantic validation |

The semantic classes should be redesigned around LemonInterop interfaces instead of merely changing namespaces.

### 5.3 Move to DigitalAssetManager or a DAM Extension Package

| Current class | Revised location |
|---|---|
| `AssetFetcherService` | DigitalAssetManager service layer |
| `CoverAssetSelectorHelper` | DigitalAssetManager presentation extension |
| `MediaAttachmentHelper` | DigitalAssetManager presentation extension |

LemonTools may retain generic formatters such as `image`, `audio`, `fileLink`, and `mediaPreview`, but these formatters must consume prepared URLs and metadata. They must not query or mutate asset records.

### 5.4 Move to Domain Plugins or Generalize

| Current class | Decision |
|---|---|
| `CategoryTreeHelper` | Keep only if converted into a generic tree renderer; otherwise move to LanguageDictionary |
| lexical-entry cards and form accordions | LanguageDictionary |
| dictionary-specific modal definitions | LanguageDictionary |
| user-specific action menus | Usermgmt |
| asset browsers and upload modals | DigitalAssetManager |

### 5.5 Repository Cleanup

Remove:

- `.DS_Store`;
- `._*` AppleDouble files;
- backup files such as `BU_*`;
- duplicate `ConfigTrait` copies;
- dead commented implementations once replacements are tested.

Add repository checks that fail when platform artifacts or duplicate class definitions are committed.

---

## 6. Core Design Principles

### 6.1 Maximum Responsibility Rule

Each class should have one primary responsibility.

For `DataTableHelper`, the rule is especially strict:

> `DataTableHelper` may coordinate normalized configuration, value access, formatters, and renderers. It may not contain business rules, authorization, database access, semantic interpretation, JavaScript procedures, or mutable configuration composition.

### 6.2 Normalize Once, Render Many

Configuration must be normalized before rendering begins.

```text
Raw configuration sources
        ↓
PresentationConfigLoader
        ↓
PresentationConfigMerger
        ↓
PresentationConfigNormalizer
        ↓
PresentationConfigValidator
        ↓
Immutable TablePresentationConfig
        ↓
Renderer
```

The normalized object must not be modified during row rendering.

### 6.3 Server Authority, Client Enhancement

The server remains authoritative for:

- field names;
- URLs;
- labels;
- allowed actions;
- option lists;
- validation messages;
- rendered replacement fragments.

JavaScript enhances interaction but does not reproduce domain validation or build domain-specific HTML from scratch.

### 6.4 Progressive Enhancement

Every important workflow must have a non-JavaScript fallback:

- search forms can submit normally;
- pagination links remain valid links;
- modal actions may link to full-page forms;
- validation errors render server-side;
- row actions use real URLs and valid HTTP-method controls.

### 6.5 Data-Source Neutrality

Collection rendering must not assume CakePHP ORM entities.

Supported inputs should include:

- `ResultSetInterface`;
- arrays of entities;
- arrays of arrays;
- DTOs;
- generators;
- paginated collections;
- prepared API result objects.

ORM-specific convenience may be provided by adapters, not embedded in the core renderer.

---

## 7. PresentationConfig System

### 7.1 Canonical Objects

Introduce immutable value objects:

```text
PresentationConfig
├── TablePresentationConfig
├── CardPresentationConfig
├── ListPresentationConfig
├── AccordionPresentationConfig
├── FieldPresentationSpec
├── ActionPresentationSpec
├── FilterPresentationSpec
├── PaginationPresentationSpec
├── AjaxPresentationSpec
└── FeedbackPresentationSpec
```

Arrays may remain the authoring format during migration, but all renderers receive normalized objects.

### 7.2 Configuration Sources and Precedence

Recommended precedence, from lowest to highest:

1. LemonTools defaults;
2. application/plugin profile file;
3. consuming plugin’s `PresentationConfigProviderInterface`;
4. controller/runtime context;
5. explicit helper-call overrides.

Entity classes should not be the primary home of presentation configuration. Entities represent records and row-level behaviour; presentation profiles belong in dedicated providers.

### 7.3 TablePresentationConfig

A table definition should cover:

```php
[
    'id' => 'lexical-entries-table',
    'componentKey' => 'lexical-entries',
    'classes' => ['table', 'table-striped'],
    'columns' => [
        'display_label' => [
            'label' => 'Entry',
            'valuePath' => 'display_label',
            'formatter' => 'text',
            'sortable' => true,
            'sortField' => 'LexicalEntries.name',
        ],
    ],
    'selection' => [
        'enabled' => true,
        'valuePath' => 'id',
    ],
    'rowActions' => [],
    'bulkActions' => [],
    'pagination' => [
        'enabled' => true,
        'ajax' => true,
    ],
    'ajax' => [
        'refreshTarget' => '#lexical-entries-results',
        'historyMode' => 'replace',
    ],
    'emptyState' => [
        'message' => 'No records found.',
    ],
]
```

The config must not contain executable closures in portable profiles. Custom behaviour should use registered service identifiers.

### 7.4 Validation and Compatibility Warnings

The validator should distinguish:

- **error:** cannot normalize or safely render;
- **compatibility warning:** legacy key was accepted and translated;
- **deprecation warning:** supported temporarily but scheduled for removal;
- **information:** default was applied.

Examples:

- unknown formatter;
- duplicate column key;
- action missing URL;
- `ajax=true` without a refresh target;
- sortable column without an allowed sort field;
- legacy `model` key translated to `componentKey`;
- unsafe raw HTML requested without a trusted formatter.

### 7.5 Configuration Immutability

Do not allow helpers to append columns, change formatter names, or inject actions while iterating.

Context-sensitive changes must happen before normalization:

```php
$config = $provider->forContext($context);
$config = $loader->mergeRuntimeOverrides($config, $runtimeOverrides);
$normalized = $normalizer->normalize($config);
```

---

## 8. Rendering Pipeline

### 8.1 Value Access

Introduce:

```php
interface ValueAccessorInterface
{
    public function supports(mixed $row): bool;
    public function get(mixed $row, string $path, mixed $default = null): mixed;
}
```

Provide accessors for:

- CakePHP entities;
- arrays;
- objects/DTOs;
- optional custom adapters.

This prevents `DataTableHelper` from assuming entity property access.

### 8.2 Formatter Registry

Replace switch-heavy formatter logic with:

```php
interface FormatterInterface
{
    public function name(): string;
    public function format(mixed $value, FormatterContext $context): string;
}
```

Minimum registry:

- text;
- escaped multiline text;
- number;
- boolean;
- date;
- datetime;
- badge;
- link;
- email;
- image preview from prepared URL;
- audio control from prepared URL;
- template/element formatter through an allowlisted element name.

All formatter output is escaped by default. A formatter that returns trusted HTML must be explicitly registered as such.

### 8.3 Action Rendering

Action definitions contain presentation and transport details only:

```php
[
    'label' => 'Edit',
    'url' => ['plugin' => 'Example', 'controller' => 'Items', 'action' => 'edit', ':id'],
    'method' => 'GET',
    'mode' => 'modal',
    'icon' => 'pencil',
    'confirm' => null,
]
```

Authorization is resolved before the action reaches the helper. Hidden/disabled action state is provided by the consumer.

### 8.4 Alternative Presentations

Tables, cards, lists, and accordions should share:

- value access;
- formatter registry;
- action specifications;
- feedback;
- AJAX conventions;
- accessibility utilities.

They should not share a single oversized renderer. Each presentation type gets a focused renderer.

---

## 9. Dynamic Forms

### 9.1 Revised DynamicFormHelper

`DynamicFormHelper` becomes a pure renderer of prepared field specifications.

It may:

- render CakePHP FormHelper controls;
- choose a registered widget by `widget` name;
- apply labels, help text, required state, and validation errors;
- render repeatable-field triggers;
- add declarative attributes for dependent options;
- preserve submitted values.

It may not:

- load ontology tables;
- query `LexinfoValues`;
- inspect RDF domain/range;
- determine semantic cardinality;
- load arbitrary model tables;
- decide which property is valid for a domain entity.

### 9.2 FieldPresentationSpec

```php
new FieldPresentationSpec(
    path: 'ontology_term_id',
    label: 'Grammatical number',
    widget: 'select',
    options: [
        41 => 'Singular',
        42 => 'Plural',
    ],
    required: false,
    multiple: false,
    help: 'Select the grammatical number.',
    attributes: [
        'data-sten-component' => 'dependent-field',
    ],
);
```

LemonInterop or a domain plugin may create this specification. LemonTools only renders it.

### 9.3 Widget Registry

Initial widgets:

- text;
- textarea;
- select;
- multi-select;
- checkbox;
- radio;
- date;
- datetime;
- numeric;
- autocomplete shell;
- token list;
- repeatable-row launcher;
- file/asset-picker launcher supplied by an extension.

Widgets are registered through service IDs, not hard-coded plugin checks.

---

## 10. Modal and Fragment Architecture

### 10.1 Domain-Owned Persistence

The safest default is:

- domain controller loads and authorizes the entity;
- domain controller patches and saves;
- domain controller asks LemonTools for a standard modal response;
- LemonTools supplies the modal shell, response envelope, and client behaviour.

`ModalFormComponent` should not receive a user-controlled model alias and call `TableRegistry` to save it.

### 10.2 Generic Modal Registry

A generic modal endpoint may remain only when definitions are allowlisted:

```php
$registry->register('language-dictionary.form.add', FormModalDefinition::class);
```

A request supplies the registered key and route context, never an arbitrary PHP class or table alias.

### 10.3 Standard Response Envelope

```json
{
  "success": true,
  "message": "Saved successfully.",
  "fragments": [
    {
      "target": "#form-row-42",
      "mode": "replace",
      "html": "<tr id=\"form-row-42\">...</tr>"
    }
  ],
  "state": {
    "closeModal": true,
    "focusTarget": "#form-row-42"
  }
}
```

Validation failure:

```json
{
  "success": false,
  "message": "Please correct the highlighted fields.",
  "fragments": [
    {
      "target": "#dynamic-modal-body",
      "mode": "replace",
      "html": "<form>...</form>"
    }
  ],
  "errors": {
    "value": ["This field is required."]
  }
}
```

The fragment may also be returned as HTML when a consumer chooses a simpler contract. A single endpoint must not unpredictably switch formats.

---

## 11. DOMMutationBinder

### 11.1 Responsibility

`DOMMutationBinder` is the generic client-side behaviour coordinator.

It should:

- scan initial markup;
- observe added DOM nodes;
- bind each component idempotently;
- attach delegated event handlers where possible;
- dispatch stable custom events;
- submit forms through AJAX when declared;
- replace server-rendered fragments;
- initialize Bootstrap components;
- preserve focus and accessibility state;
- avoid domain-specific entity logic.

### 11.2 Canonical Attribute Schema

Adopt a consistent prefix:

```html
data-sten-component="data-table"
data-sten-key="lexical-entries"
data-sten-form="#lexical-entry-search"
data-sten-refresh-target="#lexical-entry-results"
data-sten-token-target="#lexical-entry-filter-tokens"
data-sten-endpoint="/language-dictionary/lexical-entries"
data-sten-mode="replace"
```

During migration, support aliases:

```text
data-datatable
data-data-table-name
data-ajax-submit
data-token-container
data-pagination-container
```

Compatibility support should emit development warnings where practical.

### 11.3 Binding Modules

Split the binder into modules:

```text
webroot/js/
├── DOMMutationBinder.js
├── core/
│   ├── ComponentRegistry.js
│   ├── CsrfTokenProvider.js
│   ├── FragmentUpdater.js
│   └── RequestState.js
└── bindings/
    ├── AjaxFormBinding.js
    ├── PaginationBinding.js
    ├── DataTableBinding.js
    ├── BulkActionBinding.js
    ├── RowActionBinding.js
    ├── ModalBinding.js
    ├── DependentFieldBinding.js
    ├── FilterTokenBinding.js
    ├── AudioPreviewBinding.js
    └── ValidationFocusBinding.js
```

`DOMMutationBinder` should register and coordinate these modules rather than contain every procedure in one class.

### 11.4 Idempotency

Every binding must be safe to run more than once.

Use a component instance registry or a binding marker. Do not rely on one global `data-binder-attached` flag when an element may require several independent bindings.

Example:

```text
data-sten-bound="modal ajax-form validation"
```

or an internal `WeakMap<Element, Set<string>>`.

### 11.5 Custom Events

Canonical events:

```text
sten:component:bound
sten:request:start
sten:request:success
sten:request:error
sten:fragment:beforeReplace
sten:fragment:replaced
sten:modal:opened
sten:modal:saved
sten:table:selectionChanged
sten:table:bulkAction
sten:filter:removeRequested
sten:filter:changed
```

Legacy `lemon:*` events can be supported temporarily through an event bridge.

---

## 12. AJAX, Pagination, and Search UI

### 12.1 Separation from Search Logic

LemonTools manages:

- form submission;
- URL/history synchronization;
- loading state;
- fragment replacement;
- pagination controls;
- filter-token display.

The consuming module manages:

- request-option normalization;
- finder/service logic;
- allowed sort fields;
- query construction;
- pagination configuration;
- result projections.

### 12.2 Request Rules

- GET should be preferred for read-only search and pagination.
- POST/PATCH/DELETE requests include the CSRF header.
- `FormData` should be used for forms, especially when files may be present.
- Pagination values must be normalized server-side; HTML form values arrive as strings.
- The binder must not assume result rows are ORM entities.

### 12.3 Search State

A table instance should have one `componentKey` that links:

- search form;
- results wrapper;
- table;
- paginator;
- active-filter panel;
- loading indicator.

No component should locate its target only by using a database table name. Multiple presentations of the same model may exist on one page.

### 12.4 Fragment Replacement

Prefer replacing the whole results component:

```html
<section id="lexical-entry-results"
         data-sten-component="collection-results"
         data-sten-key="lexical-entries">
    <!-- table + paginator + summary -->
</section>
```

Replacing only `<tbody>` can leave the paginator, result count, empty state, sort indicators, tokens, and bulk-action state stale.

---

## 13. Filter Tokens

### 13.1 Presentation Metadata Is Separate from Search Defaults

Do not place token-removal instructions inside a controller’s `getDefaultSearchOptions()` array.

Use separate presentation metadata:

```php
'filters' => [
    'media' => [
        'label' => 'Media',
        'default' => 'all',
        'token' => [
            'removalPolicy' => 'children_first',
        ],
    ],
]
```

The search service owns default query values. LemonTools owns labels and interaction policy.

### 13.2 Removal Policies

Supported policies:

| Policy | Behaviour |
|---|---|
| `value` | Remove/reset only this value |
| `children_first` | Parent cannot be removed while children remain |
| `confirm_descendants` | Show all descendants and require explicit confirmation |
| `cascade` | Remove parent and descendants without an additional prompt |
| `locked` | Display-only; cannot be removed from the token panel |
| `custom` | Dispatch an event to a registered consumer handler |

### 13.3 Nested Tokens

Nested filters should render as grouped fieldsets or nested token groups with:

- a parent label;
- child labels and values;
- clear removal controls;
- accessible button text;
- a count of active descendants;
- an explanation when the parent cannot yet be removed.

The token system updates the related form controls, then submits the form through the standard collection-refresh path. It must not directly modify result rows.

---

## 14. Security

The module must provide secure defaults but not replace domain authorization.

Required protections:

- all output escaped unless produced by a trusted formatter;
- CSRF header support for unsafe HTTP methods;
- FormProtection-compatible server-rendered forms;
- no arbitrary model/table/class names accepted from request parameters;
- no arbitrary element/template paths;
- allowlisted formatter, widget, modal-definition, and action-handler identifiers;
- allowed sort fields supplied by the consumer;
- action URLs generated server-side;
- child/parent ownership validated by domain controllers;
- no raw JavaScript callbacks in configuration;
- no authorization inferred from hidden form fields or `data-*` attributes.

---

## 15. Accessibility and UX Standards

All components should meet these minimums:

- real `<button>` elements for actions;
- labels associated with form controls;
- visible and screen-reader text for icon-only actions;
- keyboard-operable modals, menus, accordions, and pagination;
- `aria-live` status region for AJAX updates;
- focus moved to the first validation error after failed submission;
- focus restored or moved to the updated row after modal save;
- loading state announced and not communicated by colour alone;
- table headers use correct scope;
- empty state and result counts are announced;
- reduced-motion preference respected;
- destructive actions require explicit wording.

---

## 16. Proposed Folder Structure

```text
plugins/LemonTools/
├── config/
│   ├── presentation.php
│   └── migrations/                 # empty unless optional persistence is added later
├── src/
│   ├── Contract/
│   │   ├── PresentationConfigProviderInterface.php
│   │   ├── FormatterInterface.php
│   │   ├── WidgetInterface.php
│   │   ├── ValueAccessorInterface.php
│   │   └── ModalDefinitionInterface.php
│   ├── Presentation/
│   │   ├── Config/
│   │   │   ├── PresentationConfigLoader.php
│   │   │   ├── PresentationConfigMerger.php
│   │   │   ├── PresentationConfigNormalizer.php
│   │   │   ├── PresentationConfigValidator.php
│   │   │   └── CompatibilityWarning.php
│   │   ├── TablePresentationConfig.php
│   │   ├── FieldPresentationSpec.php
│   │   ├── ActionPresentationSpec.php
│   │   └── FilterPresentationSpec.php
│   ├── Formatter/
│   │   ├── FormatterRegistry.php
│   │   ├── TextFormatter.php
│   │   ├── DateTimeFormatter.php
│   │   ├── BadgeFormatter.php
│   │   ├── LinkFormatter.php
│   │   ├── ImageFormatter.php
│   │   └── AudioFormatter.php
│   ├── Widget/
│   │   ├── WidgetRegistry.php
│   │   └── ...
│   ├── ValueAccess/
│   │   ├── ValueAccessorRegistry.php
│   │   ├── EntityValueAccessor.php
│   │   ├── ArrayValueAccessor.php
│   │   └── ObjectValueAccessor.php
│   ├── Controller/
│   │   ├── AppController.php
│   │   └── ModalController.php     # optional, registry-backed only
│   ├── Controller/Component/
│   │   └── ModalFormComponent.php
│   ├── View/Helper/
│   │   ├── DataTableHelper.php
│   │   ├── DataCardHelper.php
│   │   ├── DataAccordionHelper.php
│   │   ├── DynamicFormHelper.php
│   │   ├── FieldFactoryHelper.php
│   │   ├── ModalLauncherHelper.php
│   │   ├── ToastManagerHelper.php
│   │   └── ValidationFeedbackHelper.php
│   └── LemonToolsPlugin.php
├── templates/
│   ├── element/
│   │   ├── modal_shell.php
│   │   ├── validation_summary.php
│   │   ├── filter_tokens.php
│   │   └── collection_empty_state.php
│   └── layout/
│       └── ajax.php
├── webroot/
│   ├── js/
│   │   ├── DOMMutationBinder.js
│   │   ├── core/
│   │   └── bindings/
│   └── css/
│       └── lemon-tools.css
└── tests/
    ├── TestCase/
    ├── Fixture/
    └── js/
```

---

## 17. Testing Strategy

### 17.1 Configuration Tests

- defaults are applied;
- precedence is deterministic;
- input arrays are not mutated;
- normalized objects are immutable;
- unknown keys produce warnings;
- invalid formatter/widget/action identifiers fail safely;
- legacy config keys map correctly;
- serialization/debug output is stable.

### 17.2 Helper and Renderer Tests

- expected semantic HTML is rendered;
- values are escaped;
- nested value paths work for entities, arrays, and DTOs;
- missing values use configured fallbacks;
- formatter lookup is deterministic;
- action URLs resolve placeholders safely;
- no nested forms are generated;
- card save buttons belong to the correct form;
- related-entity accordions do not leak inputs into parent forms;
- accessibility attributes are present.

### 17.3 Modal and Form Contract Tests

- each modal contains exactly one form;
- form action and method are correct;
- expected field names are present;
- forbidden fields are absent;
- submitted values survive validation failure;
- fragment envelopes follow the contract;
- arbitrary model aliases are rejected;
- FormProtection and CSRF behaviour are compatible.

### 17.4 JavaScript Tests

- dynamically inserted components are bound once;
- multiple bindings can coexist on one element;
- pagination refreshes the correct component instance;
- AJAX forms include CSRF headers for unsafe methods;
- full result components are replaced;
- binder reprocesses replacement fragments;
- validation failure keeps the modal open;
- focus is restored correctly;
- filter-token removal updates the form and refreshes results;
- nested token removal policies work;
- double submission is prevented;
- network and malformed-response failures produce accessible feedback.

### 17.5 Architecture Tests

Fail the build when:

- LemonTools imports LanguageDictionary or LemonInterop namespaces;
- LemonTools imports RDF libraries;
- LemonInterop imports LemonTools view classes;
- a helper calls `TableRegistry` or `FactoryLocator`;
- a renderer performs authorization;
- a presentation config contains an unregistered executable callback.

---

## 18. Implementation Roadmap

### Phase 0 — Split and Stabilize

- create the LemonInterop plugin;
- move semantic services, behaviour, and commands out of LemonTools;
- move asset-specific services/helpers to DigitalAssetManager;
- remove direct LanguageDictionary imports;
- add architecture boundary tests;
- preserve compatibility aliases where migration requires them.

**Exit criterion:** LemonTools loads and its core tests run without LanguageDictionary, LemonInterop, or DigitalAssetManager installed.

### Phase 1 — Minimum Safe PresentationConfig Slice

Implement only:

- config contract;
- defaults;
- loader;
- deterministic merge;
- normalizer;
- validator;
- compatibility warnings;
- immutable normalized config;
- value-access registry;
- minimal formatter registry;
- one migrated DataTable example.

Enforce the Maximum Responsibility Rule on `DataTableHelper`.

Defer:

- action-menu JavaScript;
- authorization integration;
- runtime schema generation;
- RDF-driven UI;
- builder DSL;
- database-backed config;
- complex filter-token trees.

**Exit criterion:** tests pass for defaults, validation, warnings, formatter lookup, value extraction, escaping, and the migrated example.

### Phase 2 — Table Actions and Generic Modal Contract

- row and bulk action specifications;
- modal launcher;
- registry-backed generic modal shell;
- fragment response factory;
- server-rendered replacement rows;
- validation summary;
- CSRF and FormProtection integration.

**Exit criterion:** create/edit modal examples work with and without JavaScript and cannot access unregistered models.

### Phase 3 — DOM Binder and AJAX Collections

- split binder into modules;
- standardize `data-sten-*`;
- maintain temporary legacy aliases;
- AJAX search and pagination;
- whole-component fragment replacement;
- loading and error states;
- browser history synchronization;
- filter tokens and simple removal policies.

**Exit criterion:** two independent tables using the same model can coexist and refresh independently.

### Phase 4 — Alternative Presentations and Advanced Widgets

- cards;
- lists;
- accordions;
- repeatable row fragments;
- dependent fields;
- autocomplete shell;
- nested filter-token policies;
- extension registration for DAM and LemonInterop consumers.

### Phase 5 — Hardening and Optional Rename

- accessibility audit;
- performance profiling;
- documentation and examples;
- deprecation removal;
- rename LemonTools to `StenPresentation` if migration cost is acceptable;
- optional compatibility package retaining old helper aliases.

---

## 19. Documentation Deliverables

The plugin documentation should contain:

1. purpose and non-goals;
2. dependency rules;
3. PresentationConfig schema reference;
4. config loading and precedence;
5. formatter and widget registration;
6. helper examples;
7. modal and fragment response contract;
8. `data-sten-*` attribute reference;
9. DOM event reference;
10. progressive-enhancement examples;
11. extension guide for LanguageDictionary, DigitalAssetManager, and LemonInterop;
12. testing recipes;
13. migration guide from legacy LemonTools keys and `lemon:*` events.

Historic design discussions should be retained as project logs, not mixed into the canonical specification.

---

## 20. Acceptance Criteria for the UI/UX Module

The revised module is successful when:

- it can render a configured table from entities, arrays, and DTOs;
- it has no semantic or domain-plugin dependency;
- all configuration is normalized and validated before rendering;
- helpers do not query database tables;
- consumers can register formatters and widgets through interfaces;
- cards and modal forms preserve independent `<form>` boundaries;
- related-entity accordions remain read-only unless they contain their own independent modal triggers;
- AJAX updates replace the correct component and rebind behaviour safely;
- non-JavaScript workflows remain functional;
- CSRF, FormProtection, escaping, and authorization boundaries are respected;
- multiple instances of the same component type work on one page;
- semantic modules can provide field specs and option lists without LemonTools knowing their origin;
- asset modules can provide prepared media presentation data without LemonTools owning asset lifecycle;
- test coverage protects config fidelity, form-data fidelity, rendering, and dynamic interactions.

---

## 21. Immediate Work Order

The next implementation work should proceed in this order:

1. move Lemon/RDF services and commands to LemonInterop;
2. remove `LemonSchemaService` from `DynamicFormHelper`;
3. move asset-fetching and asset-specific helpers to DigitalAssetManager;
4. define `TablePresentationConfig`, normalizer, validator, and compatibility-warning objects;
5. replace mutable `TableConfigLoader` state with a stateless loader;
6. add value-access and formatter registries;
7. reduce `DataTableHelper` to orchestration;
8. migrate one simple table profile and lock its behaviour with tests;
9. define the modal/fragment response contract;
10. modularize `DOMMutationBinder` only after the server-side contracts are stable.

This ordering prevents the JavaScript and domain modules from locking the project into another premature configuration format.
