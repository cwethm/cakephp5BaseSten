#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "${ROOT_DIR}"

allowed_test="tests/TestCase/LemonTools/View/DataTableHelperContractTest.php"

mapfile -t refs < <(grep -RIl "sten5-project-review-copy" tests 2>/dev/null || true)

if [[ ${#refs[@]} -eq 0 ]]; then
  echo "[boundary-check] PASS: no test files reference sten5-project-review-copy."
  exit 0
fi

unexpected=()
for file in "${refs[@]}"; do
  if [[ "${file}" != "${allowed_test}" ]]; then
    unexpected+=("${file}")
  fi
done

if [[ ${#unexpected[@]} -gt 0 ]]; then
  echo "[boundary-check] FAIL: unexpected test references to sten5-project-review-copy found:"
  for file in "${unexpected[@]}"; do
    echo " - ${file}"
  done
  exit 1
fi

echo "[boundary-check] PASS: only allowlisted temporary staging reference remains (${allowed_test})."
