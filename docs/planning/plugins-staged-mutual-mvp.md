# Assignment: Implement the LanguageDictionary Backend with Tests and Minimal Plain Views

You are working in the CakePHP 5 STEN repository.

The basic LemonInterop MVP is being developed separately. Your assignment is to implement the next development stage:

```text
LanguageDictionary backend
    - schema
    - domain rules
    - services
    - endpoints
    - tests
    - minimal plain views
```

All LanguageDictionary code created or modified for this assignment must remain under:

```text
plugins/LanguageDictionary
```

Do not begin the full LemonTools UI implementation in this assignment.

The goal is to make the current contributor-editing workflow function correctly using plain CakePHP forms and ordinary HTML responses. The backend must be fully tested before the advanced cards, accordions, modals, AJAX workflows, and composite LemonTools helpers are introduced.

---

# 1. Primary architectural rule

The editor represents one lexical entry, but each editable section has an independent write boundary.

The most important contract is:

> Submitting one form must update only the Entity and explicitly owned associations belonging to that form.

Examples:

- updating lexical-entry identity must not modify Forms or Senses;
- updating a Form must not modify Representations or property assignments;
- updating a Sense must not modify Definitions or Usage Examples;
- updating an attachment relationship must not modify the underlying asset;
- editing one child must not modify sibling children.

Related records may appear in read-only summaries beside a form, but they must not be silently marshalled or saved by that form.

---

# 2. Plugin dependency direction

Permitted dependencies:

```text
LanguageDictionary
    may depend on LemonInterop contracts and services

LanguageDictionary
    may later depend on LemonTools presentation contracts
```

For this assignment:

```text
LanguageDictionary must work without LemonTools.
```

LemonInterop responsibilities are limited to:

- semantic vocabulary identifiers;
- semantic field definitions;
- controlled semantic options;
- semantic assignment validation;
- structured semantic issues.

LanguageDictionary remains responsible for:

- persistence;
- CakePHP Tables and Entities;
- parent-child ownership;
- authorization hooks;
- editor business rules;
- field names;
- request payloads;
- transactions;
- controller responses;
- views.

Do not make LemonInterop query LanguageDictionary Tables.

Do not place LanguageDictionary Entities, Tables, or services inside LemonInterop.

---

# 3. Required first step: repository inspection

Before changing code, inspect:

```text
plugins/LanguageDictionary
plugins/LemonInterop
plugins/LemonTools
plugins/DigitalAssetManager
config/routes.php
config/plugins.php
config/bootstrap.php
composer.json
phpunit.xml
phpunit.xml.dist
```

Within LanguageDictionary, inspect:

```text
config/Migrations
src/Model/Entity
src/Model/Table
src/Controller
src/Service
src/Policy
templates
tests
```

Report:

 1. existing migrations and tables;
 2. existing Entities and associations;
 3. existing validation and application rules;
 4. existing controller actions and routes;
 5. existing services;
 6. existing fixtures and tests;
 7. current template structure;
 8. whether optimistic locking already exists;
 9. whether the plugin already uses LemonInterop;
10. schema differences between the current implementation and this assignment;
11. any data-preservation risks;
12. any duplicate or legacy classes.

Do not immediately replace the existing schema.

Reconcile the existing implementation with this assignment and preserve compatible behaviour.

Do not delete or rewrite migrations that may already have been deployed. Add forward migrations when schema changes are required.

---

# 4. Implementation order

Perform the work in this order:

```text
1. Audit and finalize schema
2. Implement Entities and associations
3. Implement Table validation and application rules
4. Implement payload contracts
5. Implement domain services
6. Implement section-specific endpoints
7. Implement backend tests
8. Add minimal plain views
9. Add rendered form-contract tests
10. Run plugin and project quality checks
```

Do not build polished views before the domain and controller tests pass.

---

# 5. Current editing scope

The current backend must support these editor areas:

```text
Lexical-entry identity
Forms
Form representations
Form property assignments
Senses
Definitions
Category memberships
Usage examples
Media attachments
Primary display media
Relationships
```

The implementation may use the existing project table names when they differ, but the responsibilities and write boundaries must remain equivalent.

---

# 5.1 Migration dump lock-file policy

Cake migrations may generate serialized baseline files in migration folders:

```text
config/Migrations/schema-dump-<connection>.lock
plugins/*/config/Migrations/schema-dump-<connection>.lock
```

