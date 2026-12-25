# Amendment R05 v1 — Representation atomic optimistic locking

Status: owner-approved for addition before UX-S01 (2026-12-24). Plan only; implementation needs separate
authorization, test-first red evidence, full-green gates and exact-patch approval before commit/push.
Depends on R01 (provisioned test database). Base: `0ea9e2b9`.

## Problem (findings C1, C2, M4)

- `FormRepresentationService::ALLOWED_FIELDS` includes `lock_version` (`FormRepresentationService.php:22`),
  so the client sets the stored version; the save at `:67` is a plain `save()`.
- `FormRepresentationsTable` has no version-incrementing `beforeSave`; versions never advance.
- `AppController::buildStaleLockConflictResult` compares in PHP before the write (not atomic), skips the
  check when `lock_version` is missing (`AppController.php:65-68`) and redisplays the *current* version
  (`:81-83`), enabling a blind overwrite from the conflict form.
- `LexicalEntriesTable::beforeSave` (`:281-299`) uses the same read-compare-save pattern (reference only).

## Required behavior

1. A representation write commits only if the stored version equals the submitted version, decided by a
   single conditional `UPDATE … WHERE id = ? AND form_id = ? AND lock_version = ?` (or equivalent atomic
   guarantee) that increments `lock_version` by exactly 1.
2. Clients can never set `lock_version` as data; it is only the expected-version precondition.
3. Missing, empty or non-numeric version on update is rejected (no write), not treated as "skip check".
4. Conflict redisplay keeps the **submitted** version so a resubmission conflicts again; current server
   values/version are provided only through the reviewed comparison/reapply flow (UX-S01 T09).
5. Losers of an overlap produce 409 with no partial representation or audit effects; parent/siblings unchanged.

## Tests first (existing test-plan IDs)

| ID | Red test to add before code |
|---|---|
| T04c | Two same-version writes overlapping deterministically: exactly one commits, version +1, loser conflicts, no partial effects. |
| T04a | Two legitimate same-version forms; second submission gets 409 with draft preserved, nonmutation. |
| R05-a | Successful save returns `lockVersion` = previous + 1. |
| R05-b | Submitted `lock_version` larger/smaller than stored never becomes the stored value. |
| R05-c | Missing/empty `lock_version` on PATCH is rejected without mutation. |
| R05-d | Resubmitting the conflict-redisplayed form conflicts again (no blind overwrite). |
| N3 | (Owner-approved addition, 2026-12-25.) Validation/conflict redisplay copies only allowed editable fields; raw keys such as `id`/`form_id` never reach the redisplayed form (`FormRepresentationsController.php:187-191`, `AppController.php:76-80`). The redisplayed `lock_version` is the submitted expected version (rule 4), never the stored one. Adds `FormRepresentationsController.php` to the provisional files. |

Existing `Slice2EditorControllerTest` representation tests must stay green unchanged (they currently use
`lock_version` 1 fixtures and a `lock_version=0` stale submission).

## Provisional files (freeze before implementation)

`plugins/LanguageDictionary/src/Service/FormRepresentationService.php`,
`plugins/LanguageDictionary/src/Model/Table/FormRepresentationsTable.php`,
`plugins/LanguageDictionary/src/Controller/AppController.php` (representation path only),
new/extended tests under `plugins/LanguageDictionary/tests/TestCase/`.

## Non-goals / stop conditions

No schema change (column exists). No change to other entities' locking (C3 needs its own scope). Stop if
the atomic guarantee cannot be shown with the ORM on MySQL, or if any gate fails.

## Rollback

Revert the patch; stored versions remain valid integers.

## Implementation evidence (2026-12-25, uncommitted, base `2385494c`)

Owner approved: N3 in scope; R05-c with minimal verifier edits (`'lock_version' => 1` added to the six
version-less payloads in `Slice2EditorControllerTest`/`FormRepresentationServiceTest`; the fragment success
assertion now expects `lockVersion` 2).

