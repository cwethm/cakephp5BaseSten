# Prompt 28B — Admin Template Reachability Audit

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md`.

## Goal

Run a read-only audit to determine whether the `templates/Admin/` tree is active, orphaned, or intended future work.

Do not edit files.
Do not stage files.
Do not commit.

The previous DynamicFormHelper live-template audit found:

* `DynamicFormHelper` is not loaded live;
* all live POST forms appear to rely on `BootstrapUI.Form` + global `FormProtection`;
* replacing `FormHelper` fields in POST forms would likely break signed field tokens;
* the only non-FormHelper canary candidates were under `templates/Admin/`;
* no Admin-prefix controllers or routes were found during the first audit.

This slice should verify that finding carefully.

---

## Investigate

Inspect:

* `templates/Admin/`
* `src/Controller/Admin/`
* `src/Controller/`
* `config/routes.php`
* `plugins/*/src/Controller/`
* `plugins/*/config/routes.php`
* `plugins/*/src/*Plugin.php`
* tests and smoke scripts for Admin/Assets/MediaBrowser coverage

---

## Questions to answer

Final report must answer:

1. Does `templates/Admin/` have any reachable controller/action route today?
2. Are there any Admin-prefix routes in app or plugins?
3. Are there any controllers that could render:

   * `templates/Admin/Assets/index.php`
   * `templates/Admin/MediaBrowser/attachments.php`
4. Are the templates referenced anywhere by name?
5. Are these templates likely:

   * active;
   * orphaned/dead code;
   * future placeholder work;
   * mistakenly misplaced from a plugin?
6. Is there any test/smoke coverage for them?
7. What is the safest next action:

   * delete orphan templates;
   * move them into a plugin;
   * wire routes/controllers;
   * leave them documented as future work;
   * do nothing?
8. If deletion is recommended, what exact files should a deletion prompt allow?
9. If wiring is recommended, what minimum controller/routes/tests would be required?
10. How does this affect the first live `DynamicFormHelper` adoption canary?

---

## Selection rules

Do not recommend wiring Admin routes/controllers merely to create a DynamicFormHelper canary.

Prefer cleanup if the templates are truly unreachable and undocumented.

Prefer documentation if they are intentional future placeholders.

Do not touch FormProtection-bound live editor forms.

---

## Commands

Use read-only commands only, such as:

```bash
git status --short --branch

find templates/Admin src/Controller src/Controller/Admin plugins -type f 2>/dev/null | sort | sed -n '1,260p'

grep -RIn "Admin/Assets\\|Admin/MediaBrowser\\|MediaBrowser\\|AssetsController\\|MediaBrowserController\\|prefix.*Admin\\|setRouteClass\\|routes->prefix\\|Admin" config src plugins tests scripts 2>/dev/null | sed -n '1,320p'

grep -RIn "templates/Admin\\|Admin/Assets/index\\|Admin/MediaBrowser/attachments\\|attachments.php" . --exclude-dir=.git --exclude-dir=vendor --exclude-dir=tmp 2>/dev/null | sed -n '1,260p'
```

You may inspect specific files with `sed -n`.

---

## Final report only

Do not change anything.

Recommend one exact next prompt:

* orphan cleanup prompt;
* wiring prompt;
* documentation prompt;
* or “pause live adoption.”

Include exact allowed and forbidden files for that next prompt.
