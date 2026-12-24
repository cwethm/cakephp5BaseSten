# evidence-audit-v1.md

## Handoff envelope

- **task_id:** UXUI-EVIDENCE-01
- **project_id:** cakephp5BaseSten
- **stage:** Document-only evidence discovery
- **author_role:** Evidence and Test Verifier
- **input_version:** sources-v1
- **base_commit:** NOT_APPLICABLE; current HEAD unknown
- **objective:** Separate historical evidence, unresolved contradictions, and live-baseline verification needs for UX/UI planning.
- **included_scope:** Supplied document excerpts, coverage claims, approval boundaries, DAM ambiguity, presentation architecture.
- **excluded_scope:** Implementation, commands, Git, external access, DAM migration, feature activation, publishing.
- **received_approval_reference:** Human UX/UI planning request reported in assignment; no exact-version implementation approval supplied.
- **dependencies:** Current baseline identity, scoped source evidence, acceptance criteria, reviewer assignments, independently reproducible results.
- **output_artifact:** Complete `evidence-audit-v1.md` text below; no file written.
- **outcome:** **READY_FOR_REVIEW — discovery artifact only.** Current implementation verification is **BLOCKED**; runtime checks are **NOT_RUN**.
- **next_owner:** coordinator

## Evidence assessment

Historical reports support a **verify-and-reuse** strategy, not a fresh implementation assumption. June planning describes proposed architecture; August reporting describes partial implementation and failed release gates. Neither establishes December runtime state.

No current patch identity, file manifest, approved slice version, criterion-to-test-to-file map, or build-linked browser evidence was supplied. Historical passes and failures remain historical. No release, implementation, or human-acceptance verdict is issued.

## Findings

All findings concern **sources-v1**. Severity reflects planning/evidence risk, not a newly reproduced application defect.

### F01 — Blocker: Baseline and approval provenance missing

- **Criterion:** Exact-version evidence and approval before implementation acceptance.
- **Location/evidence:** `COPILOT_ENGINEERING_PROTOCOL.md`, “Core Rules” and “Quality Gate”; `lemon-tools-v2-unit-design-specification.md`, Status versus §§4/8; `lemon-tools-slice0-baseline-report.md`, Status and “Canonical contract target.”
- **Finding:** “Approved” and “safe to implement immediately” statements are embedded claims, not supplied human approval. D09 also explicitly says no implementation authorized.
- **Requested disposition:** Record these as historical assertions. Obtain exact current baseline, proposed slice/version, allowed paths, criteria, required reviewers, and actual human approval before advancement.
- **Uncertainty/resume:** Implementation verification remains blocked until scoped baseline and approval evidence are supplied; missing reviewers cannot count as passed.

### F02 — Major: Historical results cannot establish current defects or readiness

- **Criterion:** Date-, build-, and environment-bound claims.
- **Location/evidence:** `plugin-staged-mutual-mvp_code_results.md`, PHPUnit summaries; `language-dictionary-phase-2-test-manifest.md`, implementation notes; `lemon-tools-slice0-baseline-report.md`, quality baseline; `lemon-tools-slice9-release-report-2026-08-22.md`, repository state/test results; `codintStandardTest.md`, supplied excerpt.
- **Finding:** Earlier 129-test success, Slice 0 green claims, and August 174-test/two-failure results cover different snapshots. The lint excerpt is incomplete and lacks current-run provenance.
- **Requested disposition:** Label all as historical. Do not revive old lint findings as current tickets without baseline confirmation, or treat the older manifest as fresh execution evidence.
- **Uncertainty:** Current failures, fixes, and lint totals are unknown.

### F03 — Major: Coverage totals overlap and root success omits a plugin gate

- **Criterion:** Accurate coverage boundaries.
- **Location/evidence:** `slice9-gate-test-plan.md`, G1–G6; `lemon-tools-slice9-release-report-2026-08-22.md`, “Gate-definition corrections” and “Test results.”
- **Finding:** LemonTools’ 105 tests are a root diagnostic subset; DynamicFormHelper’s 74 are focused coverage within it. LemonInterop is also included in the documented root suite. The 59-test JavaScript aggregate repeats unit/integration results. Root’s 161 passing tests do not supersede LanguageDictionary’s separate failures.
- **Requested disposition:** Maintain a suite inclusion map; never sum overlapping rows into unique coverage. Require nonzero WholePageRoundRobin execution explicitly.
- **Uncertainty:** Current suite membership and deduplicated totals need current configuration evidence.

### F04 — Major: Tamper rejection is not optimistic-conflict verification

- **Criterion:** Distinct valid conflict, validation, and request-integrity paths.
- **Location/evidence:** `lemon-tools-slice9-release-report-2026-08-22.md`, “LanguageDictionary failures,” “HTTP smoke evidence,” and “Browser observation.”
- **Finding:** HTTP 400 for a tampered protected field does **not** establish valid HTTP 409 conflict handling. Historical representation tests instead recorded HTTP 200 where 409 was expected. Modal success coexisted with full-layout insertion inside the modal.
- **Requested disposition:** Verify separate legitimate stale-update, tamper, success-envelope, and fragment-only rendering cases at the live baseline; preserve FormProtection.
- **Uncertainty:** These historical defects may already be repaired. JavaScript conflict simulation cannot prove the server producer.

