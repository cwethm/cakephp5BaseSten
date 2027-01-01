# design-v2.md

## 1. Handoff envelope

| Field | Value |
|---|---|
| task_id / project_id | UXUI-DESIGN-02 / cakephp5BaseSten |
| stage / author_role | Design revision round 1 of maximum 2 / Design owner |
| input_version | design-v1; design-tech-review-v1; design-ux-review-v1; supplied engineering protocol, helper contract, fragment manifest and Slice 9 report |
| base_commit | UNKNOWN |
| objective | Reuse the foundation; make representation editing trustworthy before presentation expansion |
| included_scope | Architecture, recovery transitions, acceptance criteria, bounded roadmap, evidence and approval gates |
| excluded_scope | Implementation, CLI/Git, providers, outbound delivery, migrations, publishing, activation, rename |
| received_approval_reference | Planning only; implementation approval NOT_RECEIVED |
| dependencies | Current manifest/environment; inventoried recovery capabilities; authorized runners; independent and required external reviews; exact-version human approval |
| artifact | Complete draft `design-v2.md`; no file written |
| branch | `ai_team_digging1dec2426`: NOT_CREATED |
| outcome | READY_FOR_REVIEW; implementation advancement BLOCKED |
| verification | Documentary reconciliation only; all runtime tests NOT_RUN |
| next_owner | Coordinator |

**Claims:** Source references below distinguish supplied evidence from proposals. Repository files were not inspected. Contributor priorities remain inferred, not interview-validated. Unknown current baseline and deferred DAM decisions do not block document planning.

**Authority:** No self-approval, automatic acceptance or sequential implementation authorization. Review dispositions mean “addressed in this draft,” not reviewer acceptance.

## 2. Evidence and unresolved findings

Reference keys:

- **[V1]** `design-v1.md`, §§2–8.
- **[TR] / [UX]** supplied technical/UX reviews, numbered findings.
- **[P]** `COPILOT_ENGINEERING_PROTOCOL.md`, Core Rules, Quality Gate.
- **[M]** fragment-envelope manifest, §§1–6.
- **[H]** DynamicFormHelper contract, Public methods, Accessibility conventions, Intentionally not implemented.
- **[S]** Slice 9 report, named sections below.

[S: Public contracts, PHP integration, JavaScript implementation] reports reusable DTOs, normalization, formatter registration, registry, CSRF, request-state and fragment/form/modal bindings. Verify and reuse rather than replace.

[S: LanguageDictionary failures, Browser observation] records historical representation resource-count and 409 failures plus page chrome inside the modal. These are **not newly reproduced**. Earlier green [M: §§4–5] does not supersede those failures. Application and separate CI commits are not one build; overlapping suite totals must not be summed.

| Finding | Severity/status | Exact resume condition |
|---|---|---|
| F01 Current baseline absent | Blocker / OPEN | Exact HEAD, changes, active-source/consumer manifest and reproducible environment |
| F02 Response/security/persistence/accessibility unverified | Major / OPEN | Current criterion-linked source, automated and browser evidence |
| F03 Contract drift/recovery capability unknown | Major / OPEN | Producer/consumer inventory, reviewed contracts and scoped implementation decision |
| F04 Required external plan reviews unavailable | Blocker / BLOCKED | Authorized Copilot/Devin/Kilo reviews collected; no internal substitution |
| F05 DAM storage disagreement | Major / DEFERRED | Separate owner-resolved storage contract before storage-dependent work |

[V1] cites discovery, needs, audit, UX/UI plan and G1–G12 documents not supplied directly here. Their detailed traceability remains inherited and unverified; obtain scoped excerpts before implementation, not fabricated evidence.

## 3. Architecture decisions — all PROPOSED

**Responsibilities:** LanguageDictionary owns records, queries, persistence, route-parent ownership, version checks, validation and editor templates. LemonTools owns generic presentation, explicit fragment contracts, binding/focus/feedback. LemonInterop owns semantics/RDF; DAM owns asset lifecycle/storage/authorized metadata; Usermgmt owns authentication/user permissions. Consumers prepare authorized actions/options; every endpoint independently authorizes requests. Generic helpers never query domain tables, infer permissions or load arbitrary classes.

