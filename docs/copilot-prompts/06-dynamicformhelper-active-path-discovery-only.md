# Prompt 06 — DynamicFormHelper Active-Path Discovery Only

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md`.

## Goal

Perform a read-only discovery checkpoint for DynamicFormHelper before any implementation prompt is run.

Do not write code.

Do not commit.

Do not run Prompt 1.4 as-is.

---

## Reason

DynamicFormHelper was previously found only in the legacy review-copy staging tree, which is migration staging and not canonical runtime source.

Before any DynamicFormHelper work, determine whether there is now an active helper path to target, or whether a migration slice is required.

---

## Required investigation

1. Search for `DynamicFormHelper` across the workspace, excluding vendor/tmp.
2. Identify whether any active runtime code uses it.
3. Identify whether any active tests use it.
4. Inspect composer/plugin autoloading for active LemonTools.
5. Identify the minimum active-path migration plan if it is still only in review-copy.
6. Confirm `scripts/check-review-copy-test-boundary.sh` status.
7. Do not touch files.

---

## Output report

Include:

- whether DynamicFormHelper exists in active paths
- whether runtime code uses it
- whether active tests use it
- whether review-copy is still the only source
- whether Prompt 1.4 can run safely as-is
- exact rewrite needed for Prompt 1.4 if not safe
- recommended next implementation slice

No files changed.
