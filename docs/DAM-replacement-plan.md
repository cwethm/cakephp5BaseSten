# DigitalAssetManager Replacement — Mirror/Migrate Inventory and Build Plan

Status: Planning. Derived from the live schema dump (`database/schema.sql`, 67 tables),
the archived CakePHP 3 plugin (`plugins/cakephp-digital-asset-manager-master.zip`),
and the current `plugins/DigitalAssetManager` scaffold.
Date: 2027-01-01

## 1. Why this document exists

The CK3 plugin cannot be revived: `AssetsController.php` declares `upload()` twice
(lines 302 and 335), which is a PHP compile-time fatal error. It also depends on
`Burzum\FileStorage`, which is not declared in its `composer.json` and is not
vendored. Everything below therefore assumes a rebuild, not a port.

The constraint that matters is not the old code — it is the live database. Roughly
7,600 assets, 5,400 attachment rows and 42,000 metadata rows already have a shape,
and other code already reads it.

## 2. What the live database actually has

Authoritative, from `database/schema.sql`. Tables that exist today:

| Table | Rows (auto_increment) | Engine | Notes |
|---|---|---|---|
| `assets` | ~7,663 | **MyISAM** | tree (`parent_id`, `lft`, `rght`), `privacylevel` SET, `publicklink` tinyint, `checksum` |
| `attachments` | ~5,421 | InnoDB | `asset_id` + `model` varchar(42) + `foreign_key` int + `type` + `active` + `trashed` |
| `file_storage` | unknown | InnoDB | UUID PK, `model`/`foreign_key` polymorphic, `variants` text, `metadata` text |
| `meta_infos` | ~42,247 | InnoDB | `asset_id` + `section` + `name` + `value` mediumtext |
| `asset_types` | 18 | InnoDB | `category` varchar(227), `name` varchar(77) |
| `file_uploads` | — | InnoDB | UUID, `original_filename`, `model`/`foreign_key`, no `path` |
| `flex_fields` | — | InnoDB | free-form k/v keyed on `word_id`, not on assets |
| `testedassets`, `assetcake5_test1` | — | MyISAM | test scratch — candidates for drop |

Tables the CK3 plugin used that **do not exist live** and need no migration:
`dams`, `data_dams`, `dam_asset_types`, `data_blobs`, `collected_assets`,
`contributors`, `attributions`, and all nine subtype tables
(`FileAssets`, `ImageAssets`, `AudioAssets`, `MediaAssets`, `DocumentAssets`,
`VideoAssets`, `RasterImgAssets`, `VectorImgAssets`, `LinkAssets`).

That is the single most important finding: **most of the old schema is already gone.**
The subtype tables and the `dam*` lineage died with the CK3 site. There is no
subtype data to migrate onto a canonical `asset_storage`, and no blob extraction
job to write. Phase 6 of `DAM-roadmap.md` is largely moot; only the naming and
engine drift below survives.

### 2.1 The contract that must be preserved (mirror, not migrate)

1. **`attachments` is the public contract.** `LanguageDictionary\Service\MediaAttachmentService`
   already writes to `DigitalAssetManager.Attachments` using `asset_id`, `model`,
   `foreign_key`, `type`, `active`. `foreign_key` is `int`, so attachment targets must
   have integer primary keys — UUID-keyed tables cannot be attachment targets without
   a schema change.
2. **`assets` is the identity/tree root**, not the file record. A file is found via
   `file_storage` where `model` names the asset subtype and `foreign_key` is
   `assets.id`. Any new storage design must keep that traversal working, or provide a
   compatibility read path for it.
3. **`meta_infos` is per-asset and already populated** at ~42k rows across
   `section`/`name`/`value`. This is the metadata substrate to extend, not replace.
4. **`file_storage` already has `variants` and `metadata` columns** (added 2020,
   materialised as `text` by the older MySQL). Derivatives and structured metadata
   have a home already.
5. **`asset_types` category/name drive rendering and the `MediaAttachmentService`
   image/audio role check.** It greps type names for "image"/"audio"/"sound", which is
   fragile but is live behaviour.

### 2.2 What must be migrated (drift, small)

