#!/usr/bin/env bash
set -euo pipefail

echo "==> Starting Codespaces setup"

if [ ! -f composer.json ]; then
  echo "No composer.json found. This quickstart is meant to be merged into a CakePHP app repo."
  echo "Create the app first with: composer create-project cakephp/app ."
  exit 1
fi

echo "==> Installing Composer dependencies"
composer install --no-interaction

echo "==> Preparing writable directories"
mkdir -p logs tmp tmp/cache/models tmp/cache/persistent tmp/cache/views tmp/sessions
chmod -R 775 logs tmp || true

echo "==> Waiting for MySQL"
for i in $(seq 1 40); do
  if mysqladmin ping -h"${DB_HOST:-db}" -P"${DB_PORT:-3306}" -u"${DB_USERNAME:-cake}" -p"${DB_PASSWORD:-cake}" --silent; then
    break
  fi
  sleep 2
done

echo "==> Ensuring test database exists"
TEST_DB="${DB_TEST_DATABASE:-cakephp_test}"
CREATE_TEST_DB_SQL="CREATE DATABASE IF NOT EXISTS \`${TEST_DB}\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

if mysql -h"${DB_HOST:-db}" -P"${DB_PORT:-3306}" -u"${DB_USERNAME:-cake}" -p"${DB_PASSWORD:-cake}" -e "${CREATE_TEST_DB_SQL}"; then
  echo "==> Test database ensured as application user"
elif mysql -h"${DB_HOST:-db}" -P"${DB_PORT:-3306}" -u"${DB_ROOT_USERNAME:-root}" -p"${DB_ROOT_PASSWORD:-root}" -e "${CREATE_TEST_DB_SQL}"; then
  echo "==> Test database ensured using root fallback"
elif mysql -h"${DB_HOST:-db}" -P"${DB_PORT:-3306}" -u"${DB_USERNAME:-cake}" -p"${DB_PASSWORD:-cake}" "${TEST_DB}" -e "SELECT 1;" >/dev/null 2>&1; then
  echo "==> Test database already exists and is accessible; continuing"
else
  echo "ERROR: Unable to create or access test database '${TEST_DB}' with either application or root credentials." >&2
  echo "Set DB_ROOT_USERNAME/DB_ROOT_PASSWORD in .devcontainer/devcontainer.json if root credentials differ." >&2
  exit 1
fi

echo "==> Importing schema into ${DB_DATABASE:-cakephp_app}"
SCHEMA_FILE="config/schema/sten5cakephp-2.sql"
USERMGMT_SCHEMA_FILE="plugins/Usermgmt/usermgmt-5.0.1.sql"

import_usermgmt_schema() {
  local target_db="$1"

  if [ ! -f "${USERMGMT_SCHEMA_FILE}" ]; then
    echo "==> Usermgmt schema file missing, skipping import"
    return 0
  fi

  # The SQL file contains fixed-id inserts; --force makes reruns idempotent after partial imports.
  mysql --force -h"${DB_HOST:-db}" -P"${DB_PORT:-3306}" -u"${DB_USERNAME:-cake}" -p"${DB_PASSWORD:-cake}" \
    "${target_db}" < "${USERMGMT_SCHEMA_FILE}"

  local imported
  imported=$(mysql -h"${DB_HOST:-db}" -P"${DB_PORT:-3306}" -u"${DB_USERNAME:-cake}" -p"${DB_PASSWORD:-cake}" \
    -sse "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='${target_db}' AND table_name='user_settings';" 2>/dev/null || echo "0")

  if [ "${imported}" = "0" ]; then
    echo "ERROR: Usermgmt schema import did not create user_settings in ${target_db}" >&2
    exit 1
  fi
}

TABLE_COUNT=$(mysql -h"${DB_HOST:-db}" -P"${DB_PORT:-3306}" -u"${DB_USERNAME:-cake}" -p"${DB_PASSWORD:-cake}" \
  -sse "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='${DB_DATABASE:-cakephp_app}';" 2>/dev/null || echo "0")
if [ "${TABLE_COUNT}" = "0" ] && [ -f "${SCHEMA_FILE}" ]; then
  mysql -h"${DB_HOST:-db}" -P"${DB_PORT:-3306}" -u"${DB_USERNAME:-cake}" -p"${DB_PASSWORD:-cake}" \
    "${DB_DATABASE:-cakephp_app}" < "${SCHEMA_FILE}"
  echo "==> Schema imported successfully"
else
  echo "==> Schema already present, skipping import"
fi

echo "==> Checking Usermgmt schema in ${DB_DATABASE:-cakephp_app}"
USER_SETTINGS_EXISTS=$(mysql -h"${DB_HOST:-db}" -P"${DB_PORT:-3306}" -u"${DB_USERNAME:-cake}" -p"${DB_PASSWORD:-cake}" \
  -sse "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='${DB_DATABASE:-cakephp_app}' AND table_name='user_settings';" 2>/dev/null || echo "0")
if [ "${USER_SETTINGS_EXISTS}" = "0" ]; then
  echo "==> user_settings missing, importing Usermgmt schema into ${DB_DATABASE:-cakephp_app}"
  import_usermgmt_schema "${DB_DATABASE:-cakephp_app}"
  echo "==> Usermgmt schema imported into ${DB_DATABASE:-cakephp_app}"
else
  echo "==> Usermgmt schema present (or SQL file missing), skipping app import"
fi

echo "==> Checking Usermgmt schema in ${DB_TEST_DATABASE:-cakephp_test}"
TEST_USER_SETTINGS_EXISTS=$(mysql -h"${DB_HOST:-db}" -P"${DB_PORT:-3306}" -u"${DB_USERNAME:-cake}" -p"${DB_PASSWORD:-cake}" \
  -sse "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='${DB_TEST_DATABASE:-cakephp_test}' AND table_name='user_settings';" 2>/dev/null || echo "0")
if [ "${TEST_USER_SETTINGS_EXISTS}" = "0" ]; then
  echo "==> user_settings missing, importing Usermgmt schema into ${DB_TEST_DATABASE:-cakephp_test}"
  import_usermgmt_schema "${DB_TEST_DATABASE:-cakephp_test}"
  echo "==> Usermgmt schema imported into ${DB_TEST_DATABASE:-cakephp_test}"
else
  echo "==> Usermgmt schema present (or SQL file missing), skipping test import"
fi

echo "==> Setup complete"
echo "Run:"
echo "  composer run serve"
echo "  composer run test"
