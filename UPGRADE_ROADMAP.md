# STEN Platform Migration Deliverables

This client-facing document supersedes the earlier internal migration roadmap and
reframes the work as milestone-based deliverables.

## Current Position

Milestone 1 was completed in April 2026. The STEN `DigitalAssetManager` and
`LanguageDictionary` plugins have been migrated to a CakePHP 5-compatible
foundation, with the highest-risk blockers and security issues addressed.

---

## Milestone 1 — Foundation Upgrade and Platform Compatibility (Completed)

### Delivered Across Both Plugins
- CakePHP 5 plugin bootstrap and registration completed
- Routing updated to the current framework format
- Core table, validation, rules, request, event, mail, and pagination patterns updated
- Template structure aligned with CakePHP 5 conventions
- Root autoloading and plugin configuration aligned for application startup

### LanguageDictionary Deliverables Completed
- Legacy behaviors that are not currently CakePHP 5 compatible were removed or isolated
- Deprecated security and version-listener dependencies were removed
- Blocking syntax and backup-file issues were cleaned up

### DigitalAssetManager Deliverables Completed
- Critical security hardening completed for command execution, CSRF handling, and entity field access
- Abandoned or incompatible storage-related classes were replaced with CakePHP 5-compatible stubs
- Request, cookie-read, and helper compatibility updates were completed

---

## Milestone 2 — Core Workflow Completion

### Deliverables
- Restore CakePHP 5-compliant cookie writing in the asset management workflow
- Re-enable selected `LanguageDictionary` behaviors using supported CakePHP 5 packages
- Replace removed helper functionality in the DAM interface with supported equivalents

### Outcome
This milestone completes the highest-priority day-to-day workflow gaps left after
the base migration.

---

## Milestone 3 — Asset Management Modernization

### Deliverables
- Replace the abandoned file storage dependency with a maintained upload and storage stack
- Rebuild media URL generation and file variant handling on supported services
- Replace the remaining shell-based metadata extraction pattern with a safer process-based implementation
- Reintroduce version history using a CakePHP 5-compatible approach

### Outcome
This milestone moves the platform from basic compatibility to a stable,
maintainable asset-management architecture.

---

## Milestone 4 — Platform Extensions and Operational Readiness

### Deliverables
- Rebuild activity logging on the CakePHP 5 event system
- Complete the authorization migration for asset ownership and sharing rules
- Migrate or replace the `Usermgmt` integration points referenced by the application
- Migrate or replace the `StenUiComponents` dependency where it is still required

### Outcome
This milestone completes the remaining platform integrations needed for a fully
modernized CakePHP 5 deployment.

---

## Security Deliverables Already Completed

- OS command handling has been hardened
- Mass-assignment exposure has been reduced through explicit entity field access
- CSRF bypass logic has been removed
- Deprecated `SecurityComponent` usage has been removed

---

## Validation and Closeout

After Milestone 2 is complete, the recommended closeout activities are:

- Run a platform smoke test to confirm plugin loading and key workflow access
- Run the existing regression and PHPUnit test suite
