#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "${ROOT_DIR}"

mapfile -t refs < <(grep -RIl "sten5-project-review-copy" tests 2>/dev/null || true)

if [[ ${#refs[@]} -eq 0 ]]; then
  echo "[boundary-check] PASS: no test files reference sten5-project-review-copy."
  exit 0
fi

echo "[boundary-check] FAIL: test references to sten5-project-review-copy found:"
for file in "${refs[@]}"; do
  echo " - ${file}"
done
exit 1