| Drift | Action |
|---|---|
| `assets` is **MyISAM** | Convert to InnoDB. No transactions and no FKs today, so ~7.6k assets are one crash away from corruption and no referential integrity exists. |
| `privacylevel` SET('0','5','6','7') | Add `privacy_level` varchar nullable, backfill by mapping, keep legacy column read-only, drop later. The SET encodes user-group ids, which is a design problem in itself. |
| `publicklink` tinyint | Add `public_link` token column (nullable), backfill `1` → generate token, keep legacy flag for display. |
| `attachments.type` varchar(255), nullable | Overloaded role field. Constrain to a vocabulary; keep column name for compatibility. |
| `attachments.model` varchar(42) and constant drift | **Highest-risk item.** `AttachmentsTable` constants are legacy CK1-era names: `Words`, `EntrySense`, `LinguisticDescriptions`. The real tables are `LexicalEntries`, `Senses`, `Forms`, `UsageExamples`. `MediaAttachmentService` therefore marks Form and Example targets unsupported. Needs one audit query for `SELECT DISTINCT model FROM attachments` before changing anything. |
| `assets.scope`: `utf8mb3_bin`, `asset_types`: `utf8mb4_0900_ai_ci` | Both need `utf8mb4` + a chosen collation before storing Secwepemctsín orthography with combining marks reliably. |
| `file_storage.extension` varchar(5), `attachments.model` varchar(42) | Too narrow; widen in the same pass. |
| `flex_fields` | Legacy word-level free-form metadata. Do not migrate into `meta_infos` in MVP; decide later whether it becomes `meta_infos` with `model='Words'`. |
| Test tables | Drop `testedassets`, `assetcake5_test1`, `bu_lemon_attributes_july13`, `old_lemon_attributes`. |

## 3. Functional inventory

Classification: **Mirror** = existing behaviour must be preserved, **Rebuild** = same
capability, new implementation, **New** = not in the CK3 plugin, **Drop**.

Rows in §3.2 and §3.3 marked ⬤ are satisfied by adopting
`dereuromark/cakephp-file-storage` 5.3.1 rather than by building — see §5.1.

### 3.1 Domain and schema

| # | Requirement | Class |
|---|---|---|
| A1 | `assets` as canonical identity: name, description, slug, type, owner, `sortorder` | Mirror |
| A2 | `assets` as folder tree over `parent_id`/`lft`/`rght` via CakePHP `Tree` | Mirror |
| A3 | `asset_types` classification with categories | Mirror |
| A4 | `attachments` polymorphic link, canonical `asset_id`/`model`/`foreign_key`/`type`/`active` | Mirror |
| A5 | `meta_infos` per-asset metadata (see §4) | Extend |
| A6 | `collected_assets` non-tree collections (bookmarks) | New (table absent live) |
| A7 | `contributors` + `attributions` (speaker/recordist/author credit) | New (table absent live) |
| A8 | Soft delete: `attachments.trashed`, `assets` needs a `trashed` column | Mirror/New |
| A9 | Versioning of an asset's file | New, defer |

### 3.2 Ingest

| # | Requirement | Class |
|---|---|---|
| B1 | Single canonical upload endpoint; no `upload`/`multiUpload`/`uploadDirector` trio | Rebuild |
| B2 | Multi-file upload with per-file error reporting | Rebuild |
| B3 ⬤ | Validation by content sniff (finfo), not extension; allow-list of mime types; size cap | New |
| B4 | Re-encode images through Intervention Image (strips EXIF payloads and polyglot files) | New |
| B5 ⬤ | Checksum on ingest (`assets.checksum`) + duplicate detection lookup | Mirror (column exists, logic was weak) |
| B6 | Quarantine/`status` on new uploads until an editor approves | New |
| B7 ⬤ | Resumable/chunked upload for large audio | New |
| B8 | All expensive work queued (ffmpeg, thumbnails, EXIF, waveform) — never in the request | New |
| B9 | No `exec()` in controllers or model callbacks (CK3 had 20+ call sites with interpolated shell strings) | New |

### 3.3 Storage

