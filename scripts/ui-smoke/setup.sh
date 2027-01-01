#!/usr/bin/env bash
set -euo pipefail

# DATABASE_URL and DATABASE_TEST_URL override DB_DATABASE in config/app_local.php, so either one would send
# this run to a database other than the one selected here.
if [[ -n "${DATABASE_URL:-}" || -n "${DATABASE_TEST_URL:-}" ]]; then
  echo "Refusing to run with DATABASE_URL or DATABASE_TEST_URL set; they override the selected database. Unset them first." >&2
  exit 2
fi

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ROOT_DIR="$(cd "${SCRIPT_DIR}/../.." && pwd)"
ENV_FILE="${SCRIPT_DIR}/.ui-smoke.env"

ISOLATED="${UI_SMOKE_ISOLATED:-0}"
if [[ -n "${LD_ISOLATED_ROOT:-}" ]]; then
  ISOLATED=1
fi
for argument in "$@"; do
  if [[ "${argument}" == "--isolated" ]]; then
    ISOLATED=1
  fi
done

MODE="full"
if [[ "${ISOLATED}" == 1 ]]; then
  if [[ -z "${LD_ISOLATED_ROOT:-}" ]]; then
    echo "Isolated smoke setup requires a private runner context." >&2
    exit 2
  fi
  for argument in "$@"; do
    case "${argument}" in
      --isolated) ;;
      --reset-only) MODE=reset-only ;;
      *) echo "Unsupported isolated smoke setup argument." >&2; exit 2 ;;
    esac
  done
  source "${ROOT_DIR}/scripts/test-db/run-isolated-gates.sh"
  isolated_context browser
  export UI_SMOKE_ISOLATED=1
  SMOKE_DB="${DB_DATABASE}"
  BASE_URL="${UI_SMOKE_BASE_URL:-}"
  SMOKE_LOGIN_USER="${UI_SMOKE_LOGIN_USER:-}"
  SMOKE_LOGIN_PASSWORD="${UI_SMOKE_LOGIN_PASSWORD:-}"
  if [[ "${BASE_URL}" != http://127.0.0.1:8765 && "${BASE_URL}" != http://127.0.0.1:8766 ]] ||
     [[ -z "${SMOKE_LOGIN_USER}" || -z "${SMOKE_LOGIN_PASSWORD}" || -L "${ENV_FILE}" ]] ||
     [[ -e "${ENV_FILE}" && ( ! -f "${ENV_FILE}" || ! -O "${ENV_FILE}" ) ]]; then
    echo "Invalid isolated smoke environment." >&2
    exit 2
  fi
elif [[ "${1:-}" == "--reset-only" ]]; then
  MODE="reset-only"
fi

APP_ENV_VALUE="${APP_ENV:-smoke}"
if [[ "${APP_ENV_VALUE}" == "production" ]]; then
  echo "Refusing to run UI smoke setup with APP_ENV=production." >&2
  exit 1
fi

if [[ "${ISOLATED}" != 1 ]]; then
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
fi

cd "${ROOT_DIR}"
DB_DATABASE="${SMOKE_DB}" DB_TEST_DATABASE="${SMOKE_DB}" APP_ENV="smoke" php <<'PHP'
<?php
declare(strict_types=1);

require 'vendor/autoload.php';
require 'config/bootstrap.php';

use Cake\Datasource\ConnectionManager;

$isolated = getenv('UI_SMOKE_ISOLATED') === '1';
if ($isolated && !defined('LD_ISOLATED_DB_VERIFIED')) {
    fwrite(STDERR, "Isolated smoke bootstrap did not verify the database.\n");
    exit(2);
}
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

    $lookupIds = [];
    if ($isolated) {
        foreach ([
            'entry_types' => ['entry_type_id', 'word'],
            'workflow_statuses' => ['workflow_status_id', 'draft'],
            'visibility_statuses' => ['visibility_status_id', 'internal'],
        ] as $table => [$column, $code]) {
            if (!isset($existingTables[$table])
                || !$connection->execute("SELECT id FROM {$table} WHERE id = 1 AND code = ?", [$code])->fetch('assoc')
            ) {
                throw new RuntimeException('Missing isolated smoke lookup: ' . $table);
            }
            $lookupIds[$column] = 1;
        }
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
    ] + $lookupIds);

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

if [[ "${ISOLATED}" == 1 ]]; then
  (
    umask 077
    printf 'UI_SMOKE_DB=%q\nUI_SMOKE_BASE_URL=%q\n' "${SMOKE_DB}" "${BASE_URL}"
    printf 'UI_SMOKE_LOGIN_USER=%q\nUI_SMOKE_LOGIN_PASSWORD=%q\n' "${SMOKE_LOGIN_USER}" "${SMOKE_LOGIN_PASSWORD}"
    printf 'LEXICAL_ENTRY_ID=900001\nFORM_ID=900001\nFORM_TWO_ID=900002\n'
    printf 'REPRESENTATION_ID=900001\nPROPERTY_ASSIGNMENT_ID=900001\n'
  ) > "${ENV_FILE}"
else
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
fi

echo "UI smoke setup complete for database ${SMOKE_DB}."
