# Amendment R01 v1 — Deterministic test-database provisioning

Status: owner-approved as first implementation slice (2026-12-24); owner approved the patch (2026-12-25).
Patch is uncommitted; full regression gate and Kilo/Devin patch review still required before commit or push.
Base: `0ea9e2b9b5a52fce608e62ff4f2203e509c5a2d0`.

## Confirmed defect (red evidence)

On a fresh disposable MySQL database, G1 (`vendor/bin/phpunit plugins/LanguageDictionary/tests`) fails:

1. App migrations only: 174 tests, **75 errors, 7 failures** (missing `form_property_assignments`,
   `usage_examples`, `classification_categories`, `attachments`; `form_representations` without `lock_version`).
2. Pre-provisioning is wiped: `tests/bootstrap.php:60` `Migrator::run()` drops every table when the app
   migration is not recorded in `phinxlog`.
3. Plugin migrations cannot run on an app-migrated database: `AddLanguagesPhase1Fields` fails with
   duplicate column `native_name` (app migration `20260614120000` already creates it).
4. The base dump route (`config/schema/sten5cakephp-2.sql`) leaves legacy NOT NULL columns
   (`entry_type`, `code`) that fixtures do not populate: 137 errors.
5. `cakephp_test` passes only because of history: app migration, plugin `090001–090006` recorded without
   running, `AddEditorGraphSlice1` executed, and `assets`/`attachments` left behind by earlier test runs.
   With those tables absent, Slice2/Slice4 tests fail by test order (6 failures).

## Patch (frozen files)

| File | Change |
|---|---|
| `scripts/test-db/provision-test-db.sh` (new) | Idempotent provisioning of an existing test DB: app migrations; record plugin `090001–090006` only when `languages.native_name` exists and they are unrecorded; run remaining plugin migrations; create `assets`/`attachments` with the same DDL the tests use. Refuses the application DB; never creates/drops databases. |
| `.devcontainer/setup.sh` | Calls the script for `${DB_TEST_DATABASE:-cakephp_test}` after the Usermgmt import. |

No test, fixture, migration, production schema or application code changes. Tests stay unchanged verifiers.

## Green evidence (disposable `ld_r01_0ea9e2b9`, created/granted/dropped by root)

| Step | Result |
|---|---|
| Usermgmt import + provisioning script | exit 0 |
| G1 | **OK (174 tests, 670 assertions)** |
| Re-run script (idempotency) + G1 | exit 0; OK (174 tests, 670 assertions) |
| G4 root suite | 161 tests, 1 failure: port-8765 test (site running) — outside R01 |

Cleanup: database dropped, grant revoked, `cakephp_test` snapshot unchanged.

## Remaining risks / gate conflict

- Full regression: G1 OK (174), G4 OK (162) after the item-4 slice, JS OK. G10 PHPCS and G11 PHPStan
  existing failures **waived by the owner for this commit only** (2026-12-25); R03 still owns them.
  Smoke (2026-12-25, working tree on HEAD `0ea9e2b9`, isolated `UI_SMOKE_DB=ld_smoke_0ea9e2b9`,
  created/granted/dropped by root; live site on 8767 stopped by PID first and restarted afterwards):
  `scripts/ui-smoke/run-full-workflow.sh` exit 0. **G8 PASS**: `[ui-smoke] all smoke cases passed.`
  **G9 PASS**: the editor form order, form-role and canonical persistence checks passed and restored
  their values. `.ui-smoke.env` was rewritten by `setup.sh` and restored from a backup (tracked diff
  empty). Table counts in `cakephp_app`, `scratch_repro` and `cakephp_test` were unchanged.
  **G12 BLOCKED**: no browser command exists; it needs a separately approved browser setup.
- Recording `090001–090006` mirrors `cakephp_test`: `language_varieties`/`orthographies` are not created in
  test databases. Fixing the app/plugin migration overlap itself is domain migration work (non-goal).
- `composer install` was not run (vendor drift: PHPUnit 12.5.29 installed vs 11.5.56 locked).
- CI (SQLite) provisioning is R02.

## Isolated verification procedure

```bash
D=ld_r01_<short-sha>
MYSQL_PWD="$DB_ROOT_PASSWORD" mysql -h "$DB_ROOT_HOST" -u "$DB_ROOT_USERNAME" \
  -e "CREATE DATABASE \`$D\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; GRANT ALL PRIVILEGES ON \`$D\`.* TO 'cake'@'%';"
MYSQL_PWD="$DB_PASSWORD" mysql -h db -u cake --force "$D" < plugins/Usermgmt/usermgmt-5.0.1.sql
scripts/test-db/provision-test-db.sh "$D"
XDEBUG_MODE=off DB_TEST_DATABASE="$D" vendor/bin/phpunit plugins/LanguageDictionary/tests
XDEBUG_MODE=off DB_TEST_DATABASE="$D" vendor/bin/phpunit
MYSQL_PWD="$DB_ROOT_PASSWORD" mysql -h "$DB_ROOT_HOST" -u "$DB_ROOT_USERNAME" \
  -e "DROP DATABASE \`$D\`; REVOKE ALL PRIVILEGES ON \`$D\`.* FROM 'cake'@'%';"
```
