#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ROOT_DIR="$(cd "${SCRIPT_DIR}/../.." && pwd)"
ENV_FILE="${SCRIPT_DIR}/.ui-smoke.env"
PID_FILE="${SCRIPT_DIR}/.server.pid"
LOG_FILE="${SCRIPT_DIR}/.server.log"

if [[ -f "${ENV_FILE}" ]]; then
  # shellcheck disable=SC1090
  source "${ENV_FILE}"
fi

APP_ENV_VALUE="${APP_ENV:-smoke}"
if [[ "${APP_ENV_VALUE}" == "production" ]]; then
  echo "Refusing to start UI smoke server with APP_ENV=production." >&2
  exit 1
fi

if [[ -f "${PID_FILE}" ]]; then
  existing_pid="$(cat "${PID_FILE}")"
  if [[ -n "${existing_pid}" ]] && kill -0 "${existing_pid}" >/dev/null 2>&1; then
    echo "UI smoke server already running (pid ${existing_pid})."
    exit 0
  fi
  rm -f "${PID_FILE}"
fi

port_is_open() {
  (exec 3<>/dev/tcp/127.0.0.1/8765) >/dev/null 2>&1
}

if port_is_open; then
  echo "UI smoke server cannot start: 127.0.0.1:8765 is already in use. Stop the existing server or free the port, then rerun scripts/ui-smoke/start-server.sh." >&2
  exit 1
fi

SMOKE_DB="${UI_SMOKE_DB:-cakephp_ui_smoke}"

cd "${ROOT_DIR}"
APP_ENV="smoke" DB_DATABASE="${SMOKE_DB}" DB_TEST_DATABASE="${SMOKE_DB}" DEBUG=1 \
  composer run serve >"${LOG_FILE}" 2>&1 &

echo $! >"${PID_FILE}"
echo "UI smoke server started (pid $(cat "${PID_FILE}"))."