These files are generated artifacts used by `migrations dump` / `bake migration_diff` workflows.

Policy for this assignment stage:

- Do not include `schema-dump-*.lock` files in normal feature commits.
- Include them only in explicit migration-baseline maintenance commits.
- If included intentionally, annotate the commit or PR with the exact command and connection used to generate the dump.

---

# 6. Schema requirements

## 6.1 Lexical entries

The lexical-entry record should support the current identity form.

Expected fields or equivalent existing fields:

```text
id
language_id
entry_type_id
part_of_speech_id
workflow_status_id
visibility_status_id
homograph_number
stable_uri or uri, when already part of the schema
lock_version
created
modified
creator_id
modifier_id
```

Associations may include:

```text
belongsTo Languages
belongsTo EntryTypes
belongsTo PartsOfSpeech
belongsTo WorkflowStatuses
belongsTo VisibilityStatuses
belongsTo Creators
belongsTo Modifiers

belongsToMany Dictionaries
belongsToMany Tags

hasMany Forms
hasMany Senses
hasMany LexicalEntryRelations
hasMany Attachments
```

Do not allow identity updates to marshal:

```text
forms
senses
definitions
representations
property assignments
usage examples
attachments
relations
```

---

## 6.2 Forms

Expected fields or equivalent:

```text
id
lexical_entry_id
form_role_id
is_canonical
order_index
lock_version
created
modified
creator_id
modifier_id
```

Associations:

```text
belongsTo LexicalEntries
belongsTo FormRoles
hasMany FormRepresentations
hasMany FormPropertyAssignments
hasMany FormRelations, when already supported
```

A Form record represents a grammatical or structural Form.

Northern and Eastern spellings must not be represented as competing Form types. They belong in Form Representation records.

Plural should normally be a semantic property of a Form rather than a dialect-specific Form type.

---

## 6.3 Form representations

Expected fields or equivalent:

```text
id
form_id
representation_type_id
language_id
language_variety_id
orthography_id
value
normalized_value, when the existing schema supports a search projection
is_preferred
order_index
lock_version
created
modified
creator_id
modifier_id
```

Associations:

```text
belongsTo Forms
belongsTo RepresentationTypes
belongsTo Languages
belongsTo LanguageVarieties
belongsTo Orthographies
```

Rules:

- preserve the submitted Unicode value exactly;
- do not replace the original value with a search-normalized value;
- use a separate normalized projection when needed;
- optional foreign keys should normalize empty strings to null;
- the route Form ID is authoritative;
- submitted form_id must not re-parent a Representation.

---

## 6.4 Form property assignments

Use the existing schema when already established.

The current editor contract may include fields equivalent to:

```text
id
form_id
ontology_property_id or property_uri
ontology_term_id or value_uri
literal_value
literal_language_id or literal_language_tag
datatype_uri
source_id
lock_version
created
modified
creator_id
modifier_id
```

The minimal LemonInterop plugin does not provide ontology database tables.

Therefore:

- use URI-backed values when that matches the current schema;
- when an established ID-backed schema exists, preserve it and add a LanguageDictionary resolver that converts records to LemonInterop URIs;
- do not create ontology registry tables merely for this endpoint;
- report the chosen representation clearly.

The route Form ID is authoritative.

---

## 6.5 Senses

Expected fields or equivalent:

```text
id
lexical_entry_id
sense_order
workflow_status_id
visibility_status_id
editorial_label
editorial_note
lock_version
created
modified
creator_id
modifier_id
```

Associations:

```text
belongsTo LexicalEntries
belongsTo WorkflowStatuses
belongsTo VisibilityStatuses
hasMany SenseDefinitions
hasMany UsageExamples
belongsToMany ClassificationCategories
hasMany SenseRelations
hasMany Attachments
```

Updating a Sense must not marshal or save its related collections.

---

## 6.6 Sense definitions

Expected fields or equivalent:

```text
id
sense_id
language_id
definition_type_id
text
source_id
is_preferred
order_index
workflow_status_id
visibility_status_id
lock_version
created
modified
creator_id
modifier_id
```

Associations:

```text
belongsTo Senses
belongsTo Languages
belongsTo DefinitionTypes
belongsTo Sources
belongsTo WorkflowStatuses
belongsTo VisibilityStatuses
```

---

## 6.7 Category memberships

Use the project’s existing category model.

The endpoint should accept one exact collection shape, preferably:

```php
[
    'classification_categories' => [
        '_ids' => [3, 7, 12],
    ],
    'lock_version' => 4,
]
```

The membership operation must not update or delete category records themselves.

---

## 6.8 Usage examples

Expected fields or equivalent:

```text
id
sense_id
language_id
language_variety_id
orthography_id
text
translation
translation_language_id
speaker_contributor_id
source_id
visibility_status_id
order_index
lock_version
created
modified
creator_id
modifier_id
```

The route Sense ID is authoritative.

---

## 6.9 Media attachments

Use the existing DigitalAssetManager integration.

Attachment metadata may include:

```text
asset_id
attachment_role_id
language_variety_id
contributor_id
source_id
visibility_status_id
caption
order_index
lock_version
```

The attachment endpoint must:

- use a typed route;
- never accept an arbitrary model alias;
- never trust a submitted foreign key;
- validate target ownership;
- validate asset and role compatibility;
- update attachment metadata without editing the underlying asset;
- unlink without deleting a shared asset.

Do not redesign DigitalAssetManager in this assignment.

---

## 6.10 Primary display media

The lexical entry may identify primary image and primary sound attachments.

Use existing schema where present.

Possible fields:

```text
primary_image_attachment_id
primary_sound_attachment_id
lock_version
```

Rules:

- the selected attachment must belong to the lexical entry;
- the asset type must match the selected role;
- restricted or incompatible assets must be rejected;
- clearing the selection should persist null.

---

## 6.11 Relationships

Use scope-specific relation records and endpoints.

Support existing relation scopes such as:

```text
Lexical Entry relations
Sense relations
Form relations
```

Expected editable metadata may include:

```text
relation_type_id
target_id
confidence_status_id
source_id
note
lock_version
```

The source ID and source type come from the route and endpoint, not request-controlled model names.

Advanced ontology reasoning remains deferred.

---

# 7. Required domain rules

Implement rules in Table classes or dedicated services as appropriate.

## Lexical-entry rules

- required parent references exist;
- homograph number follows existing project constraints;
- dictionary memberships use only permitted dictionaries;
- identity endpoint cannot update related linguistic records;
- stale lock versions are rejected where optimistic locking is used.

## Form rules

- Form belongs to the route lexical entry;
- no unauthorized re-parenting;
- no more than one canonical Form per lexical entry unless the established model explicitly permits scoped canonical Forms;
- deleting a canonical Form follows an explicit rule;
- order index is valid;
- sibling Forms are not modified by an ordinary edit.

## Representation rules

- Representation belongs to the route Form;
- selected Language Variety belongs to the chosen Language where applicable;
- selected Orthography is valid for the language or dictionary context where applicable;
- preferred Representation uniqueness is enforced in its defined scope;
- duplicate Representation rules are explicit;
- Unicode is preserved;
- normalization affects only search projections.

## Form property rules

- property is supported by LemonInterop;
- property is valid for ontolex:Form;
- exactly one value type is provided;
- controlled ontology values are allowed for the property;
- non-repeatable properties cannot be assigned twice;
- deprecated semantic values may generate warnings rather than save errors where appropriate;
- LemonInterop validation issues are converted to field-specific CakePHP errors;
- persistence remains in LanguageDictionary.

## Sense rules

- Sense belongs to the route lexical entry;
- order is valid;
- sibling Senses are unchanged;
- submitted lexical_entry_id cannot re-parent it.

## Definition rules

- Definition belongs to the route Sense;
- text is required according to existing project rules;
- preferred-definition uniqueness is enforced in its defined scope;
- Unicode and newlines are preserved;
- workflow and visibility values are allowed.

## Category rules

- selected categories exist;
- categories are permitted in the current dictionary scope;
- empty \_ids explicitly removes all memberships;
- missing collection key leaves memberships unchanged when that is the endpoint contract.

## Usage-example rules

- Usage Example belongs to the route Sense;
- translation language is required when a translation is supplied;
- text and translation preserve Unicode and line breaks;
- media records are not created from unrelated fields.

## Attachment rules

- target ownership is checked;
- arbitrary target model names are rejected;
- selected asset exists;
- role matches asset type;
- attachment deletion does not delete a shared asset.

## Relationship rules

- source belongs to the route context;
- target exists and is permitted for the relation scope;
- duplicate edges are rejected;
- source and target types match the relation type;
- inverse creation occurs only where already configured;
- inverse and original creation use one transaction;
- failure rolls back the complete operation.

---

# 8. Payload contracts

