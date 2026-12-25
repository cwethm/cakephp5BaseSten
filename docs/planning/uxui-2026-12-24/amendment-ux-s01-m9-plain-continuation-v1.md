# Amendment UX-S01/M9 v1 — Plain-form conflict continuation

Status: owner-confirmed in scope for UX-S01 (2026-12-24). Plan only; implementation needs separate
authorization and the protocol gates. Depends on R01 and R05. Base: `0ea9e2b9`.

## Problem (finding M9)

Without JavaScript (or when enhancement fails before submission), a representation conflict re-renders
`edit_for_form.php` with only a "Back to Form" link (`edit_for_form.php:101`). There is no plain
comparison or deliberate reapply path, so T12 ("Plain 422/conflict/comparison/reapply retain escaped draft
and valid fresh protection") and T09 parity are unmet.

## Scope

1. Plain 409 response renders: the escaped submitted draft (editable, still the submitted version per
   R05), the current server values read-only with their version, and labelled actions.
2. **Reapply my changes**: a native POST/PATCH form, newly issued CSRF/FormProtection tokens and the
   *current* version, pre-filled with the draft's editable fields only; saving requires a separate
   deliberate submit. A second conflict repeats this flow without losing the latest draft.
3. **Discard my changes**: trusted link to the fresh edit form (no history navigation, no untrusted URL).
4. Cancel stays a nonmutating trusted link; unsaved-Cancel warning text is shown.
5. After a possible enhanced send, fallback never replays the write as a plain submission (T12).

## Tests first

T12 cases from `test-plan-v2.md`, plus:

| ID | Red test |
|---|---|
| M9-a | Plain PATCH with stale version returns 409 page containing escaped draft, current values and version. |
| M9-b | Reapply form carries fresh tokens and current version; submitting it once succeeds; parent/siblings unchanged. |
| M9-c | Reapply submission against a further-advanced version conflicts again and preserves the latest draft. |
| M9-d | Discard and Cancel links are same-origin route URLs and nonmutating. |

## Provisional files

`plugins/LanguageDictionary/templates/FormRepresentations/edit_for_form.php`,
`plugins/LanguageDictionary/src/Controller/FormRepresentationsController.php`,
LanguageDictionary controller tests.

## Rollback

Revert patch; plain editing continues with the previous Back-only conflict page.