No migration, new data model, persistent draft service or reconciliation service is proposed. Drafts remain transient, owner-local UI state. Preserve escaping, protected forms, registered trusted extensions, insertion target allowlists and script removal. [V1: §3; S: Security boundary confirmation]

**D01 — Identity/routing.** Unique `componentKey`, server-prepared endpoints/actions; model names are not routing authority. Preserve aliases and frozen targets pending compatibility review.

**D02 — Declarative configuration.** Portable profiles contain no closures/raw JavaScript. Trusted registered implementations remain separate. No renderer authorization callbacks or core RDF interpretation; no unreviewed removal of callable compatibility.

**D03 — Three distinct modes.** Response negotiation, fragment insertion and modal presentation are independent. Inventory selectors, headers, attributes and aliases. Proposed negotiation: absent selectors preserve plain mode; one recognized or matching selectors select that mode; conflicting/unsupported selectors reject before mutation. Freeze exact status/body, security ordering and compatibility matrix before implementation; do not assume precedence or reinterpret legacy `data-mode`. [V1: D01–D03; S: Active compatibility inventory]

**D04 — One modal owner.** Retain the shared representation modal target. Ownership comprises component, record, trigger, allowlisted targets and request generation. Discard obsolete load responses. Writes retain their originating identity; late responses never close, replace, focus or announce success in another owner’s UI. Two same-model instances work independently; simultaneous modals are unnecessary.

**D05 — Recovery invariant.** Preserve submitted values; never resolve conflict by changing only a stale form’s version. Reapplication requires a freshly issued server form and explicit user review. No automatic write retry. Cancellation, timeout, unchanged reads and displayed-value equality never prove write failure or success. [TR02; UX01]

## 4. Proposed interaction contract

These are user-facing requirements, **not evidence of existing capability**. Unsupported comparison, draft retention, confirmations, plain recovery or reconciliation requires an explicitly approved interaction sub-scope (§6), not an assumed template-only fix.

### 4.1 Baseline, ownership and dismissal

The dirty baseline is the exact editable values initially issued for this edit session, including whitespace, Unicode, empty values, checkbox state and selected options. Exclude security/version fields and presentation-only changes. Do not trim or normalize for dirty detection.

422 redisplay retains the original baseline. Conflict preserves the submitted draft and baseline. A fresh comparison/reapply form establishes its current server values as the new baseline; copying draft values makes it dirty when different. Outstanding conflict/unknown status requires explicit disposition even if values equal the baseline.

| State/action | Exact transition |
|---|---|
| Loading | Named modal shows “Loading editor”; Save disabled. Cancel/X/Escape/backdrop closes and invalidates that read generation. Opening B transfers ownership after invalidating A’s read. |
| Clean editor: Cancel/X/Escape/backdrop | Close without writing; restore owner-local focus. |
| Dirty editor: any dismissal or opening B | Show confirmation; focus **Keep editing**, the default. “Discard local changes” is explicit and nondefault. |
| Keep editing, confirmation X/Escape/backdrop | Cancel pending dismissal/B opening; retain A; return focus to A’s previous control. |
| Confirm discard | Erase A’s local draft, then close or load requested B. Discard is not server undo. |
| Submitting | Freeze editable controls; block duplicate Save, dismissal and B transfer. Announce “Saving; the request may already be processing.” |
| Submitting exceeds reviewed wait threshold | Enter outcome-unknown; do not wait forever without feedback and do not claim cancellation. |
| Unknown outcome | Keep A’s ownership. Dismissal/B attempts explain blocked transfer; retain draft and recovery controls. No discard-and-close shortcut while the write remains unresolved. |
| Confirmed save | Apply only validated owner-allowed fragments, close, announce success outside the removed dialog, restore owner-local focus. |

Browser navigation, refresh, tab closure and crashes cannot be reliably prevented. Use an available unsaved-work warning, never promise guaranteed preservation. No durable storage is added.

### 4.2 Conflict and deliberate continuation

