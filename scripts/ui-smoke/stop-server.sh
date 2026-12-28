#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ROOT_DIR="$(cd "${SCRIPT_DIR}/../.." && pwd)"
PID_FILE="${SCRIPT_DIR}/.server.pid"
COOKIE_FILE="${SCRIPT_DIR}/.ui-smoke.cookies"
WORK_DIR="${SCRIPT_DIR}/.work"

if [[ "${UI_SMOKE_ISOLATED:-0}" == 1 || -n "${LD_ISOLATED_ROOT:-}" ]]; then
  source "${ROOT_DIR}/scripts/test-db/run-isolated-gates.sh"
  isolated_context browser
  isolated_listener stop smoke
  isolated_listener free smoke
  rm -f -- "${COOKIE_FILE}"
  shopt -s nullglob
  for path in "${WORK_DIR}"/*; do
    if ! isolated_file "${path}"; then
      isolated_fail 'Unowned smoke runtime artifact; refusing cleanup.'
      exit 2
    fi
    rm -- "${path}"
  done
  exit 0
fi

kill_smoke_listener() {
  local listener_pid="$1"
  local command_line=""

  command_line="$(ps -p "${listener_pid}" -o command= 2>/dev/null || true)"
  if [[ "${command_line}" != *"${ROOT_DIR}/webroot"* ]] && [[ "${command_line}" != *"bin/cake server -p 8765"* ]] && [[ "${command_line}" != *"php -S localhost:8765"* ]]; then
    return 1
  fi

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

cleanup_runtime_artifacts() {
  rm -f "${COOKIE_FILE}"
  if [[ -d "${WORK_DIR}" ]]; then
    find "${WORK_DIR}" -mindepth 1 -maxdepth 1 -exec rm -rf {} +
  fi
}

pid=""
if [[ ! -f "${PID_FILE}" ]]; then
  echo "UI smoke server pid file not found; checking for stale listeners and cleaning runtime artifacts."
else
  pid="$(cat "${PID_FILE}")"
fi

if [[ -z "${pid}" ]]; then
  rm -f "${PID_FILE}"
  if [[ -f "${PID_FILE}" ]]; then
    echo "UI smoke server pid file empty; cleaned up."
  fi
else
  if kill -0 "${pid}" >/dev/null 2>&1; then
    kill "${pid}" >/dev/null 2>&1 || true
    for _ in {1..20}; do
      if ! kill -0 "${pid}" >/dev/null 2>&1; then
        break
      fi
      sleep 0.2
    done
  fi
fi

if lsof -iTCP:8765 -sTCP:LISTEN -Pn >/dev/null 2>&1; then
  while IFS= read -r listener_pid; do
    [[ -z "${listener_pid}" ]] && continue
    kill_smoke_listener "${listener_pid}" || true
  done < <(lsof -t -iTCP:8765 -sTCP:LISTEN -Pn 2>/dev/null || true)
fi

rm -f "${PID_FILE}"
cleanup_runtime_artifacts
echo "UI smoke server stopped."
