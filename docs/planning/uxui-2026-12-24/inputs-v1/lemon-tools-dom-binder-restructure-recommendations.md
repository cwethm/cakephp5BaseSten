# LemonTools DOM Binder Restructure Recommendations

## Purpose
This report captures architecture recommendations after confirming that DOMMutationBinder remains a core design component. The goal is not to remove the binder concept. The goal is to preserve it and refactor the current implementation into the planned modular structure.

## Decision Summary
- Keep DOMMutationBinder as the central client-side behavior coordinator.
- Refactor the current monolithic implementation into core modules plus focused bindings.
- Keep compatibility aliases during migration.
- Remove only responsibilities that now belong to backend services and domain endpoints.

## Corrected Position
The binder is intentional and foundational.

What is changing:
- From: one large global file with mixed concerns.
- To: one coordinator plus explicit modules and a normalized data contract.

What is not changing:
- Declarative data-attribute behavior binding.
- Mutation-aware rebinding.
- Progressive enhancement.
- Fragment replacement and interaction orchestration.

## Existing vs Planned
### Existing implementation profile
- Wide selector surface and mixed naming conventions.
- Mixed events and aliases.
- Behavioral logic concentrated in one place.
- Domain assumptions embedded in some paths.

### Planned target profile
- DOMMutationBinder as coordinator only.
- Core utilities in dedicated modules.
- Binding modules per concern.
- Canonical data-sten-* and sten:* contracts.
- Domain behavior supplied by backend-prepared payloads and endpoints.

## Recommended Architecture
## Coordinator
- DOMMutationBinder is responsible for discovery, lifecycle, idempotent registration, and dispatch.
- It should not contain business/domain procedures.

## Core modules
- ComponentRegistry: tracks initialized components and prevents double-binding.
- CsrfTokenProvider: standard token acquisition and header injection.
- FragmentUpdater: consistent replacement behavior and focus restoration.
- RequestState: in-flight tracking, cancellation, and loading state semantics.

## Binding modules
- AjaxFormBinding
- PaginationBinding
- DataTableBinding
- BulkActionBinding
- RowActionBinding
- ModalBinding
- DependentFieldBinding
- FilterTokenBinding
- AudioPreviewBinding
- ValidationFocusBinding

## Boundary Rules
## Binder owns
- Discovering declarative components.
- Event wiring.
- AJAX transport plumbing.
- Fragment replacement.
- Focus and accessibility continuity.
- Retry, cancellation, and duplicate-submit prevention.

## Binder does not own
- ORM model resolution.
- Domain URL construction from model names.
- Authorization decisions.
- Relationship validity rules.
- RDF/semantic interpretation logic.
- Domain persistence decisions.

## Contract Migration
## Canonical attributes and events
Prefer:
- data-sten-component
- data-sten-key
- data-sten-endpoint
- data-sten-refresh-target
- data-sten-mode

Prefer:
- sten:request:start
- sten:request:success
- sten:request:error
- sten:fragment:replaced
- sten:modal:saved

## Compatibility strategy
Temporarily support aliases and old events through bridge modules:
- legacy selector adapter
- event bridge adapter

Deprecation policy:
- Mark as deprecated in logs first.
- Add migration warnings in development mode.
- Remove only after all consuming screens have migrated.

## Data Ownership Alignment with Stable Backend
The backend is now a stable implementation contract. UI orchestration should consume prepared payloads and endpoints from backend services.

Examples:
- Headword/display labels are backend-prepared values.
- Language/variety/orthography option sets are backend-prepared.
- Semantic property options and error maps are backend-prepared.
- Relation workflows are scope-specific and backend-bounded.
- Primary media options are owned-attachment scoped.
- Lock version conflict state is backend-decided.

## Proposed Migration Sequence
## Stage A: Stabilize interfaces without feature changes
- Introduce core module skeletons.
- Add coordinator registration API.
- Add compatibility adapters for old selectors/events.

## Stage B: Extract high-churn behavior first
- Modal + fragment workflows.
- AJAX forms and validation focus handling.
- Pagination/filter token syncing.

## Stage C: Convert screens by backend slice order
- Slice 1: lexical-entry shell and identity.
- Slice 2: forms and representations.
- Slice 3: semantic form properties.
- Slice 4: senses and definitions.
- Slice 5: categories and usage examples.
- Slice 6: media and relations.

## Stage D: Remove compatibility aliases
- Remove old selectors only after migration coverage reaches 100 percent for affected screens.
- Remove legacy event bridge after dependent listeners are retired.

## Quality Gates
For each migration stage:
- PHPUnit suites pass:
  - LanguageDictionary plugin suite
  - LemonInterop plugin suite
  - root project suite
- PHPStan passes for migrated UI-facing PHP modules.
- PHPCS has no blocking errors.
- Binder smoke tests validate:
  - idempotent rebind
  - no duplicate submissions
  - focus restoration
  - conflict and validation rendering

## Risk Register
- Risk: silent behavior drift during alias migration.
  - Mitigation: compatibility adapter with explicit warnings.
- Risk: fragmented modal behaviors across old/new flows.
  - Mitigation: migrate modal binding early in Stage B.
- Risk: hidden domain logic remains in binder callbacks.
  - Mitigation: boundary review checklist at each PR.
- Risk: duplicated event handling.
  - Mitigation: central event registry and one-time bind guards.

## Immediate Recommendations
- Keep the binder concept unchanged at architecture level.
- Start with extraction and compatibility adapters, not rewrites of domain screens.
- Treat backend endpoints and payload contracts as authoritative.
- Do not let binder infer domain data that backend now supplies explicitly.

## Review Checklist
Use this checklist for each binder-related change:
- Is this behavior generic or domain-specific?
- Does this code infer data that backend already supplies?
- Does it preserve idempotent binding behavior?
- Does it keep focus/accessibility continuity after fragment updates?
- Does it avoid introducing a new legacy selector or event alias?

## Final Statement
Preserve DOMMutationBinder as a central architectural component. Refactor implementation shape, not conceptual role. Migrate incrementally with compatibility bridges, and retire legacy selectors/events only after each consuming workflow has moved to the standardized contracts.
