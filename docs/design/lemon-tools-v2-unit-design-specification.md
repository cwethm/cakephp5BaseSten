# LemonTools v2 Unit Design Specification

Status: Phase -1 design only. No implementation authorized.
Date: 2026-06-12
Scope: Unit decomposition for LemonTools v2 DataTablePresentationConfig architecture.

## 1. Design Principles

- Small units with one primary reason to change.
- Explicit contracts and boundaries.
- Low coupling and clear dependency direction.
- Testability before convenience.
- Incremental implementation order.
- No hidden cross-layer side effects.

## 2. Units

## 2.1 DataTablePresentationConfig

### Identity
- Unit Name: DataTablePresentationConfig
- Purpose: Canonical schema contract for per-table presentation configuration.
- Category: Config

### Responsibility
- Define the full allowed config shape for a table presentation definition.
- Provide canonical key semantics and defaults expectation references.

### Non-Responsibilities
- Must not render HTML.
- Must not execute authorization logic.
- Must not query ORM.
- Must not perform runtime URL resolution.

### Inputs
- Table configuration arrays from config files.
- Optional runtime overrides array.

### Outputs
- A conceptual normalized contract definition (consumed by validator and loaders).

### Dependencies
- Required:
  - None at runtime (definition artifact).
- Optional:
  - Static metadata docs for IDE/schema reference.
- Future:
  - Builder API schema export.

### Public Interface
- Contract-level interface (conceptual):
  - getTopLevelKeys(): array
  - getColumnKeys(): array
  - getActionKeys(): array
  - getDeprecatedKeys(): array

### Configuration
- None.

### Validation Requirements
- model is required and non-empty string.
- columns is required and includes at least one visible column.
- Unsupported keys must be rejected or warned by strict mode policy.

### Error Handling
- Invalid schema shape should produce deterministic validation errors.

### Security Considerations
- Prevent acceptance of executable/callable values outside explicitly allowed fields.

### Authorization Considerations
- None directly.

### Performance Considerations
- None directly.

### Testing Requirements
- Contract snapshot tests for key sets.
- Deprecated key list consistency tests.

### Integration Points
- ConfigValidator
- CompatibilityLayer
- TableDefaults/ColumnDefaults merge flow

### Forbidden Couplings
- DataTableHelper
- DOMBinder Adapter
- PermissionResolver

---

## 2.2 TableDefaults

### Identity
- Unit Name: TableDefaults
- Purpose: Provide global default values for table-level config keys.
- Category: Config

### Responsibility
- Supply stable table-level default values.

### Non-Responsibilities
- Must not validate per-table config.
- Must not merge columns.

### Inputs
- Optional environment/profile flags.

### Outputs
- Default table config array.

### Dependencies
- Required:
  - None.
- Optional:
  - App/plugin config source.
- Future:
  - Multi-theme profiles.

### Public Interface
- getDefaults(): array

### Configuration
- tableClass
- wrapperClass
- emptyMessage
- actionsColumnLabel
- actionsColumnClass
- bulkActions

### Validation Requirements
- Returned defaults must satisfy DataTablePresentationConfig key rules.

### Error Handling
- Missing required default keys should fail fast at boot/config load.

### Security Considerations
- Ensure defaults do not include unsafe raw HTML fragments.

### Authorization Considerations
- None.

### Performance Considerations
- Cache defaults in memory.

### Testing Requirements
- Default key existence tests.
- Immutable-return behavior tests (no caller mutation leaks).

### Integration Points
- CompatibilityLayer
- ConfigValidator normalization flow

### Forbidden Couplings
- RowRenderer
- CellRenderer

---

## 2.3 ColumnDefaults

### Identity
- Unit Name: ColumnDefaults
- Purpose: Provide global default values for column-level keys.
- Category: Config

### Responsibility
- Supply default values for each column node.

### Non-Responsibilities
- Must not dispatch formatters.

### Inputs
- Optional column profile/context.

### Outputs
- Default column config array.

### Dependencies
- Required:
  - None.
- Optional:
  - Plugin config source.
- Future:
  - Type-based default profiles.

### Public Interface
- getDefaults(): array

### Configuration
- visible
- sortable
- formatter
- formatterOptions
- class
- headerClass
- cellClass
- width

### Validation Requirements
- Default values must conform to schema.

### Error Handling
- Fail fast on malformed defaults.

### Security Considerations
- formatter defaults must not imply unescaped output.

### Authorization Considerations
- None.

### Performance Considerations
- Reuse a frozen defaults structure.

### Testing Requirements
- Presence/shape tests.
- Merge precedence tests.