- Red first: T04c, T04a, R05-a, R05-b, R05-c (service + controller), N3 and the updated `lockVersion` 2
  assertion failed before code. R05-d was already green (FormHelper renders the submitted `lock_version`) and is
  kept as a regression guard.
- Fix: `FormRepresentationService` no longer accepts `lock_version` as data; it requires an integer expected
  version, then in one transaction runs `UPDATE … SET lock_version = expected + 1 WHERE id AND form_id AND
  lock_version = expected` before saving the fields through the ORM, rolling back if the claim affects 0 rows
  or the save fails. Conflicts and missing versions give a `lock_version` error (409) with the submitted version
  and draft redisplayed. `FormRepresentationsController` no longer uses the shared pre-write stale check
  (other controllers unchanged) and its validation redisplay copies only editable fields.
  `FormRepresentationsTable` was not changed.
- Guard added after green: `testFailedSaveRollsBackClaimedVersion` (fails if a failed save keeps the claimed
  version; verified by temporarily disabling the rollback).
- Gates: G1 OK (183 tests, 719 assertions), G4 OK (162, 469), JS 16 files / 59 tests, G8 PASS, G9 PASS
  (isolated `ld_smoke_r05`, created/granted/dropped by root; `.ui-smoke.env` restored; live site restarted).
  PHPCS: no new errors or warnings in changed files versus HEAD; PHPStan: no errors in changed source.
  G12 BLOCKED (no harness).

## External review (Devin, Kilo) and owner decisions (2026-12-25)

Both reviewers confirmed the write is atomic on MySQL/InnoDB and that `FormRepresentationService` never lets
a client set `lock_version`. The owner approved Kilo's two required changes and the follow-up list, and
declined Devin's request for a two-connection T04c test (option b).

- Kilo fix 1: `FormRepresentation::$_accessible['lock_version']` is now `false`
  (`testLockVersionIsNotMassAssignable`, red before the change).
- Kilo fix 2: a missing or non-numeric version now returns 422 with kind `validation` and the field message
  "This form is missing its record version. Reload and try again.", instead of 409 "changed by another
  editor" (`testRepresentationPatchWithoutLockVersionIsRejected`, tightened in this patch and red before the
  change). Real stale versions still return 409.
- T04c limit (owner decision b): the test injects another editor's committed write between this request's
  read and its write, on the same connection. It does not exercise two-connection row-lock contention; that
  guarantee rests on InnoDB's conditional `UPDATE` inside the transaction.
- Gates after these changes: G1 OK (184 tests, 724 assertions), G4 OK (162, 469), JS 16 files / 59 tests.
  PHPCS: same six findings as at HEAD, none new. PHPStan: no errors in the changed source. G8/G9 were not
  re-run: neither change touches a smoke path, and the live site was left running. G12 BLOCKED.

### Named follow-ups (not in R05)

| Follow-up | Evidence | Owner |
|---|---|---|
| A user who hits a conflict can't see the other editor's values or reload, so every resubmit conflicts again | The conflict summary has no reload action | UX-S01 T09; a reload link at minimum |
| Two representations can both be marked preferred if saved at the same moment | `wouldCreateSecondPreferredRepresentation` runs before the transaction; there's no DB constraint | Its own scope (DB constraint or in-transaction check) |
| The racy pre-save version check is still used elsewhere | `FormsController.php:106`, `FormPropertyAssignmentsController.php:74` | C3 scope |
| Other controllers map any `lock_version` error, including validation errors, to 409 "changed by another editor" | `AppController::resolveFailureStatus` | C3 scope |
| Move the lock logic into a shared `OptimisticLockBehavior` and apply it to FormPropertyAssignments | It lives only in `FormRepresentationService` | C3 scope |
| A retry after a lost response returns 409 for the user's own save | Nothing distinguishes it from another editor's change | M6 correlation sub-scope |
| Saving with no changes still adds 1 to the version | Deliberate: each accepted submit claims a version | Intended |
| SQLite CI schema must include `lock_version` before this reaches CI | The service no longer skips the column | R02 |
