#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ENV_FILE="${SCRIPT_DIR}/.ui-smoke.env"
ASSERT_HTTP="${SCRIPT_DIR}/assert-http.sh"
EXTRACT_FORM="${SCRIPT_DIR}/extract-form.py"
COOKIE_JAR="${SCRIPT_DIR}/.ui-smoke.cookies"
WORK_DIR="${SCRIPT_DIR}/.work"

mkdir -p "${WORK_DIR}"

LOGIN_HTML="${WORK_DIR}/editor-persistence-login.html"
LOGIN_JSON="${WORK_DIR}/editor-persistence-login.json"
LOGIN_RESPONSE_BODY="${WORK_DIR}/editor-persistence-login-response-body.txt"
EDITOR_HTML="${WORK_DIR}/editor-persistence-editor.html"
EDITOR_JSON="${WORK_DIR}/editor-persistence-editor.json"
UPDATE_RESPONSE_BODY="${WORK_DIR}/editor-persistence-update-response-body.txt"
RELOAD_HTML="${WORK_DIR}/editor-persistence-reload.html"
RELOAD_JSON="${WORK_DIR}/editor-persistence-reload.json"
RESTORE_RESPONSE_BODY="${WORK_DIR}/editor-persistence-restore-response-body.txt"
FINAL_HTML="${WORK_DIR}/editor-persistence-final.html"
FINAL_JSON="${WORK_DIR}/editor-persistence-final.json"

ORIGINAL_ORDER_INDEX=""
TEMP_ORDER_INDEX=""
RESTORE_PENDING=0

