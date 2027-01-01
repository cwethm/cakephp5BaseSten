#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ENV_FILE="${SCRIPT_DIR}/.ui-smoke.env"
ASSERT_HTTP="${SCRIPT_DIR}/assert-http.sh"
EXTRACT_FORM="${SCRIPT_DIR}/extract-form.py"

if [[ -f "${ENV_FILE}" ]]; then
  # shellcheck disable=SC1090
  source "${ENV_FILE}"
fi

BASE_URL="${UI_SMOKE_BASE_URL:-http://127.0.0.1:8765}"
COOKIE_JAR="${UI_SMOKE_COOKIE_JAR:-${SCRIPT_DIR}/.ui-smoke.cookies}"
LOGIN_USER="${UI_SMOKE_LOGIN_USER:-}"
LOGIN_PASSWORD="${UI_SMOKE_LOGIN_PASSWORD:-}"
WORK_DIR="${SCRIPT_DIR}/.work"
mkdir -p "${WORK_DIR}"

if [[ -z "${LOGIN_USER}" ]]; then
  echo "UI_SMOKE_LOGIN_USER must be set in ${ENV_FILE} (run scripts/ui-smoke/setup.sh to regenerate defaults)." >&2
  exit 1
fi

if [[ -z "${LOGIN_PASSWORD}" ]]; then
  echo "UI_SMOKE_LOGIN_PASSWORD must be set in ${ENV_FILE} (run scripts/ui-smoke/setup.sh to regenerate defaults)." >&2
  exit 1
fi

build_data_args() {
  local json_file="$1"
  local -n out_ref="$2"
  out_ref=()

  while IFS=$'\t' read -r key value; do
    out_ref+=(--data-urlencode "${key}=${value}")
  done < <(jq -r '.fields | to_entries[] | [.key, (.value|tostring)] | @tsv' "${json_file}")
}

to_absolute_url() {
  local path="$1"
  if [[ "${path}" =~ ^https?:// ]]; then
    echo "${path}"
  else
    echo "${BASE_URL}${path}"
  fi
}

edit_url="${BASE_URL}/language-dictionary/lexical-entries/${LEXICAL_ENTRY_ID}/forms/${FORM_ID}/edit"
form_html="${WORK_DIR}/plain-form-edit.html"
form_json="${WORK_DIR}/plain-form-edit.json"
response_body="${WORK_DIR}/plain-form-response-body.txt"
login_html="${WORK_DIR}/plain-login.html"
login_json="${WORK_DIR}/plain-login.json"
login_response_body="${WORK_DIR}/plain-login-response-body.txt"

rm -f "${COOKIE_JAR}"

login_url="${BASE_URL}/login"
curl -sS -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" "${login_url}" -o "${login_html}"
python3 "${EXTRACT_FORM}" --html-file "${login_html}" --form-id "loginForm" > "${login_json}"

login_post_url="$(to_absolute_url "$(jq -r '.action' "${login_json}")")"

declare -a login_data_args
build_data_args "${login_json}" login_data_args
login_data_args+=(--data-urlencode "Users[email]=${LOGIN_USER}")
login_data_args+=(--data-urlencode "Users[password]=${LOGIN_PASSWORD}")

login_status="$(curl -sS -o "${login_response_body}" -w '%{http_code}' \
  -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" \
  -X POST \
  "${login_data_args[@]}" \
  "${login_post_url}")"

"${ASSERT_HTTP}" \
  "plain-login" \
  "POST" \
  "${login_post_url}" \
  "302|303" \
  "${login_status}" \
  "${login_response_body}"

curl -sS -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" "${edit_url}" -o "${form_html}"
python3 "${EXTRACT_FORM}" --html-file "${form_html}" --form-id "form-editor-form-${FORM_ID}" > "${form_json}"

post_url="$(to_absolute_url "$(jq -r '.action' "${form_json}")")"

declare -a data_args
build_data_args "${form_json}" data_args

# Ensure deterministic change for update case.
data_args+=(--data-urlencode "order_index=7")

status="$(curl -sS -o "${response_body}" -w '%{http_code}' \
  -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" \
  -X POST \
  "${data_args[@]}" \
  "${post_url}")"

"${ASSERT_HTTP}" \
  "plain-form-update" \
  "POST" \
  "${post_url}" \
  "302|303" \
  "${status}" \
  "${response_body}"

echo "[ui-smoke] plain form cases passed."
