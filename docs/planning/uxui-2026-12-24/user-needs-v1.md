# user-needs-v1.md

## Handoff envelope

- **task_id:** UXUI-USER-01
- **project_id:** cakephp5BaseSten
- **stage:** Discovery
- **author_role:** User Needs Analyst
- **input_version:** sources-v1, received 2026-12-24
- **base_commit:** NOT_APPLICABLE — live HEAD unknown; historical report commit is not current HEAD.
- **objective:** Prioritize contributor-visible improvements that make editing predictable, recoverable, accessible, and isolated.
- **included_scope:** Trusted editing; one later DynamicFormHelper canary; bounded collection interactions.
- **excluded_scope:** Implementation, CLI/Git, external contact, services, policy changes, broad DAM/media/semantic redesign.
- **received_approval_reference:** Current assignment authorizes team planning only. No exact-version implementation approval.
- **dependencies:** Current-version contract evidence; independent design/accessibility/domain review; separately authorized verification capability.
- **evidence:** Supplied excerpts only, cited below. No repository inspection.
- **assumptions:** User groups and priorities are inferred, not interview-validated.
- **findings:** F01–F03 below.
- **checks / verification:** Citation, scope, criterion, and historical/current-status consistency reviewed. **All actual current tests: NOT_RUN.**
- **next_owner:** Coordinator, for scoped evidence gathering and design review.
- **outcome:** **READY_FOR_REVIEW** as provisional document discovery; user validation and implementation readiness remain **BLOCKED**.
- **output:** Complete artifact text below; no file written.

## 1. Users, jobs, and evidence limits

**Assumed primary user:** A dictionary contributor editing one representation, Form, or Sense while preserving surrounding work. Job: “Correct this record without changing another record or losing my text.”

**Assumed secondary user:** An editor reviewing changes and concurrent edits. Job: “Understand whether my change saved and resolve conflicts deliberately.”

**Cross-cutting users:** Keyboard/screen-reader users and contributors without reliable JavaScript or connectivity. Their actual access needs and frequency are unknown.

**Supporting evidence:** `plugins-staged-mutual-mvp.md` §§1, 12–13, 20–21 specifies independent forms, submitted-value preservation, Unicode fidelity, and non-JavaScript operation. `lemon-tools-uxui-plan.md` §§6.4, 15 specifies progressive enhancement and accessibility.

These documents represent engineering intentions, not direct user testimony. Missing perspectives include contributor experience levels, mobile usage, assistive-technology users, languages/input methods, and conflict frequency.

### Evidence findings

| ID / severity | Evidence and interpretation | Requested disposition |
|---|---|---|
| F01 / major | `lemon-tools-slice9-release-report-2026-08-22.md`, **Browser observation**, reports entire page chrome inside the modal. Historical visible defect, not a current observation. | Prioritize focused modal-fragment verification; current status unknown. |
| F02 / blocker | Same file, **LanguageDictionary failures**, **HTTP smoke evidence**, and **Security boundary confirmation**, reports expected 409 returning 200; a separate 400 tamper rejection does not prove conflict recovery. | Require distinct valid-stale-form and tampering evidence before claiming trusted saves. |
| F03 / major | `lemon-tools-dynamicformhelper-ux-contract.md`, **Intentionally not implemented**, excludes live wiring and validation rendering. Historical release report, **Known limitations and deferred work**, also identifies no safe live fragment. | Do not infer production readiness from helper contract tests. Establish one compatible consumer first. |

All findings concern **sources-v1**; disposition is **open, current verification required**. D16’s checked completion claims do not override D21’s later failures or establish current readiness.

## 2. Prioritized stories and measurable acceptance criteria

Priority reflects potential data loss and editing trust before feature breadth. Criteria are **proposed**, not passed.

### P0 — U01: A focused, trustworthy representation editor

**Story:** As a contributor, I can edit one representation in a clear modal or full page without affecting another record.