| # | Requirement | Class |
|---|---|---|
| C1 ⬤ | `StorageService` abstraction over local + S3; path/key generation owned by the service, never by the client | Rebuild |
| C2 ⬤ | Content-addressed or id-scoped paths; files stored **outside** `webroot` | New |
| C3 ⬤ | Variant generation (thumb, preview, waveform, transcode) recorded in `file_storage.variants` | New |
| C4 ⬤ | Serving controller with authorization, `Content-Type` from stored mime, `nosniff`, `Content-Disposition` with `filename*=UTF-8''`, HTTP Range support | New |
| C5 | Delete = soft delete, then queued hard delete; never a synchronous `unlink` from a request | New |

### 3.4 Discovery — the explorer application

| # | Requirement | Class |
|---|---|---|
| D1 | Folder tree pane + file grid pane + details pane + preview pane | Rebuild |
| D2 | Icon/list view toggle | Mirror |
| D3 | Search: filename, name, description, type, and **metadata values** | Rebuild |
| D4 | Filters: asset type, mimetype family, extension, date range, owner, size, attached-to-target | New |
| D5 | Pagination or infinite scroll with server-side queries; CK3 rendered whole trees in the model layer | New |
| D6 | Inline preview for image/audio/video/pdf/text without downloading | Mirror |
| D7 | Drag-and-drop upload onto a folder; move assets between folders | Mirror |
| D8 | Bulk select, bulk delete, bulk attach | Mirror |
| D9 | Bookmarks / saved searches | New |
| D10 | Detail panel showing catalogued fields (§4.1) and resolved metadata template | Rebuild |

### 3.5 Picker integration (the part with the real risk)

Two distinct modes, deliberately different:

| # | Requirement | Class |
|---|---|---|
| E1 | **Same-page modal picker.** Server-rendered or fetch-loaded explorer in an iframe/dialog; on confirm, calls a registered JS callback in the opener with `asset_id[]`. | New |
| E2 | **Separate-window manager.** `window.open` to the full explorer; returns selection via `postMessage` to `window.opener`. | New |
| E3 | `postMessage` flow: opener supplies a nonce; child echoes it; **both sides verify `event.origin`** and the nonce, and the opener rejects any message whose `event.source !== childWindow`. Treat payload as untrusted data, never as code. | New |
| E4 | **Server-side re-validation on save** for every returned id: exists, not trashed, authorized for this user, and compatible with the requested attachment role (an image cannot fill a `sound` role). The picker is a convenience, not an authority. | New |
| E5 | Server never trusts a client-supplied asset list to mean "attached"; `MediaAttachmentService`-style service call is the only write path | Mirror |
| E6 | Unsaved-form case: picker returns ids, ids are held client-side until the parent form submits, and the parent form's hidden inputs are the only transport | New |
| E7 | `Content-Security-Policy: frame-ancestors` on the explorer so only the app can embed it | New |

The CK3 plugin had this as `selectFuncNum`/`selectFunc` query params on
`browse`/`home`/`assetList`/`quickSearch`, i.e. function names passed in the URL and
invoked client-side. Do not reproduce that.

### 3.6 Attachment contract

| # | Requirement | Class |
|---|---|---|
| F1 | `AttachmentService::attach(assetId, model, foreignKey, role)` with existence + authorization checks | Rebuild |
| F2 | `detach()`, `listFor(model, foreignKey, role)`, `listForAsset(assetId)` | Rebuild |
| F3 | One canonical `model` vocabulary covering `LexicalEntries`, `Senses`, `Forms`, `UsageExamples`, `LinguisticDescriptions` — replacing `Words`/`EntrySense`/`LinguisticDescriptions` | Rebuild |
| F4 | Role vocabulary (`image`, `audio`, `document`, `avatar`, `example_audio`, …) validated against `asset_types` | Rebuild |
| F5 | Uniqueness constraints: one primary image per target, one primary audio per form | New |
| F6 | `trashed` respected on every read path | New |

### 3.7 Helpers

| # | Requirement | Class |
|---|---|---|
| G1 | `AssetHelper::image($asset, $variant, $options)` — resolves through the storage service, never builds a path from a DB string | Rebuild |
| G2 | `AssetHelper::url()`, `audio()`, `video()`, `file()` (download link) | Rebuild |
| G3 | `AttachmentHelper::for($entity, $role, $limit)` — returns authorized DTOs, not raw rows | New |
| G4 | Placeholder/fallback by asset type, not by hard-coded `placeholder/{version}.jpg` | Rebuild |
| G5 | HTML escaping delegated to CakePHP helpers; **no `addslashes()` on URLs, no `Html->dam()` (does not exist), no `Configure::read()` path lookups, no event dispatch to compute a URL** | New |

