#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ENV_FILE="${SCRIPT_DIR}/.ui-smoke.env"

cleanup() {
  if [[ "${UI_SMOKE_ISOLATED:-0}" == 1 || -n "${LD_ISOLATED_ROOT:-}" ]]; then
    source "${SCRIPT_DIR}/../test-db/run-isolated-gates.sh"
    isolated_smoke_cleanup "${SCRIPT_DIR}"
    return
  fi
  "${SCRIPT_DIR}/stop-server.sh" >/dev/null 2>&1 || true
  "${SCRIPT_DIR}/setup.sh" --reset-only >/dev/null 2>&1 || true
}
trap cleanup EXIT

"${SCRIPT_DIR}/check-start-server-port-guard.sh"
"${SCRIPT_DIR}/check-stop-server-cleanup.sh"

"${SCRIPT_DIR}/setup.sh"

if [[ -f "${ENV_FILE}" ]]; then
  # shellcheck disable=SC1090
  source "${ENV_FILE}"
fi

export UI_SMOKE_COOKIE_JAR="${SCRIPT_DIR}/.ui-smoke.cookies"

"${SCRIPT_DIR}/start-server.sh"
"${SCRIPT_DIR}/wait-for-server.sh"
"${SCRIPT_DIR}/plain-forms.sh"
"${SCRIPT_DIR}/ajax-forms.sh"

echo "[ui-smoke] all smoke cases passed."