- **U01-AC1:** Modal content contains exactly one intended form and no application header, navigation, footer, or nested form. Its title identifies the action and record context.
- **U01-AC2:** At proposed 320-CSS-pixel width and 200% zoom, controls, errors, Save, and Cancel remain reachable without clipped content or horizontal page scrolling.
- **U01-AC3:** Modal/full-page input names, action, method override, security fields, and `lock_version` match the existing contract. Parent IDs are not editable.
- **U01-AC4:** A successful edit changes only the selected representation and its legitimate audit/version fields. Parent and sibling snapshots are unchanged; submitted Unicode is preserved exactly.

**Evidence:** `lemon-tools-slice9-release-report-2026-08-22.md`, **Browser observation**; `plugins-staged-mutual-mvp.md` §§1, 6.3, 20–21; `lemon-tools-restructure-mvp.md` §§9.1–9.4.

### P0 — U02: Recover without losing work

**Story:** As a contributor, I understand validation, concurrency, and uncertain-save outcomes before taking another action.

- **U02-AC1:** On 422, retain all submitted values, keep the modal open, display field-associated errors, and focus the first visible invalid control; use the summary if none is focusable.
- **U02-AC2:** A legitimately stale form returns 409 without writing or refreshing unrelated collections. Explain the conflict and offer explicit review/refresh; never silently overwrite or retry.
- **U02-AC3:** Preserve the draft during conflict review. Replacing or discarding it requires an explicit choice. A fresh server form supplies current version/security fields; do not simply substitute a new version into the stale submission.
- **U02-AC4:** On network interruption after submission, say the save outcome is unknown, preserve the draft, and offer read-only verification before resubmission. No automatic unsafe retry.
- **U02-AC5:** Test signed-field tampering separately from concurrent modification; a 400 response does not satisfy U02-AC2.

**Evidence:** `lemon-tools-fragment-envelope-contract-manifest.md` §1; `lemon-tools-restructure-mvp.md` §§6.3, 12, interaction D; `lemon-tools-slice9-release-report-2026-08-22.md`, **HTTP smoke evidence**. Draft-review interaction is a proposed UX requirement, not documented implementation.

### P0 — U03: Complete editing by keyboard or without JavaScript

**Story:** As a contributor, I can complete and recover from editing without mouse-only or JavaScript-only steps.

- **U03-AC1:** Keyboard-only opening, editing, validation correction, saving, and closing succeed with visible focus; focus remains within an open modal and returns to its trigger or updated record.
- **U03-AC2:** Closing unsaved work follows an explicitly reviewed discard policy.
- **U03-AC3:** Busy, error, conflict, and success messages are announced and not conveyed by colour alone.
- **U03-AC4:** With JavaScript disabled, the same route offers a full-page form, preserves invalid submissions, and redirects successful saves to a predictable editor location.
- **U03-AC5:** Repeated scanning and validation replacement produce exactly one request per submit.

**Evidence:** `lemon-tools-uxui-plan.md` §§6.4, 15; `lemon-tools-restructure-mvp.md` §§7.1–7.3, 12; `plugins-staged-mutual-mvp.md` §13.

### P1 — U04: One safe DynamicFormHelper canary

**Story:** As a contributor, I receive a consistent text-field presentation without changed submission behaviour.

**Candidate:** Replace only the existing representation `value` text-control group, after U01–U03 and field/security parity are established.

- **U04-AC1:** Explicitly load the active helper for this consumer only; no global loading or review-copy dependency.
- **U04-AC2:** Preserve the exact submitted `name`, Unicode value, required state, security behaviour, and existing server error presentation.
- **U04-AC3:** Use instance-specific explicit IDs while preserving names; labels and help/error relationships resolve to the correct control in two instances.
- **U04-AC4:** Keep existing validation rendering outside the helper unless separately scoped. No new widget system, automatic fields, schema discovery, or helper-markup contract rewrite.
- **U04-AC5:** Compare generated payload and validation redisplay against the original control. If parity cannot be demonstrated, retain the original control.

**Evidence:** `lemon-tools-dynamicformhelper-ux-contract.md`, **Field-name normalization**, **DOM id generation**, **Accessibility conventions**, **Intentionally not implemented**; `review-copy-source-of-truth-decision.md`, **Boundary Rules**.

