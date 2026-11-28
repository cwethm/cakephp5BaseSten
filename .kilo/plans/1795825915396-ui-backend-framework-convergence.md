# Official Plan: UI/UX ↔ Backend Framework Convergence

Status: **approved for future execution; nothing implemented.** Date 2026-11-28.
Execute under `docs/COPILOT_ENGINEERING_PROTOCOL.md`: test-first, one slice per
session, full gate green and owner approval before the next slice.

## 1. Goal

Every future Action/View is built the same way from CakePHP constructs
(Behaviors, Table validators/rules/finders, Components, View classes, Helpers,
named routes) plus the LemonTools client contract (`data-sten-*`, fragment
envelope, `sten:*` events), with minimal per-entity code.

Acceptance goals:
- **G1** one markup contract (`data-sten-*`), shared by PHP helpers and JS bindings;
- **G2** one response contract (fragment envelope) from one component;
- **G3** each rule in its CakePHP layer; thin controllers;
- **G4** a new editor needs only domain code + templates;
- **G5** presentation from validated config/specs;
- **G6** safe by default (FormProtection, field allow-lists, atomic locking, no swallowed errors);
- **G7** conventions enforced in CI.

## 2. Strategy and rules

Views are rebuilt only after the framework is ready. The LanguageDictionary edit
page is the **testbed**. Current problem: generic protocol logic was written in
the testbed (`LanguageDictionary\Controller\AppController`), so the testbed proves
the editor, not the framework.

Rules for every slice:
1. **Same-slice adoption:** a generic unit lands in LemonTools (or
   `App\Model\Behavior`) and is used by the testbed in the same slice.
2. **Testbed = domain code only:** routes, Table rules/finders, services, spec
   construction, templates.
3. **Done = two consumers:** FormRepresentations editor and
   FormPropertyAssignments editor use the unit with no copied code.
4. **Testbed gaps become framework tasks,** not local patches.

## 3. Prerequisites (before slice 0)

- PHP 8.3 (composer lock requires ≥ 8.3), `composer install`, Node 20 + `npm ci`,
  MySQL 8.0 with `default` and `test` connections (`config/app_local.php`).
- `scripts/ui-smoke/.ui-smoke.env` for smoke suites.
- Copy this plan to `docs/plans/ui-backend-framework-convergence.md` and commit.
- Owner decision R1 (§8) recorded.

## 4. Key evidence (verified 2026-11-28)

