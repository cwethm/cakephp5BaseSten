# DAM Destructive Migration Audit

**Status:** Audit complete — no destructive migrations approved yet.  
**Required before any DROP:** manual backup + owner approval.  
**Created:** 2026-06-12  
**Covers:** All tables proposed for removal or repurposing in the
DigitalAssetManager canonical schema plan.

---

## How to use this document

Use the automated live-data checker first, then review this manual audit:

```bash
bin/cake digital_asset_manager.live_data_audit --sample-limit 50 --json-output /tmp/dam-audit.json
```

Add `--file-root /absolute/path/to/file_storage_copy` to include on-disk verification.

Current private-download baseline (Slice 3):

- Endpoint: `GET /digital-asset-manager/assets/{id}/download`
- Access: admin or asset owner only
- Storage root config key: `DigitalAssetManager.privateStorageRoot` (defaults to `ROOT/file_storage`)
- Adapter guard: only `local` rows are served directly

Upload validation baseline (Slice 4):

- Endpoint: `POST /digital-asset-manager/assets/upload-validate` with uploaded file field `file`
- Checks: extension allow-list, MIME sniffing from file content, category size limits, SVG active-content rejection, SHA-256 metadata extraction

Picker/search baseline (Slice 5):

- Endpoint: `GET /digital-asset-manager/assets/picker-search` for in-page asset lookup
- Endpoint: `POST /digital-asset-manager/attachments/attach` for all-or-none server-side attachment creation
- Selection contract payload shape: `{version, requestId, type: \"assets.selected\", assetIds}`

Metadata baseline (Slice 6):

- Free-form metadata endpoints:
  - `POST /digital-asset-manager/metadata/free-form/upsert`
  - `GET /digital-asset-manager/metadata/free-form/search`
  - `GET /digital-asset-manager/metadata/free-form/field-names`
- Starter query endpoint:
  - `GET /digital-asset-manager/metadata/recordings-by-speaker-date`
- Template-structure model classes are scaffolded (`metadata_templates`, `metadata_fields`, `metadata_field_options`, `metadata_template_assignments`, `asset_field_values`).

Picker window baseline (Slice 7):

- Picker window route: `GET /digital-asset-manager/assets/picker-window`
- Browser helper script: `webroot/js/dam-picker-client.js` (`DamPickerClient.openWindowPicker(...)`)
- postMessage hardening: exact target origin only, source-window check, requestId match, strict payload shape validation

Rehearsal compare baseline (Slice 8):

- Command: `bin/cake digital_asset_manager.migration_rehearsal`
- Supports:
  - writing current snapshot JSON (`--output-json`)
  - comparing against a baseline snapshot (`--baseline-json`)
  - strict non-zero exit on mismatches (`--strict`, default on)
- Snapshot parity checks include total counts, per-type/per-model counts, and checksum coverage metrics.

Optional Slice 9 (share-link baseline):

- Endpoint: `POST /digital-asset-manager/assets/{id}/share-link`
- Download endpoint accepts signed params (`exp`, `sig`) for temporary access.
- Signatures are HMAC-SHA256 based on asset id + expiry and `Security.salt`.

Slice 10 (explorer UI baseline):

- Explorer page route: `GET /digital-asset-manager/assets/explorer`
- Search API route: `GET /digital-asset-manager/assets/explorer-search`
- Search supports:
  - text across asset name/description + free-form metadata (`meta_infos`)
  - `asset_type_id` filter
  - attachment status filter (`any`, `attached`, `unattached`)
  - server-side pagination + sorting presets
- Explorer page provides list/grid toggle, paging controls, and a details panel with secure download links.

Slice 11 (metadata template management API baseline):

- Endpoints:
  - `GET /digital-asset-manager/metadata/templates`
  - `POST /digital-asset-manager/metadata/templates/upsert`
  - `POST /digital-asset-manager/metadata/template-assignments/upsert`
- Scope:
  - nested template + field + option upsert in one request
  - omitted fields/options are retired (`active=false`) instead of hard-deleted
  - assignment scope supports `asset_id`, `asset_type_id`, and `user_group_id`
