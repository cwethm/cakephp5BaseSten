#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ENV_FILE="${SCRIPT_DIR}/.ui-smoke.env"
ASSERT_HTTP="${SCRIPT_DIR}/assert-http.sh"
EXTRACT_FORM="${SCRIPT_DIR}/extract-form.py"
COOKIE_JAR="${SCRIPT_DIR}/.ui-smoke.cookies"
WORK_DIR="${SCRIPT_DIR}/.work"

mkdir -p "${WORK_DIR}"

LOGIN_HTML="${WORK_DIR}/editor-role-persistence-login.html"
LOGIN_JSON="${WORK_DIR}/editor-role-persistence-login.json"
LOGIN_RESPONSE_BODY="${WORK_DIR}/editor-role-persistence-login-response-body.txt"
EDITOR_HTML="${WORK_DIR}/editor-role-persistence-editor.html"
EDITOR_JSON="${WORK_DIR}/editor-role-persistence-editor.json"
ROLE_OPTIONS_JSON="${WORK_DIR}/editor-role-persistence-role-options.json"
UPDATE_RESPONSE_BODY="${WORK_DIR}/editor-role-persistence-update-response-body.txt"
RELOAD_HTML="${WORK_DIR}/editor-role-persistence-reload.html"
RELOAD_JSON="${WORK_DIR}/editor-role-persistence-reload.json"
RESTORE_RESPONSE_BODY="${WORK_DIR}/editor-role-persistence-restore-response-body.txt"
FINAL_HTML="${WORK_DIR}/editor-role-persistence-final.html"
FINAL_JSON="${WORK_DIR}/editor-role-persistence-final.json"

ORIGINAL_FORM_ROLE_ID=""
TEMP_FORM_ROLE_ID=""
RESTORE_PENDING=0

