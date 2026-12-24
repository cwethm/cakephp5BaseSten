# UI/UX/Backend Framework: Goals, Findings, Plan and Reasoning

Date: 2026-11-28
Author: Copilot (Claude Sonnet 5.5), for review by Kilo.ai
Status: Draft for evaluation. Nothing in the repo has been changed by this review.

## 0. How to review this document

Every item has an ID so you can respond line by line:

- `G#` goal, `F#` finding, `P#` plan step, `D#` decision, `Q#` open question.
- Each finding has an **Evidence** label:
  - **Verified**: I read the code or ran a command; the location is cited.
  - **Reported**: Taken from an earlier Kilo review, not independently checked.
  - **Unverified**: Inferred; needs a check.
- Section 8 is a response template. Please reply per ID with
  `agree / disagree / partial / needs evidence`, plus a short reason and,
  for disagreements, the counter-evidence (file:line or command output).
- Please flag anything I claimed that you could not reproduce.

## 1. Purpose

Make the STEN platform (CakePHP 5, plugins `LemonTools`, `LemonInterop`,
`LanguageDictionary`, `DigitalAssetManager`, `Usermgmt`) a reusable,
customisable framework where any new Action/View:

- renders front-end markup in a predictable, documented format;
- talks to backend actions through one standard contract;
- uses CakePHP 5 conventions (Behaviors, Helpers, Components, Cells, ORM
  finders/rules/validators, named routes) instead of hand-rolled code;
- is cheap to create because most of it is reused or generated.

## 2. Goals (what the framework must achieve)

| ID | Goal | Acceptance test |
|----|------|-----------------|
| G1 | One rendering contract: helpers emit markup with a fixed `data-*` attribute vocabulary that the JS bindings consume. | Snapshot tests of helper HTML; JS binding tests use the same fixtures. |
| G2 | One response contract: every AJAX/fragment action returns the same envelope (status, fragments, feedback, errors, focus target). | A single composer used by all controllers; schema test on the envelope. |
| G3 | Business logic lives in the right CakePHP layer: validation/rules in Tables, concurrency in a Behavior, finders for queries, services for multi-entity workflows, controllers thin. | Controller actions follow one documented sequence; no validation in controllers. |
| G4 | Reuse over copy: adding a new entity editor requires config and a small template, not new infrastructure. | A second entity is built from the recipe with no new framework code. |
| G5 | Customisable: presentation (columns, fields, actions, options) comes from config/specs, overridable per plugin/app. | Config validator rejects bad config; overrides tested. |
| G6 | Safe by default: CSRF/FormProtection, mass-assignment allow-lists, optimistic locking, no swallowed errors. | Tests for each; CI fails on regressions. |
| G7 | Enforced, not just documented: conventions checked in CI. | Boundary-check script plus test suites that actually run in CI. |

## 3. Current state: findings

### Strengths (keep)
- F1 (Verified) Fragment envelope classes exist in `plugins/LemonTools/src/Presentation/`
  (`FragmentResponse`, `FragmentSpec`, `FeedbackSpec`, `FieldPresentationSpec`,
  `OptionPresentationSpec`, `ActionPresentationSpec`, `FormPresentationConfig`,
  `FragmentResponseComposer`).
- F2 (Verified) JS side has a `ComponentRegistry` with idempotent bind/unbind
  (`webroot/js/core/ComponentRegistry.js`), small bindings under
  `webroot/js/bindings/`, and Vitest integration suites in
  `plugins/LemonTools/tests/js/`.
- F3 (Verified) LanguageDictionary uses services returning `EditorWriteResult`,
  custom finders (e.g. `findForEditor`), and a `lock_version` column pattern.

### Gaps
- F4 (Verified) The presentation specs (`FieldPresentationSpec`,
  `OptionPresentationSpec`, `FormPresentationConfig`) are not referenced
  outside `plugins/LemonTools/src/Presentation`.
- F5 (Verified) Fragment-request detection is implemented three times:
  `LemonTools\...\FragmentResponseComponent`,
  `LanguageDictionary\...\ResponseModeComponent`, and
  `LanguageDictionary\Controller\AppController::prefersFragmentResponse`.
  Which one is wired in: Unverified.
- F6 (Verified) `DynamicFormHelper` builds HTML with `sprintf`, bypassing
  `FormHelper` (no entity error binding, no FormProtection tokens, no widget
  templates). It is commented out in `src/View/AppView.php`.
- F7 (Verified) `DataTableHelper` still emits `data-datatable` / `data-model`
  and reads `context_model` (`DataTableHelper.php:134,153`), ignores
  `$searchOptions`, and has a dead `bulkActions` branch. (Reported: it
  ignores its own `DataTablePresentationConfig`/validator.)
- F8 (Verified) LanguageDictionary templates are hand-written (e.g.
  `templates/Languages/index.php` writes its own table and pagination). 38
  templates use `$this->Form->`; only 3 references to LemonTools helpers.
- F9 (Verified) 10 LanguageDictionary tables have `lock_version`; only
  `LexicalEntriesTable` handles it in the model (around line 268). (Reported:
  that check is read-then-write, so concurrent saves can both succeed, and is
  the cause of the failing 409 test, "blocker #1". Unverified by me.)
- F10 (Verified) `app/src/Model/Behavior` and `Controller/Component` contain
  only `.gitkeep`. In LanguageDictionary the only behavior used is
  `Timestamp`. Usermgmt also attaches `Usermgmt.Searching` via
  `SearchComponent` (`plugins/Usermgmt/src/Controller/Component/SearchComponent.php:49-50`),
  so this finding is scoped to the app and LanguageDictionary, not the whole
  codebase.
