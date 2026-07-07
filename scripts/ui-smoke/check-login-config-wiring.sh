#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
SETUP_FILE="${SCRIPT_DIR}/setup.sh"
PLAIN_FORMS_FILE="${SCRIPT_DIR}/plain-forms.sh"

if ! grep -Fq 'UI_SMOKE_LOGIN_USER=' "${SETUP_FILE}"; then
  echo "setup.sh does not write UI_SMOKE_LOGIN_USER into .ui-smoke.env." >&2
  exit 1
fi

if ! grep -Fq 'UI_SMOKE_LOGIN_PASSWORD=' "${SETUP_FILE}"; then
  echo "setup.sh does not write UI_SMOKE_LOGIN_PASSWORD into .ui-smoke.env." >&2
  exit 1
fi

if grep -Fq 'UI_SMOKE_LOGIN_USER:-admin' "${PLAIN_FORMS_FILE}"; then
  echo "plain-forms.sh still contains hardcoded UI_SMOKE_LOGIN_USER fallback." >&2
  exit 1
fi

if grep -Fq 'UI_SMOKE_LOGIN_PASSWORD:-123456' "${PLAIN_FORMS_FILE}"; then
  echo "plain-forms.sh still contains hardcoded UI_SMOKE_LOGIN_PASSWORD fallback." >&2
  exit 1
fi

if ! grep -Fq 'UI_SMOKE_LOGIN_USER must be set' "${PLAIN_FORMS_FILE}"; then
  echo "plain-forms.sh is missing clear failure for absent UI_SMOKE_LOGIN_USER." >&2
  exit 1
fi

if ! grep -Fq 'UI_SMOKE_LOGIN_PASSWORD must be set' "${PLAIN_FORMS_FILE}"; then
  echo "plain-forms.sh is missing clear failure for absent UI_SMOKE_LOGIN_PASSWORD." >&2
  exit 1
fi

echo "[ui-smoke] login config wiring check passed."
