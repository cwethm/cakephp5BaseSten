#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ROOT_DIR="$(cd "${SCRIPT_DIR}/../.." && pwd)"
PID_FILE="${SCRIPT_DIR}/.server.pid"
LOG_FILE="${SCRIPT_DIR}/.server.log"
OUTPUT_FILE="$(mktemp)"

cleanup() {
  if [[ "${UI_SMOKE_ISOLATED:-0}" == 1 || -n "${LD_ISOLATED_ROOT:-}" ]]; then
    if [[ "${DUMMY_STARTED:-0}" == 1 ]]; then
      isolated_listener stop port-check
    fi
    rm -- "${OUTPUT_FILE}"
    return
  fi
  if [[ -n "${DUMMY_PID:-}" ]] && kill -0 "${DUMMY_PID}" >/dev/null 2>&1; then
    kill "${DUMMY_PID}" >/dev/null 2>&1 || true
    for _ in {1..20}; do
      if ! kill -0 "${DUMMY_PID}" >/dev/null 2>&1; then
        break
      fi
      sleep 0.1
    done
    if kill -0 "${DUMMY_PID}" >/dev/null 2>&1; then
      kill -9 "${DUMMY_PID}" >/dev/null 2>&1 || true
    fi
    wait "${DUMMY_PID}" >/dev/null 2>&1 || true
  fi
  rm -f "${PID_FILE}" "${LOG_FILE}" "${OUTPUT_FILE}"
}
trap cleanup EXIT

if lsof -iTCP:8765 -sTCP:LISTEN -Pn >/dev/null 2>&1; then
  echo "Port 8765 must be free before running the start-server guard check." >&2
  exit 1
fi

if [[ "${UI_SMOKE_ISOLATED:-0}" == 1 || -n "${LD_ISOLATED_ROOT:-}" ]]; then
  source "${SCRIPT_DIR}/../test-db/run-isolated-gates.sh"
  isolated_context browser
  isolated_listener start port-check
  DUMMY_STARTED=1
else
  # Shaped like the development server (same command line, no APP_ENV=smoke), which must never be stopped.
  env -u APP_ENV php -S localhost:8765 -t "${ROOT_DIR}/webroot" >/dev/null 2>&1 &
  DUMMY_PID="$!"
fi

for _ in {1..50}; do
  if lsof -iTCP:8765 -sTCP:LISTEN -Pn >/dev/null 2>&1; then
    break
  fi
  sleep 0.1
done

if ! lsof -iTCP:8765 -sTCP:LISTEN -Pn >/dev/null 2>&1; then
  echo "Failed to start the temporary port-occupying listener." >&2
  exit 1
fi

set +e
"${SCRIPT_DIR}/start-server.sh" >"${OUTPUT_FILE}" 2>&1
status=$?
set -e

if [[ "${status}" -eq 0 ]]; then
  echo "start-server.sh should fail when 127.0.0.1:8765 is already occupied." >&2
  cat "${OUTPUT_FILE}" >&2
  exit 1
fi

if ! grep -Fq '127.0.0.1:8765 is already in use' "${OUTPUT_FILE}"; then
  echo "start-server.sh did not report the occupied-port problem clearly." >&2
  cat "${OUTPUT_FILE}" >&2
  exit 1
fi

if [[ -f "${PID_FILE}" ]]; then
  echo "start-server.sh left a pid file behind after a failed startup." >&2
  cat "${OUTPUT_FILE}" >&2
  exit 1
fi

if [[ -n "${DUMMY_PID:-}" ]] && ! kill -0 "${DUMMY_PID}" >/dev/null 2>&1; then
  echo "start-server.sh stopped a listener that was not a smoke server." >&2
  cat "${OUTPUT_FILE}" >&2
  exit 1
fi

echo "[ui-smoke] start-server port guard passed."
