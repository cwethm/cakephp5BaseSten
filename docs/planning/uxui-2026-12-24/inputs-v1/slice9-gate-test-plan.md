# Slice 9 Release-Hardening Gate — Test Plan

Branch: `devin/1787393690-slice9-release-plan`
Gate source: `docs/plans/lemon-tools-restructure-mvp.md` lines 1562–1584 (Slice 9) and lines 1587–1636 (master script).

Environment (verified during setup):
- PHP 8.3.33 (cli), Composer 2.10.2, MySQL 8.0.46, Node v22 / npm 10.8.2
- `composer install` + `npm install` completed
- DBs: `cakephp_app` (schema `config/schema/sten5cakephp-2.sql` + LanguageDictionary migrations), `cakephp_test`, `scratch_repro`
- Database credential details omitted from planning snapshot.

Execution is shell-only (no GUI app under test); no recording unless a browser check is added for the smoke server.

## G1 — LanguageDictionary PHPUnit
`vendor/bin/phpunit plugins/LanguageDictionary/tests/TestCase`
PASS iff exit 0 and summary line reports 0 failures / 0 errors. Record tests, assertions, skipped, duration.

## G2 — LemonInterop PHPUnit
`vendor/bin/phpunit plugins/LemonInterop/tests/TestCase` — same criteria.

## G3 — LemonTools PHPUnit
The original plan command, `vendor/bin/phpunit plugins/LemonTools/tests/TestCase`,
failed because that PHP test tree does not exist. Active LemonTools PHP contract
tests live in the application test tree.

Corrected command: `vendor/bin/phpunit tests/TestCase/LemonTools`.

PASS iff exit 0 and summary line reports 0 failures / 0 errors. Record tests,
assertions, skipped, and duration. This command is retained as an isolated
diagnostic subset of the root PHPUnit run.

## G4 — Root PHPUnit
`vendor/bin/phpunit` (suites: app, DigitalAssetManager, LemonInterop). PASS iff exit 0, 0 failures/errors. Record counts + duration + any risky/deprecation notices separately.

## G5 — JavaScript unit
`npx vitest run plugins/LemonTools/tests/js/unit` — PASS iff exit 0 and all test files pass. Record file/test counts + duration.

## G6 — JavaScript integration (incl. WholePageRoundRobin)
`npx vitest run plugins/LemonTools/tests/js/integration` — PASS iff exit 0 AND `WholePageRoundRobin.integration.test.js` is listed as passed with >0 tests (a `--passWithNoTests` silent skip is a FAIL for this gate). Record per-file results.

## G7 — Review-copy test boundary
`scripts/check-review-copy-test-boundary.sh` — PASS iff exit 0 and stdout is exactly `[boundary-check] PASS: no test files reference sten5-project-review-copy.`

## G8 — HTTP smoke (`scripts/ui-smoke/run-all.sh`)
PASS iff exit 0 and stdout ends with `[ui-smoke] all smoke cases passed.`
Sub-evidence to capture: port-guard check, stop-server cleanup check, setup DB seeding, server PID, plain-forms and ajax-forms HTTP status assertions (expect 2xx/3xx on success paths, 422 validation, 409 conflict where asserted).
After run: verify no process is left listening on 127.0.0.1:8765 (`lsof -tiTCP:8765 -sTCP:LISTEN`) and `.server.pid` is removed.

## G9 — Full workflow (`scripts/ui-smoke/run-full-workflow.sh`)
Prereqs are the same as G8 (MySQL + seeded smoke DB), so it will be run. PASS iff exit 0 and all three editor-form persistence scripts complete. Capture each script's assertions and final DB state messages.

## G10 — PHPCS
`vendor/bin/phpcs plugins/LemonTools plugins/LanguageDictionary` — PASS iff exit 0 with no ERROR/WARNING lines. Record error/warning counts and top offending files if non-zero.

## G11 — PHPStan
`vendor/bin/phpstan analyse plugins/LemonTools/src plugins/LanguageDictionary/src` — PASS iff exit 0 / `[OK] No errors`. Record level used (phpstan.neon level 8) and error count/messages otherwise.

## G12 — Real-browser suite
No playwright/puppeteer/selenium dependency or config exists in the repo (`package.json` devDeps are only jsdom + vitest). Mark UNTESTED — not configured — and report.

## Out of scope
The working-tree changes are prompt-documentation only (`docs/copilot-prompts/*`); they are not exercised as application behavior. Results describe branch state, not those doc edits.