Create explicit allowlists for every endpoint.

Prefer small request DTOs or payload-normalization services where they improve clarity.

Do not pass unrestricted request data directly to patchEntity().

## Identity payload

Allowed:

```text
language_id
entry_type_id
part_of_speech_id
workflow_status_id
visibility_status_id
homograph_number
dictionaries._ids
tags._ids
lock_version
```

Forbidden:

```text
forms
representations
form_property_assignments
senses
definitions
usage_examples
attachments
relations
created
modified
creator_id
modifier_id
uri
```

## Form payload

Allowed:

```text
form_role_id
is_canonical
order_index
lock_version
```

Parent lexical-entry ID comes from the route.

## Representation payload

Allowed:

```text
representation_type_id
language_id
language_variety_id
orthography_id
value
is_preferred
order_index
lock_version
```

Parent Form ID comes from the route.

## Form property payload

Allowed:

```text
ontology_property_id or property_uri
ontology_term_id or value_uri
literal_value
literal_language_id or literal_language_tag
datatype_uri
source_id
lock_version
```

Parent Form ID comes from the route.

## Sense payload

Allowed:

```text
sense_order
workflow_status_id
visibility_status_id
editorial_label
editorial_note
lock_version
```

Parent lexical-entry ID comes from the route.

## Definition payload

Allowed:

```text
language_id
definition_type_id
text
source_id
is_preferred
order_index
workflow_status_id
visibility_status_id
lock_version
```

Parent Sense ID comes from the route.

## Usage-example payload

Allowed:

```text
language_id
language_variety_id
orthography_id
text
translation
translation_language_id
speaker_contributor_id
source_id
visibility_status_id
order_index
lock_version
```

## Relationship payload

Allowed:

```text
relation_type_id
target_id
confidence_status_id
source_id
note
lock_version
```

Do not accept source type or source ID from an unrestricted request field.

---

# 9. Required service layer

Use focused domain services. Reuse good existing services rather than duplicating them.

A reasonable service set is:

```text
LexicalEntryIdentityService
FormService
FormRepresentationService
FormPropertyAssignmentService
SenseService
SenseDefinitionService
CategoryMembershipService
UsageExampleService
MediaAttachmentService
PrimaryMediaService
RelationshipService
LexicalEntryEditorQueryService
```

Exact names may follow project conventions.

Each write service should:

 1. accept a typed ID and normalized payload;
 2. load the route parent;
 3. load the target child through the parent scope where editing;
 4. enforce ownership;
 5. allowlist fields;
 6. patch only the owned Entity;
 7. run validation and rules;
 8. use a transaction where multiple writes are required;
 9. return a structured result or saved Entity;
10. avoid rendering HTML.

Do not create one giant LexicalEntryEditorService.

---

# 10. LemonInterop integration

Use LemonInterop only for semantic concerns.

For a Form property assignment, construct the equivalent of:

```php
new SemanticAssignment(
    targetClassUri: Ontolex::FORM,
    propertyUri: $propertyUri,
    ontologyTermUri: $valueUri,
    literalValue: $literalValue,
    languageTag: $languageTag,
    datatypeUri: $datatypeUri,
    existingAssignmentCount: $existingCount,
);
```

Call:

```text
SemanticAssignmentValidatorInterface
```

Translate LemonInterop issues into LanguageDictionary validation errors.

Suggested mappings:

```text
unsupported_property
    → property field

invalid_domain
    → property field

missing_value
    → value field

multiple_value_types
    → both value controls or form-level error

invalid_value_type
    → value field

invalid_controlled_value
    → ontology-term field

non_repeatable_property
    → property field

deprecated_property
    → warning

deprecated_value
    → warning
```

LanguageDictionary decides whether warnings are shown or stored.

LemonInterop must not save the assignment.

---

# 11. Required endpoints

Follow existing route conventions when possible.

Use nested, typed routes so parent ownership is explicit.

## Lexical-entry identity

```text
GET   /lexical-entries/{entryId}/edit
PATCH /lexical-entries/{entryId}/identity
```

## Forms

```text
GET   /lexical-entries/{entryId}/forms/add
POST  /lexical-entries/{entryId}/forms
GET   /lexical-entries/{entryId}/forms/{formId}/edit
PATCH /lexical-entries/{entryId}/forms/{formId}
DELETE /lexical-entries/{entryId}/forms/{formId}
```

## Representations