cleanup() {
  if [[ "${UI_SMOKE_ISOLATED:-0}" == 1 || -n "${LD_ISOLATED_ROOT:-}" ]]; then
    source "${SCRIPT_DIR}/../test-db/run-isolated-gates.sh"
    isolated_smoke_cleanup "${SCRIPT_DIR}"
    return
  fi
  if [[ "${RESTORE_PENDING}" -eq 1 ]] && [[ -f "${RELOAD_JSON}" ]]; then
    set +e

    reload_action="$(jq -r '.action' "${RELOAD_JSON}")"
    if [[ -n "${reload_action}" ]]; then
      if [[ "${reload_action}" =~ ^https?:// ]]; then
        restore_url="${reload_action}"
      else
        restore_url="${BASE_URL}${reload_action}"
      fi

      declare -a restore_args
      build_form_data_args "${RELOAD_JSON}" "form_role_id" "${ORIGINAL_FORM_ROLE_ID}" restore_args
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
  rm -f "${EDITOR_HTML}" "${EDITOR_JSON}" "${ROLE_OPTIONS_JSON}" "${UPDATE_RESPONSE_BODY}"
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
  "editor-role-persistence-login" \
  "POST" \
  "${login_post_url}" \
  "302|303" \
  "${login_status}" \
  "${LOGIN_RESPONSE_BODY}"

edit_url="${BASE_URL}/language-dictionary/lexical-entries/${LEXICAL_ENTRY_ID}/forms/${FORM_ID}/edit"
edit_status="$(curl -sS -o "${EDITOR_HTML}" -w '%{http_code}' -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" "${edit_url}")"

"${ASSERT_HTTP}" \
  "editor-role-persistence-editor-page" \
  "GET" \
  "${edit_url}" \
  "200" \
  "${edit_status}" \
  "${EDITOR_HTML}" \
  "form-editor-form-${FORM_ID}"

python3 "${EXTRACT_FORM}" --html-file "${EDITOR_HTML}" --form-id "form-editor-form-${FORM_ID}" > "${EDITOR_JSON}"

if [[ "$(jq -r '.fields | has("form_role_id")' "${EDITOR_JSON}")" != "true" ]]; then
  echo "form_role_id field is missing from extracted editor form." >&2
  exit 1
fi

export FORM_ID
export EDITOR_HTML
python3 - <<'PY' > "${ROLE_OPTIONS_JSON}"
import json
import os
import sys
from html.parser import HTMLParser
from pathlib import Path

html = Path(os.environ['EDITOR_HTML']).read_text(encoding='utf-8', errors='ignore')
form_id = f"form-editor-form-{os.environ['FORM_ID']}"

class RoleOptionExtractor(HTMLParser):
    def __init__(self):
        super().__init__()
        self.in_target_form = False
        self.in_select = False
        self.control_type = 'unknown'
        self.options = []
    def handle_starttag(self, tag, attrs):
        a = {k: (v if v is not None else '') for k, v in attrs}
        if tag == 'form':
            if a.get('id') == form_id:
                self.in_target_form = True
            return
        if not self.in_target_form:
            return
        if tag == 'select' and a.get('name') == 'form_role_id':
            self.control_type = 'select'
            self.in_select = True
            return
        if tag == 'input' and a.get('name') == 'form_role_id':
            self.control_type = a.get('type', 'text').lower()
            return
        if tag == 'option' and self.in_select:
            self.options.append({
                'value': a.get('value', ''),
                'selected': 'selected' in a,
            })
    def handle_endtag(self, tag):
        if tag == 'select':
            self.in_select = False
        if tag == 'form' and self.in_target_form:
            self.in_target_form = False

extractor = RoleOptionExtractor()
extractor.feed(html)

selected_value = ''
for option in extractor.options:
    if option['selected']:
        selected_value = option['value']
        break
if selected_value == '' and len(extractor.options) > 0:
    selected_value = extractor.options[0]['value']

payload = {
    'control_type': extractor.control_type,
    'options': [option['value'] for option in extractor.options],
    'non_empty_options': [option['value'] for option in extractor.options if option['value'] != ''],
    'selected_option': selected_value,
}

json.dump(payload, fp=os.sys.stdout)
sys.stdout.write('\n')
PY

control_type="$(jq -r '.control_type' "${ROLE_OPTIONS_JSON}")"
if [[ "${control_type}" != "select" ]]; then
  echo "form_role_id control must be rendered as select for this workflow. actual=${control_type}" >&2
  exit 1
fi

non_empty_count="$(jq -r '.non_empty_options | length' "${ROLE_OPTIONS_JSON}")"
if [[ "${non_empty_count}" -lt 1 ]]; then
  echo "form_role_id has no valid non-empty options in rendered editor HTML." >&2
  exit 1
fi

ORIGINAL_FORM_ROLE_ID="$(jq -r '.fields["form_role_id"] // ""' "${EDITOR_JSON}")"
TEMP_FORM_ROLE_ID="$(jq -r --arg original "${ORIGINAL_FORM_ROLE_ID}" '.non_empty_options[] | select(. != $original) | . ' "${ROLE_OPTIONS_JSON}" | head -n 1)"

if [[ -z "${TEMP_FORM_ROLE_ID}" ]]; then
  TEMP_FORM_ROLE_ID="${ORIGINAL_FORM_ROLE_ID}"
fi

if [[ -z "${TEMP_FORM_ROLE_ID}" ]]; then
  TEMP_FORM_ROLE_ID="$(jq -r '.non_empty_options[0]' "${ROLE_OPTIONS_JSON}")"
fi

if [[ -z "${TEMP_FORM_ROLE_ID}" ]] || [[ "${TEMP_FORM_ROLE_ID}" == "null" ]]; then
  echo "Unable to select a valid non-empty form_role_id option." >&2
  exit 1
fi

if [[ "${TEMP_FORM_ROLE_ID}" == "${ORIGINAL_FORM_ROLE_ID}" ]]; then
  echo "No alternative form_role_id option available. original=${ORIGINAL_FORM_ROLE_ID}" >&2
  exit 1
fi

RESTORE_PENDING=1

update_post_url="$(to_absolute_url "$(jq -r '.action' "${EDITOR_JSON}")")"

declare -a update_data_args
build_form_data_args "${EDITOR_JSON}" "form_role_id" "${TEMP_FORM_ROLE_ID}" update_data_args

update_status="$(curl -sS -o "${UPDATE_RESPONSE_BODY}" -w '%{http_code}' \
  -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" \
  -X POST \
  "${update_data_args[@]}" \
  "${update_post_url}")"

"${ASSERT_HTTP}" \
  "editor-role-persistence-update-form-role-id" \
  "POST" \
  "${update_post_url}" \
  "302|303" \
  "${update_status}" \
  "${UPDATE_RESPONSE_BODY}"

reload_status="$(curl -sS -o "${RELOAD_HTML}" -w '%{http_code}' -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" "${edit_url}")"
"${ASSERT_HTTP}" \
  "editor-role-persistence-reload-after-update" \
  "GET" \
  "${edit_url}" \
  "200" \
  "${reload_status}" \
  "${RELOAD_HTML}" \
  "form-editor-form-${FORM_ID}"
