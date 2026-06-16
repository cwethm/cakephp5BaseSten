#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ENV_FILE="${SCRIPT_DIR}/.ui-smoke.env"

if [[ -f "${ENV_FILE}" ]]; then
  # shellcheck disable=SC1090
  source "${ENV_FILE}"
fi

BASE_URL="${UI_SMOKE_BASE_URL:-http://127.0.0.1:8765}"
TIMEOUT_SECONDS="${UI_SMOKE_WAIT_TIMEOUT:-30}"

for ((i=0; i<TIMEOUT_SECONDS*5; i++)); do
  status="$(curl -sS -o /dev/null -w '%{http_code}' "${BASE_URL}/" || true)"
  if [[ "${status}" =~ ^(200|302|303)$ ]]; then
    echo "UI smoke server is ready at ${BASE_URL}."
    exit 0
  fi
  sleep 0.2
done

echo "Timed out waiting for UI smoke server at ${BASE_URL}." >&2
exit 1
