#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ENV_FILE="${SCRIPT_DIR}/.ui-smoke.env"
PID_FILE="${SCRIPT_DIR}/.server.pid"

cleanup() {
  if [[ -f "${PID_FILE}" ]]; then
    "${SCRIPT_DIR}/stop-server.sh" >/dev/null 2>&1 || true
  fi
  "${SCRIPT_DIR}/setup.sh" --reset-only >/dev/null 2>&1 || true
}
trap cleanup EXIT

"${SCRIPT_DIR}/setup.sh"

if [[ -f "${ENV_FILE}" ]]; then
  # shellcheck disable=SC1090
  source "${ENV_FILE}"
fi

export UI_SMOKE_COOKIE_JAR="${SCRIPT_DIR}/.ui-smoke.cookies"

"${SCRIPT_DIR}/start-server.sh"
"${SCRIPT_DIR}/wait-for-server.sh"
"${SCRIPT_DIR}/plain-forms.sh"

echo "[ui-smoke] plain-form extraction check passed."
