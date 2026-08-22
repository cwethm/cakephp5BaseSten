# LemonTools Dynamic UI Foundation 0.1
## Slice 9 Release-Hardening Report

Date: 2026-08-22

## Release decision

```text
NOT READY FOR RELEASE
```

Blocking gates:

1. LanguageDictionary PHPUnit is not reproducible from a clean database.
   Results range from a prepared-database pass to 22–137 setup errors depending
   on schema import order.
2. PHPCS reports 105 errors and 171 warnings.
3. PHPStan reports 56 errors at level 8.
4. A clean checkout does not yet have a documented, deterministic
   `cakephp_test` migration path for the LanguageDictionary suite.
5. Automated real-browser and keyboard accessibility coverage is not
   configured.
6. The GitHub Actions PHP 8.2 `lowest` job cannot load
   `Migrations\BaseMigration` during test bootstrap.
7. The GitHub Actions coding-standard job reaches PHPCS and PHPStan but both
   checks fail.
8. The GitHub Actions PHP 8.5 jobs do not provision the Usermgmt test schema
   required by the root controller tests.
9. The repository-wide PHP 8.2 Composer platform override makes the PHP 8.5
   `highest` jobs resolve PHPUnit 11 instead of the highest PHP 8.5-compatible
   dependency set.
10. The CI matrix contains two identical PHP 8.5 `highest` rows.

The corrected LemonTools PHPUnit and JavaScript entry points pass. Root
PHPUnit, LemonInterop PHPUnit, JavaScript unit/integration, HTTP smoke, full
editor workflow smoke, and the review-copy boundary check also pass.

## Repository state

| Item | Value |
| --- | --- |
| Release-hardening branch | `devin/1787393690-slice9-release-plan` |
| Application commit before gate | `2da7ddb7f42facb32612077b764ddf8d24357a4c` |
| Application commit after gate | `2da7ddb7f42facb32612077b764ddf8d24357a4c` |
| Merged release-hardening head | `9d8c6659e68cd7d976a1ab911d4412a3da38ac54` |
| Merge commit on `main` | `1219c93d` |
| PHP | 8.3.33 |
| CakePHP | 5.3.6 |
| Composer | 2.10.2 |
| Node | v20.18.1 in the reporting shell; the isolated test runner reported Node 22 |
| npm | 10.8.2 |
| PHPUnit during original gate | 12.5.29 |
| PHPUnit in merged lock | 11.5.56 |
| Vitest | 2.1.9 |
| jsdom | 26.1.0 |
| PHPCS | 4.0.1 |
| PHPStan | 2.2.2 |
| MySQL used by smoke/tests | 8.0.46 |

No application PHP or JavaScript source was changed while running the gate.
The application commit therefore stayed constant. Before merge, a follow-up
commit added a PHP 8.2 Composer platform override and regenerated the lock.

## Files changed by release hardening

### Created

- `docs/copilot-prompts/28-dynamicformhelper-live-template-canary.md`
- `docs/copilot-prompts/30-dynamicformhelper-owned-representation-lookup-fragment.md`
- `docs/plans/slice9-gate-test-plan.md`
- `docs/reports/lemon-tools-slice9-release-report-2026-08-22.md`

### Modified

- `composer.json`
- `composer.lock`
- `docs/copilot-prompts/README.md`
- `docs/plans/lemon-tools-restructure-mvp.md`
- `package.json`

### Deleted

- `docs/copilot-prompts/28a-dynamic-form-helper-live-template.md`
- `docs/copilot-prompts/30-delete.md`

### Moved/replaced

- `docs/copilot-prompts/28-dynamuichelper-live.md` was replaced by
  `docs/copilot-prompts/28-dynamicformhelper-live-template-canary.md`.

The replacement removes unresolved placeholders and records why the existing
live-template canary is paused.

## Gate-definition corrections

Two release commands were not runnable as documented:

1. `plugins/LemonTools/tests/TestCase` does not exist. Active LemonTools PHP
   contract tests are in `tests/TestCase/LemonTools`.
