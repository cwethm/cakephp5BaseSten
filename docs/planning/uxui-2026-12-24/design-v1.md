# design-v1.md

## 1. Handoff envelope

| Field | Value |
|---|---|
| task_id / project_id | UXUI-DESIGN-01 / cakephp5BaseSten |
| stage / author_role | Design v1 / Design owner |
| input_version | sources-v1; technical-discovery-v1; user-needs-v1; evidence-audit-v1 |
| base_commit | UNKNOWN; historical commits are not current HEAD |
| objective | Verify and reuse the foundation; restore trustworthy representation editing before expanding presentation features |
| included_scope | Architecture decisions, recovery workflow, ranked acceptance criteria, bounded approval proposal, verification dependencies |
| excluded_scope | Implementation, CLI/Git, providers, external writes, migrations, feature activation, publishing, rename |
| received_approval_reference | Planning assignment only; exact-version implementation approval NOT_RECEIVED |
| dependencies | Current source manifest and environment evidence; independent reviews; authorized verification capabilities; human approval |
| artifact | Complete draft `design-v1.md`; no file written |
| branch | Requested `ai_team_digging1dec2426`: NOT_CREATED; future separately authorized Git-operator handoff only |
| outcome | READY_FOR_REVIEW as a design draft; advancement BLOCKED |
| verification | Documentary reconciliation only; execution NOT_RUN |
| next_owner | Coordinator |

**Claims/evidence:** Sections 2–8 cite supplied filenames and sections. Referenced repository files were not inspected.

**Assumptions/questions:** Contributor priorities are inferred rather than interview-validated. Current contracts, consumers, tooling and defect status require baseline evidence. These are review items, not requests for nonblocking user discovery now.

**Authority:** This draft neither approves implementation nor grants automatic sequential execution. Stop after design v1.

## 2. Evidence baseline and findings

**E1 — Reuse, do not rebuild.** `lemon-tools-slice9-release-report-2026-08-22.md`, “Public contracts,” “JavaScript implementation” and “PHP integration,” reports DTOs, configuration normalization/validation, formatter registration, ComponentRegistry, CsrfTokenProvider, RequestState, FragmentUpdater and form/modal/dependent-field/validation bindings. Verify these before proposing replacements.

**E2 — Historical recovery signals.** The same report, “LanguageDictionary failures” and “Browser observation,” records two representation PATCH failures—resource count zero instead of one and 200 instead of 409—and full-page chrome inside the modal. These are not newly reproduced defects. Its application commit and separate CI commit must not be combined into one build result.

**E3 — Earlier green is insufficient.** `lemon-tools-fragment-envelope-contract-manifest.md` §§4–5 does not supersede later failures. `evidence-audit-v1.md` F02–F05 identifies historical/current ambiguity, overlapping test totals and incomplete reproducibility.

| Finding | Severity / disposition | Resume condition |
|---|---|---|
| F01: Current baseline absent | Blocker; OPEN | Exact HEAD, changes, active-source manifest and reproducible environment supplied |
| F02: Response/security/modal fidelity unverified | Major; OPEN | Current criterion-linked server, persistence and browser evidence |
| F03: Contract drift | Major; PROPOSED reconciliation in §4 | Independent review plus producer/consumer inventory |
| F04: Required external plan reviewers unavailable | Blocker; BLOCKED | Required Copilot/Devin/Kilo capabilities available and their reviews collected through an authorized workflow |
| F05: DAM storage disagreement | Major; DEFERRED | Separate owner-resolved storage contract before storage-dependent work |

All findings concern the supplied v1 inputs. Locations and evidence are E1–E3, §4 citations, and `technical-discovery-v1.md` F5. Missing evidence is not a pass.

## 3. Architecture and data boundaries

**PROPOSED retention of existing responsibilities:**

