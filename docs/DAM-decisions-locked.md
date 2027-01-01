# DAM replacement — locked decisions and verified data audit

Status: Decisions recorded; data audit complete against `config/schema/sten5cakephp-2.sql`.
Companion to `DAM-replacement-plan.md` (analysis) and the STEN 5 media manager requirements.
Date: 2027-01-01

Row counts below were recomputed from the dump in this repo, not taken from the live
site. Where they differ from the requirements document, the difference is called out.

## 1. Audit result: the requirements figures are confirmed

| Claim in the requirements document | Recomputed | Verdict |
|---|---|---|
| `assets` = 5,688 | 5,688 | ✅ |
| 4,038 audio, 1,594 images, 20 documents, 1 video, 29 folders, 5 unknown, 1 invalid type | 4,038 / 1,594 / 20 / 1 / 29 / 5 / 1 | ✅ |
| `asset_types` = 17 | 17 | ✅ |
| `attachments` = 4,091 | 4,091 | ✅ |
| `LexicalEntries` 2,919, `LanguageDictionary.LexicalEntries` 6, `LinguisticDescriptions` 1,166 | identical | ✅ |
| 282 attachments point at missing assets | 282 | ✅ |
| All attachment *targets* exist | 0 missing across all three models | ✅ |
| `meta_infos` = 36,188 | 36,188 | ✅ |
| 1,264 metadata rows point at missing assets | 1,264 | ✅ |
| 3,378 temporary-upload noise rows | 3,378 | ✅ |
| 4,669 assets with owners absent from `users` | 4,669 | ⚠️ see §3.1 |
| 1,108 non-folder assets with no checksum | 1,108 | ✅ |
| Checksums are MD5 | 4,551 × 32-char, 0 × 64-char | ✅ |
| 4 duplicate pairs | 4 groups, 8 assets | ✅ |
| 5,658 placeholder descriptions | 5,658 | ✅ |
| 2,748 files unattached | 2,775 assets have no attachment row | ≈ ✅ different measure, same neighbourhood |
| 379 distinct metadata names | 382 | ✏️ minor |
| `file_storage` absent from the dump | absent from this dump | ✅ (but see §3.2) |

## 2. Locked decisions

### D1 — Browser: STEN's own explorer

No elFinder or CKFinder dependency in the first release.

Consequences:
- Explorer is server-rendered CakePHP templates in `plugins/DigitalAssetManager`, with a
  small JS island only for the picker. No jQuery UI added to the front end.
- Accessibility (keyboard, screen-reader labels) and the phone layout are ours to
  deliver, because they are on the **M** list and nothing off the shelf supplies them.
- elFinder stays a deferred, optional, **read-only admin** spike. If taken up: pin
  `>=2.1.70`, disable `archive`/`extract`/`netmount`/`chmod`/`upload`/`mkfile`/`edit`
  via the `disabled` root option, keep the `quarantine` directory outside the document
  root, and do not point it at the storage folder.

### D2 — Canonical attachment names

**`LexicalEntries`, `Senses`, `LinguisticDescriptions`**, plus new `Forms` and
`UsageExamples`.

`LinguisticDescriptions` is added to the recommendation because it is not optional:
1,166 live rows use that name and it targets the `linguistic_descriptions` table
(2,242 rows). Dropping it would orphan a quarter of the attachment data.

Mapping to apply:

| Old value | Rows | Canonical |
|---|---|---|
| `LexicalEntries` | 2,919 | `LexicalEntries` (unchanged) |
| `LanguageDictionary.LexicalEntries` | 6 | `LexicalEntries` |
| `LinguisticDescriptions` | 1,166 | `LinguisticDescriptions` (unchanged) |
| `Words` | 0 | n/a — no `words` table exists |
| `EntrySense` | 0 | n/a — `senses` exists, so use `Senses` |

Implementation:
- Replace `AttachmentsTable::ATTACHMENT_MODELS` constants with a registry
  (alias → table, allowed roles, allowed asset types, permission check). Constants
  degrade to deprecated aliases so existing call sites keep resolving.
- Update `MediaAttachmentService::TARGETS`; form and usage-example targets become
  supported instead of refused.
- Write the rollback map (`id`, `old_model`, `new_model`) before the update.

### D3 — Storage table: `file_storage`, not `asset_storage`

Confirmed. Actions:
- Retire `AssetStorageTable` — it is a skeleton class with no table in either schema
  and no migration. Remove the `Assets->hasOne('AssetStorage')` association and the
  `asset_storage` references in the `AssetsTable` docblock.