### F05 — Major: Reproducibility and attribution remain incomplete

- **Criterion:** Reproducible environment and reliable change attribution.
- **Location/evidence:** `slice9-gate-test-plan.md`, Environment/Out of scope; `lemon-tools-slice9-release-report-2026-08-22.md`, changed files, GitHub Actions, environment reproducibility.
- **Finding:** The plan says prompt-documentation-only changes, while the report includes `package.json`. Node versions differ by execution context; VM, container, and SQLite CI provisioning differ. CI used a different recorded commit. The base branch was not independently rerun, limiting causal attribution.
- **Requested disposition:** Reconcile manifest and execution provenance. Obtain deterministic test-schema setup and current environment-specific evidence before attributing failures or recommending dependency changes.
- **Uncertainty:** Current CI, migration setup, master script, and advisory status are unknown.

### F06 — Major: DAM contract is not implementation-ready

- **Criterion:** Unambiguous persistence semantics.
- **Location/evidence:** `DAM-schema-contract.md`, §§2.1–2.9, 5.2, 7–8; `DAM-roadmap.md`, Phases 0/1/6; `DAM-architecture-review.md`, §§1–2; `DAM-feature-matrix.md`, §1.
- **Finding:** Open choices include visibility versus privacy/public-link fields, boolean versus token-pointer sharing, attachment identifier type and nullable-role uniqueness, DataBlobs cardinality/necessity, storage relation keys, collection semantics, and retention constraints. Scaffold/legacy/review-copy descriptions are historical, not current inventory. “Phase 2” feature categories also differ from roadmap numbered Phase 2.
- **Requested disposition:** Preserve these as explicit decisions for a separate DAM workstream. Verify existing asset/attachment interfaces only; **no DAM migration or rebuild in this UX/UI cycle**.
- **Uncertainty:** Current canonical implementation and actual schema remain unverified.

### F07 — Major: Older v2 decomposition is not the current presentation baseline

- **Criterion:** Domain-neutral presentation and reuse.
- **Location/evidence:** `lemon-tools-v2-unit-design-specification.md`, §§2.18–2.24, 4–6; `lemon-tools-slice9-release-report-2026-08-22.md`, presentation DTOs, security boundaries, limitations.
- **Finding:** D09 is table-centric, includes optional RDF/Lemon metadata units, and defers Dynamic Form Generator. D21 reports form DTOs, bindings, and DynamicFormHelper contract coverage while excluding domain interpretation from LemonTools. These are not proof of identical concepts or unchanged phase scope.
- **Requested disposition:** Map proposed units to existing implementations first. Keep ontology/domain interpretation outside generic rendering; do not infer a safe live helper rollout from contract tests.
- **Uncertainty:** Current class contracts and live consumers require source evidence.

### F08 — Major: Compatibility and UX acceptance remain incomplete

- **Criterion:** Stable public contracts and observable UX outcomes.
- **Location/evidence:** `lemon-tools-slice0-baseline-report.md`, compatibility mapping; `lemon-tools-slice9-release-report-2026-08-22.md`, compatibility inventory, accessibility, limitations.
- **Finding:** Modal mapping shifts from `data-sten-mode` to `data-sten-modal-mode`; canonical table actions remain incomplete. Browser automation, keyboard workflows, and screen-reader assertions were absent or partial.
- **Requested disposition:** Inventory current producers/consumers; clarify aliases rather than remove them speculatively. Define responsive, keyboard, focus, error/conflict, and assistive-technology acceptance criteria. Keep disabled auxiliary AI/media features off.
- **Uncertainty:** Current consumer inventory, feature flags, and browser behavior are unknown.

## Verification and next evidence

**Performed:** Documentary comparison, provenance review, overlap analysis, contract-gap identification. No project source inspected; no independent reruns.

**NOT_RUN:** Runtime, browser, security behavior, schema, CI, lint, and static-analysis checks.

Known historical entry points include:

- `vendor/bin/phpunit`
- `vendor/bin/phpunit plugins/LanguageDictionary/tests/TestCase`
- `vendor/bin/phpunit plugins/LemonInterop/tests/TestCase`
- `vendor/bin/phpunit tests/TestCase/LemonTools`
- `npm run test:lemon-tools`
- `scripts/check-review-copy-test-boundary.sh`
- `scripts/ui-smoke/run-all.sh`
- `scripts/ui-smoke/run-full-workflow.sh`
- `vendor/bin/phpcs plugins/LemonTools plugins/LanguageDictionary`
- `vendor/bin/phpstan analyse plugins/LemonTools/src plugins/LanguageDictionary/src`

These are evidence references, not execution authorization. Browser commands/configuration are unknown.

**Assumptions:** Supplied excerpts are the complete authorized discovery input; omitted material is unknown.

**Questions for coordinator:** What exact baseline and UX/UI criteria apply? Which current artifacts and required reviewer assignments can be supplied?

**Next step:** Coordinator reviews this discovery report and resolves scoped evidence gaps. No automatic advancement; at most two revision rounds before human escalation.