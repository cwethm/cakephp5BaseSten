#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
SETUP_FILE="${SCRIPT_DIR}/setup.sh"
PLAIN_FORMS_FILE="${SCRIPT_DIR}/plain-forms.sh"
README_FILE="${SCRIPT_DIR}/../../README.md"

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

if ! grep -Fq '## UI Smoke Credentials' "${README_FILE}"; then
  echo "README.md is missing the UI Smoke Credentials section." >&2
  exit 1
fi

if ! grep -Fq 'UI_SMOKE_LOGIN_USER' "${README_FILE}"; then
  echo "README.md is missing UI_SMOKE_LOGIN_USER credential guidance." >&2
  exit 1
fi

if ! grep -Fq 'UI_SMOKE_LOGIN_PASSWORD' "${README_FILE}"; then
  echo "README.md is missing UI_SMOKE_LOGIN_PASSWORD credential guidance." >&2
  exit 1
fi

if ! grep -Fq 'scripts/ui-smoke/setup.sh' "${README_FILE}"; then
  echo "README.md is missing setup.sh credential generation reference." >&2
  exit 1
fi

if ! grep -Fq 'scripts/ui-smoke/plain-forms.sh' "${README_FILE}"; then
  echo "README.md is missing plain-forms.sh failure behavior reference." >&2
  exit 1
fi

echo "[ui-smoke] login config wiring check passed."
