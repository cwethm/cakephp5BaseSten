#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ENV_FILE="${SCRIPT_DIR}/.ui-smoke.env"
EXTRACT_FORM="${SCRIPT_DIR}/extract-form.py"
COOKIE_JAR="${SCRIPT_DIR}/.ui-smoke.cookies"
WORK_DIR="${SCRIPT_DIR}/.work"
FORM_HTML="${WORK_DIR}/editor-workflow-verify.html"
FORM_JSON="${WORK_DIR}/editor-workflow-verify.json"

cleanup() {
  "${SCRIPT_DIR}/stop-server.sh" >/dev/null 2>&1 || true
  "${SCRIPT_DIR}/setup.sh" --reset-only >/dev/null 2>&1 || true
  rm -f "${FORM_HTML}" "${FORM_JSON}" "${COOKIE_JAR}"
}
trap cleanup EXIT

"${SCRIPT_DIR}/setup.sh"

if [[ -f "${ENV_FILE}" ]]; then
  # shellcheck disable=SC1090
  source "${ENV_FILE}"
fi

if [[ -z "${LEXICAL_ENTRY_ID:-}" ]] || [[ -z "${FORM_ID:-}" ]]; then
  echo "LEXICAL_ENTRY_ID and FORM_ID must be present in ${ENV_FILE}." >&2
  exit 1
fi

export UI_SMOKE_COOKIE_JAR="${COOKIE_JAR}"

"${SCRIPT_DIR}/start-server.sh"
"${SCRIPT_DIR}/wait-for-server.sh"
"${SCRIPT_DIR}/plain-forms.sh"

mkdir -p "${WORK_DIR}"
edit_url="${UI_SMOKE_BASE_URL:-http://127.0.0.1:8765}/language-dictionary/lexical-entries/${LEXICAL_ENTRY_ID}/forms/${FORM_ID}/edit"
status="$(curl -sS -o "${FORM_HTML}" -w '%{http_code}' -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" "${edit_url}")"
if [[ "${status}" != "200" ]]; then
  echo "Editor page reload failed after workflow submit. expected=200 actual=${status}" >&2
  exit 1
fi

python3 "${EXTRACT_FORM}" --html-file "${FORM_HTML}" --form-id "form-editor-form-${FORM_ID}" > "${FORM_JSON}"
persisted_order_index="$(jq -r '.fields["order_index"] // ""' "${FORM_JSON}")"
if [[ "${persisted_order_index}" != "7" ]]; then
  echo "Workflow submit did not persist expected order_index value. expected=7 actual=${persisted_order_index}" >&2
  exit 1
fi

echo "[ui-smoke] editor form workflow check passed. order_index persisted=${persisted_order_index}."
