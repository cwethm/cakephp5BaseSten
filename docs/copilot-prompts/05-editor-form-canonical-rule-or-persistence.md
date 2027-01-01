# Prompt 05 — Editor Workflow: is_canonical Rule or Persistence

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making any changes.

## Goal

Add a carefully constrained end-to-end editor workflow for the `is_canonical` field.

This field has business-rule risk, so investigation must determine whether to write a positive persistence workflow or a negative business-rule workflow.

---

## Scope

Investigate and, only if safe, add one focused workflow for:

- route: `/language-dictionary/lexical-entries/${LEXICAL_ENTRY_ID}/forms/${FORM_ID}/edit`
- controller/action: `FormsController::editForEntry`
- form: `form-editor-form-${FORM_ID}`
- field: `is_canonical`

---

## Required investigation

Before writing code:

1. Inspect `FormService.php`, `FormsController.php`, table validation, and application rules involving `is_canonical`.
2. Determine whether the lexical entry has sibling forms.
3. Determine whether more than one canonical form is allowed.
4. Determine whether setting this form to non-canonical is allowed.
5. Determine whether setting this form to canonical would unset siblings, fail validation, or cause conflicts.
6. Capture actual editor HTML for `is_canonical`.
7. Capture current database state for forms belonging to the same lexical entry.
8. Identify whether there is a safe reversible mutation.

If mutation is unsafe, do not force a persistence test. Instead write a negative workflow test that proves the application rejects unsafe canonical changes correctly, or stop and report the blocker.

---

## Decision rule

Proceed with a positive persistence workflow only if:

- field is editable;
- mutation is reversible;
- mutation does not leave the lexical entry without a required canonical form;
- mutation does not require broad fixture changes;
- expected behavior is clear from code or existing tests.

Otherwise use a negative test or stop.

---

## Preferred script names

For positive workflow:

- `scripts/ui-smoke/editor-form-canonical-persistence.sh`

For negative/business-rule workflow:

- `scripts/ui-smoke/editor-form-canonical-rule.sh`

---

## Constraints

Do not:

- loosen canonical business rules to make the test pass
- modify unrelated forms
- change smoke startup/cleanup
- redesign controller/service behavior
- touch the legacy review-copy staging tree
- add dependencies

---

## Validation

Run the targeted canonical workflow first.

Then run:

1. `bash scripts/ui-smoke/run-all.sh`
2. `composer run test`
3. `npm run test:lemon-tools:integration`
4. `npx vitest run plugins/LemonTools/tests/js/integration/WholePageRoundRobin.integration.test.js`

Verify cleanup:

- no listener on port `8765`
- `.server.pid` absent

---

## Final report

Include:

- whether workflow is positive persistence or negative business-rule coverage
- route/controller/action
- original canonical state
- attempted value
- sibling canonical state before/after
- restore behavior if mutation occurred
- whether production code changed
- exact commands/results
- cleanup verification
- recommended next slice
