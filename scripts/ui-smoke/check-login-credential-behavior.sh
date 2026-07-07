#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ENV_FILE="${SCRIPT_DIR}/.ui-smoke.env"
PID_FILE="${SCRIPT_DIR}/.server.pid"
OUTPUT_FILE="$(mktemp)"
ENV_BACKUP_FILE="$(mktemp)"

cleanup() {
  if [[ -f "${PID_FILE}" ]]; then
    "${SCRIPT_DIR}/stop-server.sh" >/dev/null 2>&1 || true
  fi

  if [[ -f "${ENV_BACKUP_FILE}" ]]; then
    cp "${ENV_BACKUP_FILE}" "${ENV_FILE}" >/dev/null 2>&1 || true
  fi

  "${SCRIPT_DIR}/setup.sh" --reset-only >/dev/null 2>&1 || true
  rm -f "${OUTPUT_FILE}" "${ENV_BACKUP_FILE}"
}
trap cleanup EXIT

if [[ -f "${ENV_FILE}" ]]; then
  cp "${ENV_FILE}" "${ENV_BACKUP_FILE}"
fi

UI_SMOKE_LOGIN_USER="admin" UI_SMOKE_LOGIN_PASSWORD="definitely-wrong" "${SCRIPT_DIR}/setup.sh"

"${SCRIPT_DIR}/start-server.sh"
"${SCRIPT_DIR}/wait-for-server.sh"

set +e
"${SCRIPT_DIR}/plain-forms.sh" >"${OUTPUT_FILE}" 2>&1
status=$?
set -e

if [[ "${status}" -eq 0 ]]; then
  echo "plain-forms.sh unexpectedly succeeded with intentionally invalid credentials." >&2
  cat "${OUTPUT_FILE}" >&2
  exit 1
fi

if ! grep -Fq 'case=plain-login' "${OUTPUT_FILE}"; then
  echo "plain-forms.sh output does not show failed login case under invalid credentials." >&2
  cat "${OUTPUT_FILE}" >&2
  exit 1
fi

"${SCRIPT_DIR}/stop-server.sh" >/dev/null 2>&1 || true

"${SCRIPT_DIR}/setup.sh"
grep -Ev '^(UI_SMOKE_LOGIN_USER|UI_SMOKE_LOGIN_PASSWORD)=' "${ENV_FILE}" > "${ENV_FILE}.tmp"
mv "${ENV_FILE}.tmp" "${ENV_FILE}"

"${SCRIPT_DIR}/start-server.sh"
"${SCRIPT_DIR}/wait-for-server.sh"

set +e
"${SCRIPT_DIR}/plain-forms.sh" >"${OUTPUT_FILE}" 2>&1
status=$?
set -e

if [[ "${status}" -eq 0 ]]; then
  echo "plain-forms.sh unexpectedly succeeded with missing login credentials." >&2
  cat "${OUTPUT_FILE}" >&2
  exit 1
fi

if ! grep -Fq 'UI_SMOKE_LOGIN_USER must be set' "${OUTPUT_FILE}"; then
  echo "plain-forms.sh did not fail clearly when login credentials were missing." >&2
  cat "${OUTPUT_FILE}" >&2
  exit 1
fi

echo "[ui-smoke] login credential behavior check passed."
