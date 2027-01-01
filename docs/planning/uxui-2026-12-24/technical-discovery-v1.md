# technical-discovery-v1.md

## Handoff envelope

| Field | Value |
|---|---|
| task_id | UXUI-TECH-01 |
| project_id | cakephp5BaseSten |
| stage | Technical discovery |
| author_role | Technical Needs Analyst |
| input_version | sources-v1, received 2026-12-24 |
| base_commit | NOT_APPLICABLE — live HEAD unknown |
| objective | Reconcile speculative plans with reported Slice 9 implementation; prioritize repair before expansion. |
| included_scope | Presentation boundaries, fragment contracts, source ownership, DAM ambiguity, design constraints, branch/CI/test prerequisites. |
| excluded_scope | Implementation, execution, repository inspection, migrations, external services, publishing, policy changes. |
| received_approval_reference | Current assignment authorizes team planning only; no exact-version implementation approval. Historical approval statements confer no authority. |
| dependencies | Supplied documents; coordinator-provided baseline evidence and owner decisions before executable planning. |
| evidence | Supplied excerpts only, cited below; referenced source files were not inspected. |
| assumptions | Historical reports describe their recorded snapshots, not current behavior. No assumption that unresolved defects persist or have been repaired. |
| checks / verification | Document reconciliation completed. **All actual current tests: NOT_RUN.** No repository or runtime verification. |
| next_owner | Coordinator, then designated design owner and independent reviewer. |
| outcome | **READY_FOR_REVIEW** as discovery only. Implementation readiness and current release status remain unverified. |

## 1. Baseline and evidence precedence

Use specific implementation evidence to update older work lists, not restart the foundation.

`lemon-tools-slice9-release-report-2026-08-22.md` (“Repository state”, “Release decision”) reports **NOT READY FOR RELEASE** on branch `devin/1787393690-slice9-release-plan`, application commit `2da7ddb7f42facb32612077b764ddf8d24357a4c`. This is historical identity, not current HEAD. Its GitHub Actions evidence concerns a different PR commit, `d2a2d83ceaf9e067ca919287d0e329af8ce91c75`; do not combine those results as one exact-build gate.

`lemon-tools-uxui-plan.md` remains a useful architectural direction, but its §21 immediate work list is not evidence that every listed item remains undone. Likewise, the missing JS toolchain in `lemon-tools-slice0-baseline-report.md` (“JavaScript framework baseline decision”) is superseded by Slice 9’s reported Vitest/jsdom implementation.

### Reported status, not current verification

| Category | Supplied evidence |
|---|---|
| **Implemented foundation** | DTOs, configuration normalization/validation/formatter registration; ComponentRegistry, CsrfTokenProvider, RequestState, FragmentUpdater; AJAX-form, modal, dependent-field and validation-focus bindings. Preserve rather than recreate. |
| **Historically passing** | LemonTools PHP subset, root PHPUnit, LemonInterop, JS unit/integration including WholePageRoundRobin, boundary guard, HTTP and persistence smoke. These do not establish that all release gates passed. |
| **Historically failing** | Two representation PATCH assertions: expected resource count 1, actual 0; expected conflict 409, actual 200. PHPCS: 105 errors/171 warnings. PHPStan level 8: 56 errors. CI also failed. |
| **Observed defect / coverage gap** | Modal body included full-page layout. Automated real-browser coverage absent; keyboard unverified; screen-reader/live-region evidence partial. |
| **Deferred** | Canonical DataTable/row/bulk interactions, pagination/filter contracts, media/audio modernization, compatibility retirement, remaining editor verticals. |
| **Unverified current** | Every implementation, defect, dependency, route, migration state and gate result above. |

Evidence: `lemon-tools-slice9-release-report-2026-08-22.md`, “Public contracts”, “JavaScript implementation”, “Test results”, “Browser observation”, “Accessibility evidence”, “Known limitations and deferred work”.

DynamicFormHelper has a narrower reported contract: explicit loading, escaped primitives and `textField()` composition, but no active template consumer or validation-error rendering. Do not describe the planned comprehensive field renderer as already available. Evidence: `lemon-tools-dynamicformhelper-ux-contract.md`, “Public methods”, “Escaping rules”, “Intentionally not implemented”.

