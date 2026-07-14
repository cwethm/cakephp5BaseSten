#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ROOT_DIR="$(cd "${SCRIPT_DIR}/../.." && pwd)"
ENV_FILE="${SCRIPT_DIR}/.ui-smoke.env"

MODE="full"
if [[ "${1:-}" == "--reset-only" ]]; then
  MODE="reset-only"
fi

APP_ENV_VALUE="${APP_ENV:-smoke}"
if [[ "${APP_ENV_VALUE}" == "production" ]]; then
  echo "Refusing to run UI smoke setup with APP_ENV=production." >&2
  exit 1
fi

DB_HOST="${DB_HOST:-127.0.0.1}"
DB_PORT="${DB_PORT:-3306}"
DB_USERNAME="${DB_USERNAME:-cake}"
DB_PASSWORD="${DB_PASSWORD:-cake}"
SOURCE_DB="${UI_SMOKE_SOURCE_DB:-cakephp_app}"
SMOKE_DB="${UI_SMOKE_DB:-scratch_repro}"
BASE_URL="${UI_SMOKE_BASE_URL:-http://127.0.0.1:8765}"
SMOKE_LOGIN_USER="${UI_SMOKE_LOGIN_USER:-admin}"
SMOKE_LOGIN_PASSWORD="${UI_SMOKE_LOGIN_PASSWORD:-123456}"

if [[ ! "${SOURCE_DB}" =~ ^[A-Za-z0-9_]+$ ]]; then
    echo "Invalid source database name: ${SOURCE_DB}" >&2
    exit 1
fi

if [[ ! "${SMOKE_DB}" =~ ^[A-Za-z0-9_]+$ ]]; then
    echo "Invalid smoke database name: ${SMOKE_DB}" >&2
    exit 1
fi

if [[ "${SOURCE_DB}" == "${SMOKE_DB}" ]]; then
    echo "UI_SMOKE_SOURCE_DB and UI_SMOKE_DB must differ for dedicated smoke DB safety." >&2
    exit 1
fi

if [[ "${MODE}" == "full" ]]; then
    MYSQL_PWD="${DB_PASSWORD}" mysql -h "${DB_HOST}" -P "${DB_PORT}" -u "${DB_USERNAME}" "${SMOKE_DB}" -e "SELECT 1;" >/dev/null

      MYSQL_PWD="${DB_PASSWORD}" mysqldump --single-transaction --no-tablespaces -h "${DB_HOST}" -P "${DB_PORT}" -u "${DB_USERNAME}" "${SOURCE_DB}" \
    | MYSQL_PWD="${DB_PASSWORD}" mysql -h "${DB_HOST}" -P "${DB_PORT}" -u "${DB_USERNAME}" "${SMOKE_DB}"
fi

cd "${ROOT_DIR}"
DB_DATABASE="${SMOKE_DB}" DB_TEST_DATABASE="${SMOKE_DB}" APP_ENV="smoke" php <<'PHP'
<?php
declare(strict_types=1);

require 'vendor/autoload.php';
require 'config/bootstrap.php';

use Cake\Datasource\ConnectionManager;

$connection = ConnectionManager::get('default');
    $schemaCollection = $connection->getSchemaCollection();
    $existingTables = array_flip($schemaCollection->listTables());

    $requiredTables = [
        'languages',
        'lexical_entries',
        'form_roles',
        'forms',
        'form_representations',
        'form_property_assignments',
    ];

    foreach ($requiredTables as $table) {
        if (!isset($existingTables[$table])) {
            throw new RuntimeException('Required table missing in smoke database: ' . $table);
        }
    }

    $languageStatement = $connection->execute('SELECT id FROM languages ORDER BY id ASC LIMIT 1');
    $languageRow = $languageStatement->fetch('assoc');
    $languageId = (int)($languageRow['id'] ?? 0);
    if ($languageId <= 0) {
        throw new RuntimeException('No languages row available in smoke database.');
    }

    $timestamp = '2026-01-01 00:00:00';

    $connection->execute('SET FOREIGN_KEY_CHECKS=0');
    $connection->execute('DELETE FROM form_property_assignments WHERE id IN (900001)');
    $connection->execute('DELETE FROM form_representations WHERE id IN (900001)');
    $connection->execute('DELETE FROM forms WHERE id IN (900001, 900002)');
    $connection->execute('DELETE FROM form_roles WHERE id IN (910001, 910002)');
    $connection->execute('DELETE FROM lexical_entries WHERE id IN (900001)');
    $connection->execute('SET FOREIGN_KEY_CHECKS=1');

    $connection->insert('form_roles', [
        'id' => 910001,
        'code' => 'smoke-source',
        'label' => 'Smoke Source Form',
    ]);

    $connection->insert('form_roles', [
        'id' => 910002,
        'code' => 'smoke-variant',
        'label' => 'Smoke Variant Form',
    ]);

    $connection->insert('lexical_entries', [
        'id' => 900001,
        'entry_type' => 'word',
        'name' => 'UI Smoke Entry',
        'translated' => null,
        'part_of_speech' => 'noun',
        'language_id' => $languageId,
        'tag_count' => 0,
        'created' => $timestamp,
        'modified' => $timestamp,
    ]);

    $connection->insert('forms', [
        'id' => 900001,
        'lexical_entry_id' => 900001,
        'language_id' => $languageId,
        'form_type' => 'LexicalForm',
        'written_representation' => 'UI Smoke Form One',
        'is_canonical' => 1,
        'order_index' => 1,
        'lock_version' => 1,
        'created' => $timestamp,
        'modified' => $timestamp,
    ]);

    $connection->insert('forms', [
        'id' => 900002,
        'lexical_entry_id' => 900001,
        'language_id' => $languageId,
        'form_type' => 'LexicalForm',
        'written_representation' => 'UI Smoke Form Two',
        'is_canonical' => 0,
        'order_index' => 2,
        'lock_version' => 1,
        'created' => $timestamp,
        'modified' => $timestamp,
    ]);

    $connection->insert('form_representations', [
        'id' => 900001,
        'form_id' => 900001,
        'representation' => 'UI Smoke Representation',
        'value' => 'UI Smoke Representation',
        'representation_type' => 'written',
        'is_preferred' => 1,
        'order_index' => 1,
        'lock_version' => 1,
        'created' => $timestamp,
        'modified' => $timestamp,
    ]);

    $connection->insert('form_property_assignments', [
        'id' => 900001,
        'form_id' => 900001,
        'property_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#number',
        'value_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#plural',
        'lock_version' => 1,
        'created' => $timestamp,
        'modified' => $timestamp,
    ]);
PHP

cat > "${ENV_FILE}" <<EOF
UI_SMOKE_DB=${SMOKE_DB}
UI_SMOKE_BASE_URL=${BASE_URL}
UI_SMOKE_LOGIN_USER=${SMOKE_LOGIN_USER}
UI_SMOKE_LOGIN_PASSWORD=${SMOKE_LOGIN_PASSWORD}
LEXICAL_ENTRY_ID=900001
FORM_ID=900001
FORM_TWO_ID=900002
REPRESENTATION_ID=900001
PROPERTY_ASSIGNMENT_ID=900001
EOF

echo "UI smoke setup complete for database ${SMOKE_DB}."