### Integration Points
- ConfigValidator
- HeaderRenderer
- CellRenderer

### Forbidden Couplings
- ActionRegistry
- PermissionResolver

---

## 2.4 FormatterRegistry

### Identity
- Unit Name: FormatterRegistry
- Purpose: Canonical lookup for named value formatters.
- Category: Registry

### Responsibility
- Register and resolve formatter definitions by name.

### Non-Responsibilities
- Must not decide column visibility.
- Must not read row actions.

### Inputs
- formatter name
- value
- formatter options
- entity context (optional)

### Outputs
- Formatted display value/string/safe markup contract.

### Dependencies
- Required:
  - Config source for registered formatter map.
- Optional:
  - Html escaping helper utility.
- Future:
  - External plugin formatter extensions.

### Public Interface
- has(name: string): bool
- get(name: string): callable|FormatterContract
- format(name: string, value: mixed, options: array, entity: mixed): mixed
- list(): array

### Configuration
- formatter map
- strict missing formatter policy

### Validation Requirements
- Registered formatter names must be unique.
- Formatter signatures must match agreed callable contract.

### Error Handling
- Missing formatter:
  - strict mode: error
  - compat mode: warning + fallback raw escaped output

### Security Considerations
- Output escaping strategy must be explicit per formatter.
- Unsafe HTML output must be opt-in and audited.

### Authorization Considerations
- None.

### Performance Considerations
- O(1) name lookup.
- Avoid rebuilding registry per request.

### Testing Requirements
- Registry lookup tests.
- Missing formatter behavior tests.
- Formatter contract conformance tests.

### Integration Points
- FormatterDispatcher
- ConfigValidator

### Forbidden Couplings
- URL Template Resolver
- Action Menu Module

---

## 2.5 ActionRegistry

### Identity
- Unit Name: ActionRegistry
- Purpose: Canonical named action sets for row action rendering.
- Category: Registry

### Responsibility
- Resolve actionSet definitions.
- Provide normalized action descriptors.

### Non-Responsibilities
- Must not authorize actions.
- Must not build final URLs per row id.

### Inputs
- action set name
- optional per-table action overrides

### Outputs
- Normalized action definition map/list.

### Dependencies
- Required:
  - Registry config data.
- Optional:
  - Action icon map source.
- Future:
  - Dynamic set providers.

### Public Interface
- hasSet(name: string): bool
- getSet(name: string): array
- mergeWithOverrides(baseSet: array, overrides: array): array
- listSets(): array

### Configuration
- named action sets
- default action set name

### Validation Requirements
- Action nodes must include expected keys and value types.

### Error Handling
- Unknown action set should fail with deterministic error.

### Security Considerations
- Action descriptors must not include untrusted raw JS snippets.

### Authorization Considerations
- Registry only declares requested actions; not permissioned actions.

### Performance Considerations
- In-memory cache for set resolution.

### Testing Requirements
- Set retrieval tests.
- Merge semantics tests.
- Unknown set tests.

### Integration Points
- RowRenderer
- ActionAuthContext
- ConfigValidator

### Forbidden Couplings
- PermissionResolver implementation internals
- DOMBinder Adapter internals

---

## 2.6 ConfigValidator

### Identity
- Unit Name: ConfigValidator
- Purpose: Validate and normalize table config against canonical schema.
- Category: Validator

### Responsibility
- Validate top-level and nested keys.
- Apply default merge order.
- Emit warnings/errors.

### Non-Responsibilities
- Must not render HTML.
- Must not perform authorization checks.

### Inputs
- raw table config
- runtime overrides
- strict/compat mode flags

### Outputs
- ValidationResult
- normalized config
- warnings/errors list

### Dependencies
- Required:
  - DataTablePresentationConfig
  - TableDefaults
  - ColumnDefaults
  - FormatterRegistry
- Optional:
  - ActionRegistry (if action validation enabled)
- Future:
  - RDF schema rule provider

### Public Interface
- validate(config: array, overrides: array = []): ValidationResult
- normalize(config: array, overrides: array = []): array

### Configuration
- strict mode
- unknown key policy
- deprecated key policy

### Validation Requirements
- Required keys.
- column shape constraints.
- formatter existence (unless callable).
- deprecated key detection.

### Error Handling
- strict mode errors abort render path.
- compat mode warnings continue with normalized config.

### Security Considerations
- Reject unexpected callable/script-like payloads in non-callable fields.

### Authorization Considerations
- Ensure action schema can carry auth metadata but do not evaluate auth.

### Performance Considerations
- Avoid repeated full validation of identical configs by caching hash.

### Testing Requirements
- Required key failures.
- unknown/deprecated key behavior.
- formatter existence checks.
- merge order tests.

