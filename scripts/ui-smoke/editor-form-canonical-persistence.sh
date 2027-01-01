#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ENV_FILE="${SCRIPT_DIR}/.ui-smoke.env"
ASSERT_HTTP="${SCRIPT_DIR}/assert-http.sh"
EXTRACT_FORM="${SCRIPT_DIR}/extract-form.py"
COOKIE_JAR="${SCRIPT_DIR}/.ui-smoke.cookies"
WORK_DIR="${SCRIPT_DIR}/.work"

mkdir -p "${WORK_DIR}"

LOGIN_HTML="${WORK_DIR}/editor-canonical-login.html"
LOGIN_JSON="${WORK_DIR}/editor-canonical-login.json"
LOGIN_RESPONSE_BODY="${WORK_DIR}/editor-canonical-login-response-body.txt"
EDITOR_HTML="${WORK_DIR}/editor-canonical-editor.html"
EDITOR_JSON="${WORK_DIR}/editor-canonical-editor.json"
UPDATE_RESPONSE_BODY="${WORK_DIR}/editor-canonical-update-response-body.txt"
RELOAD_HTML="${WORK_DIR}/editor-canonical-reload.html"
RELOAD_JSON="${WORK_DIR}/editor-canonical-reload.json"
RESTORE_RESPONSE_BODY="${WORK_DIR}/editor-canonical-restore-response-body.txt"
FINAL_HTML="${WORK_DIR}/editor-canonical-final.html"
FINAL_JSON="${WORK_DIR}/editor-canonical-final.json"

ORIGINAL_CANONICAL=""
TEMP_CANONICAL=""
RESTORE_PENDING=0

BASE_URL=""

cleanup() {
  if [[ "${UI_SMOKE_ISOLATED:-0}" == 1 || -n "${LD_ISOLATED_ROOT:-}" ]]; then
    source "${SCRIPT_DIR}/../test-db/run-isolated-gates.sh"
    isolated_smoke_cleanup "${SCRIPT_DIR}"
    return
  fi
  if [[ "${RESTORE_PENDING}" -eq 1 ]] && [[ -n "${ORIGINAL_CANONICAL}" ]] && [[ -f "${RELOAD_JSON}" ]]; then
    set +e

    reload_action="$(jq -r '.action' "${RELOAD_JSON}")"
    if [[ -n "${reload_action}" ]]; then
      if [[ "${reload_action}" =~ ^https?:// ]]; then
        restore_url="${reload_action}"
      else
        restore_url="${BASE_URL}${reload_action}"
      fi

      declare -a restore_args
      build_form_data_args "${RELOAD_JSON}" "is_canonical" "${ORIGINAL_CANONICAL}" restore_args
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

fetch_sibling_state() {
  local lexical_entry_id="$1"
  local form_id="$2"

  if [[ "${UI_SMOKE_ISOLATED:-0}" == 1 || -n "${LD_ISOLATED_ROOT:-}" ]]; then
    (
      source "${SCRIPT_DIR}/../test-db/run-isolated-gates.sh"
      isolated_context browser
      if [[ "${SMOKE_DB}" != "${DB_DATABASE}" || ! "${lexical_entry_id}" =~ ^[0-9]+$ ||
        ! "${form_id}" =~ ^[0-9]+$ ]]; then
        isolated_fail 'Unexpected canonical persistence target or fixture IDs.'
        exit 2
      fi
      isolated_verify_database
      isolated_mysql --execute \
        "SELECT CONCAT(id,':',is_canonical) FROM forms WHERE lexical_entry_id=${lexical_entry_id} AND id <> ${form_id} ORDER BY id ASC;"
    )
    return
  fi
  MYSQL_PWD="${DB_PASSWORD}" mysql -N -B \
    -h "${DB_HOST}" -P "${DB_PORT}" -u "${DB_USERNAME}" "${SMOKE_DB}" \
    -e "SELECT CONCAT(id,':',is_canonical) FROM forms WHERE lexical_entry_id=${lexical_entry_id} AND id <> ${form_id} ORDER BY id ASC;"
}

"${SCRIPT_DIR}/setup.sh"

if [[ -f "${ENV_FILE}" ]]; then
  # shellcheck disable=SC1090
  source "${ENV_FILE}"
fi

BASE_URL="${UI_SMOKE_BASE_URL:-http://127.0.0.1:8765}"
LOGIN_USER="${UI_SMOKE_LOGIN_USER:-}"
LOGIN_PASSWORD="${UI_SMOKE_LOGIN_PASSWORD:-}"
DB_HOST="${DB_HOST:-127.0.0.1}"
DB_PORT="${DB_PORT:-3306}"
DB_USERNAME="${DB_USERNAME:-cake}"
DB_PASSWORD="${DB_PASSWORD:-cake}"
SMOKE_DB="${UI_SMOKE_DB:-scratch_repro}"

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
  "editor-canonical-login" \
  "POST" \
  "${login_post_url}" \
  "302|303" \
  "${login_status}" \
  "${LOGIN_RESPONSE_BODY}"

edit_url="${BASE_URL}/language-dictionary/lexical-entries/${LEXICAL_ENTRY_ID}/forms/${FORM_ID}/edit"
edit_status="$(curl -sS -o "${EDITOR_HTML}" -w '%{http_code}' -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" "${edit_url}")"

"${ASSERT_HTTP}" \
  "editor-canonical-editor-page" \
  "GET" \
  "${edit_url}" \
  "200" \
  "${edit_status}" \
  "${EDITOR_HTML}" \
  "form-editor-form-${FORM_ID}"

python3 "${EXTRACT_FORM}" --html-file "${EDITOR_HTML}" --form-id "form-editor-form-${FORM_ID}" > "${EDITOR_JSON}"

ORIGINAL_CANONICAL="$(jq -r '.fields["is_canonical"] // ""' "${EDITOR_JSON}")"
if [[ "${ORIGINAL_CANONICAL}" != "0" && "${ORIGINAL_CANONICAL}" != "1" ]]; then
  echo "is_canonical is missing or not normalized to 0/1 in extracted editor form." >&2
  exit 1
fi

# Safe reversible canonical mutation for current smoke fixture is toggling 1 -> 0 -> 1.
if [[ "${ORIGINAL_CANONICAL}" != "1" ]]; then
  echo "Expected original is_canonical=1 for safe reversible workflow, got ${ORIGINAL_CANONICAL}." >&2
  exit 1
fi

TEMP_CANONICAL="0"
RESTORE_PENDING=1

sibling_before="$(fetch_sibling_state "${LEXICAL_ENTRY_ID}" "${FORM_ID}")"

update_post_url="$(to_absolute_url "$(jq -r '.action' "${EDITOR_JSON}")")"

declare -a update_data_args
build_form_data_args "${EDITOR_JSON}" "is_canonical" "${TEMP_CANONICAL}" update_data_args

update_status="$(curl -sS -o "${UPDATE_RESPONSE_BODY}" -w '%{http_code}' \
  -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" \
  -X POST \
  "${update_data_args[@]}" \
  "${update_post_url}")"

"${ASSERT_HTTP}" \
  "editor-canonical-update" \
  "POST" \
  "${update_post_url}" \
  "302|303" \
  "${update_status}" \
  "${UPDATE_RESPONSE_BODY}"

reload_status="$(curl -sS -o "${RELOAD_HTML}" -w '%{http_code}' -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" "${edit_url}")"
"${ASSERT_HTTP}" \
  "editor-canonical-reload-after-update" \
  "GET" \
  "${edit_url}" \
  "200" \
  "${reload_status}" \
  "${RELOAD_HTML}" \
  "form-editor-form-${FORM_ID}"
