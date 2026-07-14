#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

"${SCRIPT_DIR}/run-all.sh"
"${SCRIPT_DIR}/editor-form-persistence.sh"
"${SCRIPT_DIR}/editor-form-role-persistence.sh"
"${SCRIPT_DIR}/editor-form-canonical-persistence.sh"