- **LanguageDictionary:** records, queries, persistence, route-parent ownership, version checks, domain validation and editor templates.
- **LemonTools:** normalized presentation specifications, generic rendering, explicit fragment contracts, binding, focus and feedback.
- **LemonInterop:** semantic interpretation and RDF.
- **DAM:** asset storage, lifecycle, authorization and prepared asset URLs/metadata.
- **Usermgmt:** authentication and user-domain permissions.

Consumers prepare authorized actions and filtered options; endpoints independently enforce authorization on every request. Presentation helpers cannot query domain tables, infer permissions or load arbitrary models/classes.

No new data model or migration is proposed. Existing representation fields and version/audit behavior remain authoritative. Draft preservation is transient UI state, not a new persistent draft service.

Defaults remain escaped output, registered trusted extensions, protected forms, explicit target allowlists and script removal during insertion.

**Evidence:** `lemon-tools-uxui-plan.md` §§3–4, 10, 14; Slice 9 “Security boundary confirmation.” Historical boundary audits require current reconfirmation.

## 4. Decision log — all PROPOSED

### D01 — Instance identity and prepared routing

Use unique `componentKey` values and server-prepared endpoints/actions, not model-name inference. Legacy model metadata is not routing authority. Preserve compatibility until current consumers and migration tests are known.

**Resolves:** `technical-discovery-v1.md` F1; UX/UI plan §§6.5, 8.3, 12.3.

### D02 — Declarative profiles and consumer authorization

Portable profiles contain no executable closures or raw JavaScript. Registered trusted implementations remain separate from portable configuration. No authorization callbacks in generic renderers; consumers authorize presentation and endpoints authorize operations. No RDF interpretation in core.

Do not remove existing callable compatibility without scoped evidence and review.

**Resolves:** technical discovery F2–F3; UX/UI plan §§7.3, 14.

### D03 — Separate three meanings of “mode”

1. **Response negotiation:** full-page/redirect versus fragment envelope.
2. **Insertion mode:** replace, replace-inner, append or prepend.
3. **Modal presentation:** launcher/shell behavior.

Inventory actual handling of `response_mode`, `X-Sten-Response-Mode`, canonical attributes and aliases first. No supplied evidence establishes parameter/header precedence.

**Proposed deterministic negotiation:** absent selectors preserve plain behavior; one recognized selector, or matching selectors, selects its mode; conflicting or unsupported selectors produce a documented client error before mutation. The exact error contract requires review. This is not a claim about runtime behavior.

If the proposal differs from active behavior, require an explicit compatibility decision and regression coverage before changing it. Do not silently reinterpret legacy `data-mode` or rename frozen targets.

**Evidence:** Slice 9 “Fragment response schema,” “Active compatibility inventory”; technical discovery F4.

### D04 — Single active modal owner

Retain the shared representation modal target pending inventory. Only one component owns the modal at a time. Ownership includes initiating component, trigger, permitted targets and request generation.

- Opening B cannot overwrite A’s unsaved draft; resolve A’s explicit keep/discard choice first.
- During an unsafe write, do not transfer ownership.
- Obsolete form-load responses cannot populate a newer owner’s modal.
- Late write responses cannot mutate or close another owner’s UI; cancellation never proves a write did not occur.
- Validation/conflict focus stays with the owner. Closing restores its trigger or updated record, with an owner-local fallback.

Two same-model component instances remain independently editable; simultaneous modals are not required.

**Evidence:** `user-needs-v1.md` §3; fragment manifest §2; UX/UI plan §12.3.

### D05 — Draft-preserving recovery

422 and legitimate 409 return complete affected forms and retain submitted values. Conflict review presents current server state without overwriting the draft. A fresh form supplies current security/version fields; never merely replace the stale submission’s version.

Unknown save outcomes retain the draft and offer read-only verification before deliberate resubmission. No automatic unsafe retry. Closing dirty work offers keep editing or explicit discard.

**Evidence:** user needs U02–U03; Slice 9 “Cleanup and request behavior.”

