# Prompt 04 — Editor Workflow: form_role_id Persistence

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making any changes.

## Goal

Add the second complete end-to-end editor workflow using the `form_role_id` field.

This slice should prove that a real user can change the form role through the normal LanguageDictionary editor route and verify the saved result after reload.

This is an application workflow slice, not a smoke-infrastructure slice.

---

## Current assumptions

The `order_index` end-to-end editor workflow has passed and is committed.

Smoke foundation remains green.

Do not continue if the previous checkpoint is not clean.

---

## Scope

Add one focused end-to-end workflow for:

- route: `/language-dictionary/lexical-entries/${LEXICAL_ENTRY_ID}/forms/${FORM_ID}/edit`
- controller/action: `FormsController::editForEntry`
- form: `form-editor-form-${FORM_ID}`
- field: `form_role_id`

The workflow must prove:

1. smoke setup runs;
2. server starts and becomes ready;
3. smoke user authenticates;
4. editor page loads real editor HTML;
5. `form-editor-form-${FORM_ID}` exists;
6. `form_role_id` field exists;
7. available role options are present in the rendered form;
8. the current role value is captured;
9. a different valid role option is selected;
10. the form submits through the normal PATCH route;
11. the server accepts the change;
12. a fresh reload shows the changed `form_role_id`;
13. the original `form_role_id` is restored;
14. a final reload confirms the original value was restored.

---

## Required investigation

Before writing code:

1. Inspect the editor HTML and extract the real `form_role_id` field.
2. Determine whether it is rendered as select, hidden, radio, or another control.
3. Capture all available role options from actual HTML.
4. Confirm there is at least one valid alternative option.
5. Confirm the target field is accepted by `FormService.php`.

If no safe alternative role option exists, stop and report the blocker.

---

## Test-first rule

Add the targeted workflow script/check first.

Preferred name:

- `scripts/ui-smoke/editor-form-role-persistence.sh`

Run it before any production code changes.

If it passes without production code changes, commit the workflow script only, plus optional safe runner wiring.

---

## run-all wiring

First run the new targeted script directly.

Only wire into `scripts/ui-smoke/run-all.sh` if it is deterministic, restores mutation, has stable role options, and does not significantly slow routine smoke.

If wiring is risky, do not wire it. Report why.

---

## Validation

Run:

1. `bash scripts/ui-smoke/editor-form-role-persistence.sh`
2. `bash scripts/ui-smoke/run-all.sh`
3. `composer run test`
4. `npm run test:lemon-tools:integration`
5. `npx vitest run plugins/LemonTools/tests/js/integration/WholePageRoundRobin.integration.test.js`

Verify cleanup:

- no listener on port `8765`
- `.server.pid` absent

---

## Commit

Commit only files required for this slice.

## Final report

Include:

- workflow implemented
- route and controller/action exercised
- field edited: `form_role_id`
- original/alternate values
- role options found in actual HTML
- restore behavior
- whether production code changed
- whether wired into `run-all.sh`
- exact commands/results
- cleanup verification
- recommended next slice