### Integration Points
- CompatibilityLayer
- DataTableHelper entry path

### Forbidden Couplings
- HeaderRenderer implementation details
- Action Menu Module

---

## 2.7 CompatibilityLayer

### Identity
- Unit Name: CompatibilityLayer
- Purpose: Translate legacy config keys to canonical schema with warnings.
- Category: Integration Layer

### Responsibility
- Map deprecated keys/structures to new equivalents.
- Emit migration diagnostics.

### Non-Responsibilities
- Must not silence critical schema violations.
- Must not apply business authorization logic.

### Inputs
- legacy config array

### Outputs
- translated config array
- compatibility warnings list

### Dependencies
- Required:
  - DataTablePresentationConfig
- Optional:
  - ConfigValidator for post-translation validation
- Future:
  - migration report exporter

### Public Interface
- translate(config: array): CompatibilityResult

### Configuration
- deprecation policy
- warning escalation policy

### Validation Requirements
- translated config must still pass ConfigValidator.

### Error Handling
- Unmappable legacy structures produce explicit errors.

### Security Considerations
- No execution of legacy callable strings.

### Authorization Considerations
- None.

### Performance Considerations
- Translation should be one-pass and deterministic.

### Testing Requirements
- known key mapping tests.
- warning emission tests.
- non-mappable key error tests.

### Integration Points
- DataTableHelper input path
- ConfigValidator pre-processing

### Forbidden Couplings
- RowRenderer
- DOMBinder Adapter

---

## 2.8 DataTableHelper

### Identity
- Unit Name: DataTableHelper
- Purpose: Orchestrate rendering flow from validated config and row data.
- Category: Helper

### Responsibility
- Entry-point orchestration only.
- Delegate rendering to specialized renderers.

### Non-Responsibilities
- Must not own formatter registry internals.
- Must not own permission rule logic.
- Must not perform ORM query composition.

### Inputs
- normalized config
- dataset/entities
- optional auth context

### Outputs
- final table HTML string/markup output

### Dependencies
- Required:
  - ConfigValidator
  - HeaderRenderer
  - RowRenderer
- Optional:
  - CompatibilityLayer
  - ActionAuthContext
- Future:
  - UiDirector adapter

### Public Interface
- create(data: iterable, config: array, options: array = []): string
- createV2(data: iterable, config: array, options: array = []): string (feature-flag path)

### Configuration
- feature flags
- strict validation mode

### Validation Requirements
- Must refuse rendering on fatal validation failure.

### Error Handling
- Return controlled failure output or throw typed exception per mode.

### Security Considerations
- Ensure all values rendered through safe escaping path by default.

### Authorization Considerations
- May consume ActionAuthContext to filter visible actions.

### Performance Considerations
- Avoid repeated validator and registry initialization per row.

### Testing Requirements
- orchestration tests
- failure path tests
- feature-flag path tests

### Integration Points
- Called by templates/view layer.
- Calls HeaderRenderer and RowRenderer.

### Forbidden Couplings
- URL Template Resolver
- DOMBinder Adapter direct behavior

---

## 2.9 HeaderRenderer

### Identity
- Unit Name: HeaderRenderer
- Purpose: Render table headers from normalized columns/actions config.
- Category: Renderer

### Responsibility
- Render thead/th elements and sortable metadata attributes.

### Non-Responsibilities
- Must not render row data.
- Must not resolve permissions.

### Inputs
- normalized column config
- action column config

### Outputs
- header markup fragment

### Dependencies
- Required:
  - ColumnDefaults-normalized config.
- Optional:
  - localization utility for labels.
- Future:
  - bulk selection header renderer.

### Public Interface
- render(columns: array, options: array = []): string

### Configuration
- sortable attribute strategy

### Validation Requirements
- Only visible columns in output.

### Error Handling
- Invalid column node should raise renderer-level typed error.

### Security Considerations
- Escape labels by default.

### Authorization Considerations
- None.

### Performance Considerations
- pre-filter visible columns once.

### Testing Requirements
- visible/hidden behavior tests
- sortable metadata tests

### Integration Points
- DataTableHelper

### Forbidden Couplings
- ActionRegistry
- PermissionResolver

---

## 2.10 RowRenderer

### Identity
- Unit Name: RowRenderer
- Purpose: Render tbody rows and action cell shell.
- Category: Renderer

### Responsibility
- Render each row and delegate each cell to CellRenderer.
- Apply row-level metadata attributes.

### Non-Responsibilities
- Must not format values directly.
- Must not perform low-level URL template resolution.

### Inputs
- dataset rows/entities
- normalized config
- auth context (optional)

