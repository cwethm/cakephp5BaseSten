# UI/UX ↔ Backend Framework: Convergence Plan

Status: planning only, nothing implemented. Branch `kilo/dynamic-shade-cxz`.
Implementer must follow `docs/COPILOT_ENGINEERING_PROTOCOL.md` (test-first, one
slice at a time, full gate green + owner approval between slices).

## 1. Goal and strategy

Goal: every future Action/View is built the same way, from reusable CakePHP
constructs (Behaviors, Table rules/finders, Components, Views, Helpers, named
routes) plus the LemonTools client contract, with minimal per-entity code.

Owner strategy (kept): views are rebuilt only once the framework is ready; the
LanguageDictionary **edit page is the testbed** that proves each increment.

Diagnosis: direction is right, method needs tuning. Generic protocol logic was
written *inside the testbed* (`LanguageDictionary\Controller\AppController`)
instead of in the framework, so the testbed proves the editor, not the framework.

### Adoption rules (every slice)
1. **Same-slice adoption.** A generic capability lands in the framework (LemonTools
   or `App\Model\Behavior`) and is consumed by the testbed in the same slice.
2. **Testbed holds domain code only:** routes, Table rules/finders, services,
   spec construction, templates. No generic helpers in domain plugins.
3. **Two consumers = done.** Primary: FormRepresentations editor. Second:
   FormPropertyAssignments editor (already uses add/edit/delete fragment flow and
   `lock_version`). A unit is done when both use it with no copied code.
4. **Gaps found in the testbed become framework tasks,** never local patches.

## 2. Evidence summary

Built, not yet used by testbed (expected; each gets an adoption slice):
`FieldPresentationSpec`, `OptionPresentationSpec`, `ActionPresentationSpec`,
`FormPresentationConfig`, `FeedbackSpec`, `FragmentResponseComponent`,
`DataTablePresentationConfig`+`ConfigValidator` (DataTableHelper ignores them and
emits legacy `data-datatable`/`data-model`/`context_model`), `DynamicFormHelper`.

Duplicated: fragment-mode detection ×3 (`FragmentResponseComposer`, unused LD
`ResponseModeComponent`, LD `AppController`); option queries in
`DependentOptionsController` and `FormRepresentationsController`; `toNullableInt`
×3; lock-error parsing in `AppController::extractErrors` and
`templates/FormRepresentations/edit_for_form.php:15-33`; two JSON shapes
(fragment envelope vs `{type,target,empty,options}`).

CakePHP conventions bypassed:
- Optimistic lock enforced only in `LexicalEntriesTable::beforeSave` and racy
  (SELECT `:282`, then unconditional UPDATE); 9 other `lock_version` tables rely on
  per-action controller checks.
- Validation in controller (`buildRepresentationValidationResult`), uniqueness in
  service (`wouldCreateSecondPreferredRepresentation`) instead of validator/`buildRules`.
- Allowed fields duplicated (service `ALLOWED_FIELDS` vs entity `$_accessible`);
  `$_accessible` exposes `creator_id`, `modifier_id`, `created`, `modified`.
- No `_name` routes; URL literals `'/language-dictionary/…'` in templates/controllers.
- Fragments rendered by `new AppView(...)` by hand.
- 21 `catch (Throwable)` blocks in LD return empty results.
- Runtime schema probing (`removeUnavailableOptionalColumns`, `hasPhysicalTable`);
  migrations guarded with `hasColumn` (drift-tolerant).

**Test schema root cause (new, verify in task 0):** `tests/bootstrap.php:60` runs
`(new Migrator())->run()` = app migrations only. LD migrations
(`plugins/LanguageDictionary/config/Migrations`) are never applied to the test DB,
and CakePHP 5 ignores fixture `$fields` (e.g. `FormRepresentationsFixture.php:10`).
So LD test schema is whatever pre-exists in `cakephp_test`. This explains release
blocker #4 and plausibly blocker #1: the conflict test (`Slice2EditorControllerTest:339`,
submits `lock_version=0` vs fixture `1`) only returns 200 if the column is absent.

## 3. Target architecture