1. A legitimate 409 opens **Conflict**, retaining the exact submitted draft in the complete affected form. Save is blocked.
2. **Compare current version** performs an authorized read; retain the draft while loading. Show clearly labelled “Your submitted draft” and “Current server version,” with version context and no implied merge.
3. **Back to draft** exits comparison without changing either draft or baseline; conflict remains unresolved.
4. **Reapply draft to fresh form** obtains/uses a freshly issued authorized form with current security/version fields. Copy only editable fields, never hidden/protected fields. Keep the original draft available for comparison. Focus the editable value; show that nothing has been saved.
5. **Save reviewed changes** is a separate deliberate action. Normal validation/security/concurrency checks apply.
6. A second 409 returns to Conflict with the latest attempted draft preserved; repeat comparison against newly fetched server state. Never loop automatically.
7. **Discard my draft and use current** requires explicit confirmation and a successful fresh read before clearing the draft. Enter a clean fresh editor; no write occurs. **Keep my draft** cancels that action.
8. Conflict dismissal follows the explicit keep/discard confirmation; it never silently selects the server version.

### 4.3 Unknown-write reconciliation

Enter **Outcome unknown** after transport loss, abort, timeout, malformed write response or unverified server failure.

- **Verify status** starts a read-only check: “Checking save outcome”; retain draft; Save and ownership transfer remain blocked.
- **Inconclusive:** “The save may still complete.” An unchanged read, changed value, matching value or newer version alone is insufficient. Offer another safe check and operator assistance.
- **Unavailable:** retain draft; explain verification is unavailable; offer retry of the verification read and operator assistance.
- Accept only inventoried, tested evidence: a correlated terminal response whose reviewed contract establishes completed commit/nonmutation, or existing authoritative transaction/request evidence establishing that this request is finished and identifying its outcome.
- If no such existing capability exists, preserve the draft and **block write retry pending operator reconciliation**. Operator assistance must supply evidence, not merely permission to retry.
- Terminal committed evidence leads to confirmed-save reconciliation. Terminal noncommitted evidence permits a fresh authorized form and deliberate reapplication; never automatic resend.
- If evidence establishes completion but another edit superseded it, show that distinction and offer fresh comparison, not an unconditional overwrite.
- A late valid response may reconcile A while A still owns the session. After resolved ownership transfer, obsolete callbacks cannot mutate B; contradictory evidence requires operator review.

### 4.4 Load/write failure matrix

Draft retention below means transient in-page retention, not guaranteed recovery after navigation.

| Response/event | Visible result and safe actions |
|---|---|
| Read network/5xx/malformed | “Editor/current version could not be loaded.” Retain any draft/previous content, marked unavailable or stale. Retry GET or cancel; no write replay. |
| Read 400 | “Editor request rejected.” No automatic retry of the unchanged request; retain draft, offer safe return/operator help. |
| Read 403/404 | “Not permitted” / “Unavailable.” Do not insert unauthorized content or disclose concealed existence. Retain already-entered local draft; safe return/help, no blind retry. |
| Write 422 | Complete form, all submitted values and linked errors; remain open. Correct and deliberately submit. |
| Write 409 | Conflict flow above; never label integrity rejection as conflict. |
| Write 400 | Explain integrity/request rejection, not concurrency. With verified terminal nonmutation, permit fresh-form recovery; otherwise unknown outcome. |
| Write 403/404 | Explain permission/unavailability without disclosure. Preserve local draft; no blind resubmission. Fresh authorization/read is required after terminal reconciliation. |
| Authentication redirect/session or CSRF failure | Separate session/security message; do not insert login HTML as a form fragment. No silent login-and-resend. Require reviewed terminal semantics and fresh authorized form. |
| Write 5xx/network/malformed “success” | Outcome unknown unless reliable terminal evidence proves otherwise. Never announce success from status 200 alone. |

### 4.5 Focus and announcements

Dialog name identifies “Edit representation” and safe record/parent context. Initial loading focus goes to its heading; successful initial load focuses the first editable control. Trap keyboard focus; exclude the background from interaction and accessibility navigation.

After 422, focus the first visible **focusable invalid control**; only when none exists focus the error summary. Conflict/comparison/recovery errors focus their owner-local heading or summary. Read failure focuses its error summary; successful retry follows the destination state’s focus rule.

Confirmations have an accessible name, contained focus and safe default. Replacement restores the corresponding owner control or prescribed state target, never another instance.

Closing returns to the owner’s surviving trigger, otherwise updated record action/heading, otherwise its component heading. Use a focusable fallback, not arbitrary body focus.

Polite live text announces loading, saving, verification and success; error/conflict summaries use one alert announcement without duplicate live messages. Busy attributes supplement visible text. Success survives modal removal in the owning component’s live region. IDs and label/help/error associations remain unique across two instances and repeated replacement.

