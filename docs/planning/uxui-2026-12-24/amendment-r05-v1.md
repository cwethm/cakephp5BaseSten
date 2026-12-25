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