| Layer | Construct | Owns | Home |
|---|---|---|---|
| Persistence invariants | Behaviors `OptimisticLock`, `Authorship` | atomic `UPDATE … WHERE lock_version=?`, `stale` error, creator/modifier stamping | `App\Model\Behavior` |
| Domain rules | `validationDefault`, `buildRules`, finders (`selectable`, `optionList`) | validation, uniqueness, option queries | domain plugin |
| Write orchestration | Service → `EditorWriteResult` | multi-entity transactions | domain plugin |
| HTTP protocol | `LemonTools.FragmentResponse` component | mode detection, 200/422/409/403/404 mapping, error map (`{}` when empty), resource, focus target, envelope | LemonTools |
| Fragment rendering | `LemonTools\View\FragmentView` | layout-less, script-free component HTML | LemonTools |
| Markup | FormHelper (BootstrapUI) + `ModalLauncher`, `DataTable`, small `StenAttrs` helper | `data-sten-*`, ids, a11y | LemonTools |
| Client | `DOMMutationBinder` + `webroot/js/{core,bindings}` | behaviour only | LemonTools (hosted in app webroot) |
| URLs | named routes, `Router::url(['_name'=>…])`, `data-sten-url-template` | endpoints | domain plugin |

Target controller action shape (≈15 lines): load scoped entity → service →
`$this->FragmentResponse->respond($result, $plan)` / plain redirect.

## 4. Ordered slices

Each slice: failing tests first; adoption rules apply; validation per §6.

**0. Deterministic testbed tests (no production code).**
- Add testsuite `LanguageDictionary` → `plugins/LanguageDictionary/tests/TestCase/`
  in `phpunit.xml.dist`.
- `composer.json` `autoload-dev`: add `"LanguageDictionary\\Test\\": "plugins/LanguageDictionary/tests/"`
  (currently absent; only `App\Test`, `Cake\Test`, `LemonInterop\Test`), then `composer dump-autoload`.
- `tests/bootstrap.php`: replace `run()` with
  `(new Migrator())->runMany([[], ['plugin' => 'LanguageDictionary']])`
  (verify signature in installed `cakephp/migrations` 4.x; vendor not present in planning sandbox).
