# Amendment S-SEC isolated test setup v1, revision 1

Status: **proposal; administrator provisioning, implementation, and execution require approval**.
Branch `ai_team_digging1dec2426`, reviewed HEAD `5557aa8e00ec2fd2e662b73fd6ba6243386c0f89`.
This is separate from R02 and the previously approved S-SEC test amendment. Preserve the existing
uncommitted three-file formatting patch. This document does not approve any setup or code change.

## 1. Goal and boundaries

Run the S-SEC affected tests and gates using disposable MySQL databases, an account without global
privileges, an isolated copy of the application, and browser port 8766. No root credentials are
available to the runner. Do not copy data or schema from `cakephp_app`, access shared test databases,
touch the live port 8765, install dependencies, alter production migrations, or restart a live server.
The existing dependency installation is copied, not installed or updated.

The prior G10/G11 comparison used original-base file snapshots under the current checkout's
bootstrap and dependencies. Its no-new-findings result is not a full clean gate and its baseline
autoload/path context was not fully isolated. Keep that qualification until a new comparison has
actually verified equivalent settings, dependencies and isolated baseline/current contexts.

## 2. Administrator-only prerequisites

After separate approval, a trusted administrator:

1. Selects a fresh, recorded lowercase hexadecimal run ID, validates the names below are absent, and
   creates each database without `IF NOT EXISTS`, using `utf8mb4`. Stop on any collision; never adopt
   an existing database. Record the MySQL server identity, exact names and creation results.
   - `ld_ssec_unit_<runid>`: affected PHPUnit tests, G1 and G4.
   - `ld_ssec_seed_<runid>`: synthetic, read-only browser seed after initialization.
   - `ld_browser_<runid>`: disposable G12 target.
2. Creates a fresh, run-specific non-root test account, restricted to the actual connecting host.
   Grant database-scoped privileges needed by the R01 migrator, fixtures, and browser writes on the
   unit and browser databases; grant only `SELECT` on the seed database after the object inventory
   in section 3. Grant no `TRIGGER`, `SHOW VIEW`, `LOCK TABLES`, global privileges, roles or access to other
   databases. Escape `_` and `%` in database grant patterns so the grants match only the exact
   recorded databases, and verify effective grants and roles.
3. Creates a separate temporary non-root seed-builder account, restricted to the actual connecting
   host and to schema/data privileges on the seed database only. It has no access to the unit,
   browser or shared databases. The builder is needed to initialize the seed without giving the test
   account seed-write privileges. The administrator removes this account after seed initialization
   and verifies the seed has no other writer before dumping.
4. Provides a task-owned network namespace or equivalent isolated runtime whose loopback is not the
   live server's loopback, with access only to the approved MySQL endpoint and its own loopback.
   The test process must run as non-root inside it, without needing elevation. Verify namespace
   identity and routes before any run; if this capability is unavailable, G4 is blocked. The
   administrator must record and later remove only the task-owned network resources.
5. Supplies the two account credentials through an approved private channel, not command arguments,
   URLs, logs, tracked files or chat. Supplies the approved DB host, connection port, server UUID,
   server-reported port, exact MySQL `CURRENT_USER()` account/host values, and authorized database
   names without disclosing passwords. The runner must not inherit `DB_ROOT_*`, root option files,
   or implicit MySQL client defaults.
6. After the run, independently drops only the exact three recorded databases and task accounts, on
   the recorded server. If ownership or identity cannot be proved, stop and report instead. Verify
   removal and absence of task grants; never use wildcard database or account cleanup.

Database-scoped `ALL` can include database-level destructive privileges; if used, it is limited to
the exact disposable database patterns and the account lifetime. Test effective access rather than
assuming a grant is limited. The administrator, not this task, performs the privileged operations.
If the environment cannot enforce the stated scope, this proposal is blocked.

## 3. Exact schema and fixture inputs

All inputs below are repository-local and synthetic. No live database dump, schema export or rows
are used. Both the unit and seed databases start empty:

1. Import `plugins/Usermgmt/usermgmt-5.0.1.sql` into the exact target using its restricted account.
   The file defines the Usermgmt tables and sample settings/users/groups. Do not use `mysql --force`:
   any SQL error stops setup. In the seed database replace the sample login password with a
   task-generated secret hashed using the application's `password_hash`-compatible mechanism;
   pass the secret privately and never print it. The browser fixture receives the same secret
   privately via its environment. Do not change any shared account or user.