- Access:
  - admins always allowed
  - optional named group support via `DigitalAssetManager.templateManagerGroupIds`

Slice 12 (template builder UI baseline):

- UI route: `GET /digital-asset-manager/metadata/template-builder`
- Explorer shortcut button now links to the template builder UI.
- Builder capabilities:
  - list templates (including inactive)
  - create/update template header + nested fields + options
  - save assignment for the selected template (`asset_type_id`, `asset_id`, `user_group_id`)
- Builder POST calls include CSRF header and use same-origin credentialed requests.

Slice 13 (audio-first explorer preview baseline):

- New secure preview endpoint: `GET /digital-asset-manager/assets/{id}/preview`
  - same permission gate as download
  - local-adapter only
  - inline disposition with nosniff
  - SVG responses get restrictive CSP header
- Explorer search now returns `preview_url` per asset.
- Explorer details panel now includes:
  - preview link
  - inline audio player for audio assets (using `preview_url`)

Slice 14 (expanded explorer filter baseline):

- Explorer search now supports additional filters:
  - `owner_id`
  - `extension`
  - `mime_type` (contains match)
  - `created_from` / `created_to` (`YYYY-MM-DD`)
- Explorer UI now includes controls for those filters.
- Date-range guard added (`created_from` cannot be after `created_to`).

Slice 15 (template assignment visibility baseline):

- New endpoint: `GET /digital-asset-manager/metadata/template-assignments`
  - optional filters: `template_id`, `active`
- Template builder now lists assignments for the selected template.
- Template builder adds one-click deactivation of active assignments.
- Assignment upsert now allows update-by-`assignment_id` with retained scope values.

Slice 16 (asset where-used visibility baseline):

- New endpoint: `GET /digital-asset-manager/assets/{id}/usage`
  - returns normalized attachment usage rows for one asset
  - includes per-model usage counts
- Explorer details panel now fetches and shows a “Where used” list per selected asset.

Slice 17 (modal picker client baseline):

- `webroot/js/dam-picker-client.js` now supports:
  - `DamPickerClient.openModalPicker(options)` (promise-based modal mode)
  - existing `openWindowPicker(options)` remains supported
- Modal mode embeds the picker in an iframe and validates:
  - exact origin
  - source window
  - requestId + payload shape
- Picker window page now posts selections to `window.parent` when embedded (iframe mode), not only `window.opener`.

For every table listed below:

1. Verify the row count against a live database dump before acting.
2. Confirm no unreferenced application code has appeared since this audit.
3. For tables marked **Recommended: archive**, take a mysqldump before dropping.
4. For tables marked **Recommended: migrate**, complete the Phase 2 data migration
   first, verify, then drop.
5. Obtain explicit owner approval and record it in a PR comment before running
   any destructive migration.

---

## Tables under audit

### 1. `file_storage`

| Field | Value |
|---|---|
| Engine | InnoDB |
| Charset | utf8mb4 |
| Approx. rows | Unknown (UUID PK, no AUTO_INCREMENT counter) |
| AUTO_INCREMENT | N/A (PK is `char(36)` UUID) |

**Columns:** `id` (char 36, PK), `user_id` (char 36), `foreign_key` (char 36),
`model` (varchar 128), `filename`, `filesize`, `mime_type`, `extension` (varchar 5),
`hash` (varchar 64), `path` (varchar 255), `adapter` (varchar 32), `created`,
`modified`, `variants` (text — JSON blob), `metadata` (text — JSON blob).

**Indexes:** PRIMARY on `id` only. No FK constraints on other tables.

**FK references from other tables:** None enforced. `foreign_key` is a UUID that
was supposed to reference `assets.id`, but `assets.id` is an integer; the types
are incompatible. No enforced constraint exists.

**Application code references:**
- `plugins/cakephp-digital-asset-manager-master/src/Controller/AssetsController.php`
  — references `WWW_ROOT.'file_storage'` as a filesystem path, not the table.