python3 "${EXTRACT_FORM}" --html-file "${RELOAD_HTML}" --form-id "form-editor-form-${FORM_ID}" > "${RELOAD_JSON}"

persisted_temp="$(jq -r '.fields["is_canonical"] // ""' "${RELOAD_JSON}")"
if [[ "${persisted_temp}" != "${TEMP_CANONICAL}" ]]; then
  echo "is_canonical did not persist after update. expected=${TEMP_CANONICAL} actual=${persisted_temp}" >&2
  exit 1
fi

sibling_after_update="$(fetch_sibling_state "${LEXICAL_ENTRY_ID}" "${FORM_ID}")"
if [[ "${sibling_after_update}" != "${sibling_before}" ]]; then
  echo "Sibling canonical state changed unexpectedly after update." >&2
  echo "before=${sibling_before}" >&2
  echo "after=${sibling_after_update}" >&2
  exit 1
fi

restore_post_url="$(to_absolute_url "$(jq -r '.action' "${RELOAD_JSON}")")"

declare -a restore_data_args
build_form_data_args "${RELOAD_JSON}" "is_canonical" "${ORIGINAL_CANONICAL}" restore_data_args

restore_status="$(curl -sS -o "${RESTORE_RESPONSE_BODY}" -w '%{http_code}' \
  -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" \
  -X POST \
  "${restore_data_args[@]}" \
  "${restore_post_url}")"

"${ASSERT_HTTP}" \
  "editor-canonical-restore" \
  "POST" \
  "${restore_post_url}" \
  "302|303" \
  "${restore_status}" \
  "${RESTORE_RESPONSE_BODY}"

final_status="$(curl -sS -o "${FINAL_HTML}" -w '%{http_code}' -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" "${edit_url}")"
"${ASSERT_HTTP}" \
  "editor-canonical-final-reload" \
  "GET" \
  "${edit_url}" \
  "200" \
  "${final_status}" \
  "${FINAL_HTML}" \
  "form-editor-form-${FORM_ID}"
python3 "${EXTRACT_FORM}" --html-file "${FINAL_HTML}" --form-id "form-editor-form-${FORM_ID}" > "${FINAL_JSON}"

restored_canonical="$(jq -r '.fields["is_canonical"] // ""' "${FINAL_JSON}")"
if [[ "${restored_canonical}" != "${ORIGINAL_CANONICAL}" ]]; then
  echo "is_canonical restore verification failed. expected=${ORIGINAL_CANONICAL} actual=${restored_canonical}" >&2
  exit 1
fi

sibling_after_restore="$(fetch_sibling_state "${LEXICAL_ENTRY_ID}" "${FORM_ID}")"
if [[ "${sibling_after_restore}" != "${sibling_before}" ]]; then
  echo "Sibling canonical state changed unexpectedly after restore." >&2
  echo "before=${sibling_before}" >&2
  echo "after=${sibling_after_restore}" >&2
  exit 1
fi

RESTORE_PENDING=0

echo "[ui-smoke] editor canonical persistence check passed. is_canonical original=${ORIGINAL_CANONICAL} temporary=${TEMP_CANONICAL} restored=${restored_canonical}; sibling_before=${sibling_before}; sibling_after_restore=${sibling_after_restore}."
