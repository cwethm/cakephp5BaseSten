#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ROOT_DIR="$(cd "${SCRIPT_DIR}/../.." && pwd)"
PID_FILE="${SCRIPT_DIR}/.server.pid"
LOG_FILE="${SCRIPT_DIR}/.server.log"
OUTPUT_FILE="$(mktemp)"

cleanup() {
  if [[ -f "${PID_FILE}" ]]; then
    "${SCRIPT_DIR}/stop-server.sh" >/dev/null 2>&1 || true
  fi

  if [[ -n "${STALE_PID:-}" ]] && kill -0 "${STALE_PID}" >/dev/null 2>&1; then
    kill "${STALE_PID}" >/dev/null 2>&1 || true
    for _ in {1..20}; do
      if ! kill -0 "${STALE_PID}" >/dev/null 2>&1; then
        break
      fi
      sleep 0.1
    done
    if kill -0 "${STALE_PID}" >/dev/null 2>&1; then
      kill -9 "${STALE_PID}" >/dev/null 2>&1 || true
    fi
  fi

  rm -f "${PID_FILE}" "${LOG_FILE}" "${OUTPUT_FILE}"
}
trap cleanup EXIT

if lsof -iTCP:8765 -sTCP:LISTEN -Pn >/dev/null 2>&1; then
  echo "Port 8765 must be free before running stale-recovery check." >&2
  exit 1
fi

APP_ENV=smoke php -S localhost:8765 -t "${ROOT_DIR}/webroot" >/dev/null 2>&1 &
STALE_PID="$!"

for _ in {1..50}; do
  if lsof -iTCP:8765 -sTCP:LISTEN -Pn >/dev/null 2>&1; then
    break
  fi
  sleep 0.1
done

if ! lsof -iTCP:8765 -sTCP:LISTEN -Pn >/dev/null 2>&1; then
  echo "Failed to create stale Cake listener for recovery test." >&2
  exit 1
fi

set +e
"${SCRIPT_DIR}/start-server.sh" >"${OUTPUT_FILE}" 2>&1
start_status=$?
set -e

if [[ "${start_status}" -ne 0 ]]; then
  echo "start-server.sh failed to recover from a stale smoke listener." >&2
  cat "${OUTPUT_FILE}" >&2
  exit 1
fi

"${SCRIPT_DIR}/wait-for-server.sh" >>"${OUTPUT_FILE}" 2>&1

if [[ ! -f "${PID_FILE}" ]]; then
  echo "start-server.sh did not create a pid file after stale recovery." >&2
  cat "${OUTPUT_FILE}" >&2
  exit 1
fi

if ! grep -Fq 'stale smoke listener' "${OUTPUT_FILE}"; then
  echo "start-server.sh did not report stale listener recovery diagnostics." >&2
  cat "${OUTPUT_FILE}" >&2
  exit 1
fi

echo "[ui-smoke] start-server stale recovery passed."