- Adopt `dereuromark/cakephp-file-storage` 5.3.1. Its `cakephp/cakephp: ^5.3.4`
  requirement is met — `composer.lock` resolves 5.3.6.
- Known-shape caveat: `file_storage.foreign_key` is `char(36)` while `assets.id` is
  `int`. The link is string-typed; cast explicitly at the service boundary and do not
  add a foreign key constraint.

### D4 — Default access: staff only

- Default deny. New assets enter a draft/quarantine state visible to staff.
- There is **no legacy visibility model to preserve**: `privacylevel` is NULL on 4,599
  rows, empty on 1,086, and set on exactly 3 (`'5'` ×2, `'7'` ×1). `publicklink` is `0`
  on all 5,688 rows. The old "5/6/7 passes the share rule" behaviour governs three
  assets.
- Therefore: add `visibility` (`staff` | `community` | `public`), default `staff`;
  backfill everything to `staff`; review the 3 exception rows by hand; keep
  `privacylevel` and `publicklink` read-only until the cutover is signed off.
- Public/tokenized share links are greenfield (nothing exists to migrate) and stay on
  the **L** list.

### D5 — `artist` means speaker

- `artist` (2,375 rows) becomes a contributor with role `speaker`.
- `encoder` (2,712 rows) becomes a contributor with role `recordist` — confirm.
- `contributors` and `attributions` do not exist in either dump, so this is greenfield
  schema, not a migration.
- Keep the raw `meta_infos` rows alongside the new attribution rows; do not delete the
  source values during the first pass.
- Name normalization is a manual review, not a script: "Lucy Williams" / "Lucy Wiliams"
  and similar need a human-confirmed mapping table with an audit trail.

### D6 — Template management permissions

- Two capabilities, not one: `dam.access` (all staff) and `template.manage` (admins).
- Model as a single group→capability map in config so groups stay data, not code.
- Staff: browse, view, upload, edit, attach, edit free-form metadata.
- Admin: everything in staff, plus `template.manage`, permanent delete, share, and
  view-sensitive-metadata (GPS, consent-restricted content).

### D7 — Data availability: answered

Test-server storage measured:

| Path | Size | Contents |
|---|---|---|
| `files/ImageAsset` | 346 MB | images (1,594 assets) |
| `files/MediaAsset` | 2.1 GB | audio (4,038 assets) |
| `files/` | 2.5 GB | total |

**2.5 GB means this is a copy, not a pipeline.** Consequences:

- Full copy plus SHA-256 verification takes minutes, not hours. No rsync delta
  tracking, no resumable transfer, no S3, no staged sync. Do a plain copy, verify
  hashes, done.
- The cutover freeze window is short — minutes. Requirement §5.9's "short upload
  freeze, copy the changes" does not need a change-capture mechanism.
- Rehearsal needs ~5 GB free (source plus copy). Nothing here justifies a separate
  staging host.
- Recomputing 5,659 MD5 → SHA-256 checksums over 2.5 GB is a minutes-long job, so it
  can be a one-shot console command rather than a queue-backed batch.
- Average sizes: ~217 KB per image, ~522 KB per audio asset. Comfortably within
  server-side upload limits; the 1 MB–2 GB `filesize int` overflow concern is academic
  here.

Two facts these numbers expose, which are not yet answered:

1. **`files/` totals 2.5 GB against 2.446 GB accounted for by ImageAsset + MediaAsset.**
   ~54 MB sits elsewhere. That is presumably where the 20 documents, 1 video and 5
   `unknown` assets live, possibly an `AudioAsset`/`FileAsset`/`DocumentAsset` folder,
   and possibly a variants or thumbnail cache. Enumerate with `du -sh files/*/` before
   writing the path-mapping in migration step 4 — the model→folder mapping is the input
   to that step, and it is currently assumed rather than measured.