2. Run the existing `scripts/test-db/provision-test-db.sh` against that target after the checks in
   section 4. Its source inputs are `config/Migrations/20260614120000_CreateLanguageDictionaryPhase2CoreTables.php`,
   `plugins/LanguageDictionary/config/Migrations/20260614143000_AddEditorGraphSlice1.php`,
   `plugins/LanguageDictionary/config/Migrations/20261225100000_CreateFormRepresentationWrites.php`,
   other pending repository app/plugin migrations, and the script's `assets`/`attachments` DDL.
   Record migration status and table checks. Provision unit as the test account and seed as the
   seed-builder; do not run migrations against the browser until its approved seed is imported.
3. Seed the seed database using the first records in the repository fixtures
   `plugins/LanguageDictionary/tests/Fixture/LanguagesFixture.php`,
   `EntryTypesFixture.php`, `PartsOfSpeechFixture.php`, `WorkflowStatusesFixture.php`,
   `VisibilityStatusesFixture.php`, and `RepresentationTypesFixture.php`, each with ID 1.
   Use their recorded field values, not application data. The seed contains no editor records
   with IDs 900001, 900002, 910001 or 910002 before browser setup.
4. After the administrator verifies the actual seed objects as described below, root-free G12
   dumps **only** the seed database into the empty browser target. Existing
   `scripts/ui-smoke/setup.sh` supplies the synthetic lexical entry, two forms, representation,
   property assignment and two form roles at those IDs. In the new isolated mode, its lexical
   entry insertion must also supply `entry_type_id=1`, `workflow_status_id=1` and
   `visibility_status_id=1`: the app migration makes these columns non-null and the current
   smoke insertion omits them. The lookup rows in step 3 provide their values. Preserve the
   legacy path's existing behavior.

Required preflight tables include all tables in the Usermgmt SQL file, particularly `users`,
`user_groups`, `user_group_permissions`, `user_settings`, `user_details`, `login_tokens` and
`user_activities`; `languages`, `entry_types`, `parts_of_speech`, `workflow_statuses`,
`visibility_statuses`, `lexical_entries`, `forms`, `form_roles`, `form_representations`,
`representation_types`, `form_property_assignments`, `form_relations`,
`form_representation_writes`, `assets`, `attachments`, `phinxlog` and
`language_dictionary_phinxlog`. Validate the needed columns, keys, records, login permissions,
and migration versions, not just table names. The isolated browser self-check and complete G12
remain the proof that this seed is sufficient; it has **not** been run or verified.

### Fixed input review and seed object gate

The fixed SQL import `plugins/Usermgmt/usermgmt-5.0.1.sql` at the reviewed HEAD has SHA-256
`c8fc81bb8ffc003b3c24b71c1ee79dbfb59bf9c1092efe645c7eb2851817dd6a`. A read-only review found
18 `CREATE TABLE IF NOT EXISTS` statements and 7 `INSERT INTO` statements, with no `USE`,
database-qualified identifiers, database/user creation, `DEFINER`, global operations, executable
comments, file-loading SQL or mysql client commands such as `source`, `\\.`, or `system`.
Its sample password hash is not an approved browser credential; replace it as described above.

The other fixed SQL-generating inputs are `scripts/test-db/provision-test-db.sh`,
`scripts/ui-smoke/setup.sh`, the one app migration and eight LanguageDictionary migrations listed
by `git ls-files 'config/Migrations/*.php' 'plugins/LanguageDictionary/config/Migrations/*.php'`
at the reviewed HEAD. Review of their SQL/DDL found unqualified target tables; the provisioner
also reads `information_schema.columns` and `information_schema.tables` for the *current target*
and setup uses session-scoped `FOREIGN_KEY_CHECKS`. These are metadata/session operations, not
permission to access other databases. R01's marked migrations are not executed. The reviewed
checksums are:

```
c8fc81bb8ffc003b3c24b71c1ee79dbfb59bf9c1092efe645c7eb2851817dd6a  plugins/Usermgmt/usermgmt-5.0.1.sql
ed0afc7a306440b7cd39bc2fd0802cf3b7061e3f049a72adb8a44837a004e333  scripts/test-db/provision-test-db.sh
7c37d9e1a8733599f8afd5a149893cf03a651f05266aaf1e3946f74797362752  scripts/ui-smoke/setup.sh
abbd06228e203351e3527c99c17917575c0061800c239197bd98e20e06215f3a  sorted migration sha256sum listing
```

Recompute the migration listing hash with
`git ls-files 'config/Migrations/*.php' 'plugins/LanguageDictionary/config/Migrations/*.php' | LC_ALL=C sort | xargs sha256sum | sha256sum`.
Before any import or migration, review the **actual final copies** of these fixed inputs, including
the allowlisted setup changes and new seed script, for `USE`, cross-database references, `DEFINER`,
global operations and client file-loading commands. Record their hashes and review results. Any
unexpected change, newly included migration, or unsafe command blocks execution; this is a review
of these named inputs, not a generic SQL sanitizer.