2. `npm run test:lemon-tools` invoked Yarn, although Yarn was not a documented
   dependency.

Corrections:

- Slice 9 now runs `vendor/bin/phpunit tests/TestCase/LemonTools`.
- The plan states that this is a diagnostic subset of root PHPUnit, not
  additional coverage.
- `package.json` now chains the JavaScript suites with `npm run`.

Both corrected commands were rerun and passed without repository side effects.

## Post-gate Composer compatibility change

Commit `9d8c6659` added `config.platform.php=8.2.0` and regenerated
`composer.lock`. The merged lock:

- validates successfully with `composer validate --strict`;
- installs successfully on PHP 8.2 in GitHub Actions;
- installs successfully on the reporting host's PHP 8.3.33;
- selects PHPUnit 11.5.56 instead of PHPUnit 12.5.29.

The platform override fixes the locked-install failure on the declared minimum
PHP version. It also applies to `dependency-versions: highest`, so the PHP 8.5
jobs now resolve the highest dependency set compatible with PHP 8.2 rather
than the highest set compatible with PHP 8.5. The jobs still execute on PHP
8.5, but they no longer exercise PHPUnit 12.

## Active compatibility inventory

Removal dates remain unassigned. Compatibility removal belongs in Phase 5
after active consumers have migrated and release gates are green.

| Legacy contract | Active consumer | Canonical replacement | Warning behavior | Removal |
| --- | --- | --- | --- | --- |
| `.modal-trigger` / `.open-modal-form` | modal launchers and DOM binder | `data-sten-component="modal-trigger"` | compatibility warnings exist for related legacy modal attributes; selector warning coverage is incomplete | Phase 5, unassigned |
| `data-remote-url`, `data-url`, `href` endpoint fallback | `ModalBinding` | `data-sten-endpoint` | accepted as fallback | Phase 5, unassigned |
| `data-modal-url` | legacy modal path | `data-sten-endpoint` | one-time compatibility warning | Phase 5, unassigned |
| `data-mode` | modal launchers | `data-sten-modal-mode` | accepted as fallback | Phase 5, unassigned |
| `data-context-domain`, `data-context_domain` | modal/row action compatibility | `data-context` or prepared presentation context | one-time compatibility warning | Phase 5, unassigned |
| `form[data-ajax-submit="true"]` | legacy AJAX forms | `form[data-sten-component="ajax-form"]` | supported without a consistent warning | Phase 5, unassigned |
| `data-options-target` + `data-options-url` | dependent fields | `data-sten-component="dependent-field"` plus `data-sten-*` source/target/endpoint attributes | legacy events are emitted; warning is not consistent | Phase 5, unassigned |
| `.data-table-row-actions [data-action]` | row actions in `DOMMutationBinder` | canonical action binding remains incomplete | one-time compatibility warning | deferred DataTable slice |
| `lemon:rowAction`, `lemon:bulkAction` | legacy DataTable handlers | canonical `sten:*` action family is not finalized | still emitted/consumed | deferred DataTable slice |
| `dependent:beforeLoad`, `dependent:afterLoad`, `dependent:error` | legacy dependent-field listeners | `sten:dependent:*` | both event families emitted | Phase 5, unassigned |
| `datatable:*` | legacy table manager | canonical table interaction events are not implemented | still emitted | deferred DataTable slice |

## Public contracts

### Canonical attributes

Core first-release attributes:

```text
data-sten-component
data-sten-key
data-sten-endpoint
data-sten-refresh-target
data-sten-allowed-targets
data-sten-mode
data-sten-response-mode
data-sten-focus-target
```

Implemented extensions include modal body/title/mode attributes and dependent
field source, target, pass-field, and empty-label attributes.

### Canonical events

Implemented and tested event families include:

```text
sten:component:bound
sten:request:start
sten:request:success
sten:request:error
sten:fragment:beforeReplace
sten:fragment:replaced
sten:validation:failed
sten:validation:focused
sten:conflict
sten:modal:opened
sten:modal:closed
sten:modal:saved
sten:modal:error
sten:dependent:beforeLoad
sten:dependent:afterLoad
sten:dependent:error
```

Request events carry the form, request/payload/error state, and related
response details. Fragment events carry the fragment, target, mode, and
replacement result. Modal events carry the trigger, modal, form, or payload
appropriate to the lifecycle stage.

### Fragment response schema

```text
success: bool
kind: string
message: string
resource: object
fragments: list<{key, target, mode, html}>
state: {closeModal: bool, focusTarget: string|null}
errors: object<string, list<string>>
warnings: list<object<string, string|null>>
```

Fragment mode is selected by `response_mode=fragment` or
`X-Sten-Response-Mode: fragment`. Plain requests retain full-page and redirect
semantics.

Expected statuses:

```text
200 success
422 validation
409 optimistic conflict
403 unauthorized
404 missing or hidden resource
```

The representation conflict PHPUnit failure shows that the 409 contract is not
currently met in one tested controller path.

### Binding lifecycle

- `ComponentRegistry` records bound components and prevents duplicate binding.
- `DOMMutationBinder` coordinates initial and mutation scans.
- `FragmentUpdater` allowlists targets, removes scripts, replaces content, and
  triggers rebinding.
- `RequestState` prevents duplicate writes and permits cancellation of obsolete
  reads.
- binding modules attach and detach their own listeners.

### Presentation DTOs

```text
FragmentResponse
FragmentSpec
FeedbackSpec
OptionPresentationSpec
ActionPresentationSpec
FieldPresentationSpec
FormPresentationConfig
DataTablePresentationConfig
```

Configuration loading, compatibility normalization, validation, and formatter
registration are isolated from domain interpretation.

## PHP integration

Enhanced first-release routes and actions cover:

- form editing under a lexical entry;
- representation editing under a form;
- form-property add, edit, and delete;
- dependent option endpoints for language varieties and orthographies.

Controllers use fragment-response mode while preserving plain form behavior.
Form, representation, and property responses provide normalized fragments,
validation state, focus targets, and modal-close state.

Payload coverage includes:

- independent form boundaries and no nested forms;
- route-parent ownership;
- Unicode representation values;
- FormProtection tamper rejection;
- semantic errors and warnings;
- validation and conflict response modes.

The original prepared-database run failed two representation PATCH assertions.
Clean-database rebuild failures now prevent reliable isolation of those
assertions from schema-state defects.

## JavaScript implementation

### Core modules

```text
ComponentRegistry
CsrfTokenProvider
RequestState
FragmentUpdater
```

### Bindings

```text
AjaxFormBinding
ModalBinding
DependentFieldBinding
ValidationFocusBinding
```

### Coordinator and compatibility

`DOMMutationBinder` initializes the modules and retains active legacy
DataTable, modal, asset, and audio behavior. Compatibility aliases remain mixed
into the coordinator and bindings; this is not yet the Phase 5 end state.

### Cleanup and request behavior

- repeated scans are idempotent for the extracted modules;
- removed/replaced fragments are rebound;
- duplicate unsafe submissions are suppressed;
- unsafe writes are not automatically retried;
- obsolete dependent-field reads use `AbortController`;
- CSRF and hidden FormProtection fields are preserved;
- fragment targets must be allowlisted;
- fragment scripts are removed before insertion.

## Test results

`skipped=0` where the runner reported no skipped/incomplete tests. A dash means
the command is not a test-counting runner or did not emit a duration.

