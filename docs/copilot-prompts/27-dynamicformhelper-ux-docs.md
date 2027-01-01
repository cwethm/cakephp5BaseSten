# Prompt 27 — DynamicFormHelper UX Documentation

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md` before making any changes.

## Goal

Document the active DynamicFormHelper UX contract.

This is a docs-only slice.

Do not change helper code.

Do not change tests.

---

## Scope

Allowed files:

- a LemonTools docs file if one exists
- `docs/` DynamicFormHelper documentation
- README section only if no better docs location exists

Do not touch:

- PHP helper code
- tests
- runtime templates
- AppView
- smoke scripts
- JavaScript
- deleted review-copy paths

---

## Required investigation

Before editing:

```bash
git status --short --branch
find docs plugins/LemonTools -maxdepth 4 -type f | sort | sed -n '1,260p'
grep -RIn --exclude-dir=.git --exclude-dir=vendor --exclude-dir=tmp "DynamicFormHelper\|DynamicForm\|hiddenControl\|textControl\|textField\|selectControl\|checkboxControl" README.md docs plugins/LemonTools 2>/dev/null | sed -n '1,260p'
```

Choose the best docs location.

---

## Documentation content

Document:

1. active-path-only status;
2. available public methods;
3. intended UI/UX markup conventions;
4. escaping rules;
5. field-name normalization rules;
6. DOM ID generation rules;
7. accessibility conventions:
   - labels;
   - help text;
   - `aria-describedby`;
   - required fields;
8. what is intentionally not implemented:
   - `autoFields()`;
   - broad layout system;
   - modal generation;
   - JavaScript behavior;
   - global AppView loading;
9. testing and validation expectations.

Do not mention deleted review-copy paths except to say they are not part of active source, if needed.

---

## Validation

Docs-only validation:

```bash
grep -RIn "DynamicFormHelper" README.md docs plugins/LemonTools 2>/dev/null | sed -n '1,120p'
git diff --name-only
git status --short --branch
```

Run full gates only if the protocol requires them for docs-only changes.

---

## Commit

Commit only docs files.

Suggested commit message:

```text
Document DynamicFormHelper UX contract
```

---

## Final report

Include:

- docs location chosen;
- what was documented;
- whether code/tests changed;
- commands run;
- validation result;
- files changed;
- remaining local-only noise;
- recommended next slice.
