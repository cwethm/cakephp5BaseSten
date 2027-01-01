# design-ux-review-v1.md

## Handoff envelope

| Field | Value |
|---|---|
| task_id / project_id | UXUI-UX-REVIEW-01 / cakephp5BaseSten |
| stage / author_role | Independent design review / UX and Product Reviewer |
| input_version | Supplied design-v1.md, user-needs-v1.md and source excerpts |
| base_commit | UNKNOWN |
| objective | Assess editing recovery, accessibility and measurable interaction coverage |
| included_scope | Document consistency, workflows, progressive enhancement and helper canary |
| excluded_scope | Implementation, CLI/Git, providers, publishing and runtime verification |
| received_approval_reference | Planning only; exact-version implementation approval NOT_RECEIVED |
| dependencies | Revised interaction decisions; current baseline; required independent/external reviews; authorized verification |
| output | Complete artifact text; no file written |
| outcome | **CHANGES_REQUIRED** — planning decisions need clarification |
| implementation readiness | **BLOCKED** independently of this document verdict |
| verification | Documentary review only; runtime and user testing NOT_RUN |
| next_owner | Coordinator → design owner for scoped revision |

**Independence:** No other reviewer’s verdict was supplied or consulted. This is the initial review assignment, not human approval.

## Assessment

The recovery-first scope is appropriate. D01/D04 establish useful instance ownership; AC04 correctly distinguishes legitimate concurrency from integrity rejection; AC08 avoids premature helper adoption. Historical evidence is not misrepresented as current verification.

However, several visible transitions remain unspecified. Most importantly, **the design does not determine how a contributor proceeds from conflict comparison to a fresh, deliberately resubmitted edit without losing the original draft**. That decision is necessary for measurable test planning, not dependent on live evidence.

## Findings

### UX01 — Major: Conflict and uncertain-save recovery stop before completion

- **Input version:** design-v1.
- **Criterion:** U02-AC2–4; AC04/AC06.
- **Location:** §4 D05; §6 conflict/connection rows.
- **Evidence:** Draft preservation, fresh security/version fields and read-only verification are required, but actions after comparison or verification are unspecified.
- **Requested repair:** Add an interaction table identifying draft/current-server presentation, comparison entry/exit, explicit discard, and deliberate reapplication into a fresh form. State what happens if another conflict occurs. For unknown outcomes, specify verification-pending, unavailable and inconclusive states, with visible next actions. Displayed value equality alone must not be presented as proof that this submission succeeded.
- **Disposition:** OPEN; blocks recovery test expectations.
- **Uncertainty:** Existing recovery UI and available verification evidence are unknown; no new persistence service is assumed.

### UX02 — Major: Dirty-close and in-flight cancellation policy is incomplete

- **Input version:** design-v1.
- **Criterion:** U03-AC2; AC06/AC07.
- **Location:** §4 D04/D05.
- **Evidence:** “Keep/discard” and prohibited ownership transfer during writes are stated, but dirty detection and individual dismissal paths are undefined.
- **Requested repair:** Define dirty-state comparison and behavior for Cancel, close icon, Escape, backdrop and opening B. Specify whether “Keep editing” cancels B’s opening and returns focus within A; make discard explicit and nondefault. Define attempted dismissal during submitting and unknown-outcome states, including feedback and recovery if a request never resolves. Distinguish discarding local text from cancelling or undoing a server write.
- **Disposition:** OPEN; blocks deterministic modal-state tests.
- **Uncertainty:** Browser navigation protection may be limited; document its boundary rather than promise guaranteed recovery.

### UX03 — Major: Accessibility outcomes need deterministic focus and announcement rules

