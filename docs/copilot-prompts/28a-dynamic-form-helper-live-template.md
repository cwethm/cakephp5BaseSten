# Prompt 28A — DynamicFormHelper Live Template Audit Output

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md`.

## Goal

Identify one safe, reachable live-template canary for first runtime
DynamicFormHelper adoption.

## Audit status

Completed (read-only).

## Evidence commands run

```bash
git status --short --branch

grep -RIn --exclude-dir=.git --exclude-dir=vendor --exclude-dir=tmp \
  "loadHelper('LemonTools.DynamicForm')\|LemonTools.DynamicForm\|DynamicForm->" \
  src templates plugins tests config 2>/dev/null | sed -n '1,260p'

grep -RIn --exclude-dir=.git --exclude-dir=vendor --exclude-dir=tmp \
  "Form->create(\|Form->control(\|BootstrapUI.Form" \
  templates plugins 2>/dev/null | sed -n '1,260p'
```

## Findings

1. Active runtime does not load LemonTools.DynamicForm globally today.
   - src/View/AppView.php contains only a commented-out helper load.
2. Existing runtime templates are mostly FormHelper/FormProtection-bound, so
   direct conversion of existing POST forms remains higher risk.
3. A new plugin-owned LemonTools canary route/controller/template was added to
   create a safe first live adoption surface.
4. This canary is isolated, GET-only, and does not alter existing production
   POST workflows.
5. Next tiny live adoption increment completed: a second control using
	selectControl() was added in the same canary template and verified via
	integration assertions.

## Prompt 28 canary selection (required fields)

- Selected template: plugins/LemonTools/templates/Canary/dynamic_form.php
- Selected field/control: canary[name]
- Helper method to use: textField()
- Existing coverage: tests/TestCase/LemonTools/Controller/CanaryControllerTest.php

## Decision

Proceed with Prompt 28 using the selected plugin-owned canary path.

Reason: the new canary surface is isolated from existing POST flows, uses
template-local helper loading, and is covered by an integration test plus full
gate validation.

## Validation evidence

- Targeted canary test:
	- composer run test -- tests/TestCase/LemonTools/Controller/CanaryControllerTest.php
	- result: OK (1 test, 9 assertions)
- Full gate:
	- ./scripts/check-review-copy-test-boundary.sh
	- composer run test
	- npm run test:lemon-tools:integration
	- npx vitest run plugins/LemonTools/tests/js/integration/WholePageRoundRobin.integration.test.js
	- bash scripts/ui-smoke/run-all.sh
	- result: all pass

## Recommended next slice

Add one behavior-preservation assertion slice for the live canary response
(for example, lock expected help-text id/aria-describedby semantics in the
integration test) without broadening runtime scope.