The CK3 `DamHelper` did all four of the things in G5.

### 3.8 Access control

| # | Requirement | Class |
|---|---|---|
| H1 | Roles: public → user → editor → admin, mapped from the existing `Usermgmt` groups | New |
| H2 | Per-asset visibility: owner, group, public | New |
| H3 | Every route (including serve/preview/download) authorizes through a policy, not an inline `if` | New |
| H4 | `privacylevel` SET semantics replaced by explicit policy | New |
| H5 | Public links: opaque token, expiring, revocable, audited | New |

### 3.9 Explicit non-goals for the first cycle

OCR, RDF, asset versioning, video transcoding ladders, S3, face/tag recognition,
full duplicate scans, saved-search UX polish.

## 4. Catalogued fields and the metadata subsystem

### 4.1 Fixed, indexed catalog columns

These belong on `file_storage` (or a view over it) because they need indexes for
filtering and sorting:

filename, original filename, extension, mimetype, filesize, hash/checksum,
width, height, duration, asset_type, created, modified, owner (`user_id`),
attachment target count, variant count.

`file_storage` today has: `filename`, `filesize`, `mime_type`, `extension`, `hash`,
`path`, `adapter`, `variants`, `metadata`. Missing and worth adding: `original_filename`,
`width`, `height`, `duration`. Note `filesize` is `int` and will overflow above ~2 GB.

### 4.2 Free-form metadata — the "no holes barred" tier

`meta_infos` already is this: `asset_id` + `section` + `name` + `value` (mediumtext).
Keep it. Requirements:

- Permissions: which groups may add free-form keys (suggest: editors and admins, not
  ordinary users), enforced server-side.
- Namespacing: `section` groups keys (`audio`, `rights`, `linguistic`, `provenance`)
  so free-form does not become one flat 42k-row namespace.
- No silent type coercion: store exactly what was entered plus a recorded `datatype`
  so a later template can interpret it.
- Keys are not a security boundary — never interpolate a metadata key into SQL,
  a column name, a filesystem path, or a shell command.

### 4.3 Structured templates — the "regulated" tier

The CK3 plugin has nothing here. `flex_fields` is only free-form k/v on words.
Design:

```
meta_templates
  id, slug, name, description,
  applies_asset_type_id      NULL  -- NULL = any type
  applies_model              NULL  -- attachment target model, e.g. 'Forms'
  applies_role               NULL  -- e.g. 'audio'
  is_active, sortorder, created, modified

meta_template_fields
  id, template_id, key, label, datatype, required, cardinality,
  vocabulary              NULL  -- enum source or controlled list
  default_value, help_text, sortorder, created, modified
```

Add to `meta_infos`, nullable and non-destructive:

```
template_id, field_id, datatype, source, language
```

Behaviour:

- **Resolution.** For an asset, candidate templates = those matching its
  `asset_type_id`, plus those matching a given attachment `model`/`role` when the
  asset is being attached. Multiple matches allowed; a template never blocks saving
  free-form metadata.
- **Validation.** If `meta_infos.template_id` is set, enforce `required`, `datatype`,
  `cardinality` and `vocabulary` in a `MetaInfoValidator` service. If unset, accept
  free-form.
- **Front-end.** Render the resolved template as typed inputs via a
  `MetaTemplateHelper` / element pair, mirroring how `LanguageDictionary` already
  renders form property collections (`templates/element/Forms/properties_collection.php`).
  Reuse that pattern rather than inventing a second one.
- **Datatypes.** `string`, `text`, `number`, `date`, `boolean`, `enum`, `url`,
  `language_tag`, `ipa`, `duration_ms`, `contributor_ref`, `asset_ref`.
  `contributor_ref` and `asset_ref` give you the relational queries — a `speaker`
  field is a `contributor_ref`, not a string.
