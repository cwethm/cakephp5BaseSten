# S-SEC — App-wide security hardening

Branch: `ai_team_digging1dec2426`  
Expected HEAD: `cf49669e`

First verify `git branch --show-current`, `git rev-parse --short HEAD`, and `git status --short`. Stop if HEAD is not `cf49669e` or the working tree is dirty.

Read before writing any code:

1. `docs/COPILOT_ENGINEERING_PROTOCOL.md`
2. `docs/planning/uxui-2026-12-24/amendment-ux-s01-decisions-v1.md` (§4–§5)
3. `plugins/Usermgmt/src/Controller/Component/UserAuthComponent.php` (lines 47–51, 219–261)
4. `templates/layout/default.php` (lines 1–10)
5. `src/Controller/AppController.php` (lines 24–46)
6. `plugins/LanguageDictionary/src/Controller/AppController.php` (`integrityFailureResponse`)
7. `templates/Error/form_integrity.php`

## Objective (3 tightly bounded security fixes)

### S-SEC 1a — Stop unauthenticated/unauthorized actions from executing (`UserAuthComponent`)

- `checkAuthentication()` returns `?Response` (returns `$this->controller->redirect(...)` when guest access is denied).
- `checkAuthorization()` returns `?Response` (returns `$this->controller->redirect(...)` when user access is denied; keep legacy non-fragment `ajax` behavior unchanged).
- `startup()` returns the non-null `Response` from `checkAuthentication()`, else returns `checkAuthorization()`, so CakePHP halts dispatch and never executes the controller action on redirect.
- Verify LanguageDictionary's priority-1 `Controller.startup` listener still runs first and its T05 tests stay green unchanged.

### S-SEC 1b — Escape `<title>` once in `templates/layout/default.php`

- Wrap `$this->fetch('title')` in `h(...)` at `templates/layout/default.php:5`.
- Remove the pre-existing `h(...)` inside `$this->assign('title', ...)` in all 5 templates so titles are never double-escaped (`&amp;amp;`):
  - `plugins/LanguageDictionary/templates/FormRepresentations/edit_for_form.php:13`
  - `plugins/LanguageDictionary/templates/Languages/view.php:4`
  - `plugins/LanguageDictionary/templates/Forms/view.php:4`
  - `plugins/LanguageDictionary/templates/LexicalEntries/view.php:4`
  - `plugins/LanguageDictionary/templates/Dictionaries/view.php:4`
- Run a repo-wide grep for `assign(['"]title['"]` to confirm no other template pre-escapes the title.

### S-SEC 1c — Safe app-wide FormProtection 400 (`src/Controller/AppController.php`)

- Replace `validationFailureCallback` in `src/Controller/AppController.php` so any FormProtection failure across the app returns HTTP **400** in both `debug=true` and `debug=false` using `templates/Error/form_integrity.php` (never throwing CakePHP's debug exception page that dumps env/secrets, never 302-redirecting, never echoing submitted values).
- Keep `LanguageDictionary\Controller\AppController`'s fragment JSON 400 envelope and plain 400 behavior intact (T04b tests must stay green unchanged).

## Explicit file allowlist

- `plugins/Usermgmt/src/Controller/Component/UserAuthComponent.php`
- `templates/layout/default.php`
- `plugins/LanguageDictionary/templates/FormRepresentations/edit_for_form.php`
- `plugins/LanguageDictionary/templates/Languages/view.php`
- `plugins/LanguageDictionary/templates/Forms/view.php`
- `plugins/LanguageDictionary/templates/LexicalEntries/view.php`
- `plugins/LanguageDictionary/templates/Dictionaries/view.php`
- `src/Controller/AppController.php`
- `tests/TestCase/` (new focused security tests for 1a, 1b, 1c)
- `plugins/LanguageDictionary/tests/TestCase/` (only if needed to assert no double-escaping on `&` titles)

The owner also requested this slice document. After supplying `templates/Error/form_integrity.php` staged, the owner authorized proceeding with that staged file preserved.

## Forbidden work

- Do NOT touch T12, T13, smoke scripts, R02, R03, migrations, or `schema-dump-default.lock`.
- Do NOT weaken or delete existing assertions.
- Do NOT commit, push, merge, or deploy. Leave all changes uncommitted for exact-patch review.

## Test-first requirements (Red → Green)

Add and run red against HEAD `cf49669e` BEFORE production edits, then turn green:

- **1a:** Non-LanguageDictionary controller write (POST/PATCH) while signed out and while signed in without permission: red test proves the action executed before redirect; green test proves redirect occurs and the action/write never runs.
- **1b:** Render layout with `<img src=x onerror=1>` and `A & B` in `title`: red proves raw markup in `<title>` (or double-escaped `&amp;amp;`); green proves single-escaped `&lt;img...` and `A &amp; B`.
- **1c:** Non-LanguageDictionary controller FormProtection failure with `debug=true` and `debug=false`: red proves exception page / 302 redirect; green proves HTTP 400 with `form_integrity` message, no env dump, no redirect, no write.

## Mandatory gates

1. G1: `vendor/bin/phpunit plugins/LanguageDictionary/tests/TestCase`
2. G4: `vendor/bin/phpunit`
3. JS: `npx vitest run`
4. G12: `bash scripts/browser/run-browser.sh` (verify isolated DB dropped, `.ui-smoke.env` restored, port 8766 released)
5. G10 (Option A): `vendor/bin/phpcs --standard=phpcs.xml` on changed PHP files vs `HEAD` — zero new errors or warnings
6. G11 (Option A): `vendor/bin/phpstan analyse` on changed PHP source — zero new errors

Stop if any gate fails, if an existing test breaks, or if a file outside the allowlist is needed. Report exact commands, counts, and diff summary for approval before committing.
