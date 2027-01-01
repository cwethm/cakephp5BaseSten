# Copilot Engineering Protocol

## Core Rules

- Read this document before every coding task.
- Never write production code before first writing the tests that will verify it.
- Every implementation must be justified by an existing failing test or an explicit roadmap requirement.
- If the current slice cannot be verified by automated tests, stop and explain why instead of guessing.
- Never proceed to the next slice until the entire regression gate is green and I explicitly approve continuation.

## Working Style

- Work in small, reviewable slices.
- Minimize diffs.
- Do not refactor unrelated code.
- Reuse existing project architecture.
- When uncertain, ask instead of guessing.
- Present alternatives with trade-offs when more than one reasonable implementation exists.

## Quality Gate

Before marking a slice complete:

- PHPUnit passes.
- JavaScript tests pass.
- Smoke tests pass.
- No unrelated files modified.
- Provide a concise report of:
  - Tests added
  - Code changed
  - Commands run
  - Remaining risks
