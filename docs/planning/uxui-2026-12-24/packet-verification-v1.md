# packet-verification-v1.md

## Handoff envelope

| Field | Value |
|---|---|
| task_id / project_id | UXUI-PACKET-VERIFY-01 / cakephp5BaseSten |
| stage / author_role | Independent planning-packet verification / Evidence and Test Verifier |
| input_version | `design-v2.md`; `test-plan-v1.md`; `slices-v1.md`; `integration-handoff-v1.md`; technical and UX design reviews v2; supplied protocol, historical gate plan/report and helper contract |
| base_commit / patch identity | UNKNOWN / NOT_APPLICABLE—document review |
| objective | Check packet consistency, traceability, gate preservation and authority boundaries |
| included_scope | Supplied document text and cross-document contracts |
| excluded_scope | Repository inspection, implementation, execution, CLI/Git, providers, publishing and delegation |
| received_approval_reference | Planning assignment only; exact-version implementation approval NOT_RECEIVED |
| dependencies | Coordinator correction of PV01; subsequent required reviews and exact-version human approval |
| output artifact | Complete `packet-verification-v1.md` text |
| outcome | **CHANGES_REQUIRED—one bounded documentary correction** |
| implementation / execution | **BLOCKED / NOT_RUN** |
| next_owner | Coordinator |

## Assessment

The packet is substantially consistent. One acceptance-table omission should be corrected to preserve the historical gate definitions literally. No unavailable live evidence is being treated as a planning-document defect.

This review is **not approval**. No tests, repository checks, branch creation or external actions were performed.

## Finding

### PV01 — Restore explicit successful-exit requirements

- **Severity:** Minor; documentary correction required.
- **Input/version:** `test-plan-v1.md`.
- **Criterion:** Exact historical gate preservation; no weakened acceptance conditions.
- **Location:** §4, G5, G6 and G7 acceptance cells.
- **Evidence:** `slice9-gate-test-plan.md`, G5–G7, explicitly requires **exit 0** for each command. The corresponding v1 cells retain file-pass, nonzero WholePageRoundRobin and exact-output conditions but omit successful exit:
  - `npx vitest run plugins/LemonTools/tests/js/unit`
  - `npx vitest run plugins/LemonTools/tests/js/integration`
  - `scripts/check-review-copy-test-boundary.sh`
- **Impact:** The table describes historical “command / acceptance.” Passing test lines or matching stdout alone cannot establish successful process completion. General full-green requirements do not make these abbreviated predicates exact transcriptions.
- **Requested repair:** Add “exit 0 AND” to each acceptance cell, retaining all existing conditions. Keep the boundary stdout exact and WholePageRoundRobin’s nonzero-test requirement unchanged. Update companion references if the coordinator increments the test-plan version.
- **Disposition:** OPEN.
- **Remaining uncertainty:** None about the supplied textual difference; actual command behavior remains unverified.

## Checks performed and evidence

### Acceptance coverage

All AC00–AC09 have planned coverage and slice ownership:

| Criterion | Test-plan mapping | Slice |
|---|---|---|
| AC00 | T00, §1 | S00-A/B; contingent R01–R04 |
| AC01 | T01, T06 | UX-S01 |
| AC02 | T02, T06, T11 | UX-S01 |
| AC03 | T03, T13 | UX-S01 |
| AC04 | T04a–c, T09 | UX-S01 |
| AC05 | T05, T06, T11 | UX-S01 |
| AC06 | T07–T11 | UX-S01 |
| AC07 | T07–T09, T11–T13 | UX-S01 |
| AC08 | T14 | UX-S02, deferred |
| AC09 | T15 | UX-S03, deferred |

Sources: `design-v2.md` §5; `test-plan-v1.md` §§1–3; `slices-v1.md` §§2–6.

### Contracts and failure paths

`design-v2.md` §§3–5 and test-plan T02–T13 consistently distinguish 200 success-envelope validation, 422 validation, legitimate 409 conflict, separate 400 tampering, 403 authorization and concealed/missing/wrong-parent 404.

Coverage includes deterministic overlapping writes, nonmutation of the losing transaction, exact draft preservation, fresh protected-form reapplication, owner-local callbacks and focus, blocked duplicate writes/transfers, and authoritative reconciliation of unknown outcomes. Earlier-state reads, value equality and operator permission do not authorize retry.

### Slice completeness and scope

`slices-v1.md` §1 supplies common base, approval, reviewers, tests, path restrictions, exclusions, stop and continuation fields; §§2–6 supply individual goals, dependencies, effects and rollback. S00-A is explicitly documentary. Unresolved binder paths and proposed tests are not executable allowlists.

Unsupported recovery capabilities require reviewed scope amendments, not presumed template-only implementation. Domain concurrency failures stop UX-S01.

### Historical evidence and gates

Apart from PV01, historical command strings match the supplied gate plan. Corrected LemonTools paths, PHPStan level 8, strict PHPCS zero errors/warnings, smoke lifecycle checks and nonzero WholePageRoundRobin are preserved.

`test-plan-v1.md` §4 correctly identifies suite/smoke overlap and does not sum coverage. G12 has no invented historical command or pass. Design §2 and the v2 reviews distinguish historical application evidence from separate CI evidence and current unknowns.

### Versions, proposals and authority

Both supplied v2 reviews independently close the original design findings at document level; their outcomes do not establish runtime correctness or implementation approval. The v1 plans reference those exact reviews.

The 15-second threshold and browser/assistive-technology matrix are explicitly **proposals for human review**, not established policy or observed runtime facts (`test-plan-v1.md` §3).

Test-first coverage, unchanged verifiers, full-green gates, explicit continuation and the two-revision-round limit remain intact. Required Copilot/Devin/Kilo reviews remain blocked, not replaced by internal review.

The integration handoff records an unexecuted operator workflow, not branch creation or implementation authorization. Historical child “no file written” statements are treated as at-time reports, not contradictions of coordinator-managed canonical artifacts.

## Limitations and next owner

Verification used supplied text only. Current HEAD, source paths, capabilities, environment, test results and external-review availability remain unverified. No runtime pass is awarded.

**Coordinator:** apply PV01 to the canonical test plan, synchronize affected version references, and return the bounded correction for documentary recheck. Preserve all implementation blockers and required review/approval gates. No Git, execution or provider action is requested by this review.