### P2 — U05: Find records in one bounded collection

**Story:** As a contributor, I can search and paginate without losing context.

- **U05-AC1:** Start with one table, one text search, one existing simple filter, and pagination; no bulk actions or advanced sorting.
- **U05-AC2:** GET forms and real pagination links work without JavaScript; enhanced results, counts, paginator, and filter display update consistently.
- **U05-AC3:** Distinguish “no records” from “no matches”; offer an appropriate authorized creation link or clear-filters action.
- **U05-AC4:** Ignore obsolete read responses. Failure retains the previous results, clearly marked as not updated.
- **U05-AC5:** Reloading the resulting URL restores the selected search/filter/page state.

**Evidence:** `lemon-tools-uxui-plan.md` §§12.1–12.4.

### P2 — U06: Understand active filters

**Story:** As a contributor, I can see and remove one active filter predictably.

- **U06-AC1:** Each removable token has an accessible name containing its label/value.
- **U06-AC2:** Removal resets only its associated control, then uses the standard refresh path.
- **U06-AC3:** Begin with simple value removal; defer nested, cascading, custom, and saved-filter workflows.

**Evidence:** `lemon-tools-uxui-plan.md` §§13.1–13.3.

## 3. State and two-instance contract

**Editing:** ready → loading form → editing → submitting → success, validation, conflict, or transport error. Loading announces progress; submitting suppresses duplicates; only confirmed success closes the modal. Empty dependent options explain unavailability rather than appearing broken.

**Collections:** ready → loading → populated/empty/error. Success announces count; errors preserve prior context.

For two Forms A/B using the same model, every request, target, busy state, message, and focus destination must belong to its initiating instance. Editing A must leave B’s DOM, values, selection, and persistence unchanged. Repeated replacement must not duplicate IDs or handlers.

D16 §2 contains shared modal-body selectors: require an explicit single-active-modal ownership design or reviewed instance scoping; do not silently rename frozen targets.  
**Evidence:** `lemon-tools-restructure-mvp.md` §§6–7, 12 interactions C–E; `lemon-tools-uxui-plan.md` §12.3.

## 4. Recommended next vertical slice

**Candidate UX-S01: Representation edit trust cycle**, covering U01–U03 in modal and full-page modes; defer helper substitution and collection features.

- **Dependencies:** Exact current baseline, response-mode/target inventory, legitimate concurrency fixture, independent reviewers.
- **Proposed surface:** Existing representation controller adapter/template, modal/validation bindings, and focused tests. Exact file allowlist requires design review.
- **Data effects:** One representation edit only; no schema, domain-service, semantic, or asset redesign.
- **Verification:** Layout, 422 preservation, legitimate 409 versus tamper rejection, keyboard/non-JS, Unicode, and two-instance scenarios. Exact commands and current results: **NOT_RUN**.
- **Rollback:** Revert the scoped presentation change; retain the working full-page route.
- **Stop:** Persistence/security contract changes needed, missing reviewers, or failed gates. Approval/base commit remain unset.

**Alternatives:** Modal-layout-only is smaller but leaves conflict risk unresolved. Full-page-first recovery is safer if modal contracts remain unstable. Canary-first offers consistency but does not address demonstrated trust failures.

## 5. Discovery questions and remaining gates

Coordinator should obtain answers, not assume them:

1. Which edit is most frequent, and what workaround is used today? **Select the first consumer.**
2. How often are drafts lost or conflicts encountered, and what is the recovery cost? **Prioritize draft review.**
3. Which keyboard, assistive-technology, viewport, and connectivity conditions matter? **Confirm acceptance coverage.**
4. What record/context must be visible before Save? **Approve modal layout.**
5. What observable result would make contributors trust a save? **Define user-validation success.**

Resume validated discovery when scoped user answers and current-build evidence are supplied. Broad DAM, semantic, media, and saved-search redesign remain deferred, consistent with `DAM-roadmap.md` §4 and `DAM-feature-matrix.md` §1. No release or human acceptance is inferred.