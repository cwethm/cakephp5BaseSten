#!/usr/bin/env bash
# Provision an existing MySQL test database so the LanguageDictionary suite can run on it.
# Usage: scripts/test-db/provision-test-db.sh [database]   (default: $DB_TEST_DATABASE or cakephp_test)
# Idempotent. Never creates or drops databases; the caller owns the database lifecycle.
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
cd "${ROOT_DIR}"

TARGET_DB="${1:-${DB_TEST_DATABASE:-cakephp_test}}"

if [[ ! "${TARGET_DB}" =~ ^[A-Za-z0-9_]+$ ]]; then
  echo "Invalid database name: ${TARGET_DB}" >&2
  exit 2
fi
if [ "${TARGET_DB}" = "${DB_DATABASE:-cakephp_app}" ]; then
  echo "Refusing to provision the application database ${TARGET_DB} as a test database." >&2
  exit 2
fi

export DB_TEST_DATABASE="${TARGET_DB}"
unset DATABASE_TEST_URL

mysql_test() {
  MYSQL_PWD="${DB_PASSWORD:-cake}" mysql -h"${DB_HOST:-db}" -P"${DB_PORT:-3306}" -u"${DB_USERNAME:-cake}" -N -B "${TARGET_DB}" "$@"
}

echo "==> Provisioning test database ${TARGET_DB}"

# Application migrations first: tests/bootstrap.php drops every table when they are not recorded.
bin/cake migrations migrate -c test --no-lock

# The app migration already creates the Phase 1 language columns, so the plugin's Phase 1
# migrations (which ALTER a legacy languages table) are recorded rather than executed.
native_name=$(mysql_test -e "SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='languages' AND column_name='native_name';")
phase1_recorded=$(mysql_test -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name='language_dictionary_phinxlog';")
if [ "${phase1_recorded}" = "1" ]; then
  phase1_recorded=$(mysql_test -e "SELECT COUNT(*) FROM language_dictionary_phinxlog WHERE version=20260614090006;")
fi
if [ "${native_name}" = "1" ] && [ "${phase1_recorded}" = "0" ]; then
  bin/cake migrations mark_migrated -p LanguageDictionary -c test --target 20260614090006
fi
bin/cake migrations migrate -p LanguageDictionary -c test --no-lock

# DigitalAssetManager has no migrations; LanguageDictionary editors contain these tables.
mysql_test <<'SQL'
CREATE TABLE IF NOT EXISTS assets (
  id INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY,
  asset_type_id INTEGER NOT NULL DEFAULT 1,
  name VARCHAR(255) NOT NULL,
  user_id INTEGER NOT NULL DEFAULT 1,
  created DATETIME NULL,
  modified DATETIME NULL
);
CREATE TABLE IF NOT EXISTS attachments (
  id INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY,
  asset_id INTEGER NOT NULL,
  model VARCHAR(255) NOT NULL,
  foreign_key INTEGER NOT NULL,
  type VARCHAR(100) NULL,
  active TINYINT(1) NULL DEFAULT 1,
  created DATETIME NULL,
  modified DATETIME NULL
);
SQL

echo "==> Test database ${TARGET_DB} provisioned"