2. **The requirements say originals live in public `webroot/file_storage`, but the
   measured root is `files/`.** Confirm whether `files/` is inside `webroot`. If it is,
   all 2.5 GB is fetchable by URL today — including the 786 SVGs (script-capable in the
   origin's context), the 36 GPS-tagged images, and every recording that has no
   `consent_status`. That would make the private-storage move (requirement B.1) the
   single most urgent item in the project, ahead of any UI work, and the cutover needs
   a `410`/redirect rule for the old paths.

Slices 1, 3 and 5 remain unblocked either way. Slice 2 now only needs the
`file_storage` rows and the `files/*/` enumeration.

## 3. Corrections to the requirements document

### 3.1 The owner problem is a dump artifact, not 4,669 orphaned owners

The dump's `users` table contains **3 rows**. "4,669 assets whose owner is not in the
dump's users table" therefore measures the partial export, not the live database.

Do not design owner-based permission rules from this figure. Get the full `users` table
first; the real number is almost certainly small. Until then, make ownership
**informational** rather than **authoritative** — a permission rule that keys on
`assets.user_id` would lock out most of the library for a reason that may not exist.

### 3.2 The `file_storage` shape is already known

The requirements say the table must come from the live site because it holds the paths.
True for the rows — but the **column shape is not unknown**. `database/schema.sql`
(inside `sten5-project-review-copy.tar.gz`) contains the full definition:

```
id char(36) PK, user_id char(36), foreign_key char(36), model varchar(128),
filename varchar(255), filesize int, mime_type varchar(128), extension varchar(5),
hash varchar(64), path varchar(255), adapter varchar(32),
variants text, metadata text, created, modified
```

Two things this settles early:
- The UUID→integer conversion in migration step 3 can be rehearsed against a known
  target shape without waiting for live data.
- `variants` and `metadata` are `text`, not `json`, even though the 2020 migration
  requested `json` — the server materialised `text`. Verify the 5.3.1 code path accepts
  that before depending on variant storage.

### 3.3 The attachment *role* vocabulary is a missed migration

The requirements list roles as "primary image, pronunciation, example audio, source
document". The actual `attachments.type` values are class names, not semantics:

| `attachments.type` | Rows |
|---|---|
| `WordMedia` | 2,470 |
| `LDpropertyAttachments` | 1,166 |
| `NULL` | 455 |

So the role column carries no usable role today. This needs its own work item:
- derive role from `asset_types.category`/`name` (audio_files → pronunciation/audio,
  images → image, documents → source document) where the mapping is unambiguous;
- default the 455 NULL rows to a pending-review role;
- keep `WordMedia` / `LDpropertyAttachments` readable during transition.

Without this, "one primary sound per form" has nothing to test against.

### 3.4 `meta_infos.section` is ExifTool output, not a namespace

The section distribution is ExifTool group names, not human-chosen buckets:

`-` 9,584 · `[ICC_Profile]` 9,177 · `[File]` 7,842 · `[EXIF]` 3,472 · `[SVG]` 1,243 ·
`[JFIF]` 1,100 · `[Composite]` 1,095 · `[PNG]` 662 · `[XMP]` 620 · `[ExifTool]` 574 ·
`[Photoshop]` 313 · `[ZIP]` 272 · … (18 values)

Consequence: do not reuse `section` to separate automatic, free-form and template data.
Add an explicit `origin` discriminator (`extracted` | `manual` | `template`) so the three
layers in requirement E cannot overwrite each other. Keep `section` as extracted-data
provenance.

Also: the 3,378 noise rows are exactly **six ExifTool keys × 563 assets** —
`ExifTool Version Number`, `File Name`, `Directory`, `File Size`,
`File Modification Date/Time`, `File Permissions`. That makes the fix precise: add a
deny-list at extraction time rather than cleaning 3,378 rows afterwards. Eight keys sit
at exactly 563 rows (the two others being `File Access Date/Time` and
`File Inode Change Date/Time`), so decide those two as well.

### 3.5 Attachment integrity is clean — the unique index is safe now

- `active` = 1 on all 4,091 rows; `trashed` is NULL on all 4,091. There is no
  soft-delete data to preserve, and the `trashed` column is currently unused.
- **Zero** duplicate `asset + model + record + role` combinations. The unique rule in
  requirement A can be added immediately.
- 956 assets carry more than one attachment, max 25 — so the "in use, cannot delete"
  check is not an edge case, it is normal operation.

### 3.6 Two tree repairs needed before `Tree` behaviour runs

- 2 assets have a `parent_id` that does not resolve.
- 1 asset has `asset_type_id = 0`, which does not exist in `asset_types`.
- `asset_types` id 17 (`files` / `Graphics Files`) exists but has zero assets.

## 4. Remaining open questions

1. **`users` table** — full export needed before any owner-based rule is designed (§3.1).
2. **`attachments.type` role mapping** — confirm the audio→pronunciation assumption and
   how to treat `LDpropertyAttachments` (§3.3).
3. **`forms` and `usage_examples`** — `forms` exists with 21,275 rows; `usage_examples`
   is in neither dump. Confirm it exists live before the registry lists it.
4. **`files/*/` enumeration and whether `files/` sits inside `webroot`** — `du -sh files/*/`
   plus a URL test on one asset. ~54 MB is currently unaccounted for, and the webroot
   question decides whether private storage is urgent or merely important (§D7).
5. **`encoder` → `recordist`** — confirm, per D5.
6. **The 3 assets with a privacy level** — identify and review them by hand, per D4.
