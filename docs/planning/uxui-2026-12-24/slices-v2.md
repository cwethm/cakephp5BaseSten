# Dependency-ordered slices v2

## Handoff envelope

| Field | Value |
|---|---|
| task_id / project_id | UXUI-TESTS-01 / cakephp5BaseSten |
| stage / author_role | PV01 companion-reference revision / Test and Slice Architect; coordinator version maintenance |
| input_version | `design-v2.md`, `design-tech-review-v2.md`, `design-ux-review-v2.md`, `integration-handoff-v1.md`, supplied protocol/contracts/gate plan/2026-08-22 report |
| exact companion dependency | `test-plan-v2.md`, including T00–T15 and G1–G12 |
| base_commit / branch | UNKNOWN / `ai_team_digging1dec2426`: NOT_CREATED |
| objective / scope | Bounded implementation contracts and prerequisite decisions |
| exclusions | Current implementation/execution/publishing; DAM migration, AI/media activation, rename |
| approval / dependencies | NOT_RECEIVED / baseline, approved path manifests, runners, required reviews |
| artifact / outcome | Complete `slices-v2.md`; READY_FOR_REVIEW draft; execution BLOCKED |
| verification / next_owner | Documentary only; every test NOT_RUN / Coordinator |

Claims derive only from supplied snapshots. Current source, failures and capabilities are unknown. Unknown DAM storage is deferred and does not block unrelated representation planning. Questions/findings B01–B04 in the exact companion apply here.

## 1. Binding contract for every executable slice

The following fields apply individually to S00-B, R01–R04 and UX-S01–S03:

- **Approved base:** UNSET. **Actual approval:** NOT_RECEIVED.
- **Dependencies:** T00 evidence, exact versions of both v2 plans and design-v2, current path inventory, authorized runners, independent architecture/domain/security/accessibility/verification reviewers, required Copilot/Devin/Kilo plan reviews currently BLOCKED, and human scope approval.
- **Allowed paths:** All listed paths are provisional, **not executable allowlists**. Freeze exact files and amendment versions before approval.
- **Tests/commands:** Listed focused IDs plus full G1–G12 from `test-plan-v2.md`; validate commands first. Browser commands remain unset until separately reviewed setup. All tests NOT_RUN.
- **Non-goals:** Unrelated refactoring, criterion/verifier changes to pass, new persistence/reconciliation services, production schema/data changes, global helper rollout, DAM migration, AI/media activation or rename.
- **Review/exit:** Test-first red evidence, smallest patch, independent rerun and required Kilo/Devin patch review **before any implementation commit/push**. No worker publishing or self-acceptance.
- **Stop:** Changed base/scope, missing evidence/reviewer, untestable behavior, unauthorized paths, domain concurrency defect, or any failed gate. Out-of-scope failures require separate reviewed amendment; no baseline-noise waiver.
- **Continuation:** Full regression green and explicit human continuation before another executable slice. A partial repair never earns partial-gate acceptance.

## 2. Baseline prerequisite

### S00-A — Read-only evidence inventory

**Goal/story/criteria:** Establish reproducibility, G0/AC00; T00.

Request scoped current evidence described in `integration-handoff-v1.md`: HEAD/worktree, active representation paths, runtime binders, scripts/configuration, CI, schema declarations, response negotiation, security/version behavior and recovery support.

Read-only review does not authorize schema setup, installs, tests or branch creation. No visible/data effects; rollback not applicable. Coordinator resolves missing evidence and approves a separate execution scope. Documentary inspection itself remains subject to workspace boundaries.

### S00-B — Separately authorized verification setup

**Goal/story/criteria:** Reproducible isolated verification, G0/AC00 and AC07.

**Dependencies:** S00-A; approved test/smoke database lifecycle and browser-tool decision.

**Provisional paths:** Existing `.devcontainer/setup.sh`, test bootstrap/configuration and selected test harness files only after inventory. Browser setup is separately proposed, not an invented command/configuration.

**Tests:** T00, T13, G1–G12; verify Node discrepancy, MySQL versus CI SQLite paths, IPv4 readiness and owned-PID cleanup.

**Visible behavior/data:** No application UX change; isolated schemas/fixtures and test processes only.

**Rollback:** Remove only owned disposable data/processes; revert approved setup patch. No tracked migration-lock mutation.

If baseline setup is defective, use R01 rather than silently expanding this slice.

## 3. Contingent gate-repair amendments

These are **optional only if current evidence disproves the historical problem; required if a blocking failure is confirmed**. Each needs its own reviewed version and human amendment. They are not a preapproved queue. If remaining failures prevent full green, stop and escalate the combined gate conflict; do not advance automatically.