- F11 (Verified) `phpunit.xml.dist` lists suites `app`, `DigitalAssetManager`,
  `LemonInterop` only. LanguageDictionary tests do not run in CI, and
  LemonTools has no PHP tests.
- F12 (Verified) `src/` and `app/src/` are divergent copies. Backup files
  exist (`src/View/~AppView.php`, `webroot/js/~~bu-*.js`,
  `metadata (Copy).js`). `webroot/js` mixes `_core/`, `core/`, `modules/`
  and root-level legacy handlers.
- F13 (Verified count differs from earlier report) 21
  `catch (Throwable` blocks in LanguageDictionary/src (Reported: 24). Whether
  they hide errors: Unverified per block.
- F14 (Reported, unverified) Validation lives in controllers/services
  instead of Tables; mass-assignment lists are duplicated in services and
  entities; no named routes (hard-coded `/language-dictionary/...` URLs
  confirmed in `LexicalEntriesController`); duplicated option-list queries
  and helpers like `toNullableInt`.

## 4. Principles behind the plan

1. Finish one editor end to end before generalising. A generator built on an
   unfinished pattern copies its defects.
2. Put each rule in the layer CakePHP already provides for it.
3. Extend CakePHP (FormHelper templates, Behaviors, Components, View classes)
   rather than parallel-building.
4. LemonTools stays model-agnostic: it presents and transports; it never
   touches Tables.
5. Tests first, and tests must run in CI.
6. Prefer a few enforced conventions over many documented ones.

## 5. Plan

Order matters; each step lists its reason.

| ID | Step | Reason |
|----|------|--------|
| P0 | Add LanguageDictionary (and LemonTools PHP) suites to `phpunit.xml.dist`; record which tests fail. | Without it CI cannot detect any later change (F11). |
| P1 | Pick one source tree (`src/` vs `app/src/`), delete backup files, normalise `AppView` helper loading. | Remove ambiguity before refactoring (F12). |
| P2 | `OptimisticLockBehavior` that updates with `WHERE lock_version = ?` in one statement; attach to all 10 tables. | Atomic concurrency control; Behavior is the CakePHP-standard place (F9). |
| P3 | Move validation and uniqueness into Table `validationDefault`/`buildRules`; single allow-list of settable fields; optional `AuthorshipBehavior`. | G3, G6 (F14). |
| P4 | Collapse the three fragment-detection copies into `FragmentResponseComponent`; controllers use it. Ensure empty `errors` serialises as `{}`. | G2 (F5). |
| P5 | Add a layout-free `FragmentView` class. | One place to prevent full-layout leakage in modals. |
| P6 | Named routes; replace hard-coded URLs. | Maintainability, G3. |
| P7 | Option lists become Table finders feeding `OptionPresentationSpec`; remove blanket `catch (Throwable)`. | G2, G6 (F13, F14). |
| P8 | Make `DataTableHelper` consume `DataTablePresentationConfig` + validator and emit `data-sten-*`; migrate one index template as pilot. | G1, G5 (F7, F8). |
| P9 | Make `DynamicFormHelper` a thin extension of `FormHelper` (template overrides + `data-sten-*`), not a form engine. | G1, G6 (F6). |
| P10 | Write the "standard editor recipe" from the finished editor, and apply it by hand to a second entity. | Proves G4 before generating. |
| P11 | Bake templates generated from the recipe. | Only after P10 succeeds. |
| P12 | CI boundary script (e.g. no Table access in LemonTools, no inline validation in controllers, no `<form>` literals in templates) plus HTML snapshot tests. | G7. |

## 6. Decisions and open questions

- D1: Extend `FormHelper` rather than grow `DynamicFormHelper`. Reason: reuse
  tokens, errors, widgets, accessibility. Alternative: keep a custom engine
  (more control, much more maintenance).
- D2: Shared behaviors live in `App\Model\Behavior` until a second app needs
  them. Alternative: a `StenCore` plugin now.
- D3: Generators last (P11), after a manual second reuse (P10).
- Q1: Is `src/` or `app/src/` authoritative? Still open. `composer.json`
  maps `App\` to `src/`, which suggests `src/`, but no decision records it.
  Note `docs/plans/review-copy-source-of-truth-decision.md` is a different
  question: it decides that `sten5-project-review-copy` is staging rather than
  runtime source, and says nothing about `src/` vs `app/src/`.
- Q2: Is the `lock_version` race real? Needs a concurrent-save test (P0/P2).
- Q3: Should the `data-sten-*` vocabulary be defined as a documented schema
  before P8/P9, so JS and PHP share one source?
- Q4: Are the plugin helpers referenced in `AppView` (`Templating.Icon`,
  `Usermgmt.*`) required, or dead references?
- Q5: What is the intended long-term role of `LemonInterop` semantic specs
  in UI generation? I did not evaluate it deeply.

## 7. Limits of this review

- Static reading only: I ran no PHP or JS test suites and no app.
- I did not read `.kilo/plans/...` (not present in this worktree).
- I sampled `LexicalEntriesController`, one template, the LemonTools helpers
  and components, and the JS registry; I did not read every controller,
  binding, or DAM/Usermgmt code.
- Counts come from `grep`, so may miss dynamic usage.

## 8. Response template for Kilo.ai

Please copy and fill in:

```
Overall verdict (on track / on track with changes / wrong direction): 
Top 3 risks I think this report misses:
1.
2.
3.

Per item (agree / disagree / partial / needs evidence, with reason + evidence):
G1-G7:
F1-F14: (note any claim you could not reproduce)
P0-P12: (note ordering problems, missing steps, steps to cut)
D1-D3:
Q1-Q5: (answers if known)

Findings you have that this report lacks (with file:line):
Estimated effort / sequencing concerns:
```
