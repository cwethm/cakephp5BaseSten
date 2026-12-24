# Integration handoff v1

## Status and authority
Repository: https://github.com/cwethm/cakephp5BaseSten/
Requested branch (exact): `ai_team_digging1dec2426`.
Branch creation: **NOT_RUN / NOT_CREATED by this team**. The human requested this branch; the document-only team lacks Git authority/capability and cannot delegate around that boundary. An authorized Git-capable operator must perform the requested action. No claim is made about whether this name already exists remotely. No code, commits, push, pull request, merge or deployment was produced.

## Operator handoff — not executed
1. Reuse the existing authorized checkout, if any; inspect worktree state and existing local/remote branch names without disturbing unrelated changes.
2. Confirm the intended base from repository `main` and record its exact commit; do not silently use the historical August report commit. Resolve an existing requested branch without deleting or resetting it.
3. Create the exact requested branch only through the authorized Git workflow. Return branch name, base SHA, checkout state and creation result to the coordinator. Branch existence alone grants no implementation or publishing approval.
4. Supply a scoped active-source manifest and baseline evidence so the proposed slice file allowlists and exact commands can be finalized.

## Minimum current evidence needed
- HEAD/base, branch and relevant dirty-file manifest; actual PHP/CakePHP/Node/npm/test-tool versions.
- Current engineering protocol, composer/package scripts, PHPUnit/Vitest configuration, CI and canonical test setup declarations; no secrets or database dumps.
- Active representation controller/actions, forms/templates/elements, route declarations, involved response DTOs, modal/form/focus bindings and their tests.
- Actual runtime binder include/asset paths (historical docs mention both application-root and plugin paths).
- Representation response negotiation, fragment target policy, current field names and protected-form/lock behavior.
- Baseline and rerun logs for separate LanguageDictionary/root/LemonInterop/LemonTools diagnostic suites, JS including nonzero WholePageRoundRobin, boundary guard, smoke/persistence, PHPCS/PHPStan, and any browser/CI coverage.
- Test/smoke DB setup using existing conventions, IPv4 `127.0.0.1:8765` setup and port/PID cleanup evidence. No production access required.

## Implementation gates
Current documents are review drafts, not executable approval. Finalize the reviewed design, test plan and slice versions against current evidence. Required external plan reviews are BLOCKED until the prescribed Copilot/Devin/Kilo review workflow is available through authorized operators. Internal document reviews do not replace it. Human approval must name exact versions and current base/scope.

Tests precede production changes. Preserve acceptance criteria and existing verifiers; no suppression to pass. Full regression green and explicit human continuation are required for each next slice. Out-of-scope baseline failures require an approved scope amendment, not an automatic waiver. Independent verification and required patch review precede any implementation commit/push. No direct worker publishing; use the separately authorized publishing gate. Human beta acceptance and final merge/deploy approval remain separate.

## Exclusions
No DAM migrations/destructive cleanup, credentials handling, new paid provider runs, disabled AI/media feature activation, global helper rollout or plugin rename. No broad repository rewrite. Existing hosted AI access remains the intended provider path; no local-only inference requirement.
