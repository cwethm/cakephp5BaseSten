# Amendment G12 v1 — Browser test harness setup (proposal)

Status: APPROVED BY DELEGATION (2026-12-25). The owner approved the browser setup task ("Approve the browser
setup task") and was unavailable for the exact-list confirmation; Copilot proceeded as written. The owner may
still reverse it before any commit. Base: `2463278a`.

## Inventory (read-only, 2026-12-25)

- Node 18.20.4, npm 9.2.0, Debian 12 (bookworm), passwordless sudo, 26 GB free.
- `package.json` has only `vitest` and `jsdom`; `package-lock.json` is tracked; `node_modules/` is ignored.
- `vitest.config.js` includes only `plugins/LemonTools/tests/js/{unit,integration}/**/*.test.js`, so
  Playwright specs under `tests/browser/` are not picked up by Vitest.
- No Playwright package or browser cache (`~/.cache/ms-playwright` absent); `tests/browser/` absent.
- The smoke scripts hard-code `127.0.0.1:8765`, which is also the live site, and `start-server.sh` kills
  matching listeners. The browser harness therefore uses its own port and server.

## Proposed setup

| Item | Value |
|---|---|
| Packages (devDependencies, exact pins) | `@playwright/test@1.49.1`, `@axe-core/playwright@4.10.1`, `playwright-core@1.49.1`. All support Node 18; newer Playwright needs Node 20+. `playwright-core` is pinned because `@axe-core/playwright` declares an open peer (`>= 1.0.0`) that otherwise hoists `playwright-core` 1.66.1 (engine `node >=20`) beside Playwright's own 1.49.1 |
| Browser | Chromium only, installed with `npx playwright install --with-deps chromium`. This installs Debian system libraries through apt, using sudo |
| Server | Playwright `webServer` runs `php -S 127.0.0.1:8766 -t webroot webroot/index.php` with `DB_DATABASE`, `DB_TEST_DATABASE` set to the browser DB and `APP_ENV=smoke`, `DEBUG=1`. It never touches 8765 |
| Database | `ld_browser_<short-sha>`, created with root and granted to `cake`, then seeded by `scripts/ui-smoke/setup.sh` with `UI_SMOKE_DB` set to that DB and `UI_SMOKE_BASE_URL=http://127.0.0.1:8766`. Dropped and the grant revoked at cleanup |
| G12 command | `bash scripts/browser/run-browser.sh`: provision DB, `npx playwright test`, then cleanup in a `trap` that runs on failure too. Exit 0 only when every spec passes and more than 0 tests ran |

## Files the setup may create or change

- `package.json`, `package-lock.json`: the two devDependencies plus a `test:browser` script.
- New `playwright.config.js` at the repo root.
- New `tests/browser/` containing specs and a login fixture. The first spec is a harness self-check: it logs
  in and opens a representation modal.
- New `scripts/browser/run-browser.sh`.
- `.gitignore`: add `/test-results/`, `/playwright-report/`, `/blob-report/`.
- `.devcontainer/setup.sh`: one line to install the Chromium browser, so rebuilt containers have it.
- `docs/planning/uxui-2026-12-24/test-plan-v2.md` is **not** edited; this amendment records the G12 command.

No application code, migrations or smoke scripts change.

## Setup commands (run once after approval)

```bash
npm install --save-dev --save-exact @playwright/test@1.49.1 @axe-core/playwright@4.10.1 playwright-core@1.49.1
npx playwright install --with-deps chromium
```

## Verification

1. `npx vitest run` is unchanged: 16 files, 59 tests.
2. `bash scripts/browser/run-browser.sh` exits 0 with the self-check passing.
3. Inject a deliberate failure into the self-check: the runner exits non-zero and cleanup still runs.
4. Cleanup is verified:
   - no listener remains on 8766;
   - the browser DB is dropped and its grant revoked;
   - `.ui-smoke.env` is restored (empty `git diff`);
   - the live site on 8765 is still serving.

## Cleanup and rollback

Remove the listed files and devDependencies, delete `~/.cache/ms-playwright`, and drop any `ld_browser_*`
database. The apt system libraries stay installed; they are shared OS packages and harmless.

## Risks

- `setup.sh` rewrites the tracked `scripts/ui-smoke/.ui-smoke.env`. The runner backs it up and restores it.
- Debug-mode error pages in the browser server are expected. The harness never points at `cakephp_app`.
- Playwright 1.49 is pinned below the latest because of Node 18. Upgrading Node is out of scope.

## Evidence (2026-12-25, base `2463278a`, uncommitted harness)

| Check | Command | Result |
|---|---|---|
| Install | `npm install --save-dev --save-exact @playwright/test@1.49.1 @axe-core/playwright@4.10.1`; `npx playwright install --with-deps chromium` | exit 0; Chromium 131.0.6778.33 (build 1148) in `~/.cache/ms-playwright` |
| G12 | `bash scripts/browser/run-browser.sh` | exit 0; `1 passed`; `[browser] PASS`; cleanup dropped `ld_browser_2463278a_127343` |
| Zero tests | `bash scripts/browser/run-browser.sh --grep no-such-test` | exit 1 (`No tests found`); cleanup ran |
| Injected failure | self-check temporarily changed to `toHaveCount(2`, then restored | exit 1; `1 failed`; cleanup ran |
| Vitest | `npx vitest run` | 59 passed (unchanged) |
| Cleanup | `lsof -tiTCP:8766`; `SHOW DATABASES LIKE 'ld_browser_%'`; `mysql.db` grants; `curl :8765/login` | no listener; no DBs; 0 grants; live site 200; `.ui-smoke.env` unchanged in `git status` |

Note: the `.devcontainer/setup.sh` line uses `npx --no-install`, so on a rebuild it installs Chromium only when
`node_modules` is already present; otherwise it prints a skip message instead of failing container setup.

## Revision: single Node 18 `playwright-core` (2026-12-25)

The first install left `playwright-core` 1.66.1 (engine `node >=20`) at the lockfile root as the peer of
`@axe-core/playwright`, with Playwright's own 1.49.1 nested. That broke the Node 18 promise and bound axe to a
different core from the runner. Fix: `npm install --save-dev --save-exact playwright-core@1.49.1`.
Evidence:
- `npm ls playwright-core` shows one deduped 1.49.1.
- A semver scan finds no locked package whose `engines.node` excludes 18.20.4.
- G12: `bash scripts/browser/run-browser.sh` exits 0 with 2 passed on Node 18.20.4.
- Vitest: 16 files / 59 tests pass.
- Cleanup: 8766 free, no `ld_browser_*` databases or grants, `.ui-smoke.env` unchanged, live 8765 HTTP 200.