cleanup() {
  if [[ "${UI_SMOKE_ISOLATED:-0}" == 1 || -n "${LD_ISOLATED_ROOT:-}" ]]; then
    source "${SCRIPT_DIR}/../test-db/run-isolated-gates.sh"
    isolated_smoke_cleanup "${SCRIPT_DIR}"
    return
  fi
  if [[ "${RESTORE_PENDING}" -eq 1 ]] && [[ -n "${ORIGINAL_ORDER_INDEX}" ]] && [[ -f "${RELOAD_JSON}" ]]; then
    set +e

    reload_action="$(jq -r '.action' "${RELOAD_JSON}")"
    if [[ -n "${reload_action}" ]]; then
      if [[ "${reload_action}" =~ ^https?:// ]]; then
        restore_url="${reload_action}"
      else
        restore_url="${BASE_URL}${reload_action}"
      fi

      declare -a restore_args
      build_form_data_args "${RELOAD_JSON}" "order_index" "${ORIGINAL_ORDER_INDEX}" restore_args
      curl -sS -o "${RESTORE_RESPONSE_BODY}" -w '%{http_code}' \
        -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" \
        -X POST \
        "${restore_args[@]}" \
        "${restore_url}" >/dev/null || true
    fi

    set -e
  fi

  "${SCRIPT_DIR}/stop-server.sh" >/dev/null 2>&1 || true
  "${SCRIPT_DIR}/setup.sh" --reset-only >/dev/null 2>&1 || true

  rm -f "${COOKIE_JAR}"
  rm -f "${LOGIN_HTML}" "${LOGIN_JSON}" "${LOGIN_RESPONSE_BODY}"
  rm -f "${EDITOR_HTML}" "${EDITOR_JSON}" "${UPDATE_RESPONSE_BODY}"
  rm -f "${RELOAD_HTML}" "${RELOAD_JSON}" "${RESTORE_RESPONSE_BODY}"
  rm -f "${FINAL_HTML}" "${FINAL_JSON}"
}
trap cleanup EXIT

build_data_args() {
  local json_file="$1"
  local -n out_ref="$2"
  out_ref=()

  while IFS=$'\t' read -r key value; do
    out_ref+=(--data-urlencode "${key}=${value}")
  done < <(jq -r '.fields | to_entries[] | [.key, (.value|tostring)] | @tsv' "${json_file}")
}

build_form_data_args() {
  local json_file="$1"
  local override_key="$2"
  local override_value="$3"
  local -n out_ref="$4"
  out_ref=()

  while IFS=$'\t' read -r key value; do
    out_ref+=(--data-urlencode "${key}=${value}")
  done < <(jq -r --arg override_key "${override_key}" '.fields | to_entries[] | select(.key != $override_key) | [.key, (.value|tostring)] | @tsv' "${json_file}")

  out_ref+=(--data-urlencode "${override_key}=${override_value}")
}

to_absolute_url() {
  local path="$1"
  if [[ "${path}" =~ ^https?:// ]]; then
    echo "${path}"
  else
    echo "${BASE_URL}${path}"
  fi
}

"${SCRIPT_DIR}/setup.sh"

if [[ -f "${ENV_FILE}" ]]; then
  # shellcheck disable=SC1090
  source "${ENV_FILE}"
fi

BASE_URL="${UI_SMOKE_BASE_URL:-http://127.0.0.1:8765}"
LOGIN_USER="${UI_SMOKE_LOGIN_USER:-}"
LOGIN_PASSWORD="${UI_SMOKE_LOGIN_PASSWORD:-}"

if [[ -z "${LOGIN_USER}" ]]; then
  echo "UI_SMOKE_LOGIN_USER must be set in ${ENV_FILE} (run scripts/ui-smoke/setup.sh to regenerate defaults)." >&2
  exit 1
fi

if [[ -z "${LOGIN_PASSWORD}" ]]; then
  echo "UI_SMOKE_LOGIN_PASSWORD must be set in ${ENV_FILE} (run scripts/ui-smoke/setup.sh to regenerate defaults)." >&2
  exit 1
fi

if [[ -z "${LEXICAL_ENTRY_ID:-}" ]] || [[ -z "${FORM_ID:-}" ]]; then
  echo "LEXICAL_ENTRY_ID and FORM_ID must be present in ${ENV_FILE}." >&2
  exit 1
fi

"${SCRIPT_DIR}/start-server.sh"
"${SCRIPT_DIR}/wait-for-server.sh"

rm -f "${COOKIE_JAR}"

login_url="${BASE_URL}/login"
curl -sS -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" "${login_url}" -o "${LOGIN_HTML}"
python3 "${EXTRACT_FORM}" --html-file "${LOGIN_HTML}" --form-id "loginForm" > "${LOGIN_JSON}"

login_post_url="$(to_absolute_url "$(jq -r '.action' "${LOGIN_JSON}")")"

declare -a login_data_args
build_data_args "${LOGIN_JSON}" login_data_args
login_data_args+=(--data-urlencode "Users[email]=${LOGIN_USER}")
login_data_args+=(--data-urlencode "Users[password]=${LOGIN_PASSWORD}")

login_status="$(curl -sS -o "${LOGIN_RESPONSE_BODY}" -w '%{http_code}' \
  -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" \
  -X POST \
  "${login_data_args[@]}" \
  "${login_post_url}")"

"${ASSERT_HTTP}" \
  "editor-persistence-login" \
  "POST" \
  "${login_post_url}" \
  "302|303" \
  "${login_status}" \
  "${LOGIN_RESPONSE_BODY}"

edit_url="${BASE_URL}/language-dictionary/lexical-entries/${LEXICAL_ENTRY_ID}/forms/${FORM_ID}/edit"
edit_status="$(curl -sS -o "${EDITOR_HTML}" -w '%{http_code}' -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" "${edit_url}")"

"${ASSERT_HTTP}" \
  "editor-persistence-editor-page" \
  "GET" \
  "${edit_url}" \
  "200" \
  "${edit_status}" \
  "${EDITOR_HTML}" \
  "form-editor-form-${FORM_ID}"

python3 "${EXTRACT_FORM}" --html-file "${EDITOR_HTML}" --form-id "form-editor-form-${FORM_ID}" > "${EDITOR_JSON}"

ORIGINAL_ORDER_INDEX="$(jq -r '.fields["order_index"] // ""' "${EDITOR_JSON}")"
if [[ ! "${ORIGINAL_ORDER_INDEX}" =~ ^[0-9]+$ ]]; then
  echo "order_index is missing or non-numeric in extracted editor form." >&2
  exit 1
fi

TEMP_ORDER_INDEX="$((ORIGINAL_ORDER_INDEX + 1))"
RESTORE_PENDING=1

update_post_url="$(to_absolute_url "$(jq -r '.action' "${EDITOR_JSON}")")"

declare -a update_data_args
build_form_data_args "${EDITOR_JSON}" "order_index" "${TEMP_ORDER_INDEX}" update_data_args

update_status="$(curl -sS -o "${UPDATE_RESPONSE_BODY}" -w '%{http_code}' \
  -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" \
  -X POST \
  "${update_data_args[@]}" \
  "${update_post_url}")"

"${ASSERT_HTTP}" \
  "editor-persistence-update-order-index" \
  "POST" \
  "${update_post_url}" \
  "302|303" \
  "${update_status}" \
  "${UPDATE_RESPONSE_BODY}"

reload_status="$(curl -sS -o "${RELOAD_HTML}" -w '%{http_code}' -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" "${edit_url}")"
"${ASSERT_HTTP}" \
  "editor-persistence-reload-after-update" \
  "GET" \
  "${edit_url}" \
  "200" \
  "${reload_status}" \
  "${RELOAD_HTML}" \
  "form-editor-form-${FORM_ID}"