- `plugins/cakephp-digital-asset-manager-master/src/Lib/DocumentListener.php`,
  `MediaListener.php` — reference `FileStorage.*` as burzum event names
  (string literals, not table references).
- No Table class in the new `plugins/DigitalAssetManager/` plugin references
  this table.

**Assessment:** Likely contains live file storage records from the burzum era.
UUID PK type mismatch with the rest of the schema makes direct migration
non-trivial. The `variants` and `metadata` JSON blobs require inspection before
any migration or drop.

**Recommended action:** **Migrate (Phase 2)**  
Map rows to `asset_storage` after resolving the UUID→integer foreign key
cross-reference. Keep table intact until data migration is verified.

**Rollback plan:** Table is never touched until Phase 2. If migration fails,
`asset_storage` rows are truncated; `file_storage` is the source of truth.

---

### 2. `file_uploads`

| Field | Value |
|---|---|
| Engine | InnoDB |
| Charset | utf8mb4 |
| Approx. rows | Unknown (UUID PK, no AUTO_INCREMENT counter) |
| AUTO_INCREMENT | N/A |

**Columns:** `id` (char 36, PK), `original_filename`, `filename`, `mime_type`,
`filesize`, `model` (varchar 255), `foreign_key` (char 36), `created`, `modified`.

**Indexes:** PRIMARY on `id` only.

**FK references from other tables:** None.

**Application code references:** None found in `src/`, `plugins/DigitalAssetManager/`,
`plugins/LanguageDictionary/`, or `plugins/Usermgmt/`. No Table class references
this table anywhere in the codebase.

**Assessment:** Appears to be a parallel upload staging table. The combination of
`model` + `foreign_key` (char 36) as polymorphic reference while the target models
use integer PKs suggests this was an experimental or transitional table. Row count
unknown. May contain data or may be empty.

**Recommended action:** **Audit then archive**  
Inspect row count and content before deciding. If empty: safe to drop after
backup. If not empty: extract data to a CSV archive, then drop.

**Rollback plan:** Keep a mysqldump of the table. The application currently has no
code path that writes to or reads from this table.

---

### 3. `asset_metadata`

> Note: This table is created by migration
> `20250406053134_CreateAssetMetadata` but no Table class or entity
> references it. The canonical metadata table is `meta_infos`.

| Field | Value |
|---|---|
| Engine | InnoDB |
| Charset | utf8mb4 |
| Approx. rows | Unknown (no AUTO_INCREMENT data in schema dump) |
| AUTO_INCREMENT | N/A (not visible in schema dump — likely empty) |

**Columns:** `id` (PK), `asset_id`, `predicate` (varchar 255), `value` (text),
`created`, `modified`.

**Indexes:** PRIMARY on `id`.

**FK references from other tables:** None.

**Application code references:** None. No Table class or entity in any plugin
references `asset_metadata`. The migration file creates it but nothing else
touches it.

**Assessment:** Orphaned table. The `predicate/value` design differs from
`meta_infos`'s `name/section/value` design. Created in April 2025 as part of
an experimental migration that was never completed. Almost certainly empty.

**Recommended action:** **Drop (after backup)**  
Mark the Phinx migration row as rolled back. Confirm row count is zero, take
a mysqldump as evidence, then drop.

**Rollback plan:** Restore from pre-drop dump. Re-run the migration file if
needed to recreate (it is still present in `config/Migrations/`).

---

### 4. `assetscake5_test1`

| Field | Value |
|---|---|
| Engine | InnoDB |
| Charset | utf8mb4 |
| Approx. rows | Up to ~2,883 (AUTO_INCREMENT=2884) |

**Columns:** `id`, `asset_type_id` (default 8), `filename` (text), `title`,
`mime_type` (text), `filesize`, `created`, `modified`.

**Indexes:** PRIMARY on `id`.

**FK references from other tables:** None.

**Application code references:** None found.

