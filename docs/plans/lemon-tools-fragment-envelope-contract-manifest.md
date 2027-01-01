# LemonTools Fragment Envelope Contract and Change Manifest

## 0) Approved modification boundaries

This implementation pass is restricted to controller-side response shaping and view fragments for one workflow only.

### In scope

- LemonTools generic fragment response DTO/factory classes.
- LanguageDictionary controller response adapters for:
  - form edit
  - representation edit
  - form property add/edit (and delete response consistency)
- LanguageDictionary templates/elements required to provide stable fragment targets and complete form fragments.
- LanguageDictionary controller integration tests for plain and AJAX behavior.
- This contract/manifest document.

### Out of scope (read-only)

- LanguageDictionary migrations.
- LanguageDictionary entities.
- LanguageDictionary table classes.
- LanguageDictionary domain services and payload allowlists.
- LemonInterop.
- DigitalAssetManager.
- Usermgmt.

## 1) Contract schema (frozen for Slice 2 consumption)

### Success (HTTP 200)

```json
{
  "success": true,
  "kind": "success",
  "message": "...",
  "resource": {
    "type": "...",
    "id": 0,
    "lockVersion": null
  },
  "fragments": [
    {
      "key": "...",
      "target": "#...",
      "mode": "replace|replace-inner|append|prepend",
      "html": "..."
    }
  ],
  "state": {
    "closeModal": true,
    "focusTarget": "#..."
  },
  "errors": {},
  "warnings": []
}
```

### Validation (HTTP 422)

- `success=false`
- `kind=validation`
- complete affected form fragment in `fragments[0].html`
- `errors` uses field-to-messages map
- `state.closeModal=false`

### Conflict (HTTP 409)

- `success=false`
- `kind=conflict`
- complete affected form fragment in `fragments[0].html`
- `state.closeModal=false`

## 2) Stable fragment target policy for this workflow

- Form editor: `#form-{formId}-editor`
- Representation collection: `#form-{formId}-representations`
- Form property collection: `#form-{formId}-properties`
- Representation modal body: `#representation-modal-body`
- Form property modal body: `#form-property-modal-body`

## 3) File change manifest for this pass

### Expected touched files

- `docs/plans/lemon-tools-fragment-envelope-contract-manifest.md`
- `plugins/LanguageDictionary/src/Controller/AppController.php`
- `plugins/LanguageDictionary/src/Controller/FormsController.php`
- `plugins/LanguageDictionary/src/Controller/FormRepresentationsController.php`
- `plugins/LanguageDictionary/src/Controller/FormPropertyAssignmentsController.php`
- `plugins/LanguageDictionary/templates/Forms/edit_for_entry.php`
- `plugins/LanguageDictionary/templates/FormRepresentations/edit_for_form.php`
- `plugins/LanguageDictionary/templates/FormPropertyAssignments/add_for_form.php`
- `plugins/LanguageDictionary/templates/FormPropertyAssignments/edit_for_form.php`
- `plugins/LanguageDictionary/tests/Fixture/FormRepresentationsFixture.php`
- `plugins/LanguageDictionary/tests/TestCase/Controller/Slice2EditorControllerTest.php`
- `plugins/LanguageDictionary/tests/TestCase/Controller/FormPropertyAssignmentsControllerTest.php`

### Explicitly not modified

- Any migrations under `config/Migrations` or plugin migrations.
- Any files under `plugins/LemonInterop`.
- Any files under `plugins/DigitalAssetManager`.
- Any files under `plugins/Usermgmt`.
- Any `Model/Table` or `Service` implementation for the selected workflow.

## 4) Exit checklist before Slice 2 JS modules

- [x] response schema documented
- [x] success envelope tested
- [x] validation envelope tested
- [x] conflict envelope tested
- [x] complete affected form returned on 422
- [x] fragment targets explicit and stable
- [x] ordinary form behavior unchanged
- [x] LanguageDictionary tests pass
- [x] LemonInterop tests pass
- [x] root tests pass
- [x] changed files match manifest

## 5) Verification results

- Targeted controller suite:
  - `vendor/bin/phpunit plugins/LanguageDictionary/tests/TestCase/Controller/Slice2EditorControllerTest.php plugins/LanguageDictionary/tests/TestCase/Controller/FormPropertyAssignmentsControllerTest.php`
  - `OK (16 tests, 155 assertions)`
- LanguageDictionary full suite:
  - `vendor/bin/phpunit plugins/LanguageDictionary/tests`
  - `OK (135 tests, 484 assertions)`
- LemonInterop suite:
  - `vendor/bin/phpunit plugins/LemonInterop/tests`
  - `OK (23 tests, 158 assertions)`
- Root suite:
  - `composer run test`
  - `OK (65 tests, 267 assertions)`

## 6) Notes

- This pass intentionally kept domain service and table logic unchanged.
- A deterministic stale-lock conflict path for selected workflow was added in controller response adaptation by comparing submitted `lock_version` against entity lock version.
- Existing generic LemonTools presentation DTO files created in an earlier pass were not required to complete this boundary-limited envelope enrichment and were not modified in this pass.
