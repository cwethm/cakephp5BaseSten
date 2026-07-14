# Prompt 16 — Orphan DynamicForm Template Cleanup

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making any changes.

## Goal

Investigate and, if safe, clean up the orphan template:

```text
templates/element/plugin/LemonTools/BUNOtthisnotmoremodal_form.php
```

This template appears to be unreferenced and depends on old/nonexistent DynamicForm behavior such as `autoFields()`.

This is a cleanup slice only.

Do not add new DynamicForm rendering behavior in this slice.

---

## Current checkpoint

Completed DynamicFormHelper queue:

1. `10-dynamicformhelper-field-path-segments.md` — done, commit `bcfdf457`
2. `11-dynamicformhelper-field-dom-id.md` — done, commit `0349e49e`
3. `12-dynamicformhelper-render-boundary-discovery.md` — done, discovery only
4. `13-dynamicformhelper-hidden-control.md` — done, commit `40ad26c1`
5. `14-full-workflow-include-editor-workflows.md` — done, commit `6dcda62d`
6. `15-dynamicformhelper-active-responsibility-audit.md` — done, commit `65fd0996`

Current assumptions:

- `sten5-project-review-copy` has been deleted.
- DynamicFormHelper exists in active `plugins/LemonTools`.
- Review-copy paths must not be referenced.
- Future helper work must be active-path-only.
- Keep slices tiny, test-first, and fully validated.

Prompt 12 discovery found:

- no active DynamicForm render path yet;
- no active `LemonTools.DynamicForm` load;
- no tests depending on DynamicForm rendering;
- `BUNOtthisnotmoremodal_form.php` appears orphaned;
- the template should not be treated as a migration anchor.

---

## Scope

Allowed target:

- `templates/element/plugin/LemonTools/BUNOtthisnotmoremodal_form.php`

Optional only if needed:

- docs note explaining deletion of the orphan element
- a narrow test/check proving no references remain

Do not touch:

- `plugins/LemonTools/src/View/Helper/DynamicFormHelper.php`
- `tests/TestCase/LemonTools/View/DynamicFormHelperContractTest.php`
- AppView
- runtime templates other than the orphan file
- smoke scripts
- JavaScript
- DataTableHelper
- RowRendererHelper
- FormatterRegistry
- LanguageDictionary controllers
- deleted review-copy paths

---

## Required investigation

Before editing, run read-only checks:

```bash
git status --short --branch
grep -RIn --exclude-dir=.git --exclude-dir=vendor --exclude-dir=tmp "BUNOtthisnotmoremodal_form\|modal_form" src templates plugins tests config 2>/dev/null | sed -n '1,240p'
grep -RIn --exclude-dir=.git --exclude-dir=vendor --exclude-dir=tmp "\$this->DynamicForm\|LemonTools.DynamicForm\|autoFields" src templates plugins tests config 2>/dev/null | sed -n '1,240p'
```

Then answer:

1. Is the template referenced anywhere active?
2. Does any test depend on it?
3. Does any runtime path load `LemonTools.DynamicForm`?
4. Would deleting it break active runtime/tests?
5. Is deletion safer than preserving an orphan backup-like template?

If there is any active reference, stop and report instead of deleting.

---

## Preferred action

If the investigation proves the template is orphaned, delete it.

Use:

```bash
git rm templates/element/plugin/LemonTools/BUNOtthisnotmoremodal_form.php
```

Do not replace it.

Do not migrate it.

Do not implement `autoFields()`.

---

## Validation

Run:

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

Commit only the orphan template cleanup.

Suggested commit message:

```text
Remove orphan DynamicForm modal element
```

---

## Final report

Include:

- references found before deletion;
- decision made;
- file deleted or left in place;
- why deletion was safe or why the slice stopped;
- validation results;
- cleanup verification;
- exact commands run;
- remaining local-only noise;
- recommended next slice.