### 4.6 Plain mode and enhancement failure

GET links/forms remain functional. Successful Save redirects to the prepared parent editor/representation anchor; Cancel is a nonmutating link there, never arbitrary history or an untrusted return URL.

422 preserves values/errors. Legitimate 409 renders the submitted draft, conflict explanation and comparison/continuation actions. Fresh-form reapplication follows §4.2; editable draft data remains untrusted and escaped. Never convert hidden draft data into authoritative version/security fields. If server-rendered continuation is unsupported, separately scope it; template changes alone cannot guarantee it.

Without JavaScript, cancellation cannot guarantee dirty confirmation. Clearly warn that Cancel leaves unsaved work. Browser-level network failures may replace the page and lose POST/draft content; Back or browser resubmission is not reliable recovery. Explain verification/operator assistance and discourage blind resend.

If enhancement fails before submission, native behavior remains available. Once a write may have been sent, never fall back by replaying it through the plain route.

## 5. Ranked goals and preserved criteria

All criteria remain proposed; runtime results **NOT_RUN**.

### P0 / G0 — Establish identity

**AC00:** Record HEAD/branch, dirty manifest, active roots/consumers, dependencies/runtime, schema provisioning, suite inclusion and baseline outcomes. Attribute historical evidence separately. No tracked migration-lock changes.

### P0 / G1 — Representation trust

- **AC01:** Exactly one contextual modal form; no page chrome/nested forms.
- **AC02:** Reviewed 200 envelope contains expected representation/resource and allowed fragment; verify persistence, exact Unicode, unchanged parent/siblings except legitimate audit/version effects.
- **AC03:** 422 retains every submitted value and complete form; linked errors and deterministic §4.5 focus.
- **AC04:** Test two legitimate issued forms sequentially: save one, submit untouched stale security/version fields, expect 409/nonmutation. Separately test protected-field tampering at reviewed 400. Also inspect the persistence/transaction guarantee and deterministically overlap two legitimate same-version writes: both must not commit; loser has no partial representation/audit effects. Controller comparison alone is insufficient. Domain concurrency failure means STOP and separate scope.
- **AC05:** Preserve names/action/method override, CSRF/FormProtection and `lock_version`; parent IDs noneditable. Test unauthorized 403, missing/hidden 404 and wrong-parent concealment 404, with no mutation or unauthorized form/resource disclosure. Preserve concealment rather than forcing 403. Inventory authentication/CSRF behavior separately.
- **AC06:** Verify §4 transitions, no automatic retries/duplicates/cross-instance refresh or focus, bind-once behavior. Hold write A pending, return an earlier-state verification read, then complete A: no second submission or ownership transfer. Test late responses, repeated conflicts and malformed envelopes.
- **AC07:** Plain validation/conflict/reapply/redirect/cancellation and documented network limits; keyboard, focus, announcements and unique associations. At 320 CSS pixels and 200% zoom, controls/feedback remain reachable without clipping or horizontal page scrolling. Freeze browser/assistive-technology matrix before execution.

Trace: [V1: U01–U03; M: §§1–2,6; S: HTTP smoke evidence, Accessibility evidence; TR01–04; UX01–05].

### P1 / G2 — Deferred helper canary

**AC08:** Only representation `value`; explicit consumer loading. Prove payload and FormProtection registration/token-validation parity, not token-byte equality. Preserve Unicode, required state, names and unique IDs.

Keep FormHelper unless documented bare-control composition supports external help/errors with `aria-describedby` containing **both** IDs, correct label targeting and invalid state after redisplay. Do not alter the frozen help-only composed `textField()` contract tacitly. No token weakening, global loading or widget expansion. [H; UX06]

### P2 / G3 — Deferred collections

**AC09:** Separately approved table, text search, pagination and one existing simple-value filter via GET/real links. URLs restore state; results/count/paginator/filter update together. Distinguish empty/no matches; reject obsolete reads; retain marked previous results on failure; token removal resets only its associated value. [V1: U05–U06]

## 6. Roadmap and bounded slice

**Order:** baseline → reviewed proposal/test plan → required external plan reviews → exact-version human approval → one test-first slice → independent verification/code review/full-green gate → explicit continuation.

**UX-S01 — Representation edit trust cycle**

