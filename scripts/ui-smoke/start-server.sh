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
PID_FILE="${SCRIPT_DIR}/.server.pid"
LOG_FILE="${SCRIPT_DIR}/.server.log"

if [[ "${UI_SMOKE_ISOLATED:-0}" == 1 || -n "${LD_ISOLATED_ROOT:-}" ]]; then
  source "${ROOT_DIR}/scripts/test-db/run-isolated-gates.sh"
  isolated_context browser
  isolated_listener start smoke
  exit 0
fi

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

# A development server on 8765 has the same command line as a smoke server, so only a listener that was
# started with APP_ENV=smoke (as this script starts it) counts as a stale smoke listener that may be stopped.
is_safe_smoke_listener() {
  local listener_pid="$1"
  local command_line=""

  command_line="$(ps -p "${listener_pid}" -o command= 2>/dev/null || true)"
  if [[ "${command_line}" != *"${ROOT_DIR}/webroot"* ]] && [[ "${command_line}" != *"bin/cake server -p 8765"* ]] && [[ "${command_line}" != *"php -S localhost:8765"* ]]; then
    return 1
  fi
  if [[ ! -r "/proc/${listener_pid}/environ" ]]; then
    return 1
  fi
  tr '\0' '\n' <"/proc/${listener_pid}/environ" 2>/dev/null | grep -qx 'APP_ENV=smoke'
}

stop_listener_pid() {
  local listener_pid="$1"

  kill "${listener_pid}" >/dev/null 2>&1 || true
  for _ in {1..20}; do
    if ! kill -0 "${listener_pid}" >/dev/null 2>&1; then
      return 0
    fi
    sleep 0.1
  done

  kill -9 "${listener_pid}" >/dev/null 2>&1 || true
  return 0
}

if port_is_open; then
  mapfile -t listener_pids < <(lsof -t -iTCP:8765 -sTCP:LISTEN -Pn 2>/dev/null || true)
  unsafe_found=0

  for listener_pid in "${listener_pids[@]}"; do
    [[ -z "${listener_pid}" ]] && continue
    if ! is_safe_smoke_listener "${listener_pid}"; then
      unsafe_found=1
      command_line="$(ps -p "${listener_pid}" -o command= 2>/dev/null || true)"
      echo "UI smoke server cannot start: 127.0.0.1:8765 is already in use by unrelated process pid=${listener_pid}." >&2
      echo "command=${command_line}" >&2
    fi
  done

  if [[ "${unsafe_found}" -eq 1 ]]; then
    echo "Stop the unrelated process manually, then rerun scripts/ui-smoke/start-server.sh." >&2
    exit 1
  fi

  if [[ "${#listener_pids[@]}" -gt 0 ]]; then
    echo "Detected stale smoke listener(s) on 127.0.0.1:8765. Attempting safe cleanup before startup."
    for listener_pid in "${listener_pids[@]}"; do
      [[ -z "${listener_pid}" ]] && continue
      command_line="$(ps -p "${listener_pid}" -o command= 2>/dev/null || true)"
      echo "stale smoke listener pid=${listener_pid} command=${command_line}"
      stop_listener_pid "${listener_pid}"
    done
  fi

  if port_is_open; then
    echo "UI smoke server cannot start: 127.0.0.1:8765 is already in use after stale listener cleanup." >&2
    lsof -iTCP:8765 -sTCP:LISTEN -Pn >&2 || true
    exit 1
  fi
fi

SMOKE_DB="${UI_SMOKE_DB:-cakephp_ui_smoke}"

cd "${ROOT_DIR}"
APP_ENV="smoke" DB_DATABASE="${SMOKE_DB}" DB_TEST_DATABASE="${SMOKE_DB}" DEBUG=1 \
  composer run serve >"${LOG_FILE}" 2>&1 &

echo $! >"${PID_FILE}"
echo "UI smoke server started (pid $(cat "${PID_FILE}"))."