### Outputs
- rows markup fragment

### Dependencies
- Required:
  - CellRenderer
- Optional:
  - ActionRegistry
  - ActionAuthContext
- Future:
  - Action Menu Module data payload conventions

### Public Interface
- renderRows(rows: iterable, config: array, context: array = []): string

### Configuration
- rowClass strategy
- action column behavior

### Validation Requirements
- row id field availability if actions enabled.

### Error Handling
- Missing mandatory row identifier for action rendering should error in strict mode.

### Security Considerations
- escape all non-safe values passed to row-level attributes.

### Authorization Considerations
- filter actions using auth context before serializing action payload.

### Performance Considerations
- avoid repeated action set merges per row when static.

### Testing Requirements
- row count rendering
- rowClass callable behavior
- action filtering behavior

### Integration Points
- DataTableHelper
- CellRenderer

### Forbidden Couplings
- ConfigValidator internals
- PermissionResolver internals (through interface only)

---

## 2.11 CellRenderer

### Identity
- Unit Name: CellRenderer
- Purpose: Render individual cell values with formatting.
- Category: Renderer

### Responsibility
- Render td content for one column/row pair.
- Delegate format resolution to FormatterDispatcher.

### Non-Responsibilities
- Must not determine visible columns globally.

### Inputs
- column config
- row/entity
- raw value

### Outputs
- cell markup fragment

### Dependencies
- Required:
  - FormatterDispatcher
- Optional:
  - Html escape utility
- Future:
  - rich media rendering helpers

### Public Interface
- renderCell(column: array, row: mixed, value: mixed, context: array = []): string

### Configuration
- class/headerClass/cellClass
- formatter/formatterOptions

### Validation Requirements
- formatter presence if formatter key provided.

### Error Handling
- unknown formatter should follow dispatcher policy.

### Security Considerations
- default escaped output.

### Authorization Considerations
- None.

### Performance Considerations
- avoid expensive per-cell reflection.

### Testing Requirements
- raw value render
- formatter path render
- null/empty handling tests

### Integration Points
- RowRenderer

### Forbidden Couplings
- ActionRegistry
- PermissionResolver

---

## 2.12 FormatterDispatcher

### Identity
- Unit Name: FormatterDispatcher
- Purpose: Runtime dispatch for named/callable formatters.
- Category: Service

### Responsibility
- Resolve formatter strategy and execute it safely.

### Non-Responsibilities
- Must not validate entire table config.

### Inputs
- formatter declaration (string/callable/null)
- value
- options
- row/entity context

### Outputs
- formatted value suitable for CellRenderer output pipeline

### Dependencies
- Required:
  - FormatterRegistry
- Optional:
  - fallback formatter strategy
- Future:
  - metrics hooks

### Public Interface
- dispatch(formatter: mixed, value: mixed, options: array, entity: mixed): mixed

### Configuration
- missing formatter policy

### Validation Requirements
- callable signature conformance checks.

### Error Handling
- typed exception or warning fallback path.

### Security Considerations
- prevent unsafe callable invocation from untrusted config sources.

### Authorization Considerations
- None.

### Performance Considerations
- memoize formatter lookup by name.

### Testing Requirements
- string formatter dispatch tests
- callable dispatch tests
- missing formatter behavior tests

### Integration Points
- CellRenderer

### Forbidden Couplings
- HeaderRenderer
- URL Template Resolver

---

## 2.13 ActionAuthContext

### Identity
- Unit Name: ActionAuthContext
- Purpose: Carry action permission callable/context into rendering pipeline.
- Category: Service

### Responsibility
- Provide a stable authorization contract for row action visibility.

### Non-Responsibilities
- Must not query transport/session directly.

### Inputs
- action name
- row/entity
- optional additional context

### Outputs
- allow/deny boolean

### Dependencies
- Required:
  - PermissionResolver interface/adapter.
- Optional:
  - policy metadata map.
- Future:
  - audit hook.

### Public Interface
- can(action: string, entity: mixed, context: array = []): bool

### Configuration
- default deny/allow policy

### Validation Requirements
- action names must be non-empty.

### Error Handling
- resolver failures default to deny in strict security mode.

### Security Considerations
- fail-closed behavior required.

### Authorization Considerations
- decision source must be server-side trusted policy.

### Performance Considerations
- optional row-level decision caching for repeated checks.

### Testing Requirements
- allow/deny tests
- resolver failure fallback tests

### Integration Points
- RowRenderer
- DataTableHelper

### Forbidden Couplings
- DOMBinder Adapter
- Action Menu Module

---

## 2.14 PermissionResolver

