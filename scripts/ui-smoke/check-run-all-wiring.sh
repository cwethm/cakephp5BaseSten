#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
RUN_ALL_FILE="${SCRIPT_DIR}/run-all.sh"

if ! grep -Fq '"${SCRIPT_DIR}/check-start-server-port-guard.sh"' "${RUN_ALL_FILE}"; then
  echo "run-all.sh is missing check-start-server-port-guard.sh wiring." >&2
  exit 1
fi

if ! grep -Fq '"${SCRIPT_DIR}/check-stop-server-cleanup.sh"' "${RUN_ALL_FILE}"; then
  echo "run-all.sh is missing check-stop-server-cleanup.sh wiring." >&2
  exit 1
fi

echo "[ui-smoke] run-all wiring check passed."
