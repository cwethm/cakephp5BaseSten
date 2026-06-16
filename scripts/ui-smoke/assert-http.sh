#!/usr/bin/env bash
set -euo pipefail

if [[ $# -lt 6 ]]; then
  echo "Usage: $0 <case> <method> <url> <expected_status_regex> <actual_status> <body_file> [marker]" >&2
  exit 2
fi

case_name="$1"
method="$2"
url="$3"
expected_status="$4"
actual_status="$5"
body_file="$6"
marker="${7:-}"

status_match="no"
if [[ "$actual_status" =~ ^(${expected_status})$ ]]; then
  status_match="yes"
fi

marker_match="n/a"
if [[ -n "$marker" ]]; then
  if grep -Fq -- "$marker" "$body_file"; then
    marker_match="yes"
  else
    marker_match="no"
  fi
fi

echo "[ui-smoke] case=${case_name} method=${method} url=${url} expected_status=${expected_status} actual_status=${actual_status} status_match=${status_match} marker=${marker:-<none>} marker_match=${marker_match}"

if [[ "$status_match" != "yes" ]]; then
  exit 1
fi

if [[ "$marker_match" == "no" ]]; then
  exit 1
fi