### Identity
- Unit Name: PermissionResolver
- Purpose: Resolve if current principal can perform action on entity.
- Category: Domain Service

### Responsibility
- Encapsulate policy evaluation contract.

### Non-Responsibilities
- Must not render output.

### Inputs
- principal context
- action
- entity

### Outputs
- allow/deny decision

### Dependencies
- Required:
  - Authorization policy subsystem (application-defined).
- Optional:
  - role/permission cache.
- Future:
  - ABAC rule engine integration.

### Public Interface
- resolve(principal: mixed, action: string, entity: mixed, context: array = []): bool

### Configuration
- policy namespace mapping

### Validation Requirements
- unsupported actions must return deny.

### Error Handling
- policy exceptions handled and default-deny.

### Security Considerations
- no client-side authority.

### Authorization Considerations
- must align with execution endpoint auth rules.

### Performance Considerations
- avoid N+1 policy DB calls.

### Testing Requirements
- action matrix tests
- deny-by-default tests

### Integration Points
- ActionAuthContext

### Forbidden Couplings
- HeaderRenderer
- CellRenderer

---

## 2.15 DOMBinder Adapter

### Identity
- Unit Name: DOMBinder Adapter
- Purpose: Bridge server-emitted data attributes to DOMMutationBinder registration lifecycle.
- Category: JavaScript Module

### Responsibility
- Register/initialize DataTable action behavior hooks for matching DOM nodes.

### Non-Responsibilities
- Must not compute authorization decisions.

### Inputs
- DOM nodes with data-* metadata

### Outputs
- Bound event handlers/initializers

### Dependencies
- Required:
  - DOMMutationBinder
- Optional:
  - Action Menu Module
- Future:
  - UiDirector integration

### Public Interface
- register(): void
- bind(element: HTMLElement): void
- unbind(element: HTMLElement): void

### Configuration
- selector definitions
- binding idempotency policy

### Validation Requirements
- required data attributes must exist before binding.

### Error Handling
- missing metadata should no-op with diagnostics, not crash whole page.

### Security Considerations
- never execute script payload from data attributes.

### Authorization Considerations
- trust server-filtered actions; no elevation logic in client.

### Performance Considerations
- idempotent binding and event delegation.

### Testing Requirements
- bind/unbind tests
- duplicate-bind prevention tests

### Integration Points
- Action Menu Module
- URL Template Resolver

### Forbidden Couplings
- PermissionResolver
- ConfigValidator

---

## 2.16 Action Menu Module

### Identity
- Unit Name: Action Menu Module
- Purpose: Render and wire row action UI from server-provided action payload.
- Category: JavaScript Module

### Responsibility
- Build dropdown/menu DOM for allowed actions.
- Emit action events with resolved URLs/method metadata.

### Non-Responsibilities
- Must not infer permissions.
- Must not invent routes where template exists.

### Inputs
- row data attributes
- action payload
- url template

### Outputs
- menu UI and click event handling

### Dependencies
- Required:
  - DOMBinder Adapter
  - URL Template Resolver
- Optional:
  - modal integration hook
- Future:
  - keyboard/a11y utility package

### Public Interface
- init(element: HTMLElement, options?: object): void
- renderMenu(actions: array, context: object): HTMLElement
- handleAction(action: object, context: object): void

### Configuration
- class names
- method dispatch strategy
- confirm dialog strategy

### Validation Requirements
- action node key validation in client-safe subset.

### Error Handling
- malformed action payload should disable that action and log diagnostic.

### Security Considerations
- sanitize labels/icons before DOM insertion.
- prevent javascript: URL usage.

### Authorization Considerations
- treat action list as already policy-filtered by server.

### Performance Considerations
- lazy render menus for visible rows.

### Testing Requirements
- menu render tests
- action click flow tests
- malformed payload handling tests

### Integration Points
- DOMBinder Adapter
- URL Template Resolver

### Forbidden Couplings
- PermissionResolver
- ConfigValidator

---

## 2.17 URL Template Resolver

### Identity
- Unit Name: URL Template Resolver
- Purpose: Resolve server-emitted URL templates using row identifiers.
- Category: JavaScript Module

### Responsibility
- Replace :id placeholders safely.

### Non-Responsibilities
- Must not generate routes from model/controller conventions when template exists.

### Inputs
- template string
- row id

### Outputs
- resolved URL string

### Dependencies
- Required:
  - None.
- Optional:
  - URL validation utility.
- Future:
  - multi-placeholder support.

### Public Interface
- resolve(template: string, context: object): string

### Configuration
- placeholder token map

### Validation Requirements
- id presence and template format checks.