- **Goal/story:** G1, U01–U03, AC01–AC07.
- **Base/approval:** UNSET / NOT_RECEIVED.
- **Dependencies:** AC00, D03 inventory, legitimate concurrency fixtures, reviewers/runners.
- **Provisional surface:** Existing representation response adapter/templates, directly implicated form/modal/focus bindings, focused tests/fixtures and contract documentation. Exact path allowlist requires current manifest.
- **Non-goals:** Table/service redesign, schemas, new persistence services, canary, collections, unrelated cleanup.
- **Scope decision:** Inventory §4 support. Unsupported server recovery, reconciliation or expanded interaction logic requires a separately reviewed/approved sub-scope before inclusion. Do not claim selected workflow repair is template-only.
- **Tests:** Before production changes, identify an existing current failing automated test or write the criterion-linked test first; record expected failure where applicable. Roadmap justification never waives test-first verification. If automated verification cannot be established, STOP. Execution requires separate authorization. [P; TR01]
- **Visible behavior/data:** §4; authorized representation edits only, no migration.
- **Rollback:** Revert approved patch; retain verified plain editing; never reverse legitimate saved data or discard drafts.
- **Reviewers:** Independent architecture/domain/security/accessibility and verification; required external reviews.
- **Stop:** Changed baseline, scope expansion, domain concurrency failure, missing evidence/reviewers or failed gates.

Alternatives: layout-only is smaller but insufficient; full-page-first reduces modal risk but still requires recovery correctness. Canary-first does not resolve trust failures.

## 7. Gates and handoff

Preserve inherited `slice9-gate-test-plan.md` **G1–G12**: separate LanguageDictionary, root/LemonInterop, LemonTools diagnostic subset, JS unit/integration with **nonzero WholePageRoundRobin**, boundary guard, HTTP/persistence smoke, PHPCS and PHPStan. Obtain original definitions; do not invent replacements. Require full green, including no errors/warnings.

Require build-linked browser/keyboard/announcement evidence; exact commands, environment, exit codes/logs, patch/base identity, complete added/deleted/binary manifest, criterion→test→file mapping and independent rerun provenance. Exclude tokens, credentials and drafts from logs.

Resolve deterministic LanguageDictionary provisioning, separate CI SQLite/Usermgmt setup, Node-version discrepancies, IPv4 readiness and listener/PID cleanup. Schema setup is not read-only inspection. Historical dependency/CI/static-analysis failures require confirmation.

**Any pre-existing gate failure means STOP.** Classification/planning may continue; repair requires separate reviewed scope and human approval, never waived baseline noise.

Deferred: canary, collections, cards, accordions, bulk filters, broader editors, compatibility retirement, media modernization, DAM schema, disabled features and rename. DAM does not block unrelated planning.

### Review dispositions

All findings concern v1; implementation capability remains unverified.

| ID / severity | Disposition and amendment | Criteria |
|---|---|---|
| TR01 / Major | Accepted: explicit test-first/verification stop, §6 | AC00–07 |
| TR02 / Major | Accepted: bounded unknown state/evidence, §4.3 | AC06 |
| TR03 / Major | Accepted: overlapping writes/domain STOP, §§5–6 | AC02/04/05 |
| TR04 / Minor | Accepted: statuses/concealment, §§4.4–5 | AC05 |
| UX01 / Major | Accepted: complete comparison/reapply/reconciliation, §§4.2–3 | AC04/06 |
| UX02 / Major | Accepted: baseline/all dismissal paths, §4.1 | AC06/07 |
| UX03 / Major | Accepted: deterministic focus/live regions, §4.5 | AC03/07 |
| UX04 / Major | Accepted: plain recovery/degradation limits, §4.6 | AC07 |
| UX05 / Major | Accepted: read/write error matrix, §4.4 | AC02/05–07 |
| UX06 / Minor | Accepted, implementation deferred: composition-or-FormHelper, §5 | AC08 |

**Completed checks:** Documentary traceability, all review dispositions, preserved criteria/roadmap, authority and scope consistency. No live verification.

**Next:** Coordinator obtains scoped missing evidence and revised-design reviews. Required external reviews remain BLOCKED; implementation approval absent. Maximum two revision rounds, then human escalation. Exact-version human approval, full regression green and explicit continuation remain mandatory; no publication, release or human acceptance is implied.