```text
GET   /forms/{formId}/representations/add
POST  /forms/{formId}/representations
GET   /forms/{formId}/representations/{representationId}/edit
PATCH /forms/{formId}/representations/{representationId}
DELETE /forms/{formId}/representations/{representationId}
```

## Form properties

```text
GET   /forms/{formId}/properties/add
POST  /forms/{formId}/properties
GET   /forms/{formId}/properties/{assignmentId}/edit
PATCH /forms/{formId}/properties/{assignmentId}
DELETE /forms/{formId}/properties/{assignmentId}
```

## Senses

```text
GET   /lexical-entries/{entryId}/senses/add
POST  /lexical-entries/{entryId}/senses
GET   /lexical-entries/{entryId}/senses/{senseId}/edit
PATCH /lexical-entries/{entryId}/senses/{senseId}
DELETE /lexical-entries/{entryId}/senses/{senseId}
```

## Definitions

```text
GET   /senses/{senseId}/definitions/add
POST  /senses/{senseId}/definitions
GET   /senses/{senseId}/definitions/{definitionId}/edit
PATCH /senses/{senseId}/definitions/{definitionId}
DELETE /senses/{senseId}/definitions/{definitionId}
```

## Categories

```text
GET   /senses/{senseId}/categories/edit
PATCH /senses/{senseId}/categories
```

## Usage examples

```text
GET   /senses/{senseId}/examples/add
POST  /senses/{senseId}/examples
GET   /senses/{senseId}/examples/{exampleId}/edit
PATCH /senses/{senseId}/examples/{exampleId}
DELETE /senses/{senseId}/examples/{exampleId}
```

## Media attachments

Use typed target endpoints, for example:

```text
POST /lexical-entries/{entryId}/attachments
POST /forms/{formId}/attachments
POST /senses/{senseId}/attachments
POST /examples/{exampleId}/attachments
```

Do not expose a generic request-controlled:

```text
/model/{model}/{foreignKey}
```

endpoint.

## Relationships

Use scope-specific endpoints:

```text
POST /lexical-entries/{entryId}/relations
POST /forms/{formId}/relations
POST /senses/{senseId}/relations
```

Adapt route names to existing plugin conventions, but preserve parent-scoped ownership.

---

# 12. Controller requirements

Controllers should be thin.

They may:

- read route parameters;
- enforce request methods;
- authorize through existing project hooks;
- pass normalized request data to a service;
- set flash messages;
- redirect;
- set Entities and option collections for views.

Controllers must not:

- contain semantic catalogue arrays;
- implement duplicate detection directly;
- perform multi-table transaction logic;
- query arbitrary model aliases;
- render LemonTools composites;
- trust submitted parent IDs.

When validation fails:

- render the submitted Entity or DTO state;
- preserve submitted values;
- display field errors;
- do not reload the old database state over the submission.

---

# 13. Minimal plain views

The backend must be usable before LemonTools is introduced.

Create or adapt minimal CakePHP templates.

Required pages:

```text
LexicalEntries/index.php
LexicalEntries/view.php
LexicalEntries/add.php
LexicalEntries/edit.php
```

Use plain CakePHP FormHelper controls and simple HTML headings, tables, and links.

## Minimal edit page

The edit page may be a simple vertical document:

```text
Lexical Entry Identity
[identity form]

Forms
[read-only list]
[Add Form]

Senses
[read-only list]
[Add Sense]

Media
[read-only list]
[Manage attachments]

Relationships
[read-only list]
[Add relation]
```

Requirements:

- each editable area has its own independent <form>;
- no nested forms;
- related lists inside the page are read-only;
- child edits may use separate full pages;
- no JavaScript is required;
- no AJAX is required;
- validation errors render normally;
- successful updates redirect to a predictable editor anchor.

## Child views

Provide minimal add/edit views for:

```text
Forms
FormRepresentations
FormPropertyAssignments
Senses
SenseDefinitions
UsageExamples
CategoryMemberships
Attachments, where owned by this plugin
Relationships
```

Do not build:

- Bootstrap card systems;
- accordions;
- modal loading;
- client-side nested row generation;
- DOMMutationBinder behaviour;
- dynamic composite rendering;
- PresentationConfig-driven full editor layouts.

Those belong to LemonTools and the later integrated view phase.

---

# 14. Query preparation for views

Add one focused query service or finder for loading the editor page.

For example:

```text
LexicalEntryEditorQueryService
```

or:

```php
LexicalEntriesTable::findForEditor()
```

It should load only the associations needed for the plain editor.

Avoid:

- unbounded recursive containment;
- loading complete asset payloads;
- helpers querying the database;
- loading full related graphs for index rows.

The controller prepares all view data.

Templates must not call TableLocator.

---

# 15. Required test layers

Use these test layers:

```text
Table and Entity tests
Domain service tests
Payload contract tests
Controller integration tests
Rendered form-contract tests
Architecture tests
```

Browser tests are not required in this assignment because the views are plain HTML without AJAX.

---

# 16. Table and Entity tests

Add tests for:

## Associations

- each required association exists;
- foreign keys match the schema;
- dependent/cascade behaviour is deliberate;
- shared records are not accidentally deleted.

## Validation

- required fields;
- optional foreign keys;
- field lengths;
- numeric ranges;
- boolean handling;
- Unicode preservation;
- invalid foreign keys;
- lock versions.

## Application rules

- one canonical Form per lexical entry;
- preferred Representation uniqueness;
- preferred Definition uniqueness;
- parent ownership;
- permitted category memberships;
- duplicate relation prevention;
- primary-media ownership;
- semantic property constraints.

Do not test only whether save() returned true. Assert persisted state.

---

# 17. Service tests

Every service should have success, validation-failure, ownership-failure, and isolation tests.

Examples:

```text
LexicalEntryIdentityServiceTest
FormServiceTest
FormRepresentationServiceTest
FormPropertyAssignmentServiceTest
SenseServiceTest
SenseDefinitionServiceTest
CategoryMembershipServiceTest
UsageExampleServiceTest
MediaAttachmentServiceTest
PrimaryMediaServiceTest
RelationshipServiceTest
```

For each update service, take snapshots of unrelated records before and after.

Example contract:

```text
Updating identity:
    changes owned lexical-entry fields
    changes dictionary memberships when supplied
    does not change Forms
    does not change Senses
    does not change property assignments
    does not change media
```

---

# 18. Controller integration tests

Use CakePHP IntegrationTestTrait and the repository’s normal test application.

Include CSRF and FormProtection where enabled:

```php
$this->enableCsrfToken();
$this->enableSecurityToken();
```

Required categories:

## Identity

```text
valid identity update succeeds
forbidden nested data is discarded or rejected
Forms remain unchanged
Senses remain unchanged
stale lock version is rejected
Unicode values survive
validation failure redisplays submitted values
```

## Child ownership

For every child endpoint:

```text
route parent is authoritative
submitted parent ID cannot re-parent the child
child outside route parent is rejected
unknown parent returns 404
unauthorized parent returns 403 where policy tests exist
```

## Forms

```text
create Form for route entry
reject second canonical Form
edit only selected Form
delete according to canonical rules
```

## Representations

```text
create for route Form
preserve Unicode
reject invalid language variety
reject invalid orthography
reject duplicate preferred Representation
do not modify sibling Representations
```

## Form properties

```text
valid grammatical number saves
noun is rejected as grammatical number
property on wrong semantic domain is rejected
term plus literal is rejected
non-repeatable property cannot be added twice
LemonInterop structured issues become field errors
```

## Senses and Definitions

```text
create Sense for route entry
edit selected Sense only
create Definition for route Sense
preserve newlines and Unicode
reject duplicate preferred Definition in its scope
do not modify sibling Definitions
```

## Categories

```text
replace Sense memberships
empty explicit list removes all memberships
missing key leaves memberships unchanged when documented
categories themselves are not deleted
```

## Usage examples

```text
create for route Sense
require translation language when translation exists
preserve Unicode and line breaks
do not modify Sense
```

## Attachments

```text
reject arbitrary target model
reject attachment to unauthorized target
reject incompatible asset role
editing attachment metadata does not edit Asset
unlinking does not delete shared Asset
```

## Relationships

```text
reject source tampering
reject wrong target scope
reject duplicate edge
transaction rolls back when inverse creation fails
```

---

# 19. Payload contract tests

Test each payload allowlist independently when a payload DTO or normalizer exists.

Required semantics:

```text
missing key
empty string
null
"0"
0
false
empty array
```

Important distinctions:

```text
missing field:
    leaves existing value unchanged where appropriate

explicit empty string:
    clears only when clearing is allowed

explicit empty _ids array:
    removes all memberships

missing _ids key:
    leaves memberships unchanged
```

Reject malformed collection shapes such as:

```text
dictionaries = "1,2"
dictionaries[_ids] = "1"
dictionaries[_ids] = {"unexpected": 1}
```

---

# 20. Unicode fidelity tests

Test representative linguistic strings containing:

```text
combining marks
modifier-letter apostrophes
curly apostrophes
plain apostrophes
accented characters
uppercase and lowercase forms
spaces
punctuation
line breaks
```

For Representation and Definition data, compare:

```text
submitted request
patched Entity
database value
rendered edit control
```

The original linguistic value must remain unchanged.

A normalized search projection may differ, but it must be stored separately.

---

# 21. Rendered form-contract tests

Render each plain form and inspect its HTML using DOMDocument and DOMXPath or the repository’s existing HTML assertion helpers.

Test:

```text
exactly one intended form element
correct action
correct method
expected input names
forbidden input names absent
hidden ID and lock-version fields where appropriate
labels point to input IDs
no nested forms
save button belongs to the correct form
related read-only lists contain no editable controls
```

For the identity form, assert that these are absent:

```text
forms[
senses[
definitions[
representations[
usage_examples[
attachments[
relations[
```

For child forms, assert that editable parent IDs are absent or ignored.

---

# 22. FormProtection and security tests

Where FormProtection is enabled, test:

```text
valid generated token is accepted
missing CSRF token is rejected
missing FormProtection token is rejected
unexpected field with the original form token is rejected
tampered locked hidden value is rejected
only documented dynamic fields are unlocked
unlocked fields still pass application allowlists
```

Do not create a token for an already-tampered payload and call that a tampering test.

Render the original form, preserve its token, then alter the payload.

---

# 23. Architecture tests

Add tests ensuring:

```text
LanguageDictionary does not place semantic catalogue definitions in controllers
LanguageDictionary does not import LemonTools helpers in backend services
Table and service classes do not render HTML
templates do not query TableLocator
controllers do not use arbitrary request-controlled model aliases
LemonInterop does not import LanguageDictionary classes
```

Also scan for dangerous generic attachment or relation patterns such as:

```text
TableRegistry::get($requestValue)
getTableLocator()->get($requestValue)
request-controlled model names
request-controlled class names
request-controlled method names
```

---

# 24. Explicit exclusions

Do not implement:

- full LemonTools PresentationConfig;
- generic Bootstrap helpers;
- accordions;
- modals;
- AJAX fragment replacement;
- DOMMutationBinder;
- generalized composite rendering;
- dynamic method invocation from passed parameters;
- ontology database tables;
- ontology RDF import;
- RDF-to-CakePHP import;
- application profiles;
- semantic relationship reasoning;
- generic RDF mapping registry;
- full public dictionary redesign;
- advanced publication workflow;
- extensive asset-management redesign.

Do not add elaborate abstractions solely for possible future use.

---

# 25. Suggested implementation slices

Work in these tested slices.

## Slice 1 — Schema and associations

Deliver:

```text
forward migrations where needed
Entities
Tables
associations
basic validation
fixtures
schema tests
```

Exit condition:

```text
The revised Entity graph can be loaded and persisted in tests.
```

## Slice 2 — Identity, Forms, and Representations

Deliver:

```text
identity service and endpoint
Form service and endpoints
Representation service and endpoints
plain views
tests
```

Exit condition:

```text
A lexical entry can be edited, and Forms and spellings can be managed
without modifying unrelated records.
```

## Slice 3 — Form semantic properties

Deliver:

```text
LanguageDictionary-to-LemonInterop resolver
Form property service
semantic validation integration
plain views
tests
```

Exit condition:

```text
Plural is accepted as grammatical number.
Noun is rejected as grammatical number.
```

## Slice 4 — Senses and Definitions

Deliver:

```text
Sense service and endpoints
Definition service and endpoints
plain views
tests
```

Exit condition:

```text
Multiple Senses and Definitions can be managed independently.
```

## Slice 5 — Categories and Usage Examples

Deliver:

```text
category membership service
Usage Example service
plain views
tests
```

Exit condition:

```text
Sense categories and examples can be updated without modifying
the Sense’s direct fields or sibling records.
```

## Slice 6 — Media and Relationships

Deliver:

```text
typed attachment endpoints
primary-media service
scope-specific relationship services
plain views
tests
```

Exit condition:

```text
Attachments and relations enforce target ownership and transactional rules.
```

Do not continue to the next slice while the current slice’s tests fail.

