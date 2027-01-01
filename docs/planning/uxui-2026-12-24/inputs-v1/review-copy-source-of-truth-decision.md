# Review Copy Source-Of-Truth Decision

Date: 2026-07-14
Scope: ownership boundary only (no feature work)

## Decision

`sten5-project-review-copy` is temporary migration staging, not canonical runtime source.

## Evidence

- Runtime/plugin wiring uses active plugin roots under `plugins/`.
- `composer.json` autoload does not reference `sten5-project-review-copy`.
- Active plugin loading references `LemonTools` via normal plugin loading and plugin map.
- Existing docs already describe `sten5-project-review-copy` as transitional/review material and planned for removal.
- The former active test dependency on review-copy helper code has been removed.

## Boundary Rules

- No new active tests may depend on `sten5-project-review-copy`.
- Active tests must load helper contracts from `plugins/LemonTools` only.
- Helper-related prompts must not expand dependency on review-copy helpers.

## Guard

A lightweight guard script is provided:

- `scripts/check-review-copy-test-boundary.sh`

It fails if any active test references `sten5-project-review-copy`.

## Prompt Guidance

- Prompt 1.4 DynamicFormHelper Responsibility Audit: rewrite first; do not execute against review-copy helper paths.
- Prompt 1.5 Formatter Registry Hardening: can proceed only in active LemonTools config/presentation paths, or rewrite if helper-level formatter behavior is required.

## Follow-up Slice Recommendation

Use future helper slices to migrate only additional helper surfaces that are still genuinely needed in active `plugins/LemonTools`.