### Error Handling
- unresolved placeholders should return typed error for caller handling.

### Security Considerations
- encode substitutions.
- reject dangerous schemes.

### Authorization Considerations
- None.

### Performance Considerations
- simple string operations; avoid regex overhead in hot loops if unnecessary.

### Testing Requirements
- placeholder replacement tests
- invalid template tests

### Integration Points
- Action Menu Module

### Forbidden Couplings
- ActionRegistry
- PermissionResolver

---

## 2.18 RDF Context Definitions

### Identity
- Unit Name: RDF Context Definitions
- Purpose: Canonical vocabulary map for rdf.class/rdf.domain/rdf.property keys.
- Category: Config

### Responsibility
- Define allowed RDF context keys and semantic meaning.

### Non-Responsibilities
- Must not execute ontology validation logic at render time.

### Inputs
- rdf config fragment

### Outputs
- normalized rdf context metadata

### Dependencies
- Required:
  - None.
- Optional:
  - static ontology mapping data.
- Future:
  - ontology service integration.

### Public Interface
- normalizeRdfContext(rdf: array|null): array|null
- listSupportedDomains(): array

### Configuration
- supported domains/classes/property aliases

### Validation Requirements
- rdf keys must match supported shape.

### Error Handling
- unknown rdf keys should warn or fail by strict policy.

### Security Considerations
- reject script-like values in rdf fields.

### Authorization Considerations
- None.

### Performance Considerations
- lightweight map lookups only.

### Testing Requirements
- normalization tests
- unknown domain/property tests

### Integration Points
- ConfigValidator
- Presentation Metadata Resolver

### Forbidden Couplings
- Action Menu Module
- DataTableHelper rendering internals

---

## 2.19 Lemon Property Definitions

### Identity
- Unit Name: Lemon Property Definitions
- Purpose: Domain map of lemon/ontolex property names used by presentation metadata.
- Category: Domain Service

### Responsibility
- Provide canonical property naming map and alias handling.

### Non-Responsibilities
- Must not enforce form/business validation.

### Inputs
- property identifier strings

### Outputs
- normalized property descriptor

### Dependencies
- Required:
  - static property definition map.
- Optional:
  - RDF Context Definitions.
- Future:
  - external ontology lookup adapter.

### Public Interface
- resolveProperty(name: string): PropertyDefinition|null
- listProperties(): array

### Configuration
- property dictionary

### Validation Requirements
- property names must map deterministically.

### Error Handling
- unknown property returns null or explicit warning result.

### Security Considerations
- no runtime code execution from property strings.

### Authorization Considerations
- None.

### Performance Considerations
- map lookup only.

### Testing Requirements
- property resolution tests
- alias mapping tests

### Integration Points
- Presentation Metadata Resolver

### Forbidden Couplings
- RowRenderer
- ActionRegistry

---

## 2.20 Presentation Metadata Resolver

### Identity
- Unit Name: Presentation Metadata Resolver
- Purpose: Resolve optional domain metadata (RDF/lemon hints) into render-safe metadata objects.
- Category: Service

### Responsibility
- Combine rdf context + property definitions into normalized presentation metadata.

### Non-Responsibilities
- Must not influence authorization.
- Must not mutate core table config semantics.

### Inputs
- normalized table config
- column definitions

### Outputs
- metadata bundle attached to rendering context

### Dependencies
- Required:
  - RDF Context Definitions
  - Lemon Property Definitions
- Optional:
  - ConfigValidator hooks
- Future:
  - ontology-backed enrichment service

### Public Interface
- resolve(config: array): array

### Configuration
- metadata feature flag

### Validation Requirements
- metadata resolution must be side-effect free and deterministic.

### Error Handling
- metadata failures should degrade gracefully (omit metadata) unless strict mode enabled.

### Security Considerations
- ensure emitted metadata values are escaped in HTML attributes.

### Authorization Considerations
- None.

### Performance Considerations
- compute once per table, not per row.

### Testing Requirements
- metadata resolution tests
- graceful degradation tests

### Integration Points
- DataTableHelper context build step

### Forbidden Couplings
- PermissionResolver
- Action Menu Module

---

## 2.21 UiDirector (Future Candidate)

### Identity
- Unit Name: UiDirector
- Purpose: Future high-level orchestration of UI module composition.
- Category: Future Candidate (Integration Layer)

### Responsibility
- Future coordination of multiple UI modules.

### Non-Responsibilities
- Must not be introduced in Phase 1.

### Inputs
- Multiple UI module configs.

### Outputs
- Unified UI lifecycle orchestration.

### Dependencies
- Required:
  - Future discussion.
- Optional:
  - DOMBinder Adapter.
