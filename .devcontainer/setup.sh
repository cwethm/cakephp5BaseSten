#!/usr/bin/env bash
set -euo pipefail

echo "==> Starting Codespaces setup"

if [ ! -f composer.json ]; then
  echo "No composer.json found. This quickstart is meant to be merged into a CakePHP app repo."
  echo "Create the app first with: composer create-project cakephp/app ."
  exit 1
fi

echo "==> Installing Composer dependencies"
composer install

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
mysql -h"${DB_HOST:-db}" -P"${DB_PORT:-3306}" -u"${DB_USERNAME:-cake}" -p"${DB_PASSWORD:-cake}" \
  -e "CREATE DATABASE IF NOT EXISTS \`${DB_TEST_DATABASE:-cakephp_test}\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

echo "==> Importing schema into ${DB_DATABASE:-cakephp_app}"
SCHEMA_FILE="config/schema/sten5cakephp-2.sql"
TABLE_COUNT=$(mysql -h"${DB_HOST:-db}" -P"${DB_PORT:-3306}" -u"${DB_USERNAME:-cake}" -p"${DB_PASSWORD:-cake}" \
  -sse "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='${DB_DATABASE:-cakephp_app}';" 2>/dev/null || echo "0")
if [ "${TABLE_COUNT}" = "0" ] && [ -f "${SCHEMA_FILE}" ]; then
  mysql -h"${DB_HOST:-db}" -P"${DB_PORT:-3306}" -u"${DB_USERNAME:-cake}" -p"${DB_PASSWORD:-cake}" \
    "${DB_DATABASE:-cakephp_app}" < "${SCHEMA_FILE}"
  echo "==> Schema imported successfully"
else
  echo "==> Schema already present, skipping import"
fi

echo "==> Setup complete"
echo "Run:"
echo "  composer run serve"
echo "  composer run test"
