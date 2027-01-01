Use this as a **research/report-only Copilot task** before any code generation.

# GitHub Copilot Agent Task: Research and Planning Report Only — STEN UI Toolkit Phase 1

## Task type

This is a **research, planning, and architecture report task only**.

Do **not** write application code.
Do **not** create a plugin.
Do **not** refactor existing files.
Do **not** modify `DOMMutationBinder.js`.
Do **not** generate new helpers, services, config files, or JavaScript modules yet.

The goal is to produce a careful planning report that will help the software designers define a safe, limited, high-quality Phase 1 implementation.

## Background

The STEN project is a CakePHP 5 application with Bootstrap, CakePHP Helpers, CakePHP templates, Lemon/OntoLex/RDF-informed data structures, DataTables, dynamic modal forms, and a custom `DOMMutationBinder.js`.

We are considering a new UI toolkit/plugin architecture that may include:

* Bootstrap/CakePHP helper modules
* DataTable config defaults
* action menu registries
* DOMBinder modules
* schema-aware form fields
* Lemon/OntoLex validation constraints
* attribute-value panels
* cluster tables
* recursive renderers
* a `UiDirector` or similar orchestration layer
* design-pattern modules such as Factory, Decorator, Adapter, Composite, Chain of Responsibility, Strategy, Registry, and Template Method

This could become powerful, but it could also become over-abstracted, fragile, hard to debug, or too large to safely integrate.

## Purpose of this report

Produce a report that helps us decide **what Phase 1 should and should not include**.

The report should identify lessons from similar software architecture efforts, especially projects that tried to build reusable UI rendering frameworks, schema-driven forms, component registries, DOM enhancement systems, or complex helper/plugin systems.

Focus on:

* successes
* pitfalls
* risks
* anti-patterns
* practical boundaries
* recommended first-phase scope
* questions that need design discussion before coding

## Sources to inspect

First inspect the current repository context, especially:

* `docs/reports/ui-ux-framework-analysis.md`
* `webroot/js/DOMMutationBinder.js`
* current DataTable helpers
* current DynamicForm helpers
* current Bootstrap/helper/template conventions
* existing modal and AJAX form code
* any existing config loaders or presentation config systems

Then, if available in the environment, consult external documentation or examples for:

* CakePHP 5 Helpers, Cells, Elements, plugins, and View conventions
* Bootstrap component architecture
* progressive enhancement patterns
* component registry patterns
* schema-driven forms
* design pattern usage in UI rendering systems
* accessibility guidance for dynamic tables, modals, forms, and menus

Do not claim certainty about external examples unless you can cite or name the source in the report.

## Required report output

Create a Markdown report at:

```text
docs/reports/sten-ui-phase-1-planning-research.md
```

The report must include the following sections.

## 1. Executive summary

Summarize the main recommendation in plain language.

State whether the proposed UI toolkit/plugin architecture is promising, risky, or both.

## 2. Current STEN architecture summary

Briefly summarize the current architecture:

* CakePHP Helpers
* Bootstrap templates
* `DOMMutationBinder.js`
* DataTable rendering
* dynamic modal forms
* Lemon/OntoLex-informed form fields
* current duplication or fragmentation

## 3. Similar architecture patterns reviewed

Discuss similar patterns from other teams or frameworks.

Examples may include:

* server-rendered HTML with progressive JavaScript enhancement
* helper/component-based server rendering
* schema-driven form generation
* action/menu registries
* component factories
* UI decorators
* recursive renderers
* DOM mutation binding
* data-driven rendering pipelines

For each pattern, explain:

* what usually works well
* what commonly goes wrong
* what warning signs to watch for

## 4. Success patterns

Identify practices that tend to succeed in similar projects.

Include at least:

* small explicit contracts
* narrow first milestones
* testable helpers
* minimal HTML with clear metadata
* server-side validation and authorization
* progressive enhancement
* accessibility from the beginning
* clear separation between generic UI tools and Lemon/OntoLex domain tools

## 5. Common pitfalls and failure modes

Identify failure modes that could damage this project.

Include at least:

* universal renderer becoming too magical
* helpers becoming domain-specific dumping grounds
* JavaScript inference becoming fragile
* `data-*` attributes becoming an undocumented language
* client-side authorization mistakes
* schema-driven forms becoming impossible to override
* recursive rendering becoming hard to debug
* too many design patterns used before there is a concrete need
* Copilot/AI-generated code expanding scope beyond reviewable limits

## 6. Design pattern evaluation

Evaluate these patterns specifically for this project:

* Factory
* Abstract Factory
* Decorator
* Adapter
* Composite
* Chain of Responsibility
* Strategy
* Registry / Singleton registry
* Template Method
* Director / Builder

For each one, state:

* whether it is useful for Phase 1
* where it might be used
* what boundary should prevent overuse
* whether it should be implemented now or deferred

## 7. Proposed architecture boundary

Recommend a boundary between:

### Generic UI toolkit

Examples:

* Bootstrap helpers
* cards
* buttons
* action menus
* modals
* tables
* accordions
* attribute-value panels
* config merging
* response packets

### Lemon/OntoLex domain layer

Examples:

* RDF class awareness
* OntoLex property constraints
* lexical entry fields
* form/sense/definition-specific rendering
* cardinality rules
* field type restrictions

Explain what must **not** be mixed.

## 8. Recommended Phase 1 scope

Recommend a small Phase 1 that can be reviewed and merged safely.

The recommendation should be limited to a few concrete deliverables, such as:

* plugin skeleton
* config defaults
* standard helper response packet
* `ActionMenuRegistry`
* simple `StenDataTableHelper`
* one DOMBinder `register()` mechanism
* one `action-menu.js` module
* tests
* documentation

Be explicit about what Phase 1 should **not** include.

## 9. Suggested implementation sequence

Give a step-by-step sequence for Phase 1.

Each step should be small enough to review independently.

Example:

1. Create plugin skeleton only.
2. Add config default classes only.
3. Add standard helper packet value object or array convention.
4. Add action menu registry.
5. Add minimal helper tests.
6. Add DOMBinder registration hook.
7. Add one action-menu module.
8. Add documentation.
9. Stop.

## 10. Quality gates

Define what must be true before Phase 1 is considered acceptable.

Include:

* no mass migration of templates
* no removal of existing working code
* tests pass
* no inline JavaScript from helpers
* no unsafe `innerHTML` with user data
* no client-side-only validation
* no client-side-only authorization
* no broad universal renderer
* no undocumented `data-*` contract
* documentation included
* implementation report included

## 11. Open questions for design discussion

List questions the developers should answer before implementation.

Include questions about:

* plugin name
* ownership authorization
* multiple tables per page
* named action menu presets
* whether jQuery removal is Phase 1 or later
* whether Lemon/OntoLex validation belongs in the same plugin or a dependent plugin
* how much inference DOMBinder should be allowed to do
* whether `UiDirector` should be built in Phase 1 or only specified

## 12. Final recommendation

End with a clear recommendation:

* what to build first
* what to postpone
* what to avoid entirely
* what requires human design discussion before coding

## Constraints

This task is not allowed to make code changes.

Allowed output:

* one Markdown report
* optional short list of suggested follow-up implementation tasks

Not allowed:

* new PHP classes
* new JavaScript files
* plugin skeleton
* composer changes
* template migrations
* refactors
* deleting files
* modifying `DOMMutationBinder.js`

## Tone and style

Be practical and critical.

Prefer specific warnings and concrete recommendations over abstract enthusiasm.

The report should help prevent uncontrolled “volcanic code spew.” It should box Phase 1 into a small, reviewable, useful contribution.
