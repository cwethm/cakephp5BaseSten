# Prompt 15 — DynamicFormHelper Active Responsibility Audit

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making any changes.

## Goal

Run a rewritten active-path-only DynamicFormHelper responsibility audit.

This replaces the old Prompt 1.4 style. Do not use old review-copy assumptions.

Audit the current active `DynamicFormHelper` and extract or clarify exactly one responsibility only if tests prove it is needed.

---

## Current active state

Active helper:

- `plugins/LemonTools/src/View/Helper/DynamicFormHelper.php`

Active test:

- `tests/TestCase/LemonTools/View/DynamicFormHelperContractTest.php`

Known existing methods may include:

- `isAvailable()`
- `normalizeFieldName()`
- `fieldPathSegments()`
- `fieldDomId()`
- maybe one tiny render method if previous prompts were run

Deleted review-copy paths must not be referenced.

---

## Required investigation

Before editing:

1. inspect active DynamicFormHelper;
2. inspect active DynamicFormHelper tests;
3. list current responsibilities;
4. identify whether any method is doing more than one thing;
5. identify one and only one safe responsibility boundary to clarify;
6. if no extraction is needed yet, add a contract test documenting current boundaries and make no production code change.

---

## Test-first rule

If a responsibility boundary needs code change:

1. add the smallest failing test first;
2. run targeted test and confirm expected failure;
3. make the minimum implementation change;
4. rerun targeted test.

If no behavior gap exists, add only a documentation/contract test if useful.

---

## Constraints

Do not:

- add new rendering architecture;
- add JavaScript;
- modify templates;
- touch DataTableHelper;
- touch RowRendererHelper;
- touch FormatterRegistry;
- touch smoke scripts;
- touch LanguageDictionary controllers;
- reference deleted review-copy paths;
- do more than one responsibility change.

---

## Validation

Run targeted test:

```bash
composer run test -- tests/TestCase/LemonTools/View/DynamicFormHelperContractTest.php
```

Then run full gate:

```bash
./scripts/check-review-copy-test-boundary.sh
composer run test
npm run test:lemon-tools:integration
npx vitest run plugins/LemonTools/tests/js/integration/WholePageRoundRobin.integration.test.js
bash scripts/ui-smoke/run-all.sh
```

Verify cleanup:

```bash
if lsof -iTCP:8765 -sTCP:LISTEN -Pn >/dev/null 2>&1; then
  echo 'PORT_8765_LISTENING=yes'
  lsof -iTCP:8765 -sTCP:LISTEN -Pn
else
  echo 'PORT_8765_LISTENING=no'
fi

if [ -f scripts/ui-smoke/.server.pid ]; then
  echo '.server.pid_exists=yes'
  cat scripts/ui-smoke/.server.pid
else
  echo '.server.pid_exists=no'
fi
```

---

## Commit

Commit only files required for this single responsibility slice.

Suggested commit message depends on outcome.

---

## Final report

Include:

- responsibilities found;
- one boundary chosen;
- tests added/updated;
- implementation changed or not;
- full validation results;
- exact commands run;
- cleanup verification;
- files changed;
- remaining local-only noise;
- recommended next slice.
