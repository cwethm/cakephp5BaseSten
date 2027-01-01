# Prompt 07 — Review-Copy Delete Readiness Audit

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md`.

## Goal

Perform a read-only audit to determine what remains before `sten5-project-review-copy` can be deleted or converted to archived reference material.

Do not delete anything.

Do not modify files.

Do not commit.

---

## Required investigation

1. Run `./scripts/check-review-copy-test-boundary.sh`.
2. Search all active code/tests/docs/config for `sten5-project-review-copy`.
3. Identify whether any tests still depend on it.
4. Identify whether any docs still describe it as transitional.
5. Identify whether any prompt files still instruct Copilot to work inside it.
6. Identify whether any helper code remains only in review-copy and still matters.
7. Identify whether a deletion would break tests, docs, or prompts.

---

## Output report

Include:

- all remaining references grouped by docs/tests/scripts/prompts/config
- whether delete is safe now
- what would break if deleted
- migration tasks remaining
- prompts that need rewriting
- recommended next slice

No files changed.