## 5. Ranked goals and acceptance IDs

All criteria are proposed and **NOT_RUN**.

### P0 / G0 — Establish current identity

**AC00:** Record HEAD/branch, dirty-state manifest, active roots and consumers, dependency/runtime versions, schema setup, suite inclusion map and baseline outcomes. Historical reports remain separately attributed. No tracked migration-lock changes for setup.

### P0 / G1 — Restore representation trust

- **AC01 — Fragment-only form:** Modal contains exactly one intended form, contextual title and no application header/navigation/footer or nested form.
- **AC02 — Successful save:** Explicit fragment submission returns the reviewed 200 envelope with the expected representation resource and allowed affected fragment. Confirm persistence, exact Unicode fidelity and unchanged parent/sibling records except legitimate audit/version effects.
- **AC03 — Validation:** 422 retains every submitted value, returns the complete affected form, keeps the modal open and associates errors with controls; focus first visible invalid control or summary.
- **AC04 — Concurrency versus integrity:** Obtain two legitimately issued forms; save through one, then submit the untouched stale form with its valid security fields. Expect 409 and no stale write. Separately tamper with a protected field and expect the reviewed 400 integrity rejection. Neither case substitutes for the other.
- **AC05 — Security/payload parity:** Preserve field names, action, method override, CSRF/FormProtection and `lock_version`; parent IDs remain noneditable. Unauthorized and wrong-parent requests cannot mutate data.
- **AC06 — Recovery/isolation:** Draft survives conflict or transport failure; no unsafe retry, duplicate submission, unrelated refresh or cross-instance focus/DOM update. Repeated binding produces one request.
- **AC07 — Plain/accessibility:** Non-JavaScript routes preserve invalid submissions and redirect successful saves predictably. Keyboard open/edit/correct/save/close works with visible focus, modal focus containment and owner-local restoration. Busy/error/conflict/success feedback is announced. At proposed 320 CSS pixels and 200% zoom, controls and feedback remain reachable without clipping or horizontal page scrolling.

**Trace:** user needs U01–U03; fragment manifest §§1–2; Slice 9 “LanguageDictionary failures,” “HTTP smoke evidence,” “Accessibility evidence.”

### P1 / G2 — One helper canary, only after recovery

**AC08:** Substitute only the representation `value` group, explicitly loading DynamicFormHelper for that consumer. Prove submitted-payload and FormProtection registration/token-validation parity with FormHelper—not literal token-byte equality.

The reported helper has no live consumer or error renderer; raw controls may not register protected fields. Preserve existing external error rendering, Unicode, required state, names and instance-specific label/help/error IDs. If parity fails, retain FormHelper. No token weakening, global loading or widget expansion.

**Evidence:** `lemon-tools-dynamicformhelper-ux-contract.md`, “Public methods,” “DOM id generation,” “Intentionally not implemented.”

### P2 / G3 — Bounded collections phase one

**AC09:** After an explicit gate, one table, one text search, pagination and one existing simple-value filter work through GET forms/real links. URLs restore state; results/count/paginator/filter display update together. Distinguish empty data from no matches; obsolete reads cannot overwrite newer results; failures retain marked previous results. Accessible token removal resets only its associated value.

**Evidence:** user needs U05–U06; UX/UI plan §§12–13.

## 6. Concrete contributor workflows

| Historical concern / uncertain baseline | Proposed visible result |
|---|---|
| Edit opens page chrome inside a modal | One focused form identifies the representation; Cancel/Save remain reachable |
| Save may appear successful despite an incorrect envelope | Confirmed persistence updates only the intended record and announces success |
| Invalid text risks confusing recovery | Same draft remains visible with linked errors and useful focus |
| Stale update may return success; tamper 400 is mistaken for conflict proof | Valid stale edit shows conflict, preserves draft and offers deliberate comparison; tampering is separately rejected |
| Connection fails after Save | “Save outcome unknown”; draft retained, read-only verification offered |
| A and B share modal infrastructure | A owns its request/focus; B remains unchanged; switching cannot silently discard A |
| JavaScript unavailable | Existing full-page edit/validation/redirect workflow remains usable |

