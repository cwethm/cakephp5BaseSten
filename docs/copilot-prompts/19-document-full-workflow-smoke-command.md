# Prompt 19 — Document Full Workflow Smoke Command

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making any changes.

## Goal

Document the full workflow smoke command:

```bash
bash scripts/ui-smoke/run-full-workflow.sh
```

This is a docs-only slice.

Do not change smoke scripts.

Do not change app code.

---

## Current assumptions

`run-full-workflow.sh` exists and runs:

- `run-all.sh`
- `editor-form-persistence.sh`
- `editor-form-role-persistence.sh`
- `editor-form-canonical-persistence.sh`

Recent related commit:

- `6dcda62d` — `Include editor workflows in full smoke orchestrator`

---

## Scope

Allowed files:

- existing smoke README/docs if present
- `README.md` only if there is no better smoke-specific doc
- docs under `docs/` if appropriate

Do not touch:

- smoke scripts
- PHP code
- JS code
- tests
- DynamicFormHelper
- deleted review-copy paths

---

## Required investigation

Before editing:

```bash
git status --short --branch
find scripts/ui-smoke -maxdepth 2 -type f | sort
find docs -maxdepth 3 -type f | sort | sed -n '1,240p'
grep -RIn --exclude-dir=.git --exclude-dir=vendor --exclude-dir=tmp "run-full-workflow\|ui-smoke\|editor-form-persistence" README.md docs scripts/ui-smoke 2>/dev/null | sed -n '1,240p'
```

Decide the best documentation location.

If a smoke README already exists, prefer it.

---

## Documentation requirements

Document:

1. what `run-full-workflow.sh` runs;
2. when to use it;
3. how it differs from `run-all.sh`;
4. expected cleanup:
   - no port `8765` listener;
   - `.server.pid` absent;
5. credential/env assumptions if already documented nearby;
6. that it mutates then restores editor workflow fixtures.

Do not reveal or hardcode credentials.

---

## Validation

Docs-only validation:

```bash
grep -RIn "run-full-workflow.sh" README.md docs scripts/ui-smoke 2>/dev/null | sed -n '1,120p'
git diff --name-only
git status --short --branch
```

Run full gates only if the protocol requires them for docs-only work.

---

## Commit

Commit only docs files.

Suggested commit message:

```text
Document full workflow smoke command
```

---

## Final report

Include:

- documentation location chosen;
- what was documented;
- commands run;
- validation result;
- files changed;
- whether code changed;
- remaining local-only noise;
- recommended next slice.