- Test schema: `tests/bootstrap.php:60` runs `(new Migrator())->run()` = app
  migrations only; LanguageDictionary migrations never reach the test DB, and
  CakePHP 5 ignores fixture `$fields`. `phpunit.xml.dist` has no LanguageDictionary
  suite; `composer.json` has no `LanguageDictionary\Test\` autoload. Likely cause of
  release blockers #4 and #1 (conflict test `Slice2EditorControllerTest:339` gets
  200 only if `lock_version` is missing).
- Lock race: `LexicalEntriesTable.php:282` SELECT then unconditional UPDATE; 9
  other `lock_version` tables rely on per-action controller checks.
- Protocol duplicated: fragment detection ×3; `extractErrors`/`resolveFailureStatus`/
  `resolveFocusTarget`/`buildResource` in LD `AppController`; manual
  `new AppView(...)` rendering; `FragmentResponseComponent` unused.
- Validation in controller/service; `$_accessible` exposes `creator_id`,
  `modifier_id`, `created`, `modified` on 7 entities; no named routes; 21
  `catch (Throwable)` in LD; runtime schema probing.
- `DynamicFormHelper` renders with `sprintf` and never calls FormHelper
  (`DynamicFormHelper.php:47-191`), so FormProtection never registers its fields.
- `DataTableHelper` ignores `DataTablePresentationConfig` and emits legacy attributes.
- `app/` is an orphan CakePHP skeleton; `src/` is authoritative (`App\` → `src/`).

## 5. Target architecture

| Layer | Construct | Home |
|---|---|---|
| Persistence invariants | `OptimisticLockBehavior`, `AuthorshipBehavior` | `App\Model\Behavior` |
| Domain rules | `validationDefault`, `buildRules`, finders | domain plugin Tables |
| Semantic rules | LemonInterop validator called by service | LemonInterop / service |
| Write orchestration | service returning a `WriteOutcome` | domain plugin |
| HTTP protocol | `FragmentResponseComponent::respond(WriteOutcome, FragmentPlan)` | LemonTools |
| Fragment rendering | `LemonTools\View\FragmentView` | LemonTools |
| Markup | BootstrapUI FormHelper via `DynamicFormHelper`, `ModalLauncher`, `DataTable`, `StenAttributes` constants | LemonTools |
| Client | `DOMMutationBinder` + `webroot/js/{core,bindings}` | LemonTools (hosted in app webroot) |
| URLs | named routes | domain plugin |

Target controller action: load scoped entity → service → `respond()` or plain redirect.

## 6. Slices (in order)

**S0. Deterministic testbed tests** (config/test only).
- Add `LanguageDictionary` suite to `phpunit.xml.dist`.
- Add `"LanguageDictionary\\Test\\": "plugins/LanguageDictionary/tests/"` to
  `autoload-dev`; `composer dump-autoload`.
- `tests/bootstrap.php`: `(new Migrator())->runMany([[], ['plugin' => 'LanguageDictionary']])`
  (confirm signature in installed `cakephp/migrations`).
- Run from an empty test DB; write `docs/reports/ld-suite-baseline-<date>.md` with
  each failure and cause.
- Done: LD suite runs in CI; remaining failures are code defects.

**S1. Repo hygiene** (owner approval for deletions).
- Delete `app/`, `src/View/~AppView.php`, `webroot/js/~~bu-*`, `webroot/js/_core/~~*`,
  `webroot/js/metadata (Copy).js` after reference greps.
- Remove PSR-4 root `plugins/cakephp-lemon-tools-main/src/` and `plugins/*.zip`.

**S2. OptimisticLockBehavior.**
- `beforeSave` (non-new): `updateAll(['lock_version' => $v+1], [pk => $id, 'lock_version' => $v])`
  inside the atomic save. 0 rows → `lock_version` error `stale`, stop save;
  1 row → set `$v+1`. New entity → 1. Throw if `atomic => false`.
- Attach to all 10 `lock_version` tables; delete the `LexicalEntriesTable::beforeSave`
  lock block and `AppController::buildStaleLockConflictResult`.
- Fix the stale-lock smoke to submit an old rendered value (not edit the signed field).
- Tests: stale / fresh / new; deterministic race (bump row mid-test); both editors → 409.

**S3. Fragment protocol.**
- `LemonTools\Presentation\WriteOutcome` interface (`isSuccess`, `getEntity`,
  `getMessage`); `EditorWriteResult` implements it.
- `FragmentPlan` (`final readonly`): `resourceType`, `onSuccess` closure →
  `list<FragmentSpec>`, `onFailure` closure → `FragmentSpec`, `focusMap`,
  `focusFallback`, `successFocus`, `closeModalOnSuccess`, `messages`.
- Move error map, status mapping (422/409), focus, resource into
  `FragmentResponseComponent`; empty `errors` encodes `{}`.
- Delete LD `ResponseModeComponent`, `prefersFragmentResponse`, `composeFragmentResponse`
  and the four moved helpers. PropertyAssignments delete uses mode `remove`.
- Tests: component per status; envelope contract incl. `"errors":{}`.

**S4. FragmentView.**
- Layout-less, script-stripping view; replace `renderPluginTemplate/Element`.
- Test: no layout markup in fragments.

**S5. DynamicFormHelper over FormHelper.**
- `$helpers = ['Form']`; keep name/DOM-id/label/help/aria conventions and public API.
- `textControl`/`selectControl`/`checkboxControl`/`hiddenControl` delegate to
  `Form->text/select/checkbox/hidden`.
- Names: accept dotted input, render bracketed (FormHelper rule); update contract tests.
- JS-injected fields: re-render whole form fragment, or explicit documented `unlockField`.
- Consumers: both edit templates.
- Tests: `_Token[fields]` covers DFH controls; signed POST passes FormProtection.

**S6. Validation into the ORM.**
- Field → `validationDefault`; integrity/uniqueness → `buildRules`; semantic →
  LemonInterop via service; controllers never validate.
- Representations: `value` required, single preferred per form.
- PropertyAssignments: `property_uri` required (`FormPropertyAssignmentService.php:203`);
  semantic mapping (`:271-289`) stays in service.

**S7. Field allow-lists + AuthorshipBehavior.**
- Remove author/timestamp fields from `$_accessible` on the 7 entities; one field
  list per entity.
- Behavior stamps from save option `authorId`; controllers pass
  `UserAuth->getUserId()` via services; Behavior never reads request/session.

**S8. Named routes.** `_name` on every LD route; no `'/language-dictionary/…'`
literals in templates/src.

**S9. Option finders.** `optionList` finders shared by edit actions and
`DependentOptionsController`; responses from `OptionPresentationSpec`; replace
touched `catch (Throwable)`; remove runtime schema probing.

**S10. Shared attribute vocabulary.** `LemonTools\View\StenAttributes` constants +
`docs/design/sten-attributes.md`; PHP test exports a JSON fixture used by JS tests;
HTML snapshot tests for helpers.

**S11. DataTableHelper on its contract.** Validated `DataTablePresentationConfig`,
canonical `data-sten-*`, legacy only via `CompatibilityLayer`, actions from
`ActionPresentationSpec`. Consumers: `representations_collection.php`,
`properties_collection.php`.

**S12. Recipe.** `docs/recipes/enhanced-editor.md` from the two converged editors;
each snippet cites a passing test. Update the guardrails file to point at it.

**S13. Bake templates** in LemonTools reproducing the recipe; output must match the
second editor.

**S14. Boundary script** `scripts/check-ui-boundaries.sh` in CI: no
`LemonInterop\`/`LanguageDictionary\` or Table access in LemonTools; `rdf` only as a
rejected key in `ConfigValidator`/`CompatibilityLayer`; no URL literals; no new
`catch (Throwable)`; no `<form>` literals; no new `webroot/js/*.js` outside
`core/`, `bindings/`. Green on introduction.

## 7. Validation (every slice)

`vendor/bin/phpunit` (incl. LD suite), `npm run test:lemon-tools`,
`scripts/check-review-copy-test-boundary.sh`, `scripts/ui-smoke/run-all.sh`,
`scripts/ui-smoke/run-full-workflow.sh`, PHPStan level 8 and PHPCS on touched
files, boundary script from S14. Report per protocol: tests added, code changed,
commands run, remaining risks.

## 8. Decisions

- D1 DynamicFormHelper kept, rendered through BootstrapUI FormHelper (S5); no form engine.
- D2 Behaviors in `App\Model\Behavior` until a second app needs them.
- D3 Second consumer: FormPropertyAssignments.
- D4 Generators only after two hand-built editors match the recipe.
- D5 `src/` authoritative; `app/` removed (S1).
- D6 Dotted field names rendered bracketed (FormHelper convention).

Owner decision still required:
- **R1** Does LemonTools 0.1 wait for S0–S4 (they overlap release blockers #1, #4 and
  the full-layout modal defect)? Recommended: yes — release after S4.

## 9. Success criteria

- LD `AppController` has no protocol or rendering helpers.
- Both editors' fragment actions follow the target shape with no copied code.
- Envelope, statuses and markup come only from LemonTools units.
- Recipe snippets cite passing tests; bake output reproduces the second editor.
- LD suite and boundary script run green in CI from an empty test DB.

## 10. Risks

- S0 may expose more failures than the two known → triage before S2.
- S2 changes save semantics on 10 tables → full LD suite + persistence smokes.
- S5 changes helper markup → contract tests updated deliberately, not loosened.
- FormProtection tamper tests must stay green throughout.

## 11. Out of scope

DAM, Usermgmt migration and its CI schema (blocker #8), compat-alias removal,
real-browser a11y harness (blocker #5), PHPCS/PHPStan backlog outside touched
files, LemonTools rename, Sense/Definition editors (adopt the recipe after S13).
