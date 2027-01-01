# UX-S02 evidence v1 — DynamicFormHelper value-field canary

Base: `f06ba2f8`. Plan: design-v2 §5 AC08, user-needs U04-AC1–5, slices-v2 §5, test-plan-v2 T14.
Contract: `inputs-v1/lemon-tools-dynamicformhelper-ux-contract.md`. Uncommitted until the owner says "commit"/"push".

## Decisions (owner chose option C, 2026-12-28)

- **Option C — bare-control composition.** Only the representation `value` field changed. It is rendered from
  `DynamicFormHelper::labelFor()` + `textControl()` in the shared element
  `plugins/LanguageDictionary/templates/element/FormRepresentations/value_field.php`, which loads
  `LemonTools.DynamicForm` explicitly. Both instances (main editor `representation-value` and plain-conflict reapply
  `representation-reapply-value`) use the element, so each owns its `{id}-help` / `{id}-error` ids.
- **Helper change is additive.** `textControl()` gains optional `aria-invalid`, `maxlength` and `lang`; falsy options
  are omitted, so default output is byte-identical and the frozen `textField()` contract is untouched.
- **Validation rendering stays outside the helper.** The element renders errors with FormHelper's `error` template
  (`invalid-feedback`), and `aria-describedby` is the error id, then the help id. Previously FormHelper named the error
  `value-error` regardless of the control id, which would have collided across two instances.
- **FormProtection parity.** Bare controls do not register with FormProtection, so the element calls
  `$this->Form->getFormProtector()?->addField('value')`. This is the same unlocked-by-value registration as
  FormHelper's text widget.
- **`maxlength` parity.** Taken from `context()->getMaxLength('value')` (validator, then schema: 258) with
  FormHelper's 100000 cap.
- **Help copy (new):** "Type the value exactly as written, including any special characters."
- **Fallback not needed.** Parity was shown, so option A (keep FormHelper) was not triggered.

## T14 results (isolated remote runner, no live or codespace data)

| Step | Result |
|---|---|
| Red — HEAD helper + template, new tests | Contract: 2 of 3 failed (options test, maxlength rejection); `textField()` guard passed. Controller: 3 of 4 failed (no help id); the FormProtection + Unicode parity test passed on HEAD as intended. Browser: description test failed; Unicode round-trip passed |
| Green — `DynamicFormHelperContractTest.php` | OK (77 tests, 145 assertions) |
| Green — `Slice2EditorControllerTest.php` | OK (97 tests, 1050 assertions) |
| Green — `ux-s02-t14-value-field.spec.js` | 2 passed (accessible name/description before and after 422, axe clean; Unicode save and redisplay) |
| Root PHPUnit | OK (234 tests, 740 assertions) |
| LanguageDictionary PHPUnit | OK (275 tests, 1667 assertions) |
| JavaScript | 99 unit and 67 integration tests passed |
| G8 / G9 | Pass |
| G12 | 33 passed |
| G10 | 0 new diagnostics: the new element is clean; the remaining helper, template and test findings are pre-existing (missing doc comments, `fn` spacing, line length, `use` order) |
| G11 | 56 findings, equal to baseline; 0 new |

The proof covers the secured field list, which is exactly `is_preferred`, `language_id`, `language_variety_id`,
`lock_version`, `orthography_id`, `representation_type_id` and `value`. `value` is secured by name and not unlocked.
A newly issued form that omits `value` is rejected with 400 and leaves the row unchanged. A combining-mark Unicode
value is stored byte-exact and redisplayed.

## T13 test race fixed while running G12

`ux-s01-t13-accessibility.spec.js` "a dirty dismissal keeps focus inside the confirmation" failed intermittently.
It failed 1 in 8 on HEAD and 1 in 5 with UX-S02, so UX-S02 did not cause it. `openEditor()` waited only for
`sten:modal:opened`, which can fire before Bootstrap finishes the show transition, and Bootstrap ignores Escape
while transitioning. `openEditor()` in the T13 and T14 specs now waits for both `sten:modal:opened` and
`shown.bs.modal`. After the fix it passed 10 of 10, and full G12 passed 33 of 33. The fix is test-only.

All disposable databases, accounts, containers, the bridge network and the image were removed afterwards, and removal
was verified.
