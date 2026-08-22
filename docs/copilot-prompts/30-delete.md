# Prompt 30 — Reconcile Queue and Start Next Safe Canary Slice

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md`.

## Goal

The queue drifted: prompts 16-29 were completed, but `README.md` and this file did
not match that state. Start the next slice by selecting a safe, reachable live
template canary for `DynamicFormHelper` without violating FormProtection
constraints.

This is a read-only discovery and planning slice.

Do not edit runtime templates in this prompt.
Do not modify `DynamicFormHelper` in this prompt.

---

## Why this slice exists

- Prompt 28 depends on 28A audit output, but `28a-dynamic-form-helper-live-template.md`
  is empty.
- Prompt 29 removed orphan app-level Admin templates.
- A new canary must come from active plugin-owned templates or another verified
  reachable path.

---

## Scope

Allowed files:

- `docs/copilot-prompts/README.md`
- `docs/copilot-prompts/28a-dynamic-form-helper-live-template.md`
- `docs/copilot-prompts/30-delete.md`

Optional report file:

- `docs/plans/dynamicformhelper-live-canary-selection.md`

Do not touch:

- runtime templates
- AppView
- plugin controllers/models
- JavaScript
- smoke scripts

---

## Required investigation

Run read-only checks:

```bash
git status --short --branch

grep -RIn --exclude-dir=.git --exclude-dir=vendor --exclude-dir=tmp \
  "loadHelper\('LemonTools.DynamicForm'\)|LemonTools.DynamicForm|DynamicForm->" \
  src templates plugins tests config 2>/dev/null | sed -n '1,260p'

grep -RIn --exclude-dir=.git --exclude-dir=vendor --exclude-dir=tmp \
  "Form->create\(|Form->control\(|BootstrapUI.Form" \
  templates plugins 2>/dev/null | sed -n '1,260p'
```

Answer:

1. Which reachable templates could host a tiny canary?
2. Which candidates are unsafe due to FormProtection-bound POST forms?
3. Is there a GET/filter/search fragment where canary risk is lower?
4. What exact template path and field/control should Prompt 28 use?
5. Which existing test/smoke command protects that path?

If no safe candidate exists, stop and recommend a new plugin-owned fragment
explicitly designed for DynamicFormHelper use from the start.

---

## Deliverable

Populate `28a-dynamic-form-helper-live-template.md` with concrete audit outputs:

- selected template path (or explicit no-safe-candidate finding);
- selected field/control;
- helper method;
- test/smoke coverage;
- reason this canary preserves behavior and security constraints.

Then update queue status in `README.md`.

---

## Validation

For this prompt, validation is document consistency + evidence quality.

If you edit only docs, full test gates are optional; if any runtime code changes
occur, run the full gate from the engineering protocol.

---

## Commit

Commit docs only.

Suggested commit message:

```text
Reconcile prompt queue and start canary selection
```

---

## Final report

Include:

- queue inconsistency discovered;
- files updated;
- candidate(s) found or explicit no-safe-candidate decision;
- recommended immediate next slice.
