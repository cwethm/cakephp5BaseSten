# Prompt 29 — Delete Orphan Admin Templates

Read and obey `docs/COPILOT_ENGINEERING_PROTOCOL.md`.

## Goal

Delete the unreachable orphan `templates/Admin/` tree.

This follows the read-only Prompt 28B audit, which found:

* `templates/Admin/` has no reachable controller/action route today;
* there are no Admin-prefix routes;
* there are no corresponding app Admin controllers;
* DAM plugin routes use plugin templates, not `templates/Admin`;
* the Admin templates are unreferenced in source, plugins, config, tests, scripts, and docs;
* the tree came from the old `sten5-project-review-copy` reconstruction and is stale carryover;
* future DAM work should be built in the DAM plugin, not by wiring these old app-level Admin templates.

This is a cleanup slice, not a feature slice.

Do not wire routes.
Do not create controllers.
Do not modify DAM plugin code.
Do not modify DynamicFormHelper.

---

## Scope

Allowed deletion target:

```text
templates/Admin/
```

Allowed command:

```bash
git rm -r templates/Admin
```

Do not touch:

* `plugins/DigitalAssetManager/`
* `plugins/LanguageDictionary/`
* `plugins/LemonTools/`
* `src/Controller/`
* `config/routes.php`
* `src/View/AppView.php`
* DynamicFormHelper
* tests, unless a no-reference check reveals a necessary tiny guard
* smoke scripts
* JavaScript
* prompt docs
* deleted review-copy paths

---

## Required pre-delete verification

Before deleting, rerun reference checks:

```bash
git status --short --branch

find templates/Admin -type f | sort

grep -RIn --exclude-dir=vendor --exclude-dir=.git --exclude-dir=tmp --exclude-dir=sten5-project-review-copy \
  "Admin/Assets\\|Admin/MediaBrowser\\|Admin/AssetMetadata\\|Admin/Attachments\\|templates/Admin\\|MediaBrowserController\\|AssetMetadataController" \
  src plugins config templates tests scripts docs 2>/dev/null | grep -v copilot-prompts || true
```

If any active references appear, stop and report them.

If no active references appear, delete only `templates/Admin/`.

---

## Implementation

Delete the orphan tree:

```bash
git rm -r templates/Admin
```

Do not edit anything else.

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

If the repo has the full workflow wrapper available and credentials are configured, also run:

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

---

## Commit

Commit only the deletion of `templates/Admin/`.

Suggested commit message:

```text
Remove orphan Admin templates
```

---

## Final report

Include:

* pre-delete reference check results;
* exact files deleted;
* confirmation no routes/controllers/DAM plugin/DynamicFormHelper files were touched;
* validation results;
* cleanup verification;
* commit hash;
* remaining local-only noise;
* recommended next slice.

Recommended next slice should not be live DynamicFormHelper adoption unless a new safe fragment exists. Prefer either:

* commit/update prompt docs; or
* plan a new DAM/plugin fragment where DynamicFormHelper can be used from the start.