- Future:
  - Action Menu Module, Dynamic Form Generator.

### Public Interface
- Deferred; no implementation design approved.

### Configuration
- Deferred.

### Validation Requirements
- Deferred.

### Error Handling
- Deferred.

### Security Considerations
- High coupling risk if centralized too early.

### Authorization Considerations
- Must remain delegated to server policies.

### Performance Considerations
- Risk of global rebind overhead.

### Testing Requirements
- Deferred.

### Integration Points
- Deferred.

### Forbidden Couplings
- N/A in current phase.

---

## 2.22 Builder API (Future Candidate)

### Identity
- Unit Name: Builder API
- Purpose: Future typed authoring interface for config generation.
- Category: Future Candidate (Service)

### Responsibility
- Provide fluent/typed config construction in future.

### Non-Responsibilities
- Must not be implemented in Phase 1.

### Inputs
- Model names, column definitions, action declarations.

### Outputs
- DataTablePresentationConfig-compatible arrays.

### Dependencies
- Required:
  - Stable DataTablePresentationConfig contract.
- Optional:
  - IDE tooling.
- Future:
  - Schema-first generators.

### Public Interface
- Deferred; conceptual only.

### Configuration
- Deferred.

### Validation Requirements
- Must delegate to ConfigValidator even if typed.

### Error Handling
- Deferred.

### Security Considerations
- Do not bypass validation rules.

### Authorization Considerations
- None.

### Performance Considerations
- Build-time concern only.

### Testing Requirements
- Deferred.

### Integration Points
- Deferred.

### Forbidden Couplings
- Must not directly depend on renderers.

---

## 2.23 Schema-first Generation (Future Candidate)

### Identity
- Unit Name: Schema-first Generation
- Purpose: Future optional generation of starter config from schema/ontology.
- Category: Future Candidate (Integration Layer)

### Responsibility
- Generate draft config artifacts only.

### Non-Responsibilities
- Must not become runtime source of truth in Phase 1.

### Inputs
- DB schema metadata
- optional ontology metadata

### Outputs
- generated starter table config files

### Dependencies
- Required:
  - schema inspection capability.
- Optional:
  - Lemon Property Definitions.
- Future:
  - Builder API

### Public Interface
- Deferred.

### Configuration
- generation profiles

### Validation Requirements
- generated output must pass ConfigValidator.

### Error Handling
- generation failures should provide partial diagnostics.

### Security Considerations
- read-only schema access.

### Authorization Considerations
- None.

### Performance Considerations
- offline/command-time, not request-time.

### Testing Requirements
- snapshot generation tests (future).

### Integration Points
- Future tooling commands only.

### Forbidden Couplings
- DataTableHelper runtime path.

---

## 2.24 Dynamic Form Generator (Future Candidate)

### Identity
- Unit Name: Dynamic Form Generator
- Purpose: Future generation of form UI from metadata/config.
- Category: Future Candidate (Service)

### Responsibility
- Future form generation only.

### Non-Responsibilities
- Must not influence DataTable rendering contract in Phase 1.

### Inputs
- form metadata definitions

### Outputs
- form component structures

### Dependencies
- Required:
  - Future metadata schema.
- Optional:
  - RDF context/property maps.
- Future:
  - UiDirector

### Public Interface
- Deferred.

### Configuration
- Deferred.

### Validation Requirements
- Deferred.

### Error Handling
- Deferred.

### Security Considerations
- strong XSS/input constraints needed when implemented.

### Authorization Considerations
- form-level permissions must remain server-authoritative.

### Performance Considerations
- potential runtime overhead; defer.

### Testing Requirements
- Deferred.

### Integration Points
- Deferred.

### Forbidden Couplings
- Current Phase 1 DataTable pipeline.

---

## 3. Dependency Graph

## 3.1 Upstream/Downstream Summary

- DataTablePresentationConfig -> ConfigValidator, CompatibilityLayer
- TableDefaults -> ConfigValidator
- ColumnDefaults -> ConfigValidator, HeaderRenderer, CellRenderer
- FormatterRegistry -> FormatterDispatcher, ConfigValidator
- ActionRegistry -> RowRenderer, ConfigValidator
- ConfigValidator -> DataTableHelper
- CompatibilityLayer -> ConfigValidator/DataTableHelper
- DataTableHelper -> HeaderRenderer, RowRenderer, ConfigValidator
- RowRenderer -> CellRenderer, ActionRegistry, ActionAuthContext
- CellRenderer -> FormatterDispatcher
- FormatterDispatcher -> FormatterRegistry
- ActionAuthContext -> PermissionResolver
- DOMBinder Adapter -> Action Menu Module
- Action Menu Module -> URL Template Resolver
- Presentation Metadata Resolver -> DataTableHelper (optional path)
- Presentation Metadata Resolver -> RDF Context Definitions + Lemon Property Definitions

