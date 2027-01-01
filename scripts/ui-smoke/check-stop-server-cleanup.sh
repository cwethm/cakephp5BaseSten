#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PID_FILE="${SCRIPT_DIR}/.server.pid"
LOG_FILE="${SCRIPT_DIR}/.server.log"
COOKIE_FILE="${SCRIPT_DIR}/.ui-smoke.cookies"
WORK_DIR="${SCRIPT_DIR}/.work"
WORK_FILE="${WORK_DIR}/stop-cleanup-sentinel.tmp"
OUTPUT_FILE="$(mktemp)"

cleanup() {
  if [[ "${UI_SMOKE_ISOLATED:-0}" == 1 || -n "${LD_ISOLATED_ROOT:-}" ]]; then
    if [[ "${LISTENER_STARTED:-0}" == 1 ]]; then
      "${SCRIPT_DIR}/stop-server.sh"
    fi
    rm -- "${OUTPUT_FILE}"
    return
  fi
  if [[ -f "${PID_FILE}" ]]; then
    "${SCRIPT_DIR}/stop-server.sh" >/dev/null 2>&1 || true
  fi

  if lsof -iTCP:8765 -sTCP:LISTEN -Pn >/dev/null 2>&1; then
    while IFS= read -r pid; do
      [[ -z "${pid}" ]] && continue
      command_line="$(ps -p "${pid}" -o command= 2>/dev/null || true)"
      if [[ "${command_line}" == *"${SCRIPT_DIR}/../.."* ]] || [[ "${command_line}" == *"bin/cake server -p 8765"* ]] || [[ "${command_line}" == *"php -S localhost:8765"* ]]; then
        kill "${pid}" >/dev/null 2>&1 || true
      fi
    done < <(lsof -t -iTCP:8765 -sTCP:LISTEN -Pn 2>/dev/null || true)
  fi

  rm -f "${PID_FILE}" "${LOG_FILE}" "${COOKIE_FILE}" "${WORK_FILE}" "${OUTPUT_FILE}"
}
trap cleanup EXIT

if lsof -iTCP:8765 -sTCP:LISTEN -Pn >/dev/null 2>&1; then
  echo "Port 8765 must be free before running the stop-server cleanup check." >&2
  exit 1
fi

"${SCRIPT_DIR}/start-server.sh" >"${OUTPUT_FILE}" 2>&1
LISTENER_STARTED=1
"${SCRIPT_DIR}/wait-for-server.sh" >>"${OUTPUT_FILE}" 2>&1
mkdir -p "${WORK_DIR}"
printf 'sentinel' > "${COOKIE_FILE}"
printf 'sentinel' > "${WORK_FILE}"
"${SCRIPT_DIR}/stop-server.sh" >>"${OUTPUT_FILE}" 2>&1
LISTENER_STARTED=0

if [[ -f "${PID_FILE}" ]]; then
  echo "stop-server.sh left a pid file behind." >&2
  cat "${OUTPUT_FILE}" >&2
  exit 1
fi

if lsof -iTCP:8765 -sTCP:LISTEN -Pn >/dev/null 2>&1; then
  echo "stop-server.sh left the smoke server port occupied." >&2
  cat "${OUTPUT_FILE}" >&2
  exit 1
fi

if [[ -f "${COOKIE_FILE}" ]]; then
  echo "stop-server.sh left smoke cookies behind." >&2
  cat "${OUTPUT_FILE}" >&2
  exit 1
fi

if [[ -f "${WORK_FILE}" ]]; then
  echo "stop-server.sh left smoke work artifacts behind." >&2
  cat "${OUTPUT_FILE}" >&2
  exit 1
fi

echo "[ui-smoke] stop-server cleanup passed."
