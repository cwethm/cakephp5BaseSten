#!/usr/bin/env bash
# G12 browser gate: provisions an isolated ld_browser_* database, runs Playwright on 127.0.0.1:8766,
# and always drops the database, revokes the grant and restores .ui-smoke.env, even on failure.
# Usage: scripts/browser/run-browser.sh [extra playwright test args]
set -euo pipefail

# DATABASE_URL and DATABASE_TEST_URL override DB_DATABASE in config/app_local.php, so either one would send
# this run to a database other than the one selected here.
if [[ -n "${DATABASE_URL:-}" || -n "${DATABASE_TEST_URL:-}" ]]; then
  echo "Refusing to run with DATABASE_URL or DATABASE_TEST_URL set; they override the selected database. Unset them first." >&2
  exit 2
fi

isolated=0
playwright_args=()
for argument in "$@"; do
  if [[ "${argument}" == "--isolated" ]]; then
    isolated=1
  else
    playwright_args+=("${argument}")
  fi
done

if [[ "${isolated}" == 1 || -n "${LD_ISOLATED_ROOT:-}" ]]; then
  if [[ "${isolated}" != 1 || -z "${LD_ISOLATED_ROOT:-}" ]]; then
    echo "Isolated browser setup requires --isolated and a private runner context." >&2
    exit 2
  fi
  ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
  source "${ROOT_DIR}/scripts/test-db/run-isolated-gates.sh"
  isolated_context browser
  isolated_listener free browser
  isolated_verify_database
  isolated_verify_bootstraps
  if [[ "${LD_ISOLATED_CHROMIUM:-}" != "${LD_ISOLATED_STATE}/chromium" ]] ||
    ! isolated_file "${LD_ISOLATED_CHROMIUM}" || [[ ! -x "${LD_ISOLATED_CHROMIUM}" ]]; then
    isolated_fail 'A task-owned network-restricted Chromium launcher is required.'
    exit 2
  fi
  "${LD_ISOLATED_CHROMIUM}" --verify-policy

  export BROWSER_DB="${DB_DATABASE}" UI_SMOKE_ISOLATED=1 UI_SMOKE_BASE_URL=http://127.0.0.1:8766
  bash scripts/ui-smoke/setup.sh --isolated
  REPORT="$(mktemp "${LD_ISOLATED_STATE}/browser-report.XXXXXXXX")"
  trap 'rm -f -- "${REPORT}"' EXIT
  trap 'exit 130' INT
  trap 'exit 143' TERM
  status=0
  node_modules/.bin/playwright test "${playwright_args[@]}" 2>&1 | tee "${REPORT}" || status=$?
  isolated_listener free browser
  if (( status != 0 )); then
    echo "[browser] FAIL (exit ${status})" >&2
    exit "${status}"
  fi
  if ! grep -Eq '^[[:space:]]*[1-9][0-9]* passed' "${REPORT}"; then
    echo '[browser] FAIL: no tests ran' >&2
    exit 1
  fi
  echo '[browser] PASS'
  exit 0
fi

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
cd "${ROOT_DIR}"

SUFFIX="$(git rev-parse --short=8 HEAD 2>/dev/null || echo local)_$$"
BROWSER_DB="ld_browser_${SUFFIX}"
SMOKE_ENV="scripts/ui-smoke/.ui-smoke.env"
ENV_BACKUP="$(mktemp)"
REPORT="$(mktemp)"
APP_USER="${DB_USERNAME:-cake}"

if [ "${BROWSER_DB}" = "${DB_DATABASE:-cakephp_app}" ]; then
  echo "Refusing to use the application database." >&2
  exit 2
fi
if [[ ! "${BROWSER_DB}" =~ ^ld_browser_[A-Za-z0-9_]+$ ]]; then
  echo "Invalid browser database name: ${BROWSER_DB}" >&2
  exit 2
fi
if (exec 3<>/dev/tcp/127.0.0.1/8766) >/dev/null 2>&1; then
  echo "127.0.0.1:8766 is already in use; stop that process first." >&2
  exit 2
fi

mysql_root() {
  MYSQL_PWD="${DB_ROOT_PASSWORD:?DB_ROOT_PASSWORD is required}" mysql \
    -h"${DB_ROOT_HOST:-${DB_HOST:-db}}" -P"${DB_ROOT_PORT:-${DB_PORT:-3306}}" -u"${DB_ROOT_USERNAME:-root}" "$@"
}

cp "${SMOKE_ENV}" "${ENV_BACKUP}"

cleanup() {
  local rc=$?
  set +e
  cp "${ENV_BACKUP}" "${SMOKE_ENV}"
  rm -f "${ENV_BACKUP}" "${REPORT}"
  mysql_root -e "DROP DATABASE IF EXISTS \`${BROWSER_DB}\`; REVOKE ALL PRIVILEGES ON \`${BROWSER_DB}\`.* FROM '${APP_USER}'@'%';" 2>/dev/null \
    || mysql_root -e "DROP DATABASE IF EXISTS \`${BROWSER_DB}\`;"
  echo "[browser] cleanup: dropped ${BROWSER_DB}, restored ${SMOKE_ENV}"
  exit "${rc}"
}
trap cleanup EXIT INT TERM

echo "[browser] provisioning ${BROWSER_DB}"
mysql_root -e "CREATE DATABASE \`${BROWSER_DB}\`; GRANT ALL PRIVILEGES ON \`${BROWSER_DB}\`.* TO '${APP_USER}'@'%';"

UI_SMOKE_DB="${BROWSER_DB}" UI_SMOKE_BASE_URL="http://127.0.0.1:8766" APP_ENV=smoke XDEBUG_MODE=off \
  bash scripts/ui-smoke/setup.sh

# The copy mirrors the application database's schema; bring it up to this checkout's plugin migrations.
DB_DATABASE="${BROWSER_DB}" DB_TEST_DATABASE="${BROWSER_DB}" APP_ENV=smoke XDEBUG_MODE=off \
  bin/cake migrations migrate -p LanguageDictionary --no-lock

set +e
BROWSER_DB="${BROWSER_DB}" npx playwright test "$@" 2>&1 | tee "${REPORT}"
status=${PIPESTATUS[0]}
set -e

if [ "${status}" -ne 0 ]; then
  echo "[browser] FAIL (exit ${status})" >&2
  exit "${status}"
fi
if ! grep -Eq '^[[:space:]]*[1-9][0-9]* passed' "${REPORT}"; then
  echo "[browser] FAIL: no tests ran" >&2
  exit 1
fi
echo "[browser] PASS"