python3 "${EXTRACT_FORM}" --html-file "${RELOAD_HTML}" --form-id "form-editor-form-${FORM_ID}" > "${RELOAD_JSON}"

persisted_temp="$(jq -r '.fields["form_role_id"] // ""' "${RELOAD_JSON}")"
if [[ "${persisted_temp}" != "${TEMP_FORM_ROLE_ID}" ]]; then
  echo "form_role_id did not persist after update. expected=${TEMP_FORM_ROLE_ID} actual=${persisted_temp}" >&2
  exit 1
fi

restore_post_url="$(to_absolute_url "$(jq -r '.action' "${RELOAD_JSON}")")"

declare -a restore_data_args
build_form_data_args "${RELOAD_JSON}" "form_role_id" "${ORIGINAL_FORM_ROLE_ID}" restore_data_args

restore_status="$(curl -sS -o "${RESTORE_RESPONSE_BODY}" -w '%{http_code}' \
  -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" \
  -X POST \
  "${restore_data_args[@]}" \
  "${restore_post_url}")"

"${ASSERT_HTTP}" \
  "editor-role-persistence-restore-form-role-id" \
  "POST" \
  "${restore_post_url}" \
  "302|303" \
  "${restore_status}" \
  "${RESTORE_RESPONSE_BODY}"

final_status="$(curl -sS -o "${FINAL_HTML}" -w '%{http_code}' -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" "${edit_url}")"
"${ASSERT_HTTP}" \
  "editor-role-persistence-final-reload" \
  "GET" \
  "${edit_url}" \
  "200" \
  "${final_status}" \
  "${FINAL_HTML}" \
  "form-editor-form-${FORM_ID}"
python3 "${EXTRACT_FORM}" --html-file "${FINAL_HTML}" --form-id "form-editor-form-${FORM_ID}" > "${FINAL_JSON}"

restored_form_role_id="$(jq -r '.fields["form_role_id"] // ""' "${FINAL_JSON}")"
if [[ "${restored_form_role_id}" != "${ORIGINAL_FORM_ROLE_ID}" ]]; then
  echo "form_role_id restore verification failed. expected=${ORIGINAL_FORM_ROLE_ID} actual=${restored_form_role_id}" >&2
  exit 1
fi

RESTORE_PENDING=0

role_options_joined="$(jq -r '.options | join(",")' "${ROLE_OPTIONS_JSON}")"
echo "[ui-smoke] editor form role persistence check passed. form_role_id original=${ORIGINAL_FORM_ROLE_ID} temporary=${TEMP_FORM_ROLE_ID} restored=${restored_form_role_id}; options=${role_options_joined}."