---

# 26. Commands to run

Determine the repository’s actual equivalents.

At minimum:

```bash
composer dump-autoload
```

```bash
vendor/bin/phpunit \
  plugins/LanguageDictionary/tests/TestCase
```

Run with readable test names:

```bash
vendor/bin/phpunit \
  --testdox \
  plugins/LanguageDictionary/tests/TestCase
```

Run the LemonInterop suite to detect integration regressions:

```bash
vendor/bin/phpunit \
  plugins/LemonInterop/tests/TestCase
```

Run the full suite:

```bash
vendor/bin/phpunit
```

Run coding standards:

```bash
vendor/bin/phpcs \
  plugins/LanguageDictionary/src \
  plugins/LanguageDictionary/templates \
  plugins/LanguageDictionary/tests
```

Run configured static analysis:

```bash
vendor/bin/phpstan analyse \
  plugins/LanguageDictionary/src
```

Do not claim tools passed unless they were executed.

---

# 27. Definition of done

This assignment is complete only when:

 1. the current schema and migrations have been audited;
 2. necessary forward migrations are implemented safely;
 3. required Entities and associations exist;
 4. endpoint-specific payload allowlists exist;
 5. each editor section has an independent service;
 6. each child endpoint derives its parent from the route;
 7. submitted parent IDs cannot re-parent children;
 8. lexical-entry identity updates do not modify Forms or Senses;
 9. Form edits do not modify Representations or properties;
10. Sense edits do not modify Definitions or Usage Examples;
11. Unicode survives request, Entity, database, and rendered form;
12. LemonInterop validates current semantic Form properties;
13. plural is valid for grammatical number;
14. noun is invalid for grammatical number;
15. one canonical Form rule is enforced;
16. preferred Representation and Definition rules are enforced;
17. category empty-list and missing-key semantics are tested;
18. media endpoints do not accept arbitrary model names;
19. relationship operations enforce source and target scope;
20. transactions roll back partial multi-record operations;
21. plain CakePHP views allow all current workflows without JavaScript;
22. no nested HTML forms exist;
23. plugin tests pass;
24. LemonInterop tests still pass;
25. full project test results are reported;
26. PHPCS results are reported;
27. PHPStan results are reported where configured;
28. no LemonTools composite UI implementation was added.

---

# 28. Required completion report

When finished, provide:

## Repository audit

Summarize the initial schema and code state.

## Schema changes

List:

```text
migrations added
tables changed
columns added
indexes added
constraints added
data-preservation decisions
```

## Domain implementation

List:

```text
Entities
Tables
associations
validation rules
application rules
services
```

## Endpoints

List every route and controller action added or changed.

## Views

List every minimal template created or changed.

Confirm that the views:

```text
use plain CakePHP FormHelper controls
contain no nested forms
require no JavaScript
do not use LemonTools composites
```

## LemonInterop integration

Explain:

```text
which semantic interfaces are used
how property and value URIs are resolved
how semantic issues become CakePHP validation errors
```

## Tests

Report exact commands and results:

```text
LanguageDictionary PHPUnit
LemonInterop PHPUnit
full project PHPUnit
PHPCS
PHPStan
```

Include:

```text
test count
assertion count
failures
errors
skipped tests
```

## Production defects discovered

For each:

```text
test that exposed it
defect
smallest correction
```

## Boundary confirmation

Confirm whether the assignment added any:

```text
LemonTools composite helpers
AJAX framework
DOMMutationBinder work
ontology database
RDF importer
generic RDF mapping registry
```

The expected answer is no.

## Remaining work

Describe the next assignment without implementing it:

```text
Build the LemonTools presentation kernel and integrate one vertical
LanguageDictionary editing workflow using reusable Bootstrap helpers,
immutable PresentationConfig, declarative composite render plans,
and progressive AJAX enhancement.
```

This prompt is intentionally large, but its implementation is divided into six gated slices. Copilot should complete and test each slice before proceeding rather than attempting the entire backend in one unverified change.



git add .gitignore \
  docs/planning/plugins-staged-mutual-mvp.md \
  plugins/LanguageDictionary/config/routes.php \
  plugins/LanguageDictionary/src \
  plugins/LanguageDictionary/templates \
  plugins/LanguageDictionary/tests

git restore --staged plugins/LanguageDictionary/config/Migrations/schema-dump-default.lock 2>/dev/null || true

git status --short
git diff --cached --name-status