The seed database does not exist yet, so its actual objects have **not** been inspected. Before
granting/using read access, the administrator must inspect the exact seed schema with an account
able to see all its objects and attest the complete table/view, trigger, routine and event inventory
and cross-schema references. Require only base tables, no views, triggers, routines, events,
`DEFINER` objects or cross-schema references; stop if anything else exists. Do not rely on the
test account's limited metadata visibility to prove absence. Verify the seed-builder is gone and
there are no remaining seed writers during the dump: several imported Usermgmt tables are MyISAM,
so `--single-transaction` alone does not provide a consistent snapshot.

For the installed MariaDB dump client, use `--no-defaults --protocol=TCP --skip-triggers
--skip-events --skip-routines --skip-lock-tables --skip-add-locks --skip-disable-keys
--single-transaction --no-tablespaces`, explicit approved host/port/user and the exact seed name.
The installed client's `--help` accepted these options; no dump has been run. `TRIGGER` is a
write-capable privilege and must not be granted to the reader. With the verified base-table-only
inventory and these options, `SELECT` is the proposed minimum source grant. Verify it works with
the actual server/client configuration; if extra privileges or a different client are required,
stop for review rather than silently granting them. Capture the generated dump privately and
review that exact output before import for database selection, cross-schema targets, definers,
global operations and client file-loading commands; document any client-generated versioned
session statements. Import only into the validated empty browser target and stop on SQL errors.
No generic sanitizer or dump from a shared database is authorized.

R01 deliberately records plugin Phase 1 migrations `20260614090001` through `20260614090006`
without executing them when `languages.native_name` already exists. This avoids the duplicate
column but does **not** create `language_varieties` or `orthographies` and does not apply the
Phase 1 seed. The current representation controller catches failures for those optional lists.
This setup must report the missing tables; it must not claim Phase 1 coverage or silently create
them. Resolving that migration overlap, SQLite/CI provisioning, and R02 are outside this amendment.
The legacy `config/schema/sten5cakephp-2.sql` is not an input: R01 documented incompatible
legacy non-null columns in that path.

## 4. Effective-connection and subprocess safeguards

- Require explicit nonempty host, port, account, server UUID and exact approved database names;
  forbid production/shared names, duplicates, malformed names, URLs and fallback defaults. Remove
  `DATABASE_URL`, `DATABASE_TEST_URL`, `DB_ROOT_*`, inherited MySQL option-file settings and
  credentials before invoking children. Use the approved account through the environment or a
  private mode-0600 option file; never expose a password in argv or output.
- Use `mysql` and `mysqldump` with `--no-defaults` as the first option, explicit TCP host/port,
  user and database, and appropriate transport verification for the environment. Import the
  checked-in SQL only into the validated target; dump only seed; import only browser. Verify
  identity on a separate read-only connection immediately before each import/dump and stop on
  failure. Database grants enforce the boundary even if a command is misconfigured.
- For Cake CLI provisioning, PHPUnit and each dynamic browser request, verify **after configuration
  loading** the resolved `default` and `test` host, port, database and configured user, then
  connect and check `SELECT DATABASE(), CURRENT_USER(), @@server_uuid, @@port`. Compare with the
  approved target/account/server identity without printing secrets. For PHPUnit, repeat after
  `ConnectionHelper::addTestAliases()` and before `Migrator::run()`. Fail closed on missing values,
  unexpected aliases, different databases/accounts/servers, unavailable privileges, or URL overrides.
- Implement the guard in a task-owned checkout only: inject its explicit require immediately after
  `ConnectionManager::setConfig()` in that checkout's `config/bootstrap.php`; inject the post-alias
  check in that checkout's `tests/bootstrap.php` before migration. No such changes go into the
  application checkout. Record and report these safety-only instrumentation diffs and qualify
  runtime results accordingly. Verify all real entry points pass through the guard before startup;
  if they cannot, do not run the gates.
- A resolved Cake host string is not proof of server identity; require the server UUID and account
  results as well. Validate all grant scopes, including inherited roles, before writes. Do not
  expose connection objects, DSNs or exception messages containing credentials in logs.

## 5. Runtime and resource isolation

Before any PHP bootstrap, provisioning, server startup or test:

- Create a private mode-0700 task directory and ledger in the session workspace. Create an isolated
  checkout from the reviewed HEAD plus the exact approved tracked patch and explicitly allowlisted
  new files. Copy the installed `vendor/` and `node_modules/` into it, without installation; reject
  dependency symlinks resolving outside the copy. Verify dependency hashes and Composer autoload
  paths against the intended copy. Never symlink writable app, vendor or node directories to the
  shared checkout. Verify patch hashes and record the instrumentation differences in section 4.
- `config/paths.php` derives `TMP`, `CACHE` and `LOGS` from `ROOT`; verify their canonical paths are
  inside that checkout. Give the PHP CLI and web server a task-owned session save path and verify
  `session.save_path` in each actual runtime. Set and verify task-owned `TMPDIR`, `HOME`, XDG cache
  and config directories, generated smoke environment path, PHPUnit cache and Playwright output,
  traces and reports. The installed browser binary may be read from its existing cache; browser
  writable state must be task-owned. Fail before starting if any destination escapes the task root.
  Do not overwrite or restore the shared `.ui-smoke.env`.
- Port 8766 must be free immediately before startup. Playwright must not reuse an existing server.
  Restrict the test browser to the intended loopback origin, including redirects and service-worker
  traffic, with a verified enforcement mechanism; if this cannot be established, stop. In
  particular, do not follow a generated link to port 8765 or an external host.
- `tests/TestCase/ApplicationTest.php::testServePortIsFreeOrServedByThisApp` tries to bind port
  8765 and, if occupied, fetches from it. Therefore G4 **must not run in the live network namespace**.
  Run it unchanged only in the independently verified task namespace, where its 8765 is a different
  loopback socket. A port check on the shared namespace or an assertion skip is not acceptable.
  The layout loads Bootstrap Icons CSS, Toastify CSS and Toastify JS from a CDN. Local Bootstrap
  and jQuery are present; `ModalBinding.js` checks for `window.Toastify`, but
  `DOMMutationBinder.js` and `webroot/js/_core/toast-manager.js` also contain unguarded Toastify
  calls. No browser spec directly asserts Toastify. Static inspection does not establish whether
  the unchanged G12 paths execute those calls when the CDN is blocked. **G12 is blocked pending
  a separately approved isolated run that demonstrates the unchanged suite works with CDN traffic
  denied.** Do not fetch, stub or replace CDN assets, alter assertions, or claim a pass based on
  inspection. If the unchanged suite fails under that policy, report G12 blocked.
- Ledger every created database/account, exact file/directory, listener and owned process identity.
  Cleanup removes only recorded task-owned paths and never sweeps shared caches, directories or
  listeners. Verify a process's PID **and** start time, executable, parent/ownership and expected
  task command immediately before signaling; use an OS process handle such as a pidfd where
  available to avoid PID reuse races. A PID alone is not authority. If identity cannot be proven,
  do not signal; report the remaining resource. Do not kill by process name or port.

## 6. Frozen implementation allowlist and tests

After separate approval, only these repository files may change for this setup:

| File | Bounded change |
|---|---|
| `scripts/browser/run-browser.sh` | Add explicit pre-provisioned non-root mode; validate and use the exact seed/browser names; no creation, grant, root command or DB drop in that mode; use task-owned report/env paths. Preserve existing default mode. |
| `scripts/ui-smoke/setup.sh` | Explicit isolated mode with required source/target and task-owned env output, no fallback; add the three required lookup IDs only in this mode. Preserve default behavior. |
| `playwright.config.js` | Support validated task-owned browser artifact and session paths and the fixed 8766 server in isolated mode; never reuse an existing listener. |
| `scripts/test-db/run-isolated-gates.sh` | New bounded workspace/ledger and non-root lifecycle orchestration; never create/drop databases or grant privileges. |
| `scripts/test-db/verify-isolated-context.php` | New redacted Cake configuration, server identity, alias and filesystem guard. |
| `scripts/test-db/seed-isolated-browser.php` | New deterministic fixture/credential seed, restricted to the approved seed database. |
| `tests/TestCase/Infrastructure/IsolatedConnectionGuardTest.php` | New focused effective-config/alias/identity guard tests. |
| `tests/TestCase/Infrastructure/IsolatedRunnerTest.php` | New focused runner and resource-identity tests. |
| `tests/TestCase/Infrastructure/IsolatedSeedTest.php` | New focused seed and smoke compatibility tests. |

This amendment document is the only file created now. The separately approved changes to
`tests/TestCase/Controller/SecurityHardeningTest.php` and
`plugins/LanguageDictionary/tests/TestCase/Controller/SecurityTitleTest.php` remain a distinct
S-SEC scope, not setup-runner changes. No other repository files, tests, assertions, migrations,
dependencies or approved historical planning documents may change without further approval.