- **Searchability.** Value is `mediumtext`, which cannot be range-filtered. Add
  generated or maintained `value_number` and `value_date` columns (or a narrow
  `meta_index` projection table) keyed by `field_id` for fields whose datatype is
  numeric/date. Do not build a general EAV query builder in the first cycle; index
  only the fields that get filtered.
- **Who may define templates.** A distinct capability from editing values:
  `meta_template.manage` granted to a specific group, not to all editors.
- **Deletion.** Deleting a template must not delete values; mark it
  `is_active = 0` and keep historical values readable.

Templates cover the cases you named: `speaker` (contributor_ref, required, cardinality
many), `contributor` (contributor_ref), `notes` (text, optional), plus
linguistic-specific ones — `orthography`, `ipa`, `audio_variety`, `recording_date`,
`consent_status`. The last one matters and should be required on any asset containing
a human voice.

## 5. Decision points — resolved

Verified 2027-01-01 against Packagist metadata, upstream composer manifests, release
notes and the GitHub Advisory database.

### 5.1 Storage layer: adopt `dereuromark/cakephp-file-storage` 5.3.1

- Release **5.3.1 does exist** (published 2026-10-11) and requires
  `cakephp/cakephp: ^5.3.4`, satisfied by this app's `^5.3.0` constraint.
- It is the direct successor of `Burzum\FileStorage`, which is the exact base class
  the CK3 plugin's `FileAssetsTable`/`ImageAssetsTable`/`AudioAssetsTable` extended.
  The `file_storage` table is therefore already the right shape.
- 5.3.1 pulls `php-collective/file-storage: ^1.1.0` — a **stable** tag. The
  review-copy snapshot pinned `dev-master as 1.0.0` under `minimum-stability: dev`;
  moving to 5.3.1 removes that instability.
- MIT, zero advisories, ~19k installs, actively released, `dev-cake6` branch exists.

What it already gives us, which removes items from the build list in §3:

| Plan item | Provided by the plugin |
|---|---|
| C1 storage abstraction | Flysystem adapters: local, S3, Azure, memory, zip, custom |
| C2 files outside webroot | Yes, plus HMAC-signed serving URLs |
| C4 authorized streaming + Range | HMAC-signed URLs with HTTP Range on local adapters |
| B3 MIME sniffing / extension allow-list / size limits | Built-in validation traits |
| B7 resumable/chunked upload | Built-in |
| B5 duplicate detection | Built-in dedupe of identical uploads |
| C3 variants/thumbnails | Optional `php-collective/file-storage-image-processor` (AVIF/WebP, crops, regen command; background regen needs `cakephp-queue`) |
| — | A basic admin backend at `/admin/file-storage`, **fail-closed** until `FileStorage.adminAccess` is configured |

Still ours to build: the domain model, the explorer UX, the attachment contract, the
metadata subsystem, access policies, and the helpers. The plugin's admin page is a
listing/bulk-delete/cleanup dashboard, not the explorer in §3.4.

**Verification step before trusting it:** run `bin/cake migrations status` for the
FileStorage plugin and diff its expected schema against the live `file_storage`. The
live table was created by the Burzum-era migrations plus two additions, and 5.3.1 is
several migrations further on. Note that `variants` and `metadata` are `text` in the
live dump, not `json` — the 2020 migration requested `json` and the server
materialised `text`. Confirm the 5.3.1 code path tolerates that before relying on
variant storage.

### 5.2 Explorer UI: do not adopt elFinder or CKFinder

Both were evaluated against the §4.3 requirement (free-form **and** templated,
role-scoped metadata per file) and against this app's authorization model.

**CKFinder 3 (3.7.1, PHP connector).** Ruled out on three independent grounds:

1. **No metadata capability at all.** No custom field definitions, no templates, no
   taxonomies. `privateDir.tags` is documented as storage for file metadata "to be
   used in future versions" — a reserved placeholder. `GetFiles` returns only
   `name`, `date`, `size`. Adding attributes means writing custom commands or
   `afterCommand` event handlers — i.e. writing the metadata system yourself anyway.
2. **Licence.** Commercial, one-time fee plus annual Support & Upgrade. The licence
   agreement grants use in "Websites" and does not permit embedding into
   "Applications" or SaaS. Limits are negotiated as Websites/Employees/Support-Request
   caps, and no price is published — quote only. Demo mode otherwise.