## 3.2 Dependency Diagram

```mermaid
graph TD
  A[DataTablePresentationConfig] --> B[ConfigValidator]
  C[TableDefaults] --> B
  D[ColumnDefaults] --> B
  E[FormatterRegistry] --> F[FormatterDispatcher]
  E --> B
  G[ActionRegistry] --> H[RowRenderer]
  G --> B
  I[CompatibilityLayer] --> B
  B --> J[DataTableHelper]
  K[HeaderRenderer] --> J
  H --> J
  L[CellRenderer] --> H
  F --> L
  M[ActionAuthContext] --> H
  N[PermissionResolver] --> M
  O[RDF Context Definitions] --> P[Presentation Metadata Resolver]
  Q[Lemon Property Definitions] --> P
  P --> J
  R[DOMBinder Adapter] --> S[Action Menu Module]
  T[URL Template Resolver] --> S
```

## 3.3 Circular Dependency Risks

Risk 1:
- ConfigValidator <-> FormatterRegistry
- Mitigation: Validator can query registry existence only through read-only interface; registry must not call validator.

Risk 2:
- RowRenderer <-> ActionAuthContext <-> PermissionResolver <-> rendering internals
- Mitigation: permission resolver interface must be rendering-agnostic and return bool only.

Risk 3:
- DOMBinder Adapter <-> Action Menu Module
- Mitigation: adapter depends on module init contract only; module must not own binder lifecycle globally.

Risk 4:
- Presentation Metadata Resolver <-> ConfigValidator
- Mitigation: resolver runs post-validation in DataTableHelper context build step.

## 3.4 Recommended Implementation Order

1. DataTablePresentationConfig
2. TableDefaults
3. ColumnDefaults
4. FormatterRegistry
5. ActionRegistry (declarative only if deferred in Phase 1)
6. ConfigValidator
7. CompatibilityLayer
8. FormatterDispatcher
9. CellRenderer
10. HeaderRenderer
11. RowRenderer (without JS module assumptions)
12. DataTableHelper feature-flag path
13. ActionAuthContext + PermissionResolver integration
14. JS units (DOMBinder Adapter, Action Menu Module, URL Template Resolver) in later phase
15. Domain metadata units (RDF/Lemon/Resolver) as optional phase gate

## 4. Approved For Phase 1

Units safe to implement immediately:
- DataTablePresentationConfig
- TableDefaults
- ColumnDefaults
- FormatterRegistry
- ConfigValidator
- CompatibilityLayer
- FormatterDispatcher
- CellRenderer
- HeaderRenderer
- RowRenderer (core non-JS path)
- DataTableHelper feature-flagged orchestration path

Notes:
- ActionRegistry may be implemented as minimal declarative config contract if needed for validation, but action-menu JS behavior remains out of Phase 1.

## 5. Deferred To Later Phases

- Full ActionRegistry behavioral integration with action-menu UI.
- ActionAuthContext + PermissionResolver enforcement in rendering path (Phase 4 alignment).
- DOMBinder Adapter.
- Action Menu Module.
- URL Template Resolver.
- RDF Context Definitions, Lemon Property Definitions, Presentation Metadata Resolver (unless minimal metadata contract is required earlier).

## 6. Rejected Concepts

Concepts rejected for current implementation scope:
- UiDirector in current cycle.
- Builder API in Phase 1.
- Schema-first runtime generation as source of truth.
- Dynamic Form Generator in current cycle.

Rationale:
- Adds coupling/complexity before core contract stability.

## 7. High-Risk Areas

1. Config schema sprawl.
- Risk: overloading config with domain and UI concerns.
- Control: strict validator + explicit non-responsibilities per unit.

2. Authorization leakage to client.
- Risk: UI-only authorization assumptions.
- Control: fail-closed server-side filtering and endpoint re-checks.

3. Renderer/validator circular coupling.
- Risk: brittle orchestration and implicit defaults.
- Control: one-way dependency graph with read-only interfaces.

4. JS module expansion too early.
- Risk: premature architecture expansion and unstable contracts.
- Control: defer JS units until server-side contracts stabilize.

5. Unsafe formatter output.
- Risk: XSS from custom formatter behavior.
- Control: escaping defaults, explicit safe-output contract, formatter tests.

## 8. Phase Gate Statement

No implementation beyond approved Phase 1 units should proceed until this unit design is reviewed and explicitly approved.
