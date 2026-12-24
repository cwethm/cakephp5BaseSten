# design-tech-review-v1.md

## Handoff envelope

| Field | Value |
|---|---|
| task_id / project_id | UXUI-TECH-REVIEW-01 / cakephp5BaseSten |
| stage / author_role | Independent design review, initial assignment / Technical reviewer |
| input_version | Supplied `design-v1.md` and four supplied source documents |
| base_commit | UNKNOWN |
| objective | Assess technical consistency, recovery boundaries and testability |
| included_scope | Protocol, contracts, concurrency, recovery, authorization, baseline and verification boundaries |
| excluded_scope | Implementation, execution, Git, migrations, providers, publishing |
| received_approval_reference | Planning only; exact-version implementation approval NOT_RECEIVED |
| dependencies | Current source/environment evidence, authorized runners, required independent/external reviews |
| artifact | Complete `design-tech-review-v1.md` text; no file written |
| outcome | **CHANGES_REQUIRED** |
| implementation_readiness | **BLOCKED**, separately from document findings |
| verification | Documentary review only; runtime checks NOT_RUN |
| next_owner | Coordinator → design owner for canonical-document revision |

No other reviewer’s assessment was consulted. Findings below identify document repairs, not newly reproduced application defects.

## Assessment

The draft appropriately reuses reported foundation work, separates historical evidence from current HEAD, preserves domain ownership, and avoids migrations or automatic compatibility retirement. A useful planning draft does **not** require current runtime evidence to exist already.

The global failed-gate rule and separately approved recovery scopes are compatible: failures remain blocking; classification and recovery planning may continue without authorizing repairs or advancing another slice.

Required repairs concern test-first sequencing, uncertain write outcomes, concurrency acceptance, and status-contract completeness.

## Findings

### TR01 — Make test-first sequencing explicit

- **Severity:** Major
- **Input version:** design-v1
- **Criterion:** Supplied `COPILOT_ENGINEERING_PROTOCOL.md`, Core Rules.
- **Location:** §§7–8, UX-S01 tests and execution order.
- **Evidence:** The roadmap specifies an authorized recovery slice and verification afterward, but does not explicitly require tests before production changes. The supplied protocol requires test-first implementation and stopping when automated verification is unavailable.
- **Requested repair:** Add: “Before production changes, identify an existing current failing automated test or write the criterion-linked test first; record the expected failure where applicable. An explicit roadmap requirement justifies scope but does not waive test-first verification. If automated verification cannot be established, stop.” Preserve separate authorization for running those tests.
- **Disposition:** OPEN; canonical-document amendment required.
- **Uncertainty:** Current test availability and commands remain baseline dependencies.

### TR02 — Read-only verification must not falsely resolve an in-flight write

- **Severity:** Major
- **Input version:** design-v1
- **Criterion:** D04–D05; AC06 unknown-outcome and isolation guarantees.
- **Location:** §4 D04–D05; §6 connection-failure workflow.
- **Evidence:** D04 correctly states that cancellation does not prove a write failed. D05 offers read-only verification before deliberate resubmission but does not define when the original write is no longer pending. An unchanged read can occur before that write commits; draft retention and manual confirmation alone do not prevent overlapping submissions.
- **Requested repair:** Define a distinct **outcome unknown** state. Cancellation, timeout, or one unchanged read must not authorize resubmission. Specify acceptable terminal/reconciliation evidence using verified existing capabilities; if unavailable, retain the draft and block retry pending reconciliation. Define when ownership may transfer and how a later response is reconciled without changing another owner’s UI. Do not introduce a new persistence service implicitly.
- **Disposition:** OPEN; state-transition clarification required.
- **Uncertainty:** Existing request/reconciliation capabilities were not inspected.
- **Required test:** Hold the original write pending, return an earlier-state verification read, then complete the write; assert no second submission or cross-owner DOM/focus change.

### TR03 — Sequential stale-form testing is insufficient concurrency evidence

- **Severity:** Major
- **Input version:** design-v1
- **Criterion:** G1 trustworthy saves; AC02, AC04–AC05 persistence/version guarantees.
- **Location:** §5 AC04; §7 UX-S01 stop conditions.
- **Evidence:** AC04 tests a save followed by a stale submission. The supplied fragment manifest §6 reports a controller-side version comparison, but does not establish atomic compare-and-write behavior. A sequential test cannot exclude two simultaneous requests both passing that comparison.
- **Requested repair:** Add verification of the existing persistence concurrency guarantee: two legitimate same-version writes must not both commit; the rejected write must leave no partial representation or related audit effects. Require source/transaction evidence and a deterministic overlapping-write test. If satisfying this requires table/service redesign, stop and seek a separate reviewed scope rather than widening UX-S01.
- **Disposition:** OPEN; acceptance coverage amendment required.
- **Uncertainty:** This is a proof gap, not a claim that current persistence is defective.

### TR04 — Carry security status semantics into acceptance criteria

- **Severity:** Minor
- **Input version:** design-v1
- **Criterion:** Slice 9 “Fragment response schema”; design AC05.
- **Location:** §5 AC05.
- **Evidence:** The supplied contract specifies 403 for unauthorized requests and 404 for missing/hidden resources. AC05 requires nonmutation but leaves status and resource-disclosure behavior unstated. AC04 correctly separates protected-field tampering at 400 from legitimate stale-version conflict at 409.
- **Requested repair:** Add reviewed cases for unauthorized access, missing/hidden resources, and wrong-parent access, with expected status and non-disclosure behavior. Preserve 404 where concealment applies; do not expose existence merely to force 403. Assert no mutation and no unauthorized form/resource disclosure. Keep authentication redirects and CSRF failures distinct from these cases.
- **Disposition:** OPEN; acceptance clarification required.
- **Uncertainty:** Exact route/authentication behavior requires current inventory; historical property-route evidence does not prove representation-route behavior.

## Checks and acceptable boundaries

- **Negotiation:** D03 correctly leaves parameter/header precedence unresolved rather than inventing runtime facts. Before implementation, freeze supported values, conflict/error status and body, security-check ordering, and a producer/consumer test matrix. This is an explicit dependency, not a current defect.
- **Baseline/branch:** No current action is authorized. AC00 evidence acquisition and future environment/test execution require distinct scopes; schema setup must not be treated as a read-only inspection. The named branch is correctly NOT_CREATED and reserved for a separately authorized operator.
- **Protection:** Legitimately issued stale forms versus tampered protected fields is the correct distinction. Fresh security/version fields must not silently turn an old draft into an unconditional overwrite.
- **Domain neutrality/reuse:** Prepared routing, consumer-authorized presentation, endpoint enforcement, retained compatibility, and helper token-validation parity are appropriately bounded.
- **Migration/rollback:** No migration is proposed; preserving legitimate saved data during rollback is correct.
- **Gates:** No historical pass supersedes later failures. Missing external reviewers cannot be replaced internally.

## Evidence limits and next owner

Reviewed the supplied design, engineering protocol, helper contract, fragment manifest and Slice 9 report. Other cited discovery, needs, audit, UX/UI-plan and G1–G12 documents were **not supplied**; their detailed traceability remains unverified.

Current HEAD, source manifest, reproducible environment, runner capabilities and required Copilot/Devin/Kilo reviews remain **BLOCKED** dependencies—not requests to fabricate evidence.

Coordinator should obtain one revised canonical design addressing TR01–TR04 and scoped missing inputs. Required external gates and exact-version human approval remain mandatory. Maximum two revision rounds, then human escalation; no implementation or advancement is approved.