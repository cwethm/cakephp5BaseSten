# Copilot Prompts — DynamicFormHelper Follow-Up Queue

Completed:

1. `10-dynamicformhelper-field-path-segments.md` — done (commit `bcfdf457`)
2. `11-dynamicformhelper-field-dom-id.md` — done (commit `0349e49e`)
3. `12-dynamicformhelper-render-boundary-discovery.md` — done (discovery only, no code change)
4. `13-dynamicformhelper-hidden-control.md` — done (commit `40ad26c1`)
5. `14-full-workflow-include-editor-workflows.md` — done (commit `6dcda62d`)
6. `15-dynamicformhelper-active-responsibility-audit.md` — done (commit `65fd0996`, contract tests only)

## Next queue

Recommended slices, in order:

1. `16-orphan-dynamicform-template-cleanup.md`
2. `17-dynamicformhelper-text-control.md`
3. `18-dynamicformhelper-value-stringifier-extraction.md`
4. `19-document-full-workflow-smoke-command.md`

Run one prompt at a time.

Stop after each commit/report.

Current assumptions:

- `sten5-project-review-copy` has been deleted.
- DynamicFormHelper exists in active `plugins/LemonTools`.
- Review-copy paths must not be referenced.
- Future helper work must be active-path-only.
- Keep slices tiny, test-first, and fully validated.
