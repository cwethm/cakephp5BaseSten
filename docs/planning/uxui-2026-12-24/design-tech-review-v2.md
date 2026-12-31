# design-tech-review-v2.md

## Handoff envelope

| Field | Value |
|---|---|
| task_id / project_id | UXUI-TECH-REVIEW-02 / cakephp5BaseSten |
| stage / author_role | Revision review round 1 / Independent technical reviewer |
| input_version | Supplied `design-v2.md`, original TR01–TR04, and supporting documents supplied with this assignment |
| base_commit | UNKNOWN |
| objective | Recheck technical findings, inherited traceability, scope and gates |
| included_scope | Architecture, recovery, concurrency, security contracts, verification and authority boundaries |
| excluded_scope | Implementation, repository inspection, CLI/Git, providers, migrations, publishing |
| received_approval_reference | Document review only; exact-version implementation approval NOT_RECEIVED |
| dependencies | Current source/environment evidence, authorized runners, required independent/external reviews and human approval |
| artifact | Complete `design-tech-review-v2.md` text; no file written |
| outcome | **READY_FOR_REVIEW — document concerns resolved** |
| implementation_readiness | **BLOCKED; not implementation approval** |
| verification | Documentary review only; all current runtime tests **NOT_RUN** |
| requested_branch | `ai_team_digging1dec2426`: **NOT_CREATED** |
| next_owner | Coordinator |

## Assessment

TR01–TR04 are resolved in the revised document. These dispositions follow independent comparison against the requested repairs, not acceptance of the author’s disposition table. No new blocking document finding was identified.

Expanded recovery requirements are explicitly proposals, not claims of existing capabilities or authorization to implement them. Missing baseline and execution evidence remain implementation blockers.

## Original finding dispositions

### TR01 — Test-first sequencing  
**Original severity: Major. Disposition: CLOSED — document repair verified.**

`design-v2.md` §6 requires an existing current failing automated test or a criterion-linked test written before production changes, with expected failure recorded where applicable. Roadmap justification does not waive test-first verification; unavailable automated verification means STOP. Test execution remains separately authorized.

This satisfies the original repair and the supplied `COPILOT_ENGINEERING_PROTOCOL.md`, Core Rules. Current tests and runnable commands remain unverified.

### TR02 — Uncertain writes and ownership  
**Original severity: Major. Disposition: CLOSED — document repair verified.**

§§3 D04–D05 and 4.1–4.3 distinguish outcome unknown from terminal failure. Cancellation, elapsed time, unchanged reads, matching values and newer versions cannot authorize resubmission. Ownership transfer and duplicate submission remain blocked pending authoritative, request-correlated terminal evidence.

Without existing reconciliation capabilities, retry remains blocked; operator permission alone is insufficient. Late responses retain originating ownership and cannot alter another owner’s UI. AC06 explicitly includes the pending-write/earlier-state-read test.

No new persistent draft or reconciliation service is implicitly introduced. Actual terminal semantics and capability availability require current source evidence.

### TR03 — Concurrent persistence guarantee  
**Original severity: Major. Disposition: CLOSED — document repair verified.**

AC04 now requires persistence/transaction inspection and deterministic overlapping same-version writes, not merely sequential stale-form testing. Both requests must not commit, and the losing request must leave no partial representation or audit effects.

§6 makes domain concurrency failure a STOP condition and excludes table/service redesign from UX-S01. This closes the acceptance gap without claiming that current persistence is defective or correct.

### TR04 — Security status semantics  
**Original severity: Minor. Disposition: CLOSED — document repair verified.**

AC05 specifies unauthorized 403, missing/hidden 404 and wrong-parent concealment 404, with nonmutation and no unauthorized disclosure. §4.4 distinguishes authentication/session and CSRF failures; AC04 separately preserves protected-field tampering at reviewed 400 versus legitimate stale-form conflict at 409.

This matches the supplied Slice 9 response contract. Historical wrong-parent property-route evidence does not establish current representation-route behavior.

## Traceability and boundary checks

- **Discovery and needs:** Supplied `technical-discovery-v1.md` §§1–5 and `user-needs-v1.md` §§2–4 support verify-and-reuse, representation trust before expansion, independent instances and deferred helper/collection work.
- **Architecture:** `lemon-tools-uxui-plan.md` §§3–4, 10, 12 and 14 support prepared presentation contracts, domain-owned persistence, endpoint authorization and distinct component identity. Older broad implementation work lists confer no current scope.
- **Helper:** AC08 respects the supplied helper contract’s explicit loading, help-only composed-field accessibility contract and absent validation rendering. FormHelper remains the fallback; substitution is deferred.
- **Evidence:** `evidence-audit-v1.md` F01–F08 and the Slice 9 report support separate build identities, overlapping-suite accounting and historical—not current—failure attribution.
- **Gates:** The supplied G1–G12 definitions confirm separate LanguageDictionary coverage, diagnostic LemonTools coverage, nonzero WholePageRoundRobin, smoke cleanup and strict PHPCS acceptance. Historical G12 **UNTESTED** is not a pass; required browser evidence remains outstanding. No gate weakening was found.
- **Scope:** Unsupported recovery interactions require separate reviewed approval. No migration, compatibility retirement, new service or automatic continuation is authorized.

## Verification limits and handoff

The newly supplied discovery, needs, audit, UX/UI plan and gate documents resolve their previous documentary availability gap for this review. The fragment manifest and full design-v1 were not resupplied; their detailed contents were not independently rechecked.

Coordinator must obtain current HEAD/source manifest, reproducible environment, recovery/concurrency evidence, authorized runners, required independent and Copilot/Devin/Kilo reviews, and exact-version human approval before implementation advancement.

No runtime check, source change, branch creation or external action occurred. Maximum two revision rounds remains unchanged. This assigned review is complete.