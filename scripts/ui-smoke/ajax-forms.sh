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
WORK_DIR="${SCRIPT_DIR}/.work"
mkdir -p "${WORK_DIR}"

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

run_ajax_form_case() {
  local case_name="$1"
  local edit_url="$2"
  local form_id="$3"
  local expected_status="$4"
  local marker="$5"
  shift 5

  local html_file="${WORK_DIR}/${case_name}-form.html"
  local json_file="${WORK_DIR}/${case_name}-form.json"
  local body_file="${WORK_DIR}/${case_name}-response-body.txt"

  curl -sS -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" "${edit_url}" -o "${html_file}"
  python3 "${EXTRACT_FORM}" --html-file "${html_file}" --form-id "${form_id}" > "${json_file}"

  local action
  action="$(jq -r '.action' "${json_file}")"
  local post_url
  post_url="$(to_absolute_url "${action}")"

  declare -a data_args
  build_data_args "${json_file}" data_args

  while [[ $# -gt 0 ]]; do
    data_args+=(--data-urlencode "$1")
    shift
  done

  local status
  status="$(curl -sS -o "${body_file}" -w '%{http_code}' \
    -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" \
    -H 'X-Sten-Response-Mode: fragment' \
    -H 'Accept: application/json' \
    -X POST \
    "${data_args[@]}" \
    "${post_url}")"

  "${ASSERT_HTTP}" \
    "${case_name}" \
    "POST" \
    "${post_url}" \
    "${expected_status}" \
    "${status}" \
    "${body_file}" \
    "${marker}"
}

# Valid AJAX representation update
run_ajax_form_case \
  "ajax-representation-valid" \
  "${BASE_URL}/language-dictionary/forms/${FORM_ID}/representations/${REPRESENTATION_ID}/edit" \
  "representation-form-${REPRESENTATION_ID}" \
  "200" \
  '"success":true' \
  "value=Smoke Representation Value"

# Invalid representation (empty value)
run_ajax_form_case \
  "ajax-representation-invalid" \
  "${BASE_URL}/language-dictionary/forms/${FORM_ID}/representations/${REPRESENTATION_ID}/edit" \
  "representation-form-${REPRESENTATION_ID}" \
  "422" \
  '"kind":"validation"' \
  "value="

# Stale lock_version conflict
run_ajax_form_case \
  "ajax-stale-lock" \
  "${BASE_URL}/language-dictionary/forms/${FORM_ID}/properties/${PROPERTY_ASSIGNMENT_ID}/edit" \
  "form-property-edit-form-${PROPERTY_ASSIGNMENT_ID}" \
  "400" \
  'Tampered field `lock_version`' \
  "lock_version=0" \
  "property_uri=http://www.lexinfo.net/ontology/3.0/lexinfo#number" \
  "value_uri=http://www.lexinfo.net/ontology/3.0/lexinfo#plural"

# Invalid semantic controlled value
run_ajax_form_case \
  "ajax-semantic-invalid" \
  "${BASE_URL}/language-dictionary/forms/${FORM_TWO_ID}/properties/add" \
  "form-property-add-form-${FORM_TWO_ID}" \
  "422" \
  '"kind":"validation"' \
  "property_uri=http://www.lexinfo.net/ontology/3.0/lexinfo#number" \
  "value_uri=http://www.lexinfo.net/ontology/3.0/lexinfo#noun"

# Wrong route parent should be explicit not-found status.
wrong_route_url="${BASE_URL}/language-dictionary/forms/${FORM_TWO_ID}/properties/${PROPERTY_ASSIGNMENT_ID}/edit"
wrong_route_body="${WORK_DIR}/wrong-route-parent-body.txt"
wrong_route_status="$(curl -sS -o "${wrong_route_body}" -w '%{http_code}' -c "${COOKIE_JAR}" -b "${COOKIE_JAR}" "${wrong_route_url}")"
"${ASSERT_HTTP}" \
  "wrong-route-parent" \
  "GET" \
  "${wrong_route_url}" \
  "404" \
  "${wrong_route_status}" \
  "${wrong_route_body}"

echo "[ui-smoke] ajax form cases passed."
