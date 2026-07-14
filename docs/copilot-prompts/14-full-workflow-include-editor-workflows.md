# Prompt 14 — Full Workflow Includes Editor Workflow Checks

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making any changes.

## Goal

Decide whether `scripts/ui-smoke/run-full-workflow.sh` should include all editor workflow scripts, not just `editor-form-persistence.sh`.

If safe, update the thin orchestrator to include:

- `editor-form-persistence.sh`
- `editor-form-role-persistence.sh`
- `editor-form-canonical-persistence.sh`

This is an orchestration slice only.

Do not change the individual workflow scripts unless the orchestrator exposes a real bug and the fix is approved by evidence.

---

## Current checkpoint

Existing orchestrator:

- `scripts/ui-smoke/run-full-workflow.sh`

Known editor workflows:

- `scripts/ui-smoke/editor-form-persistence.sh`
- `scripts/ui-smoke/editor-form-role-persistence.sh`
- `scripts/ui-smoke/editor-form-canonical-persistence.sh`

---

## Required investigation

Before editing:

1. inspect `run-full-workflow.sh`;
2. inspect each editor workflow script;
3. confirm each script is deterministic and restores any mutation;
4. run each editor workflow individually from a clean state;
5. confirm cleanup after each run.

If any workflow is flaky or leaves state behind, stop and report instead of wiring it into the orchestrator.

---

## Test-first/check-first requirement

Before editing, run:

```bash
bash scripts/ui-smoke/editor-form-persistence.sh
bash scripts/ui-smoke/editor-form-role-persistence.sh
bash scripts/ui-smoke/editor-form-canonical-persistence.sh
```

Then verify cleanup:

```bash
if lsof -iTCP:8765 -sTCP:LISTEN -Pn >/dev/null 2>&1; then
  echo 'PORT_8765_LISTENING=yes'
  lsof -iTCP:8765 -sTCP:LISTEN -Pn
else
  echo 'PORT_8765_LISTENING=no'
fi

if [ -f scripts/ui-smoke/.server.pid ]; then
  echo '.server.pid_exists=yes'
  cat scripts/ui-smoke/.server.pid
else
  echo '.server.pid_exists=no'
fi
```

Only edit if all pass and cleanup is clean.

---

## Implementation requirements

If safe, update `run-full-workflow.sh` to run:

1. `run-all.sh`
2. `editor-form-persistence.sh`
3. `editor-form-role-persistence.sh`
4. `editor-form-canonical-persistence.sh`

Keep it a thin wrapper.

Do not duplicate workflow logic.

Do not add app logic.

---

## Validation

Run:

```bash
bash scripts/ui-smoke/run-full-workflow.sh
bash scripts/ui-smoke/run-all.sh
composer run test
npm run test:lemon-tools:integration
npx vitest run plugins/LemonTools/tests/js/integration/WholePageRoundRobin.integration.test.js
```

Verify cleanup:

```bash
if lsof -iTCP:8765 -sTCP:LISTEN -Pn >/dev/null 2>&1; then
  echo 'PORT_8765_LISTENING=yes'
  lsof -iTCP:8765 -sTCP:LISTEN -Pn
else
  echo 'PORT_8765_LISTENING=no'
fi

if [ -f scripts/ui-smoke/.server.pid ]; then
  echo '.server.pid_exists=yes'
  cat scripts/ui-smoke/.server.pid
else
  echo '.server.pid_exists=no'
fi
```

---

## Commit

Commit only the orchestrator change.

Suggested commit message:

```text
Include editor workflows in full smoke orchestrator
```

---

## Final report

Include:

- workflows inspected;
- individual workflow results;
- whether orchestrator was updated;
- full validation results;
- cleanup verification;
- files changed;
- exact commands run;
- remaining local-only noise;
- recommended next slice.