- Usermgmt schema (CI blocker #8) is out of scope here; note it in the report.
- Run suite; record failures and causes in a short report under `docs/reports/`.
- Accept: suite runs in CI from a clean DB; failures (if any) are real code defects.

**1. OptimisticLockBehavior.**
- Mechanism (Behaviors cannot add WHERE to the ORM's own UPDATE): in `beforeSave`
  for non-new entities, run
  `updateAll(['lock_version' => $v + 1], [pk => $id, 'lock_version' => $v])`
  where `$v` = submitted/original `lock_version`. `save()` is atomic by default, so
  this runs inside the save transaction and holds the row lock until commit.
  - 0 affected rows → `setError('lock_version', ['stale' => …])`, `$event->stopPropagation()`,
    return false.
  - 1 row → `$entity->set('lock_version', $v + 1)` and mark clean for that field.
  - New entities: default `lock_version = 1`.
  - Guard: throw if the table's save is run with `atomic => false`.
- Test the race deterministically: load entity, bump the row via `updateAll` in the
  test, then save → `stale` error and row unchanged.
- Known interaction: release report notes the stale-lock *smoke* returns 400 from
  FormProtection. `lock_version` is a signed hidden field; the smoke must submit the
  rendered value from an older page load, not edit the field. Fix the smoke, not the lock.
- Attach to all 10 `lock_version` tables; remove `LexicalEntriesTable::beforeSave`
  lock code and `AppController::buildStaleLockConflictResult`.
- Tests: behavior unit (stale, fresh, new entity default 1); representation and
  property-assignment conflict → 409.

**2. Fragment protocol in `FragmentResponseComponent`.**
- Move `extractErrors`, `resolveFailureStatus`, `resolveFocusTarget`, `buildResource`
  (entity-based, domain-neutral) into the component; add
  `respond(WriteOutcome $result, FragmentPlan $plan): Response`.
- `FragmentPlan` (LemonTools, `final readonly`), proposed fields:
  - `string $resourceType`
  - `Closure(EditorWriteResult): list<FragmentSpec> $onSuccess` (e.g. re-render collection)
  - `Closure(EditorWriteResult): FragmentSpec $onFailure` (form fragment, used for 422 and 409)
  - `array<string,string> $focusMap`, `?string $focusFallback`
  - `?string $successFocus`, `bool $closeModalOnSuccess = true`
  - `array<string,string> $messages` (`success`/`validation`/`conflict` overrides)
- `EditorWriteResult` is LanguageDictionary-owned today; LemonTools must not import it.
  Introduce `LemonTools\Presentation\WriteOutcome` interface
  (`isSuccess()`, `getEntity()`, `getMessage()`); `EditorWriteResult` implements it.
- Encode empty `errors` as `{}`. Client-safe: `ValidationFocusBinding.js:57`
  already treats any object (incl. `[]`) as a map, so this is a contract fix only.
- Delete LD `ResponseModeComponent`, `AppController::prefersFragmentResponse`,
  `composeFragmentResponse`.
- Consumers: FormRepresentations + FormPropertyAssignments controllers.
- Tests: component unit per status; contract test `"errors":{}`; existing editor tests green.

**3. FragmentView.**
- `viewBuilder()->setClassName('LemonTools.Fragment')`, no layout, strips `<script>`.
- Replace `renderPluginTemplate/Element`.
- Test: fragment HTML has no layout markers (closes "modal returned whole layout").

**4. Validation and rules into the ORM.**
- Placement rule (goes into the recipe):
  - field-level → `validationDefault`;
  - integrity/uniqueness/ownership → `buildRules`;
  - semantic (ontology) constraints → LemonInterop validator called by the service,
    mapped to entity errors (stays in service — LemonInterop is the authority);
  - controllers never validate.
- Representations: `value` required → validator; single preferred per form →
  `buildRules`. Remove `buildRepresentationValidationResult` and
  `wouldCreateSecondPreferredRepresentation`.
- PropertyAssignments: `property_uri` required (`FormPropertyAssignmentService.php:203`)
  → validator; semantic issue mapping (`:271-289`) stays, but moves into one
  reusable mapper (issue code → field) if a second semantic consumer appears.
- Tests: table rule tests; editor 422 tests unchanged.

**5. Mass assignment + Authorship.**
- `$_accessible` on those 7 entities: remove `creator_id`, `modifier_id`, `created`, `modified`.
- Service field lists derive from one constant per entity (or entity accessibility).
- `AuthorshipBehavior` stamps `creator_id` (new) / `modifier_id` (every save) from
  a save option `authorId`; the Behavior never reads the request or session.
  Services receive `?int $authorId` from the controller
  (`$this->UserAuth->getUserId()`, `UserAuthComponent.php:764`) and pass it to `save()`.
- Scope: the 7 entities exposing these fields (LexicalEntry, Form,
  FormRepresentation, FormPropertyAssignment, Sense, SenseDefinition, UsageExample)
  — attach behavior only where columns exist.
- Tests: tampered `creator_id` ignored; author set on create; modifier updated on edit;
  no `authorId` → fields untouched.

**6. Named routes.**
- `_name` on every LD route; templates/controllers/`ModalLauncher` calls use
  `['_name' => …]`.
- Tests: reverse-routing; grep gate for `'/language-dictionary/` literals in templates/src.

**7. Option finders + `OptionPresentationSpec`.**
- Finders `optionList` on LanguageVarieties/Orthographies; dependent endpoint and
  edit actions share them; response built from `OptionPresentationSpec`.
- Replace `catch (Throwable)` in touched code with specific exceptions + logging.
- Remove runtime schema probing once slice 0 guarantees schema.

**8. DataTableHelper honours its contract.**
- Accept validated `DataTablePresentationConfig`; canonical `data-sten-*`; legacy
  attributes only via `CompatibilityLayer`; actions from `ActionPresentationSpec`
  with server URLs.
- Consumers: `representations_collection.php`, `properties_collection.php`.

**9. Recipe.** `docs/recipes/enhanced-editor.md` extracted from the converged
editors, every snippet citing its test. Becomes the guardrails' worked example.

**10. Bake templates** (LemonTools `templates/bake/`) for action, template,
collection element, tests — generated output must equal the recipe.

**11. Boundary script** `scripts/check-ui-boundaries.sh` in CI: no
`LemonInterop\`/`LanguageDictionary\` in LemonTools; no `fetchTable`/`TableRegistry`
in LemonTools; `rdf` only as rejected key in `ConfigValidator`/`CompatibilityLayer`;
no URL literals; no new `catch (Throwable)`; no new `webroot/js/*.js` outside
`core/`,`bindings/`. Must pass on the tree when added.

Deferred: DynamicFormHelper growth, DataTable JS binding, pagination/filter
bindings, action menus, Sense/Definition editors (adopt recipe after slice 10).

## 4a. Adoption map (what each slice removes from the testbed)

| Slice | Framework unit | Consumer 1 / 2 | Testbed code deleted |
|---|---|---|---|
| 1 | `OptimisticLockBehavior` | Representations / PropertyAssignments | `LexicalEntriesTable::beforeSave` lock block, `AppController::buildStaleLockConflictResult` |
| 2 | `FragmentResponseComponent::respond` + `FragmentPlan` | both controllers (edit; add/delete for PropertyAssignments, delete uses mode `remove`) | `prefersFragmentResponse`, `composeFragmentResponse`, `extractErrors`, `resolveFailureStatus`, `resolveFocusTarget`, `buildResource`, `ResponseModeComponent` |
| 3 | `FragmentView` | both | `renderPluginTemplate`, `renderPluginElement` |
| 4 | Table validator/rules | Representations (value, preferred) / PropertyAssignments (its service checks) | controller/service validation helpers |
| 5 | `AuthorshipBehavior` | both | payload-supplied author fields |
| 6 | named routes | both templates + collection elements | URL literals |
| 7 | `optionList` finders + `OptionPresentationSpec` | Representations edit + `DependentOptionsController` | `languageVarietyList`, `orthographyList`, `toNullableInt` copies, local `jsonResponse` |
| 8 | DataTableHelper on config | `representations_collection.php` / `properties_collection.php` | hand-written `<table>` markup |

## 4b. Success criteria (framework is "in use")
- `LanguageDictionary\Controller\AppController` contains no protocol/rendering helpers.
- Both editor controllers' fragment actions follow the target shape; no copied helpers.
- Envelope, status codes and markup for both editors produced only by LemonTools units.
- Recipe snippets each cite a passing test; bake output reproduces the second editor.
- Boundary script green in CI; LD suite runs in CI from an empty test DB.

## 4c. Out of scope
DAM, Usermgmt migration, compat-alias removal, real-browser a11y harness
(release blocker #5), PHPCS/PHPStan backlog outside touched files, rename of
LemonTools.

## 5. Decisions
- No form engine: FormHelper + BootstrapUI; LemonTools adds specs + `data-sten-*`.
- Behaviors in `App\Model\Behavior` (LemonTools never touches models).
- Generators only after two hand-built consumers match the recipe.
- Second consumer: FormPropertyAssignments.

## 6. Validation (every slice)
`vendor/bin/phpunit` (incl. LD suite), `npm run test:lemon-tools`,
`scripts/check-review-copy-test-boundary.sh`, `scripts/ui-smoke/run-all.sh`,
`scripts/ui-smoke/run-full-workflow.sh`, PHPStan L8 + PHPCS on touched files,
boundary script from slice 11.

## 7. Risks
- Slice 0 may surface more failures than the two known → triage report before slice 1.
- Slice 1 changes save semantics on 10 tables → full LD suite + persistence smokes.
- FormProtection: fragment forms keep signed fields; tamper tests must stay green.
- Release 0.1 blockers overlap slices 0–3; owner decides whether 0.1 waits for them.

## 8. Handover
Copy this file to `docs/plans/ui-backend-framework-convergence.md` (planning
sandbox is not visible to other agents).