Tests must demonstrate, at minimum: occupied port is rejected without contacting or stopping its
listener; absent, malformed, equal, shared, production or wrong-server targets are rejected before
any write; conflicting URL overrides and unexpected Cake aliases/accounts are rejected; secret
values never appear in output; missing seed tables/rows or setup errors fail explicitly; no root or
fallback invocation occurs; generated files stay in the task directory; success, failure and
interrupt cleanup affect only ledger-owned resources; foreign/stale/reused PIDs are never signaled;
the G4 network namespace is independent of the live loopback; external/browser redirect traffic
is contained; and the original smoke mode remains unchanged. Use task-owned fake
processes/ports/databases for negative tests, not the live server or shared databases. Add a
positive synthetic-seed/self-check test without weakening existing G12 assertions.

### Independent red tests and coverage map

The initial red tests cannot use the root `phpunit.xml.dist` bootstrap: `tests/bootstrap.php`
loads application configuration and runs `Migrator`. The three named setup test files must extend
plain `PHPUnit\\Framework\\TestCase`, not Cake's test case or fixture extension, and must not load
`config/bootstrap.php`, the root PHPUnit configuration, or the new guard as a prerequisite.
In an already-created private checkout with **no live database route or usable root credentials**,
run them directly with the installed runner:

```
vendor/bin/phpunit --no-configuration --no-extensions --no-coverage --no-logging \
  --do-not-cache-result --bootstrap vendor/autoload.php \
  tests/TestCase/Infrastructure/IsolatedConnectionGuardTest.php \
  tests/TestCase/Infrastructure/IsolatedRunnerTest.php \
  tests/TestCase/Infrastructure/IsolatedSeedTest.php
```

`vendor/autoload.php` must first be verified to resolve inside the private copy and not include the
application bootstrap. Use only in-memory inputs, temporary local files, verified task-owned
loopback listeners and deterministic fakes. Before exercising the old shell entry point, copy it
to a disposable fixture tree, remove all real credentials, deny database/network access, and
replace every external command it could invoke with audited task-owned fakes. Verify the script
cannot bypass those fakes; if that cannot be proven, do not execute the old entry point. The red
run must report the expected missing behavior, not a bootstrap error, database connection failure,
skip, or arbitrary missing-file failure. Real connection and seed integration checks run only after
the guard and administrator prerequisites exist.

| Test file | Required criteria |
|---|---|
| `IsolatedConnectionGuardTest.php` | Explicit target validation; Cake resolved-config and post-alias cases via injected fakes; wrong host/account/server/database and URL overrides; redacted errors; no fallback. |
| `IsolatedRunnerTest.php` | Occupied-port refusal; no root/production subprocess; owned-path confinement; success/failure/interrupt cleanup; PID reuse and foreign-process refusal; separate loopback and external-traffic enforcement. |
| `IsolatedSeedTest.php` | Fixed-input review and inventory rejection; no-trigger/no-lock dump command and seed-only target; missing tables/lookup rows fail; required synthetic lexical-entry IDs; original smoke mode remains unchanged. |

After isolated prerequisites are met, add real, non-destructive integration checks against the
task-owned databases and an unchanged browser self-check. Record the **complete repository patch**,
including added files, plus the complete private-checkout instrumentation diff and their hashes;
do not report only a diffstat. Preserve the existing S-SEC security assertions.

## 7. Gates, evidence and stop conditions

1. First run the independent setup tests red against the safely isolated unchanged harness as
   described above, then implement only the allowlist and make them green. Document the complete
   patch and instrumentation differences. Database/browser validation requires the administrator
   prerequisites and isolation checks.
2. Run affected S-SEC tests and whole-slice G10/G11 against `cf49669e`. Compare all changed PHP
   files, including new tests, with identical commands, config and copied dependencies; report
   no-new-findings separately from full-gate status and retain any remaining baseline qualification.
3. If comparisons are valid and no new findings arise, run G1, G4, JS and G12 unchanged. G12 must
   report a nonzero test count. Any failure, missing capability, changed connection, unverified
   seed, unexpected file, or failed cleanup stops the run; do not weaken tests or fall back.
4. Record exact commands, counts, isolated targets and cleanup results without credentials.
   Confirm `.ui-smoke.env` and the live checkout patch remain unchanged, and 8766 is released.
   Administrator cleanup is complete only after the recorded databases/accounts are confirmed gone.
   Stop uncommitted for exact-patch review; no commit, push or deployment is authorized.
