# Copilot Prompts — DynamicFormHelper Follow-Up Queue

## Completed queue (active history)

1. `10-dynamicformhelper-field-path-segments.md` — done (`bcfdf457`)
2. `11-dynamicformhelper-field-dom-id.md` — done (`0349e49e`)
3. `12-dynamicformhelper-render-boundary-discovery.md` — done (discovery only)
4. `13-dynamicformhelper-hidden-control.md` — done (`40ad26c1`)
5. `14-full-workflow-include-editor-workflows.md` — done (`6dcda62d`)
6. `15-dynamicformhelper-active-responsibility-audit.md` — done (`65fd0996`)
7. `16-orphan-dynamicform-template-cleanup.md` — done (`7055334c`)
8. `17-dynamicformhelper-text-control.md` — done (`e90e1dca`)
9. `18-dynamicformhelper-value-stringifier-extraction.md` — done (`72d490a5`)
10. `19-document-full-workflow-smoke-command.md` — done (`179f2f09`)
11. `21-dynamicformhelper-label-for.md` — done (`30f2e5ff`)
12. `22-dynamicformhelper-select-control.md` — done (`cbb7c7a1`)
13. `23-dynamicformhelper-checkbox-control.md` — done (`caaeddee`)
14. `24-dynamicformhelper-a11y-help-required.md` — done (`de500a51`)
15. `25-dynamicformhelper-view-context-canary.md` — done (`0f7d82c9`)
16. `26-dynamicformhelper-markup-contract.md` — done (`302a398c`)
17. `27-dynamicformhelper-ux-docs.md` — done (`9862284e`)
18. `28b-admin-template.md` — done (audit result captured in follow-up prompts)
19. `29-delete-orphan-admin.md` — done (`1d326aba`)
20. `30-delete.md` — done (queue reconciled and canary path bootstrapped)
21. `28a-dynamic-form-helper-live-template.md` — done (selected canary path recorded)
22. `28-dynamuichelper-live.md` — done (live canary template verified; added selectControl increment)

## Current state

- Prompt `30-delete.md` has been reconciled and completed.
- Prompt `28a-dynamic-form-helper-live-template.md` now selects the active canary path.
- First plugin-owned live canary surface exists at `/lemon-tools/canary/dynamic-form`.
- The canary now exercises both `textField()` and `selectControl()` in live rendering with integration coverage.

## Next queue

1. Next follow-up prompt: add one tiny behavior-preservation assertion for the live canary response contract.
2. Then add the next smallest safe plugin-owned canary control increment only if assertions remain stable.

Run one prompt at a time.
Stop after each commit/report.

## Working assumptions

- DynamicFormHelper exists in active `plugins/LemonTools`.
- Review-copy paths must not be referenced.
- Keep slices tiny, test-first, and fully validated.