3. **No CakePHP integration.** Standalone connector entry point; Symfony and Laravel
   packages only. Auth is bridged through an `authentication` callable and
   `roleSessionVar`, and ACL is per role × resourceType × folder — not per database
   record, which is what §3.8 requires.

**elFinder 2.1.70.** Technically admissible, strategically wrong here:

1. **Its security record is the disqualifier.** Five high-severity CVEs in 2026 alone:
   CVE-2026-81891 (ZIP extraction bypassing `uploadDeny` → PHP upload/RCE),
   CVE-2026-81889 (SSRF via DNS rebinding), CVE-2026-44521 (SQL injection in the MySQL
   volume driver), CVE-2026-41247 (command injection through ImageMagick resize
   background colour), CVE-2026-81890 (CSRF in `netmount`). All fixed in
   2.1.67–2.1.70. Plus CVE-2024-38909 and CVE-2023-35840. Single maintainer, no 3.x
   line, still jQuery + jQuery UI, connector documentation last edited 2020.
   Adopting this as the surface for an asset library whose predecessor already had
   twenty `exec()` call sites is not a security improvement.
2. **It owns paths; we own records.** elFinder's model is per-volume path-based ACL
   keyed by elFinder hashes. Our model is `assets` rows plus polymorphic
   `attachments`. Letting elFinder move/rename/delete files means `file_storage.path`
   stops being authoritative; giving it a read-only mirror means it cannot upload.
   Either way you write a full adapter through `bind` and `upload.presave` hooks and
   then own patching CVE-class code forever.
3. **No quota, no metadata template concept**, and role rights would still have to be
   re-checked inside `accessControl` against CakePHP's tables.

**Verdict:** build the explorer in `plugins/DigitalAssetManager` against our own
tables. `cakephp-file-storage` handles bytes, paths, signed URLs and validation;
the browse/search/upload/metadata UX is ours. If a raw filesystem tree is ever
genuinely needed for admins, add it later as a narrowly scoped tool pinned to
`>=2.1.70`, with `archive`/`extract`/`netmount`/`chmod` disabled via `disabled`, a
quarantine directory outside the document root, and a root that is not the asset store.

Independent of both verdicts, §3.5 (picker), §3.6 (attachment contract), §4
(metadata) and §3.8 (access control) stay in `plugins/DigitalAssetManager`. No
off-the-shelf file browser supplies any of them.

## 6. Suggested slicing

1. **Schema hardening** — InnoDB on `assets`, `utf8mb4` everywhere, widen narrow
   columns, add `trashed`/`privacy_level`/`public_link`, drop test tables.
   No behaviour change; reversible.
2. **Adopt `cakephp-file-storage` 5.3.1** — install, configure `FileStorage.adminAccess`
   fail-closed, run `migrations status` and diff against the live `file_storage`,
   confirm the `variants`/`metadata` `text`-vs-`json` discrepancy is tolerated.
   Add the image-processor package if variants are wanted in the first cycle.
3. **Asset service + serve path** — thin `AssetService` over `assets` +
   `file_storage` that resolves an asset to its stored file, and a serving action
   that authorizes then hands off to the plugin's signed-URL/Range path.
4. **`AttachmentService` + model vocabulary audit** — fix the
   `Words`/`EntrySense`/`LexicalDescriptions` drift, enable Form and UsageExample
   targets that `MediaAttachmentService` currently refuses.
5. **Ingest pipeline** — one endpoint calling the plugin's validation, plus image
   re-encode, `assets.checksum`, and queued derivatives.
6. **Explorer read path** — tree + grid + details + preview, server-side pagination
   and search over catalog columns.
7. **Metadata subsystem** — `meta_templates`/`meta_template_fields`, validation
   service, typed rendering.
8. **Picker** — modal first, separate window second, `postMessage` with origin+nonce
   verification, server-side re-validation.
9. **Access control sweep** — policies on every route, replace `privacylevel`
   semantics, tokenized public links.
10. **Helpers** — `AssetHelper`/`AttachmentHelper` replacing `DamHelper`/`MediaHelper`.