python3 "${EXTRACT_FORM}" --html-file "${RELOAD_HTML}" --form-id "form-editor-form-${FORM_ID}" > "${RELOAD_JSON}"

persisted_temp="$(jq -r '.fields["order_index"] // ""' "${RELOAD_JSON}")"
if [[ "${persisted_temp}" != "${TEMP_ORDER_INDEX}" ]]; then
  echo "order_index did not persist after update. expected=${TEMP_ORDER_INDEX} actual=${persisted_temp}" >&2
  exit 1
fi

restore_post_url="$(to_absolute_url "$(jq -r '.action' "${RELOAD_JSON}")")"

declare -a restore_data_args
build_form_data_args "${RELOAD_JSON}" "order_index" "${ORIGINAL_ORDER_INDEX}" restore_data_args

restore_status="$(curl -sS -o "${RESTORE_RESPONSE_BODY}" -w '%{http_code}' \
  -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" \
  -X POST \
  "${restore_data_args[@]}" \
  "${restore_post_url}")"

"${ASSERT_HTTP}" \
  "editor-persistence-restore-order-index" \
  "POST" \
  "${restore_post_url}" \
  "302|303" \
  "${restore_status}" \
  "${RESTORE_RESPONSE_BODY}"

final_status="$(curl -sS -o "${FINAL_HTML}" -w '%{http_code}' -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" "${edit_url}")"
"${ASSERT_HTTP}" \
  "editor-persistence-final-reload" \
  "GET" \
  "${edit_url}" \
  "200" \
  "${final_status}" \
  "${FINAL_HTML}" \
  "form-editor-form-${FORM_ID}"
python3 "${EXTRACT_FORM}" --html-file "${FINAL_HTML}" --form-id "form-editor-form-${FORM_ID}" > "${FINAL_JSON}"

restored_order_index="$(jq -r '.fields["order_index"] // ""' "${FINAL_JSON}")"
if [[ "${restored_order_index}" != "${ORIGINAL_ORDER_INDEX}" ]]; then
  echo "order_index restore verification failed. expected=${ORIGINAL_ORDER_INDEX} actual=${restored_order_index}" >&2
  exit 1
fi

RESTORE_PENDING=0

echo "[ui-smoke] editor form persistence check passed. order_index original=${ORIGINAL_ORDER_INDEX} temporary=${TEMP_ORDER_INDEX} restored=${restored_order_index}."