| Slice | Goal/story/criteria; dependencies | Provisional paths; tests | Visible behavior/data; rollback |
|---|---|---|---|
| R01 Deterministic setup | Reproducible G0/AC00; confirmed provisioning failure | `.devcontainer/setup.sh`, inventoried test setup/fixtures; T00, G1/G8/G9 plus full gate | No product behavior; isolated LanguageDictionary schema provisioning only. Revert setup patch; remove owned disposable DBs. No domain migration redesign. |
| R02 CI repair | Reliable G0/AC00; confirmed CI failure and reviewed compatibility matrix | `.github/workflows/ci.yml`, `tests/bootstrap.php`, exact CI setup files; T00 and affected matrix jobs plus full gate | Correct separately inventoried SQLite/Usermgmt provisioning, migration bootstrap and dependency/runtime compatibility; duplicate matrix row only with approved intent. No production effects. Revert approved CI patch. |
| R03 Static-analysis repair | Maintainable G0/AC00; current G10/G11 findings | Exact offending files under `plugins/LemonTools` / `plugins/LanguageDictionary`, approved individually; G10/G11 plus relevant T01–T15 and full gate | No intended UX/data change. No lowering level, ignores or warning waiver. Revert bounded patch. |
| R04 Dependency audit | Dependency-risk decision, G0/AC00; current advisory evidence | Inventoried manifests/lockfiles and audit document only if separately approved; T00, approved audit procedure, full gate | Classify actual exposure; historical seven advisories do not justify automatic upgrade. Audit alone changes no runtime/data. Dependency remediation needs explicit scope; revert approved manifest/lock changes. |

All common reviewers and stop conditions apply; R04 additionally requires dependency/security review. No advisory disposition is invented.

## 4. UX-S01 — Bounded representation recovery

**Goal/story/criteria:** G1, U01–U03, AC01–AC07.

**Dependencies:** AC00; reviewed negotiation/security ordering; legitimate concurrency fixtures; recovery-capability and terminal-evidence inventory; approved threshold/browser matrix.

**Provisional paths:**  
`plugins/LanguageDictionary/src/Controller/FormRepresentationsController.php`;  
`plugins/LanguageDictionary/templates/FormRepresentations/edit_for_form.php`;  
directly implicated inventoried response adapters/elements and modal/form/focus bindings; C/P/U/J/B tests from the companion; focused fixture/contract documentation. Binder locations are unresolved—no guessed runtime path.

**Non-goals:** Table/service redesign, schemas, helper canary, collections, compatibility retirement.

**Scope boundary:** Implement only inventoried, explicitly approved representation recovery. Unsupported server comparison/plain continuation, reconciliation or expanded interaction logic requires a reviewed sub-scope amendment. No assumption of template-only repair; absent authoritative reconciliation preserves unknown state and blocks retry.

**Tests/commands:** T01–T13; focused historical command `vendor/bin/phpunit plugins/LanguageDictionary/tests/TestCase/Controller/Slice2EditorControllerTest.php`; full G1–G12.

**Visible behavior:** Context-only modal, exact-value validation/conflict preservation, protected deliberate recovery, owner-local focus/announcements, plain fallback and nonmisleading unknown-write feedback.

**Data effects:** Authorized representation edits only; legitimate audit/version changes; parent/sibling nonmutation.

**Rollback:** Revert approved patch, retaining verified plain editing. Never undo legitimate saved records or silently discard drafts.

## 5. UX-S02 — Helper canary

**Goal/story/criteria:** G2, U04, AC08.

**Dependencies:** UX-S01 full green and separate human continuation; documented bare-control composition decision.

**Provisional paths:** Representation template above; `plugins/LemonTools/src/View/Helper/DynamicFormHelper.php` only if explicitly approved; H/HC and affected C tests.

**Non-goals:** Global loading, widget expansion, frozen `textField()` reinterpretation.

**Tests/commands:** T14 plus T01–T13 regression; `vendor/bin/phpunit tests/TestCase/LemonTools/View/DynamicFormHelperContractTest.php`; full G1–G12.

**Visible behavior/data:** Only `value` control presentation changes; payload/security/Unicode behavior unchanged. Both help/error associations required; otherwise retain FormHelper.

**Rollback:** Restore original FormHelper rendering without changing persisted data.

## 6. UX-S03 — Collection minimal path

**Goal/story/criteria:** G3, U05–U06, AC09.

**Dependencies:** UX-S02 disposition, previous executable slice full green and explicit continuation; selected existing filter and URL contract approved.

**Provisional paths:** Inventoried representation collection endpoint/template and implicated table/read binding; CC/CJ and proposed collection browser test.

**Non-goals:** Bulk actions, cards, accordions, new filter taxonomy, broad DataTable rewrite.

**Tests/commands:** T15 plus ownership/security regressions T05–T13; full G1–G12. Focused commands await actual configuration.

**Visible behavior/data:** GET search, pagination and one simple filter with coherent URL-restorable results; no writes.

**Rollback:** Restore approved real-link collection rendering; no database reversal.

## 7. Deferred backlog and handoff

Defer broader editors, bulk filters/actions, cards, accordions, media modernization, compatibility retirement and storage-dependent DAM work. No automatic sequencing.

Coordinator collects scoped evidence and independent plan reviews, then required Copilot/Devin/Kilo feedback and exact-version human approval. Scope/base/criteria/patch changes invalidate affected approvals. Maximum two revision rounds before escalation.

Checks completed: dependency ordering, complete inherited contracts, test traceability and exclusions. Execution evidence, patch review, human acceptance, merge and deployment remain absent and separately gated.

## Revision provenance
Version 2 preserves v1 and synchronizes exact references to test-plan-v2.md after PV01. Slice scope and criteria unchanged. Design dependency remains design-v2.md. No approval or execution occurred; final documentary recheck pending.