- **Input version:** design-v1.
- **Criterion:** U02-AC1; U03-AC1/3; AC03/AC07.
- **Location:** §5 AC03/AC07; §4 D04.
- **Evidence:** AC03 permits “first visible invalid control or summary,” weakening the user-needs rule: summary only when no invalid control is focusable. Modal naming, initial focus and confirmation-dialog focus behavior are unspecified.
- **Requested repair:** Restore that fallback order. Define accessible dialog name/record context, initial focus, keyboard containment, background exclusion and dirty-confirmation focus behavior. Specify owner-local focus destinations after replacement and when the trigger disappears. Map loading/error/conflict/success states to perceivable text and announcement behavior; ensure success remains announced after closing. Require unique label/help/error relationships across same-model instances and repeated replacements.
- **Disposition:** OPEN; blocks reproducible keyboard/screen-reader expectations.
- **Uncertainty:** Actual markup and browser/assistive-technology combinations are unverified; define the verification matrix before execution.

### UX04 — Major: Non-JavaScript recovery coverage is narrower than the promised workflow

- **Input version:** design-v1.
- **Criterion:** U02; U03-AC4; AC07.
- **Location:** §5 AC07; §6 final row; §7 UX-S01.
- **Evidence:** Plain-mode criteria cover invalid submissions and successful redirects, but not legitimate conflicts, explicit draft replacement, cancel destination or uncertain submission outcomes.
- **Requested repair:** Add plain-mode state/action expectations: preserved validation draft, conflict comparison and deliberate continuation, predictable Save/Cancel destinations and retained editor context. State the limits of preserving work after a browser-level network failure without JavaScript. Define safe degradation if enhancement fails to initialize; do not automatically replay a potentially submitted write through the plain route.
- **Disposition:** OPEN; blocks full-page recovery test coverage.
- **Uncertainty:** Current server-rendered recovery capability is unknown; unsupported behavior requires an explicit scope decision.

### UX05 — Major: Loading and rejected-response states lack user-facing contracts

- **Input version:** design-v1.
- **Criterion:** User-needs §3; AC02/AC05–07.
- **Location:** §4 D03; §§5–6.
- **Evidence:** Busy announcements and unknown transport outcomes are covered broadly. Form-load failure, malformed success envelopes, 400 integrity/negotiation rejection, 403/404 and server errors lack distinct visible outcomes.
- **Requested repair:** Add a bounded state matrix defining message, retained content/draft, enabled actions, focus and retry safety. Separate read failures from writes whose persistence is unknown. A malformed response after a write must not produce confirmed-success feedback. Integrity rejection must not appear as concurrency; session/permission failures must not invite blind resubmission. Identify which safe read failures offer retry.
- **Disposition:** OPEN; blocks error/recovery test expectations.
- **Uncertainty:** Exact status contracts require baseline inventory; UX behavior can be proposed now without claiming runtime support.

### UX06 — Minor: Canary error associations need an explicit composition decision

- **Input version:** design-v1 plus supplied DynamicFormHelper contract.
- **Criterion:** U04-AC2–5; AC08.
- **Location:** §5 AC08; helper “Accessibility conventions.”
- **Evidence:** The composed helper documents help-only `aria-describedby`; validation rendering is excluded. Preserving external error markup does not establish that both help and errors are programmatically associated.
- **Requested repair:** Specify a compatible composition approach and checks for simultaneous help/error associations, invalid state and unique IDs after redisplay. Retain FormHelper if the frozen helper contract cannot support this without expansion.
- **Disposition:** OPEN for the separately gated canary; not a prerequisite for UX-S01.
- **Uncertainty:** Active helper capabilities remain uninspected.

## Checks, limits and next owner

Checked supplied criteria against recovery, dismissal, loading, success, two-instance ownership, keyboard/screen-reader, no-JS and helper workflows. Bounded GET/link-based collections are a reasonable deferred enhancement.

No repository files, current build, wireframes, browser behavior or users were inspected. Supplied historical reports support prioritization, not present-day passes.

**Coordinator:** Request a focused canonical-design revision addressing UX01–UX05; carry UX06 into the later canary. Preserve all required reviewers and external gates without substitution. Current baseline and runtime evidence remain **BLOCKED**. Limit the review cycle to two revision rounds, then escalate unresolved decisions to the human.