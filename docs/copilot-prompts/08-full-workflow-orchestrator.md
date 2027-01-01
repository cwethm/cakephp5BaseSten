# Prompt 08 — Full Workflow Orchestrator

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making changes.

## Goal

Add a thin full-workflow orchestrator command that runs both:

1. the existing routine UI smoke suite; and
2. the complete editor form persistence workflow.

This should provide one explicit command for full end-to-end smoke validation without changing the existing `run-all.sh` lifecycle.

---

## Scope

Add one thin orchestrator script, preferably:

- `scripts/ui-smoke/run-full-workflow.sh`

The script should run sequentially:

1. `scripts/ui-smoke/run-all.sh`
2. `scripts/ui-smoke/editor-form-persistence.sh`

It must fail fast if either command fails.

Do not duplicate internal smoke logic.

Do not move lifecycle responsibility from the existing scripts.

---

## Check-first rule

Before implementing, add or identify the smallest check proving the full-workflow command exists and invokes both required scripts.

A lightweight shell/static check is acceptable if consistent with existing smoke checks.

---

## Constraints

Do not:

- change application code
- change Usermgmt
- change authentication
- change seed data
- change startup/cleanup logic inside existing scripts
- change `run-all.sh` unless clearly necessary
- change `editor-form-persistence.sh` unless the orchestrator exposes a real bug
- add dependencies
- commit `.work`, cookie, pid, or temporary files

---

## Validation

Run:

1. targeted orchestrator wiring/check script if added
2. `bash scripts/ui-smoke/run-full-workflow.sh`
3. `bash scripts/ui-smoke/run-all.sh`
4. `bash scripts/ui-smoke/editor-form-persistence.sh`
5. `composer run test`
6. `npm run test:lemon-tools:integration`
7. `npx vitest run plugins/LemonTools/tests/js/integration/WholePageRoundRobin.integration.test.js`

Verify cleanup:

- no listener on port `8765`
- `.server.pid` absent

---

## Commit

Commit only files required for this orchestration slice.

## Final report

Include:

- orchestrator command added
- scripts it invokes
- whether a check was added
- whether README was updated
- exact commands/results
- cleanup verification
- recommended next slice
