# Prompt 28 — DynamicFormHelper Live Template Canary

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md`.

## Goal

Add the first tiny live-template usage of `DynamicFormHelper`.

This is a canary, not a broad conversion.

Replace exactly one small field/control in exactly one active template, using the existing tested `DynamicFormHelper` surface.

Do not convert the whole form.

Do not wire `DynamicFormHelper` globally into `AppView` unless Prompt 28A proved template-local loading is not viable.

## Audit basis

This prompt follows the read-only audit from Prompt 28A.

Use the audit’s selected canary:

* Selected template: `[PASTE EXACT TEMPLATE PATH FROM AUDIT]`
* Selected field/control: `[PASTE EXACT FIELD OR CONTROL FROM AUDIT]`
* Helper method to use: `[PASTE METHOD: hiddenControl/textControl/textField/selectControl/checkboxControl]`
* Existing coverage: `[PASTE TEST OR SMOKE COVERAGE FROM AUDIT]`

## Scope

Allowed files:

* `[PASTE EXACT TEMPLATE PATH FROM AUDIT]`
* `[PASTE EXACT TEST FILE FROM AUDIT, IF NEEDED]`

Optional only if the audit proved it is necessary:

* `src/View/AppView.php`

Do not touch:

* unrelated runtime templates
* unrelated tests
* controllers
* models/entities
* smoke scripts unless the audit explicitly required one small assertion
* JavaScript
* `DataTableHelper`
* `RowRendererHelper`
* `ModalLauncherHelper`
* `ToastManagerHelper`
* `FormatterRegistry`
* vendor BootstrapUI
* prompt docs
* deleted review-copy paths

## Helper loading rule

Prefer template-local helper loading.

If viable, use the narrowest local loading approach in the selected template or view context, for example:

```php
$this->loadHelper('LemonTools.DynamicForm');
```

Only use global `AppView` loading if Prompt 28A proved local loading is not viable.

If global loading appears necessary, stop and explain why before editing `AppView`.

## Behavior preservation

The migrated field/control must remain functionally identical.

Preserve:

* submitted field name;
* submitted value;
* selected/checked state;
* hidden fallback behavior if applicable;
* label text, if present;
* help text, if present;
* CSS/Bootstrap behavior;
* validation behavior;
* form action/method/security behavior;
* controller behavior;
* JavaScript behavior.

Do not change user-visible workflow except for using the tested helper markup.

## Test-first requirements

Before editing the template:

1. identify the current automated coverage for this template;
2. run the targeted existing test or smoke script first;
3. if no existing coverage protects the selected canary, add the smallest test first;
4. confirm the test protects the current behavior;
5. then make the template change.

Do not proceed if the canary cannot be verified.

## Implementation rules

Make the smallest possible change.

Replace exactly one field/control.

Use only the selected helper method from the audit.

Do not introduce new helper methods.

Do not alter `DynamicFormHelper` unless the existing helper cannot support the selected canary and the audit explicitly allowed that.

Do not broaden scope.

## Validation

Run the targeted test or smoke script identified by the audit.

Then run the full gate:

```bash
./scripts/check-review-copy-test-boundary.sh
composer run test
npm run test:lemon-tools:integration
npx vitest run plugins/LemonTools/tests/js/integration/WholePageRoundRobin.integration.test.js
bash scripts/ui-smoke/run-all.sh
```

If the selected canary is covered by the full workflow smoke command, also run:

```bash
bash scripts/ui-smoke/run-full-workflow.sh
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

## Commit

Commit only the allowed file changes.

Suggested commit message:

```text
Use DynamicFormHelper in first live template canary
```

## Final report

Include:

* selected template;
* selected field/control;
* helper method used;
* whether helper loading was template-local or global;
* confirmation no broad form conversion occurred;
* behavior preserved;
* tests run before change;
* tests run after change;
* full validation results;
* exact commands run;
* files changed;
* cleanup verification;
* remaining local-only noise;
* recommended next slice.