**Assessment:** Name suffix `_test1` strongly suggests a development/testing
scratch table. AUTO_INCREMENT of 2884 suggests it accumulated data during
testing or a migration experiment. Schema is a simplified subset of `assets`;
it lacks `user_id`, `parent_id`, `slug`, `description`, `checksum`, and tree
columns. Not structurally compatible with the canonical `assets` table.

**Recommended action:** **Archive then drop**  
Inspect row content. If rows are test records referencing real filenames, export
to CSV before dropping. Do not migrate rows into `assets` — schema is
incompatible.

**Rollback plan:** Restore from pre-drop CSV/dump. No FK references; drop is
safe once data is archived.

---

### 5. `old-assets`

| Field | Value |
|---|---|
| Engine | InnoDB |
| Charset | utf8mb4 |
| Approx. rows | Up to ~6,025 (AUTO_INCREMENT=6026) |

**Columns:** Same structure as the legacy `assets` table: `id`, `parent_id`,
`asset_type_id`, `lft`, `rght`, `slug`, `tag_count`, `sortorder`, `name`,
`description`, `user_id`, `privacylevel` (SET), `publicklink`, `checksum`,
`created`, `modified`.

**Indexes:** PRIMARY on `id`.

**FK references from other tables:** None.

**Application code references:** None found. The hyphen in the table name makes
it unreferenceable in most ORM contexts without quoting.

**Assessment:** Appears to be a backup snapshot of `assets` taken before a
migration. ~6,025 rows — likely live data preserved at a point in time. Must be
treated as potentially the only copy of some asset records if they were never
migrated back into `assets`.

**Recommended action:** **Archive — do NOT drop without cross-reference audit**  
Compare `old-assets.id` values against `assets.id`. Identify any rows in
`old-assets` that have no matching `id` in `assets` — those may be the only
record of those assets. Export any unmatched rows. Only then approve for drop.

**Rollback plan:** Full mysqldump before any action. Restore directly from dump
if needed.

---

### 6. `bu_july13-3pmlemon_attributes_old`

| Field | Value |
|---|---|
| Engine | InnoDB |
| Charset | utf8mb4 |
| Approx. rows | Up to ~370 (AUTO_INCREMENT=371) |

**Columns:** `id`, `uri` (varchar 512), `local_name`, `model_class`, `rdf_datatype`,
`cardinality_min`, `cardinality_max`, `description`, `created`, `modified`,
`category`, `range_class`, `parent_class`, `rdfs_label`, `rdfs_comment`,
`rdf_type`, `domain_class`.

**Indexes:** PRIMARY on `id`; UNIQUE on `(uri, model_class)`.

**FK references from other tables:** None.

**Application code references:** None found.

**Assessment:** Name prefix `bu_july13` and suffix `_old` indicate a backup taken
on July 13 before a lemon_attributes migration. The schema matches an older
version of `lemon_attributes` (before `value_datatype`, `is_boolean`, etc. were
added). Data is likely superseded by the current `lemon_attributes` table.

**Recommended action:** **Archive then drop**  
Verify that all URIs in this table appear in the current `lemon_attributes` table
before dropping. If any are unique, they must be preserved.

**Rollback plan:** Restore from pre-drop dump.

---

### 7. `bu_lemon_attributes_july13`

| Field | Value |
|---|---|
| Engine | InnoDB |
| Charset | utf8mb4 |
| Approx. rows | Up to ~76 (AUTO_INCREMENT=77) |

**Columns:** Same structure as `bu_july13-3pmlemon_attributes_old`.

**Indexes:** PRIMARY on `id`; UNIQUE on `(uri, model_class)`.

**FK references from other tables:** None.

**Application code references:** None found.

**Assessment:** A second backup of lemon_attributes taken on the same date (July 13)
with fewer rows. Likely an earlier snapshot from the same day. Same superseded-data
assessment as `bu_july13-3pmlemon_attributes_old`.

**Recommended action:** **Archive then drop** (same as above).

**Rollback plan:** Restore from pre-drop dump.

---

### 8. `tested-asset_metadata`

