# Amendment UX-S01/M6 v1 — Write correlation for unknown-outcome recovery

Status: owner-approved sub-scope of UX-S01 (2026-12-24). Plan only; implementation needs separate
authorization and the protocol gates. Depends on R01 and R05. Base: `0ea9e2b9`.

## Problem (finding M6)

- `AjaxFormBinding.js:249-251` restores the Save button in `finally`, so after a network error, timeout,
  abort, 5xx or malformed response the user can blindly resend a write whose outcome is unknown.
- No request identity exists, so T10 ("only correlated authoritative terminal evidence permits committed
  reconciliation") cannot be satisfied; version or value comparison alone proves neither outcome.

## Scope

1. Each enhanced write carries a client-generated write identifier (hidden field registered with
   FormProtection, or header) unique per submission attempt.
2. The server records the identifier with the committed representation write in the same atomic operation
   as the R05 version increment, and exposes a read-only, authorized outcome check for
   `(representation, write identifier)` returning committed / not-committed / unknown.
3. The client enters an **unknown** state on ambiguous outcomes: Save, dismissal and transfer stay blocked;
   the draft is kept; only a read-only recheck is offered. Only a correlated "committed" or
   "not-committed" result leaves unknown (reconcile, or deliberate reapply via a fresh form).
4. Late callbacks after the owner modal is replaced or closed never mutate, focus or announce (T10).

## Tests first

T10 and T11 cases from `test-plan-v2.md`, plus:

| ID | Red test |
|---|---|
| M6-a | Write identifier is stored with the committed write and absent when the write lost (R05 conflict). |
| M6-b | Outcome check is authorization-scoped (403/404 concealment per T05) and never mutates. |
| M6-c | JS: network error/timeout/5xx/malformed success leaves Save disabled and shows unknown state. |
| M6-d | JS: correlated committed result reconciles; not-committed allows deliberate reapply only. |

## Open design questions (resolve in review before freezing files)

- Storage: column on `form_representations` (schema change, needs migration approval) versus a separate
  write-log table. Either is a schema change outside the v2 non-goals and needs explicit owner approval.
- Retention of identifiers and threshold for entering unknown (T08 "reviewed threshold").

## Provisional files

`webroot/js/bindings/AjaxFormBinding.js`, representation controller/service, a new migration (pending the
storage decision), JS tests under the existing vitest suites, LanguageDictionary controller tests.

## Rollback

Revert patch; if a column/table was added, a down migration removes it (no data loss to representations).
