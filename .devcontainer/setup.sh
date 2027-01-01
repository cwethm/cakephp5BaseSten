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

ROOT_DB_HOST="${DB_ROOT_HOST:-${DB_HOST:-db}}"
ROOT_DB_PORT="${DB_ROOT_PORT:-${DB_PORT:-3306}}"
ROOT_DB_USERNAME="${DB_ROOT_USERNAME:-root}"
ROOT_DB_PASSWORD="${DB_ROOT_PASSWORD:-root}"

mysql_cmd() {
  mysql -h"${DB_HOST:-db}" -P"${DB_PORT:-3306}" -u"${DB_USERNAME:-cake}" -p"${DB_PASSWORD:-cake}" "$@"
}

root_mysql_cmd() {
  mysql -h"${ROOT_DB_HOST}" -P"${ROOT_DB_PORT}" -u"${ROOT_DB_USERNAME}" -p"${ROOT_DB_PASSWORD}" "$@"
}

ensure_usermgmt_schema() {
  local database_name="$1"

  echo "==> Checking Usermgmt schema in ${database_name}"
  local user_settings_exists
  user_settings_exists=$(mysql_cmd -sse "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='${database_name}' AND table_name='user_settings';" 2>/dev/null || echo "0")

  if [ "${user_settings_exists}" = "0" ] && [ -f "${USERMGMT_SCHEMA_FILE}" ]; then
    echo "==> user_settings missing, importing Usermgmt schema into ${database_name}"
    mysql_cmd --force "${database_name}" < "${USERMGMT_SCHEMA_FILE}"

    user_settings_exists=$(mysql_cmd -sse "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='${database_name}' AND table_name='user_settings';" 2>/dev/null || echo "0")
    if [ "${user_settings_exists}" = "0" ]; then
      echo "==> Usermgmt schema import did not create user_settings in ${database_name}"
      exit 1
    fi

    echo "==> Usermgmt schema imported into ${database_name}"
  else
    echo "==> Usermgmt schema present (or SQL file missing), skipping import"
  fi
}

echo "==> Waiting for MySQL"
for i in $(seq 1 40); do
  if mysqladmin ping -h"${DB_HOST:-db}" -P"${DB_PORT:-3306}" -u"${DB_USERNAME:-cake}" -p"${DB_PASSWORD:-cake}" --silent; then
    break
  fi
  sleep 3
done

echo "==> Ensuring test database exists"
root_mysql_cmd \
  -e "CREATE DATABASE IF NOT EXISTS \`${DB_TEST_DATABASE:-cakephp_test}\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; GRANT ALL PRIVILEGES ON \`${DB_TEST_DATABASE:-cakephp_test}\`.* TO '${DB_USERNAME:-cake}'@'%'; FLUSH PRIVILEGES;"

echo "==> Importing schema into ${DB_DATABASE:-cakephp_app}"
SCHEMA_FILE="config/schema/sten5cakephp-2.sql"
USERMGMT_SCHEMA_FILE="plugins/Usermgmt/usermgmt-5.0.1.sql"
TABLE_COUNT=$(mysql_cmd \
  -sse "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='${DB_DATABASE:-cakephp_app}';" 2>/dev/null || echo "0")
if [ "${TABLE_COUNT}" = "0" ] && [ -f "${SCHEMA_FILE}" ]; then
  mysql_cmd \
    "${DB_DATABASE:-cakephp_app}" < "${SCHEMA_FILE}"
  echo "==> Schema imported successfully"
else
  echo "==> Schema already present, skipping import"
fi

ensure_usermgmt_schema "${DB_DATABASE:-cakephp_app}"
ensure_usermgmt_schema "${DB_TEST_DATABASE:-cakephp_test}"

bash scripts/test-db/provision-test-db.sh "${DB_TEST_DATABASE:-cakephp_test}"

npx --no-install playwright install --with-deps chromium || echo "==> Playwright Chromium install skipped (run npm ci first)"

echo "==> Setup complete"
echo "Run:"
echo "  composer run serve"
echo "  composer run test"
