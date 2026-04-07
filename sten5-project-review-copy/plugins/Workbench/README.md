# Workbench MVP (Structurizr + Postman + Cypress + Bugsink-ready)

This repo is a minimal, functional MVP that:
- Stores architecture + scenarios as YAML (versionable)
- Exports **Structurizr DSL** from `workbench/config/architecture.yml`
- Exports **Postman collection** from `workbench/config/scenarios.yml`
- Exports **Cypress specs** from `workbench/config/scenarios.yml`
- Provides a starting point for a **Responses API**-driven “planner” (agent wrapper)

## Quick start

### 1) Install dependencies
```bash
composer install
```

(Optional) for running Postman/Cypress in CI:
- Install Node.js LTS
- `npm ci` (if you choose to add newman/cypress later)

### 2) Validate configs
```bash
php workbench/scripts/validate.php
```

### 3) Export artifacts
```bash
php workbench/scripts/export_structurizr.php
php workbench/scripts/export_postman.php
php workbench/scripts/export_cypress.php
```

Outputs go to:
- `workbench/generated/structurizr/workspace.dsl`
- `workbench/generated/postman/collection.json`
- `workbench/generated/cypress/e2e/generated/*.cy.js`

### 4) Generate docs with Structurizr CLI (optional)
If you install Structurizr CLI:
```bash
structurizr export -workspace workbench/generated/structurizr/workspace.dsl -format plantuml
```

## Using OpenAI Responses API (agent wrapper)
See `workbench/scripts/agent/README.md` for the suggested integration shape:
- one “plan” call returning strict JSON
- optional function calls into these scripts

## GitLab CI
A starter `.gitlab-ci.yml` is included. It validates and exports artifacts.
Enable Newman/Cypress stages when you're ready.

---

MIT licensed for the scaffold. Replace/extend as needed.

## CakePHP 5 Plugin Usage (MVP)

Put your YAML under:

- `workbench/config/architecture.yml`
- `workbench/config/scenarios.yml`

Then run (from a CakePHP app that has loaded this plugin):

```bash
bin/cake workbench validate
bin/cake workbench export all
bin/cake workbench export postman
bin/cake workbench export cypress
bin/cake workbench export structurizr
```

Generated artifacts are written to `workbench/generated/`.

## Test harness outputs (agent-friendly)

Workbench can also emit deterministic, contract-stable test-run artifacts intended for downstream AI agent tooling:

- `plan.json` — what Workbench intends to run (mechanical execution plan)
- `summary.json` — what happened
- `failing_tests.json` — normalized failures + evidence pointers

Schemas live in `workbench/schemas/`:

- `workbench/schemas/plan.v1.schema.json`
- `workbench/schemas/summary.v1.schema.json`
- `workbench/schemas/failing-tests.v1.schema.json`

### Commands

Run from your CakePHP app root:

```bash
bin/cake workbench test:plan --suite phpunit
bin/cake workbench test:smoke
bin/cake workbench test:run --suite phpunit

# Run smoke/run against an isolated per-attempt database (created/migrated via env:reset)
bin/cake workbench test:smoke --db-suffix attempt-001
bin/cake workbench test:run --suite phpunit --db-suffix attempt-001

# (Prepared) db-suffix passthrough for API/UI suites
# Workbench passes these to Newman/Cypress as variables:
# - workbenchConnection
# - workbenchDbSuffix
# and also as process env vars: WORKBENCH_CONNECTION / WORKBENCH_DB_SUFFIX
bin/cake workbench test:run --suite newman --db-suffix attempt-001
bin/cake workbench test:run --suite cypress --db-suffix attempt-001
```

### End-to-end per-attempt DB scoping for API/UI (Newman/Cypress)

For Newman/Cypress, Workbench can pass `workbenchDbSuffix`, but your **running CakePHP app** must also
switch its datasource per request. Workbench includes an **optional test-lab middleware** to enable this.

Enable it **only in dev/test lab**:

```bash
export WORKBENCH_ENABLE_DB_SCOPE=1
```

When enabled (and `debug=true`), Workbench adds `Workbench\Middleware\WorkbenchDbScopeMiddleware`.
It reads scope from:

- Header: `X-Workbench-Db-Suffix: attempt-001`
- Cookie: `workbench_db_suffix=attempt-001` (useful for browser navigation)
- Query:  `?workbench_db_suffix=attempt-001` (debugging)

It then temporarily swaps the configured database to:

`<base_database>_<suffix>`

Workbench helps your runners send this automatically:

- **Newman:** Workbench injects a collection-level prerequest script that upserts `X-Workbench-Db-Suffix`
  and `X-Workbench-Connection` when the environment variables exist.
- **Cypress:** Workbench prepends a helper to the generated spec that sets `workbench_db_suffix` cookies
  and overwrites `cy.request()` to include `X-Workbench-*` headers.

This makes parallel `--db-suffix` API/UI runs end-to-end real (no session/DB collisions).

### Environment reset (agent lab helper)

Reset caches/tmp, run migrations, and (optionally) attempt to drop & recreate the database.

```bash
bin/cake workbench env:reset

# Use a specific connection name (default: test; falls back to default)
bin/cake workbench env:reset --connection test

# Attempt to drop & recreate the database (requires DB privileges)
bin/cake workbench env:reset --drop-create

# Use an isolated per-attempt database (prevents collisions for parallel agent runs)
# This derives a DB name like: <base_database>_attempt-001
bin/cake workbench env:reset --db-suffix attempt-001

# Combine with drop/create to rebuild that per-attempt database from scratch
bin/cake workbench env:reset --db-suffix attempt-001 --drop-create
```

You may optionally provide `--run-id` to control the report directory name. If omitted, Workbench generates a filesystem-safe, RFC3339-based UTC id such as `2026-02-16T20-15-24Z`.

At the end of `test:smoke` and `test:run`, Workbench prints two machine-readable lines (kept as the last two lines) for agent tooling:

```
WORKBENCH_REPORT_DIR=workbench/generated/reports/<run_id>
WORKBENCH_STATUS=green|failed|error|skipped
```

Reports are written under:

`plugins/Workbench/workbench/generated/reports/<run_id>/`
