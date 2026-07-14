# Copilot Prompts - Current Queue

Status checkpoint:

- review-copy tree has been removed from the repository
- active DynamicFormHelper exists at `plugins/LemonTools/src/View/Helper/DynamicFormHelper.php`
- active DynamicFormHelper includes `isAvailable()` and `normalizeFieldName()`
- full workflow smoke orchestrator exists at `scripts/ui-smoke/run-full-workflow.sh`
- future helper work must target active `plugins/LemonTools` paths only

Completed prompts in this sequence (do not rerun unless explicitly asked):

1. 01-formatter-registry-unknown-strict-contract.md
2. 02-formatter-callable-contract.md
3. 03-js-module-cleanup-dommutationbinder-one-extraction.md
4. 04-editor-form-role-persistence.md
5. 05-editor-form-canonical-rule-or-persistence.md
6. 06-dynamicformhelper-active-path-discovery-only.md
7. 07-review-copy-delete-readiness-audit.md
8. 08-full-workflow-orchestrator.md
9. 09-prompt-folder-curation.md (docs maintenance)

Recommended next run order:

1. Active-path-only DynamicFormHelper behavior slices (small, test-first increments)
2. Any new helper-focused prompts that only reference `plugins/LemonTools` active paths

Parked/deprecated prompt source:

- `copilot-prompt-library.zip` legacy 1.x/2.x/3.x prompts are reference-only and require active-path rewrites before implementation

Guardrails:

- run one prompt at a time
- stop after each commit/report
- do not reference deleted review-copy paths in new implementation work
- do not use review-copy assumptions for DynamicFormHelper behavior; use active `plugins/LemonTools` paths only