## 2. Contradiction and constraint register

All findings apply to **sources-v1**. Disposition: **proposed reconciliation; not approved or implemented**.

### F1 — Major: model identity and routing

`lemon-tools-v2-datatable-config-plan.md` §2.2 makes `model` mandatory, derives controller/component naming, and permits browser convention-routing fallback.

`lemon-tools-uxui-plan.md` §§6.5, 8.3, 12.3–14 instead requires data-source neutrality, component-instance identity, server-generated URLs and no arbitrary model loading. `lemon-tools-dom-binder-restructure-recommendations.md` (“Boundary Rules”) excludes domain URL construction from model names.

**Recommendation:** Design around unique `componentKey` and prepared endpoints/actions. Any placeholder resolution must have an explicit, safe contract—not model-derived routing. Legacy model metadata must not become authority. Actual migrated table coverage remains unknown.

### F2 — Major: executable configuration and authorization

The v2 plan §2.2 and Phase 4 allow formatter/row-state callables and helper-side authorization callbacks. The UX/UI plan §§7.3, 8.3, 14 instead specifies registered extensions and already-authorized actions.

**Recommendation:** Keep portable profiles declarative; distinguish trusted registered service implementations from arbitrary executable profile content. Consumers decide permissions before rendering, while domain endpoints enforce authorization independently. Hidden controls and `data-*` never grant permission. Existing callable compatibility requires scoped evidence before removal.

### F3 — Major: RDF and asset-domain leakage

The v2 plan §§2.2, 3.3, 4.2 includes RDF hints, a media-helper formatter and schema-first exploration. The UX/UI plan §§3–5 excludes semantic interpretation, asset queries and domain imports from presentation.

**Recommendation:** Domain/LemonInterop providers supply prepared labels, options and errors; DAM supplies prepared URLs/metadata. Preserve Slice 9’s reported separation rather than repeat the original extraction roadmap. Namespace audit evidence does not prove every ownership criterion. Evidence: Slice 9 report, “Security boundary confirmation”.

### F4 — Blocker for release: fragment negotiation and contract fidelity

`lemon-tools-fragment-envelope-contract-manifest.md` §§1, 4–5 reports successful 200/422/409 contract coverage. Slice 9’s “LanguageDictionary failures” contradicts a blanket green conclusion for representation PATCH.

Slice 9 “Fragment response schema” specifies explicit selection by `response_mode=fragment` or `X-Sten-Response-Mode: fragment`; plain requests retain full-page/redirect behavior.

**Recommendation:** Separate response negotiation, fragment insertion `mode`, and modal presentation mode. Slice 0 maps legacy `data-mode` to `data-sten-mode`, whereas Slice 9 “Active compatibility inventory” identifies `data-sten-modal-mode` for modal launchers. Specify context-specific migration mappings. Conflicting header/parameter precedence is not supplied.

The smoke 400 is FormProtection tamper rejection, not proof of valid 409 conflict handling. The full-layout modal symptom needs a regression criterion; its cause is not established.

### F5 — Major: DAM storage contract unresolved

`DAM-schema-contract.md` §§2.9, 7 calls `file_storage` canonical MVP storage. `DAM-destructive-migration-audit.md` (“Tables under audit”, §1 `file_storage`) instead proposes eventual migration to `asset_storage`, citing incompatible UUID/integer references and potentially live records.

**Recommendation:** Do not select a canonical storage table or infer migration completion. Keep UI dependent on a prepared DAM presentation boundary. Request an owner-resolved storage contract before storage-dependent design. Neither document authorizes destructive work; preservation, verified migration evidence and separate owner approval remain prerequisites.

### F6 — Major: source roots and incomplete migration

`review-copy-source-of-truth-decision.md` (“Decision”, “Boundary Rules”) identifies `plugins/` as active plugin roots and review-copy as staging. DynamicFormHelper’s contract identifies its active helper and application-level test paths.

