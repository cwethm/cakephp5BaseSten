# Prompt 12 — DynamicFormHelper Render Boundary Discovery

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md`.

## Goal

Run a read-only discovery slice before adding any DynamicFormHelper rendering behavior.

Do not write code.

Do not modify files.

Do not commit.

---

## Reason

DynamicFormHelper now has small active-path utility behavior, but rendering can easily expand into a large helper architecture.

Before adding rendering, identify the first real active render use case and clarify whether any orphan/backup templates should be deleted, archived, or migrated.

---

## Required investigation

Run read-only checks only.

Investigate:

1. active templates using `$this->DynamicForm`;
2. active templates using `LemonTools.DynamicForm`;
3. active helper loads in `AppView`, controllers, components, or plugin views;
4. orphan or suspicious template files, especially:
   - `templates/element/plugin/LemonTools/BUNOtthisnotmoremodal_form.php`
5. whether that suspicious template is referenced anywhere active;
6. whether any current tests expect DynamicForm rendering;
7. what the smallest useful rendering method would be;
8. whether hidden control, text control, or field wrapper should come first.

Suggested commands:

```bash
git status --short --branch
grep -RIn --exclude-dir=.git --exclude-dir=vendor --exclude-dir=tmp "\$this->DynamicForm\|LemonTools.DynamicForm" src templates plugins tests config 2>/dev/null | sed -n '1,240p'
grep -RIn --exclude-dir=.git --exclude-dir=vendor --exclude-dir=tmp "BUNOtthisnotmoremodal_form\|modal_form" src templates plugins tests config 2>/dev/null | sed -n '1,240p'
find templates plugins/LemonTools/templates plugins/LanguageDictionary/templates -type f 2>/dev/null | sort | sed -n '1,260p'
find tests/TestCase/LemonTools tests/TestCase/LanguageDictionary plugins/LanguageDictionary/tests -type f 2>/dev/null | sort | sed -n '1,260p'
```

---

## Output report

Report:

1. active DynamicForm runtime usages found;
2. active helper loads found;
3. tests involving DynamicForm rendering, if any;
4. suspicious/orphan templates found;
5. whether the orphan template should be deleted, kept, or migrated;
6. recommended first rendering method;
7. exact next implementation prompt;
8. exact commands run.

No files changed.