| Category | Command | Tests/assertions | Failures/errors/skipped | Duration | Result |
| --- | --- | --- | --- | --- | --- |
| LanguageDictionary PHPUnit, original prepared DB | `vendor/bin/phpunit plugins/LanguageDictionary/tests/TestCase` | 174 / 631 | 2 / 0 / 0 | 22.826s | FAIL |
| LanguageDictionary PHPUnit, post-merge prepared DB | same command under PHPUnit 11.5.56 | 174 / 670 | 0 / 0 / 0 | about 20s | PASS, NOT REPRODUCIBLE |
| LanguageDictionary PHPUnit, clean rebuild attempts | same command after documented/migration rebuilds | 174 / 59–603 | 22–137 setup errors | varies | FAIL |
| LemonInterop PHPUnit | `vendor/bin/phpunit plugins/LemonInterop/tests/TestCase` | 23 / 158 | 0 / 0 / 0 | 0.004s | PASS |
| LemonTools PHPUnit | `vendor/bin/phpunit tests/TestCase/LemonTools` | 105 / 238 | 0 / 0 / 0 | 0.026s | PASS |
| DynamicFormHelper focused PHPUnit | `vendor/bin/phpunit tests/TestCase/LemonTools/View/DynamicFormHelperContractTest.php` | 74 / 140 | 0 / 0 / 0 | 0.013s | PASS |
| Root PHPUnit | `vendor/bin/phpunit` | 161 / 468 | 0 / 0 / 0 | 0.120s | PASS |
| JavaScript unit | `npm run test:lemon-tools:unit` | 50 tests in 9 files | 0 / 0 / 0 | 890ms rerun | PASS |
| JavaScript integration | `npm run test:lemon-tools:integration` | 9 tests in 7 files | 0 / 0 / 0 | 594ms rerun | PASS |
| Documented JavaScript aggregate | `npm run test:lemon-tools` | 59 tests in 16 files | 0 / 0 / 0 | per-suite above | PASS after correction |
| Boundary guard | `scripts/check-review-copy-test-boundary.sh` | n/a | n/a | — | PASS |
| HTTP smoke | `scripts/ui-smoke/run-all.sh` | 7 request cases plus lifecycle guards | 0 failed | not emitted | PASS |
| Full editor workflow | `scripts/ui-smoke/run-full-workflow.sh` | core smoke plus 3 persistence workflows | 0 failed | not emitted | PASS |
| Manual browser | form save and modal representation save | 2 workflows | 0 observed failures | not recorded | PASS with noted modal-layout defect |
| Automated browser | none configured | 0 | untested | — | NOT CONFIGURED |
| PHPCS | `vendor/bin/phpcs plugins/LemonTools plugins/LanguageDictionary` | 75 files reported | 105 errors / 171 warnings | 1.49s | FAIL |
| PHPStan | `vendor/bin/phpstan analyse plugins/LemonTools/src plugins/LanguageDictionary/src` | level 8 | 56 errors | not emitted | FAIL |
| Merged-lock root PHPUnit | `vendor/bin/phpunit` under PHPUnit 11.5.56 | 161 / 468 | 0 / 0 / 0 | 0.182s | PASS |
| GitHub Actions PHP 8.5 highest | `vendor/bin/phpunit` under PHPUnit 11.5.56 | 161 / 464 | 5 / 0 / 0 | 0.291s | FAIL |
| GitHub Actions PHP 8.2 lowest | Composer lowest install, then PHPUnit | bootstrap only | `Migrations\BaseMigration` not found | — | FAIL |
| GitHub Actions static analysis | locked install, PHPCS, global PHPStan | install passed; PHPCS failed; PHPStan found 39 errors | quality gates failed | — | FAIL |

### LanguageDictionary failures

```text
Slice2EditorControllerTest::testRepresentationPatchReturnsFragmentEnvelopeWhenRequested
Expected resource count 1; actual 0.

Slice2EditorControllerTest::testRepresentationPatchConflictReturnsConflictEnvelopeAndFormFragment
Expected HTTP 409; actual HTTP 200.
```

The original suite initially produced setup errors because `cakephp_test`
lacked `form_property_assignments`. A manually prepared database reduced that
run to the two failures above.

After the merged Composer change, the suite passed three consecutive times on
an already-prepared database under PHPUnit 11.5.56. That pass is not a release
gate: five clean-database rebuild attempts could not reproduce it.