| Field | Value |
|---|---|
| Engine | InnoDB |
| Charset | utf8mb4 |
| Approx. rows | Up to ~49 (AUTO_INCREMENT=50) |

**Columns:** `id`, `asset_id`, `predicate` (varchar 255), `value` (text),
`created`, `modified`.

**Indexes:** PRIMARY on `id`.

**FK references from other tables:** None.

**Application code references:** None found.

**Assessment:** Prefixed with `tested-`, matching the naming convention of the
`trested-*` schema test group. Uses the same predicate/value schema as the
orphaned `asset_metadata` table. Likely created during a schema iteration test.
~49 rows; may contain test or example metadata.

**Recommended action:** **Archive then drop**  
Export rows as reference data before dropping. These may document what the
`asset_metadata`/predicate schema was intended to store.

**Rollback plan:** Restore from pre-drop dump.

---

### 9. `tested-classification_categories`

| Field | Value |
|---|---|
| Engine | InnoDB |
| Charset | utf8mb3 |
| Approx. rows | Unknown (no AUTO_INCREMENT counter in schema dump) |

**Columns:** `id`, `lft`, `rght`, `parent_id`, `name`, `created`, `modified`.

**Indexes:** PRIMARY + KEY on `id`.

**FK references from other tables:** None.

**Application code references:** None found.

**Assessment:** Schema-test copy of `classification_categories`. Likely empty or
minimal test data.

**Recommended action:** **Archive then drop**  
Confirm row count. If empty: drop after backup. If not empty: export and drop.

**Rollback plan:** Restore from pre-drop dump.

---

### 10. `testedassets`

| Field | Value |
|---|---|
| Engine | InnoDB |
| Charset | utf8mb4 |
| Approx. rows | Up to ~3 (AUTO_INCREMENT=4) |

**Columns:** `id`, `model`, `adapter`, `path`, `filename`, `extension`,
`mimetype`, `filesize`, `width`, `height`, `hash`, `created`, `modified`.

**Indexes:** PRIMARY on `id`.

**FK references from other tables:** `trested-attachments.asset_id` has an FK
pointing to `testedassets.id` ON DELETE CASCADE.

**Application code references:** None found.

**Assessment:** Schema-test asset table with ~3 rows. Uses the column layout of
the April 2025 `CreateAssetsAttachments` migration. The FK from `trested-attachments`
makes this a parent; both must be dropped together.

**Recommended action:** **Archive then drop (with `trested-attachments`)**  
Drop `trested-attachments` first (child FK), then `testedassets`.

**Rollback plan:** Restore both tables from dump in reverse order.

---

### 11. `trested-asset_types`

| Field | Value |
|---|---|
| Engine | InnoDB |
| Charset | utf8mb4 |
| Approx. rows | Unknown (no AUTO_INCREMENT, likely empty) |

**Columns:** Same as `asset_types`: `id`, `category`, `name`, `description`,
`created`, `modified`. No PRIMARY KEY defined in schema dump.

**Indexes:** None (no PK defined — likely a partial test table).

**FK references from other tables:** None.

**Application code references:** None found.

**Assessment:** Typo-prefixed (`trested-`) schema test copy of `asset_types`.
No primary key defined; this table is structurally incomplete. Likely empty.

**Recommended action:** **Drop**  
Confirm empty. Take a mysqldump as evidence, then drop.

**Rollback plan:** Restore from pre-drop dump.

---

### 12. `trested-attachments`

| Field | Value |
|---|---|
| Engine | InnoDB |
| Charset | utf8mb4 |
| Approx. rows | Unknown (no AUTO_INCREMENT visible) |

**Columns:** `id`, `asset_id` (FK → `testedassets.id`), `model`, `foreign_key`,
`type`, `created`, `modified`.

**Indexes:** PRIMARY on `id`; KEY on `asset_id`; FK constraint to `testedassets`.

**FK references from other tables:** None referencing this table.

**Application code references:** None found.

**Assessment:** Schema-test copy of `attachments`, referencing `testedassets`
via FK. Must be dropped before or together with `testedassets`.