Slice 9 “Gate-definition corrections” places LemonTools PHP contracts at `tests/TestCase/LemonTools`, not nonexistent `plugins/LemonTools/tests/TestCase`. Slice 0 “Runtime integration baseline” identifies the application-root binder include; the UX/UI plan §16 proposed plugin tree is not proof of deployed location.

**Recommendation:** Design against supplied active-path evidence; request a current scoped manifest before assigning file-level changes. Preserve active aliases until consumer migration is evidenced.

## 3. Design requirements and dependency map

**Ownership:** LanguageDictionary owns queries, persistence, route-parent relationships and domain workflows; LemonInterop owns semantics; DAM owns assets/storage/media authorization; Usermgmt owns user-domain concerns. LemonTools renders prepared contracts and coordinates generic interactions. Evidence: `lemon-tools-uxui-plan.md` §§1, 4, 10–14.

Required acceptance criteria:

- Preserve independent forms, submitted values, Unicode, CSRF and FormProtection.
- Preserve plain navigation/submission alongside explicit fragment responses.
- Return complete affected forms for validation/conflict; keep modals open appropriately.
- Keep fragment targets explicit and allowlisted; preserve rebinding, duplicate-write suppression and no automatic unsafe-write retry.
- Verify focus recovery, keyboard operation, live feedback and independent component instances.
- Keep escaping defaults and authorized/filtered payloads; exclude credentials from evidence.
- Treat DynamicFormHelper live wiring as a separate future slice, not an assumed prerequisite.

Evidence: Slice 9 report, “PHP integration”, “Cleanup and request behavior”, “Interaction matrix”; UX/UI plan §§14–17.

**Performance uncertainty:** No current latency, payload-size or large-collection budget is supplied. Cancellation/idempotency evidence is not a performance benchmark. Obtain targets before optimization or expansion.

## 4. Prioritized repair-before-expansion plan

1. **P0 — Establish reproducible identity and setup.** Obtain current branch/HEAD, scoped changes and exact environment evidence. Specify deterministic LanguageDictionary test migrations, including baseline state, and CI’s separate SQLite/Usermgmt provisioning. Do not alter tracked migration locks as setup.
2. **P0 — Restore response correctness.** Define focused regressions for both representation PATCH failures, valid conflict versus tamper rejection, and fragment-only modal content. Preserve existing foundation and plain behavior.
3. **P0 — Resolve release gates without weakening them.** Address static-analysis findings; reconcile PHP 8.2 lowest migration bootstrap, coding-standard runtime/locked-dependency incompatibility, missing CI schema and duplicate PHP 8.5 matrix row.
4. **P1 — Complete trustworthy verification.** Plan separately authorized browser/keyboard evidence, stable master-gate orchestration and dependency-advisory assessment. No new tooling/services are authorized here.
5. **P2 — Expand only after repair verification and exact-version approval.** Consider deferred DataTable/pagination/filter work incrementally; retire compatibility only after consumer coverage.

Evidence: Slice 9 report, “GitHub Actions evidence”, “Environment reproducibility”, “Required adjustments before rerunning Slice 9”.

## 5. Verification prerequisites and handoff questions

Future gate specifications should retain `slice9-gate-test-plan.md` G1–G12: separate LanguageDictionary coverage, corrected LemonTools diagnostic subset, root/LemonInterop suites, JS suites with **nonzero WholePageRoundRobin tests**, boundary guard, smoke/persistence, PHPCS and PHPStan. Root PASS does not substitute for LanguageDictionary PASS.

Smoke requires seeded databases, dependencies, IPv4 `127.0.0.1:8765`, lifecycle guards and verified listener/PID cleanup. Historical Node versions differ between reporting shell and runner; record actual versions. G10 requires no errors/warnings: any ambiguity requires owner clarification, not automatic relaxation.

**Smallest missing inputs from coordinator:**

- Current scoped baseline identity and any post-Slice-9 repair evidence.
- Resolved DAM storage ownership and fragment-negotiation precedence.
- Confirmed acceptance criteria, required reviewers and approved design version.

Current execution is outside this role and **NOT_RUN**. Executable readiness remains **BLOCKED** until scoped baseline evidence, reviewed design, exact-version human approval and separately authorized verification capability exist. This assignment ends with the artifact; no follow-up actions were initiated.