Observed rebuild outcomes included:

- migrations only: 137 errors because `form_property_assignments` is absent;
- legacy dump followed by migrations: 137 errors, including incompatible
  `entry_type_id` requirements;
- migrations followed by the legacy dump: 22 errors, including incompatible
  `assets.slug` requirements.

The legacy SQL dump and migrations define overlapping tables with incompatible
nullability. Schema state is import-order-dependent, and stale model schema
caches add another source of non-determinism. The original two representation
failures may therefore be schema-state symptoms rather than stable controller
defects.

### Static-analysis findings

PHPCS is not a warnings-only baseline: it reports blocking errors, including
missing function docblocks and formatting violations.

PHPStan's 56 findings include:

- undefined property access;
- missing iterable value types;
- missing generic `Cake\View\Helper` view types;
- an unused `ConfigTrait`;
- helper and table configuration arrays without sufficiently precise types.

### GitHub Actions evidence

GitHub Actions run `32568505567` tested the merged branch head
`9d8c6659e68cd7d976a1ab911d4412a3da38ac54` before PR #42 merged:

- PHP 8.2 `lowest` installs compatible lowest dependencies, but PHPUnit 11.5.50
  stops in `tests/bootstrap.php` because a migration extending
  `Migrations\BaseMigration` is loaded without that class being available.
- the coding-standard/static-analysis job now installs the committed lock on
  PHP 8.2.33. PHPCS reaches real style findings and exits 1; the workflow's
  global PHPStan 1.12 invocation reports 39 errors.
- both PHP 8.5 `highest` jobs install PHPUnit 11.5.56 and run 161 tests with
  464 assertions and five `PagesControllerTest` failures. The common cause is
  an unprovisioned `user_settings` table in the SQLite test database, producing
  HTTP 500 responses instead of the expected page/error/CSRF responses.
- `.github/workflows/ci.yml` declares PHP 8.5 `highest` twice, producing two
  byte-identical failing jobs.

For comparison, pre-platform-pin run `32568251090` resolved PHPUnit 12.5.33 in
the PHP 8.5 `highest` job. The repository-wide PHP 8.2 platform override is the
reason the merged run resolves PHPUnit 11.5.56 there.

PR #42 merged as `1219c93d` while all four jobs in run `32568505567` were red.
The workflow does not run on pushes to `main`, so the merge commit did not
receive a separate post-merge CI run.

## HTTP smoke evidence

No secrets, session cookies, passwords, or CSRF tokens are included.

| Case | Method | URL pattern | Expected | Actual | Expected marker | Match |
| --- | --- | --- | --- | --- | --- | --- |
| login | POST | `/login` | 302 or 303 | 302 | none | yes |
| plain form update | POST | `/language-dictionary/lexical-entries/{entry}/forms/{form}` | 302 or 303 | 302 | none | yes |
| representation success | POST | `/language-dictionary/forms/{form}/representations/{representation}` | 200 | 200 | `"success":true` | yes |
| representation validation | POST | same pattern | 422 | 422 | `"kind":"validation"` | yes |
| stale property lock/tamper | POST | `/language-dictionary/forms/{form}/properties/{assignment}` | 400 | 400 | `Tampered field lock_version` | yes |
| semantic validation | POST | `/language-dictionary/forms/{form}/properties` | 422 | 422 | `"kind":"validation"` | yes |
| wrong route parent | GET | `/language-dictionary/forms/{wrongForm}/properties/{assignment}/edit` | 404 | 404 | none | yes |

The stale-lock smoke case is rejected by FormProtection at 400 and therefore
does not prove the intended 409 optimistic-conflict response. The failing
controller test remains the direct evidence for that contract.

Cleanup passed:

```text
port 8765 listener absent
scripts/ui-smoke/.server.pid absent
```

The initial connection-refused line in the log occurred during the documented
wait-for-server poll and was followed by a ready server and passing cases.

## Full workflow persistence evidence

