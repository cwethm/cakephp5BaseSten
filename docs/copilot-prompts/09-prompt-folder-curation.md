# Prompt 09 — Prompt Folder Curation and Ordering

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md`.

## Goal

Curate `docs/copilot-prompts` so future Copilot runs follow the current safe order and avoid deprecated/review-copy paths.

This is a docs/prompt-maintenance slice only.

Do not change application code.

---

## Required investigation

1. List all files in `docs/copilot-prompts`.
2. List prompts inside `copilot-prompt-library.zip`.
3. Identify prompts that are safe as-is.
4. Identify prompts that require active-path rewrites.
5. Identify prompts that should be parked because of review-copy or DynamicFormHelper ambiguity.
6. Identify which newly prepared prompts should be added to the folder.
7. Do not run implementation prompts.

---

## Implementation

Create or update a short index file such as:

- `docs/copilot-prompts/README.md`

The index should include:

- recommended run order
- prompts currently parked
- reasons for parking
- warning that review-copy paths are deleted and must not be referenced in new implementation prompts
- reminder to run one prompt at a time and stop after commit/report

---

## Validation

Run any lightweight markdown/check command already available.

Run `git diff --name-only` and confirm only prompt docs changed.

No full PHPUnit/JS gate needed unless project protocol requires it for docs-only changes.

---

## Commit

Commit only prompt-folder documentation files.

## Final report

Include:

- files changed
- recommended run order
- parked prompts
- exact commands/results
- remaining local-only noise