**Recommended action:** **Drop (before `testedassets`)**.

**Rollback plan:** Restore from pre-drop dump.

---

### 13. `trested-meta_infos`

| Field | Value |
|---|---|
| Engine | InnoDB |
| Charset | utf8mb4 |
| Approx. rows | Unknown (no AUTO_INCREMENT, likely empty) |

**Columns:** `id`, `asset_id`, `name`, `section`, `value`, `created`, `modified`.
No PRIMARY KEY defined in schema dump.

**Indexes:** None (no PK defined).

**FK references from other tables:** None.

**Application code references:** None found.

**Assessment:** Typo-prefixed (`trested-`) schema test copy of `meta_infos`. No
primary key defined; structurally incomplete. Likely empty.

**Recommended action:** **Drop**  
Confirm empty. Take a mysqldump as evidence, then drop.

**Rollback plan:** Restore from pre-drop dump.

---

### 14. `burzum_file_storage_phinxlog`

| Field | Value |
|---|---|
| Engine | InnoDB |
| Charset | utf8mb4 |
| Approx. rows | Unknown (no PK, no AUTO_INCREMENT) |

**Columns:** `version` (bigint), `migration_name` (varchar 100), `start_time`,
`end_time`, `breakpoint`.

**Indexes:** None (no PK defined in schema dump).

**FK references from other tables:** None.

**Application code references:** None found.

**Assessment:** Phinx migration log for the burzum/file-storage plugin, which has
been removed from the project. The log records which burzum migrations ran. This
data is forensically useful (to know which storage migrations ran) but is not
used by the active application.

**Recommended action:** **Archive then drop**  
Export rows to CSV as migration history reference. Then drop.

**Rollback plan:** Restore from pre-drop CSV/dump.

---

### 15. `file_storage_phinxlog`

| Field | Value |
|---|---|
| Engine | InnoDB |
| Charset | utf8mb4 |
| Approx. rows | Unknown (no AUTO_INCREMENT) |

**Columns:** `version` (bigint, PK), `migration_name`, `start_time`, `end_time`,
`breakpoint`.

**Indexes:** PRIMARY on `version`.

**FK references from other tables:** None.

**Application code references:** None found. This is a Phinx internal log table
for the FileStorage plugin; the plugin is removed.

**Assessment:** Phinx migration log for the standalone FileStorage plugin
(distinct from burzum). Forensically useful; not used by the application.

**Recommended action:** **Archive then drop**  
Same as `burzum_file_storage_phinxlog`.

**Rollback plan:** Restore from pre-drop CSV/dump.

---

## Drop sequence (when approved)

When all tables are approved for removal, the safe drop order respecting FK
constraints is:

1. `trested-attachments` (FK → `testedassets`)
2. `testedassets`
3. `trested-asset_types`
4. `trested-meta_infos`
5. `tested-asset_metadata`
6. `tested-classification_categories`
7. `assetscake5_test1`
8. `bu_july13-3pmlemon_attributes_old`
9. `bu_lemon_attributes_july13`
10. `file_uploads`
11. `file_storage_phinxlog`
12. `burzum_file_storage_phinxlog`
13. `asset_metadata` (mark Phinx migration row as rolled back first)
14. `old-assets` (only after cross-reference audit against `assets`)
15. `file_storage` (only after Phase 2 data migration to `asset_storage` is verified)

> `file_storage` and `old-assets` are the highest-risk drops and require
> explicit written approval from the project owner beyond the standard
> PR review.

---

## Risk R11 — destructive cleanup may remove hidden migration or backup data

Table names alone are not proof of content. `bu_*` and `old-*` prefixes suggest
backups but do not guarantee that no live data or unique migration history is
stored there. `tested-*` and `trested-*` prefixes suggest test artifacts but
some of these tables have non-trivial row counts. Every table in this audit must
be individually inspected with a live `SELECT COUNT(*)` and spot-check of rows
before any DROP is executed. **No table should be dropped based on name alone.**