## 7. Recommended roadmap and bounded approval scope

**Order:** baseline verification → reviewed recovery proposal → one authorized recovery slice → independent verification/full green gate → explicit continuation. Canary and collections require separate approvals.

### UX-S01 — Representation edit trust cycle

- **Goal/story:** G1; user needs U01–U03; AC01–AC07.
- **Approved base/approval:** UNSET / NOT_RECEIVED.
- **Dependencies:** AC00; D03 inventory; legitimate concurrency fixture; reviewers and verification runner.
- **Provisional allowed surface:** Existing representation controller response adapter/template, directly implicated modal/form/focus bindings, focused fixtures/tests and contract documentation. Exact file allowlist requires current manifest and review.
- **Non-goals:** Domain-service/table redesign, schemas, helper canary, collection expansion, unrelated cleanup.
- **Data effects:** Authorized representation edits only; no data migration.
- **Tests/commands:** Criterion-to-test-to-file map plus §8 gate; exact invocations finalized from current configuration.
- **Visible behavior:** §6.
- **Rollback:** Revert the reviewed patch; retain verified full-page editing. Do not overwrite submitted drafts or reverse legitimate saved data.
- **Reviewers:** Independent architecture/domain/security/accessibility review, required external plan reviews, and independent verification; no self-approval.
- **Stop:** Scope expansion, changed baseline, security/persistence redesign, missing reviewers, unverifiable criteria or failed gates.

**Alternatives:** Layout-only is smaller but leaves save/conflict trust unresolved. Full-page-first recovery reduces modal risk while deferring enhanced editing. Canary-first improves consistency but does not address the demonstrated failure signals.

## 8. Gates, risks and final handoff

Preserve `slice9-gate-test-plan.md` G1–G12 as reconciled in technical discovery §5: separate LanguageDictionary gate; root/LemonInterop; LemonTools diagnostic subset; JS unit/integration with **nonzero WholePageRoundRobin**; boundary guard; HTTP/persistence smoke; PHPCS and PHPStan. Do not sum overlapping suites. Full gate requires green results, including the stated no-errors/no-warnings standard; ambiguity requires clarification, not relaxation.

Also require build-linked real-browser, keyboard and announcement evidence. Record exact commands, environments, exit codes/logs, patch/base identity, complete file manifest, independent rerun provenance and acceptance mapping. Exclude credentials, tokens and draft contents from logs.

Reproducibility must address deterministic LanguageDictionary migrations, separate CI SQLite/Usermgmt provisioning, actual Node versions, IPv4 smoke readiness and listener/PID cleanup. Historical PHP/dependency/CI incompatibilities need confirmation, not automatic repair.

**Any pre-existing gate failure means STOP.** Classify and escalate; never waive it as baseline noise. If full green requires out-of-scope static-analysis, dependency or CI repair, obtain a separate reviewed recovery scope and exact human approval. Planning dependencies do not authorize those repairs or sequential execution.

Deferred: cards, accordions, broader editor sections, bulk/advanced filters, compatibility retirement, media modernization, DAM schema decisions, disabled features and rename. DAM disagreement does **not** block unrelated presentation recovery.

**Completed checks:** Evidence attribution, historical/current separation, acceptance traceability, scope/security boundaries and approval-state consistency. No live verification.

**Resume:** Coordinator obtains scoped baseline evidence and required reviews. Copilot/Devin/Kilo plan-review capability is absent: gate **BLOCKED**, with no internal substitution. At most two revision rounds, then human escalation. Exact-version human approval follows required reviews; full regression green and explicit continuation precede another slice. No release, publishing or human acceptance is implied.