| Workflow | Evidence |
| --- | --- |
| order index | original 1, temporary 2, restored 1 |
| form role | original empty, temporary 910001, restored empty; allowed options include 910001 and 910002 |
| canonical form | original 1, temporary 0, restored 1; sibling remained 0 |

## Interaction matrix

| Modules/workflow | Evidence | Result |
| --- | --- | --- |
| AjaxFormBinding + CsrfTokenProvider | hidden CSRF/FormProtection fields preserved | PASS |
| AjaxFormBinding + RequestState | duplicate unsafe write suppression and busy state | PASS |
| AjaxFormBinding + FragmentUpdater | success, 422, 409 event/fragment cycles | PASS in JS; one PHP 409 producer fails |
| ModalBinding + AjaxFormBinding | load, validation stays open, save closes | PASS |
| ModalBinding + ValidationFocusBinding | payload focus target restored after close | PASS |
| DependentFieldBinding + RequestState | obsolete GET cancellation and option updates | PASS |
| DependentFieldBinding + modal replacement | rebind after modal fragment insertion | PASS |
| two Forms + repeated replacement | no cross-component refresh in WholePageRoundRobin | PASS |
| plain form + persistence | save and reload through browser | PASS |
| modal representation + row refresh | save, close, in-place row update | PASS |
| compatibility + canonical selectors | bind-once coverage | PASS for tested paths |
| legacy DataTable/row/bulk interactions | broad coordinator remains | DEFERRED |

## Accessibility evidence

| Requirement | Evidence | Result |
| --- | --- | --- |
| validation focus | `ValidationFocusBinding` unit/integration tests choose explicit, field-error, invalid-field, and summary targets | PASS |
| modal focus restoration | modal unit/integration tests restore payload target or trigger | PASS |
| aria-live feedback | toast markup and conflict fixture use live regions | PARTIAL; no screen-reader browser assertion |
| busy-state announcement | submit/dependent controls set and clear `aria-busy`; automated assertions pass | PASS |
| keyboard operation | Bootstrap modal semantics exist, but no dedicated keyboard workflow was executed | UNVERIFIED |

## Security boundary confirmation

| Boundary | Evidence | Result |
| --- | --- | --- |
| no arbitrary model loading | LemonTools source has no table-locator/model-alias loading path | CONFIRMED by source audit |
| no client-side authorization decision | route-parent and resource decisions remain server-side; wrong-parent smoke returns 404 | CONFIRMED for tested workflow |
| no semantic interpretation in LemonTools | LemonTools source imports neither LemonInterop nor LanguageDictionary | CONFIRMED |
| no unallowlisted fragment target | `FragmentUpdater` rejects targets outside `allowedTargets`; unit tests pass | CONFIRMED |
| no automatic retry of unsafe writes | explicit AjaxFormBinding test passes | CONFIRMED |
| no nested forms | controller/template contract assertion passes in root coverage | CONFIRMED |

FormProtection is preserved in automated tests. The original failed 409
representation assertion and 400 stale-lock smoke behavior require
reconciliation on a deterministic schema so optimistic locking and signed-field
behavior are both explicit.

## Browser observation

The manual browser workflow confirmed plain form persistence and AJAX modal row
replacement. The modal body currently includes the entire page layout
(header/navigation/footer) rather than only the intended form fragment. This is
not a gate failure in the current automated suite, but it is a visible
fragment-response defect requiring a focused regression test before release.

## Environment reproducibility

The repository contains a canonical container environment:

```text
.devcontainer/Dockerfile
.devcontainer/compose.yaml
.devcontainer/devcontainer.json
.devcontainer/setup.sh
```

It provides PHP 8.3, MySQL 8.4, Composer setup, the app/test databases, base
schema import, and Usermgmt schema import. The Slice 9 run used a direct VM
setup rather than that container path.

The direct-VM gate required:

- PHP 8.3 and extensions;
- Composer;
- MySQL 8 with app, test, and smoke databases;
- `lsof`;
- Composer and npm dependencies;
- LanguageDictionary test migrations, including baseline migration state;
- IPv4 reachability at `127.0.0.1:8765`.

The devcontainer covers the runtime, dependencies, MySQL, base databases, and
Usermgmt schema. It does not produce a reproducible LanguageDictionary test
schema. The legacy SQL dump and migration set overlap with incompatible column
definitions, so changing their execution order produces different failures.
GitHub Actions uses a separate SQLite path and does not invoke the devcontainer
setup.

An IPv6-only `localhost` binding caused the smoke waiter to time out until the
environment was corrected to serve the documented IPv4 address.

The release setup must document or automate these prerequisites. Test setup
must not modify tracked migration lock files.

`npm install` reported seven dependency advisories: one critical, three high,
and three moderate. Their production relevance was not assessed in this gate;
they require a separate dependency audit rather than an automatic upgrade.

## Known limitations and deferred work

- LanguageDictionary test results depend on non-reproducible database state;
- representation fragment success/conflict behavior cannot be assessed
  reliably until the test schema is deterministic;
- PHPCS and PHPStan baselines are not green;
- no automated real-browser suite;
- keyboard and screen-reader behavior is not directly tested;
- modal fragment response includes full layout in the observed workflow;
- pagination and filter-token contracts are incomplete;
- DataTable interactions remain in the broad legacy coordinator;
- bulk and row action canonical events are incomplete;
- audio/media binding remains legacy;
- compatibility warnings are inconsistent across legacy aliases;
- remaining LanguageDictionary editor slices are outside this release vertical;
- DynamicFormHelper has contract coverage but no safe live production fragment;
- the master release script described by the plan is not yet present;
- LanguageDictionary test migrations and IPv4 smoke setup are not reproducible
  from a clean direct-VM checkout without manual preparation;
- GitHub Actions' SQLite path does not run the Usermgmt provisioning already
  implemented by `.devcontainer/setup.sh`;
- the PHP 8.2 `lowest` migration bootstrap is incompatible with the resolved
  lowest dependency set;
- the coding-standard job now installs dependencies but fails PHPCS and reports
  39 findings under its global PHPStan 1.12 tool;
- the PHP 8.2 Composer platform override prevents the PHP 8.5 `highest` jobs
  from resolving PHPUnit 12 and other PHP 8.3+-only dependency versions;
- the duplicated PHP 8.5 `highest` matrix row wastes CI capacity and may
  represent a lost intended compatibility row.

## Required adjustments before rerunning Slice 9

1. Replace the overlapping legacy-dump/migration setup with one authoritative,
   deterministic test-schema path, including LanguageDictionary and Usermgmt.
2. Re-run the representation PATCH tests on that clean schema, then fix any
   reproducible controller defects and add smoke coverage that distinguishes
   FormProtection tampering from a valid 409 lock conflict.
3. Add a focused test and fix for modal responses rendering the full layout
   inside the modal body.
4. Clear PHPCS errors and decide whether warnings are blocking under the
   repository standard.
5. Resolve the 56 PHPStan level-8 findings without weakening analysis policy.
6. Add browser automation for the primary plain-form, modal, validation,
   conflict, focus-restoration, and keyboard workflows.
7. Add the planned master test script after the commands and setup are stable.
8. Audit npm advisories and record accepted, fixed, or deferred outcomes.
9. Repair the PHP 8.2 `lowest` migration bootstrap and provision the Usermgmt
   schema in the CI test database.
10. Decide whether the repository should lock development dependencies to
    PHP 8.2-compatible versions or preserve a true PHP 8.5 `highest` resolution;
    if the platform override remains, explicitly unset/override it in the
    highest-dependency job.
11. Remove the duplicated PHP 8.5 matrix row or restore the intended distinct
    compatibility row.
12. Decide whether CI must run on pushes to `main`, not only pull requests and
    maintenance branches.
13. Rerun every Slice 9 command and replace this decision only when every
   blocking gate passes.

## Final decision

```text
NOT READY FOR RELEASE
```
