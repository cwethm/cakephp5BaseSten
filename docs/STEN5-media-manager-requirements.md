# STEN 5 media manager: requirements to replace DigitalAssetManager

Planning document only; no code was written. 1 January 2027.

Sources: `cakephp5BaseSten` main (and `integration/language-dictionary-ux`), the bundled CakePHP 3 DigitalAssetManager zip, `config/schema/sten5cakephp-2.sql` loaded into a scratch database, and the source of `dereuromark/cakephp-file-storage` 5.3.1 and elFinder 2.1.70. All row counts come from that SQL dump, not the live site.

Priorities: **M** = first release, **L** = later, **X** = do not carry over.

## 1. Verdict on the tools

| Tool | Verdict | Reason |
|---|---|---|
| dereuromark/cakephp-file-storage 5.3.1 | **Use it** | It needs CakePHP 5.3.4+ and PHP 8.2+; the repo has CakePHP 5.3.6. It adds private storage, signed URLs, resumable uploads, deduplication and image variants, and ships a converter for the old UUID table. |
| elFinder 2.1.70 | **Possible, but not recommended as the main browser** | It browses paths, not assets. It has no knowledge of attachments, metadata templates or asset permissions. |
| CKFinder 3 | **No** | It is commercial, and I found no custom-metadata or template feature in its docs. You would write that as plugins on both sides. Current versions need PHP 8.4+; your container is PHP 8.3, whose last supported release is 3.6.x. I found no public price. |
| STEN's own picker and explorer | **Recommended** | Search, metadata forms and attachment rules are the hard part, and they have to be built whichever file browser is used. |

### If you still want elFinder

- **Do not point it at the storage folder.** Files there have generated paths, and a rename, move or delete in elFinder would leave the database rows wrong. The existing elFinder Flysystem driver has this problem.
- **It needs a custom volume driver** that presents `assets` as a virtual folder tree and sends every operation through the asset services. The driver base class has 28 abstract methods.
- **It adds jQuery UI** to the front end.
- **Lock it down:** use 2.1.70 or later, which fixes advisories published in August 2026 (PHP upload through ZIP extraction, server-side request forgery, forced FTP mounts). Disable network mounts, archive create/extract, upload by URL, text editing and new-file creation. Put the connector behind STEN login, CSRF and asset permissions.
- **Sensible use:** an optional, read-only folder view for administrators, tested as a small spike after the first release.

## 2. What the current database expects

| Table | Rows | What it means for the new system |
|---|---|---|
| `assets` | 5,688 | Keep the IDs. 4,038 audio, 1,594 images, 20 documents, 1 video, 29 folders, 5 unknown, 1 with no valid type. |
| `asset_types` | 17 | Keep the IDs; STEN code and old data use them. |
| `attachments` | 4,091 | Keep `asset_id`, `model`, `foreign_key`, `type`, `active`. |
| `meta_infos` | 36,188 | Keep as the store for extracted and free-form metadata. 379 different field names. |
| `file_storage` | not in the dump | **Needed from the live site.** It holds the real file paths. |
| `flex_fields` | not in this dump | The old asset model also linked to it. Check the live site for rows that reference assets. |

The old plugin also used tables that are missing from both bundled schemas: `collected_assets` (bookmarks, playlists, links), `contributors`, `attributions`, `data_blobs`, tags and versions. Check whether the live database has data in them.

### Problems to fix before or during migration

1. **Attachments are invisible to the new dictionary code.** The code looks for `model = 'Words'` and `'EntrySense'`. The data has none of those. It has `LexicalEntries` (2,919), `LanguageDictionary.LexicalEntries` (6) and `LinguisticDescriptions` (1,166). On this data, entry pages find none of their 2,925 attachments. The integration branch has the same mismatch.
2. **282 attachments point to assets that do not exist.** All attachment targets do exist, so the links are worth checking against `old-assets` and a fuller backup before removal.
3. **1,264 metadata rows** point to missing assets.
4. **4,669 assets** have an owner who is not in the dump's `users` table. An owner-based permission rule would lock these out, so you need an owner map.
5. **Checksums are MD5**, and 1,108 non-folder assets have none. Recalculate all as SHA-256 from the files. Only 4 duplicate pairs are known so far.
6. **5,658 descriptions** are the placeholder "must add more details". Import them as empty.
7. **2,748 files** are not attached to anything. Show them in an "Unattached" view; do not delete them.
8. **3,378 metadata rows** are temporary-upload noise (`/tmp`, `php0CSn4M`, permissions). Do not show or index them.
9. **36 images contain GPS coordinates.** Hide location by default and remove it from public copies.
10. **Artist names need cleaning.** Most audio says "Lucy Williams", with variants such as "Lucy Wiliams". Map them to one contributor. Whether artist means speaker is for you to confirm.

## 3. Proposed structure

```text
Lexical entry, sense, form, any registered STEN model
        |
   attachments        which asset, which record, what role, what order
        |
     assets           identity, name, type, folder, owner, visibility
        |-- file_storage              original file, size, MIME, hash, path, variants
        |-- meta_infos                extracted EXIF/ID3 and free-form metadata
        |-- asset_field_values        structured values from templates
        |-- attributions -> contributors   speaker, photographer, author...
        |-- collected_assets, tags    playlists, bookmarks, labels
```

Two changes from the June DAM documents in the repo:

- **Use the plugin's `file_storage` table instead of the planned `asset_storage`.** An `AssetStorageTable` class exists but has no table in either schema.
- **Keep the column names `model` and `foreign_key`.** The June contract renames them to `target_model` and `target_id`, which would break working code and data for no gain.

## 4. Feature list

### A. Attachments to any lemon-model class

- **M** A registry of attachable classes: alias, table, allowed roles, allowed asset types, permission check. Adding a class means adding one registry entry, not editing constants.
- **M** One canonical name per class, plus a read map for the old names in section 2.
- **M** Reusable `Attachable` behavior: gives any table its attachments, primary image and primary sound.
- **M** Roles (primary image, pronunciation, example audio, source document), sort order and active flag.
- **M** Unique rule on asset + model + record + role. The dump has no duplicates today.
- **M** "Where used" list on each asset, and a warning or block when deleting an asset that is in use.
- **M** Support for forms and usage examples; the current attachment service refuses both.
- **L** Per-attachment caption and start/end time for audio clips.

### B. Storage and upload

- **M** Originals stored outside `webroot`. The old system kept them in the public `webroot/file_storage`.
- **M** One upload path for modal, explorer and bulk import, with drag and drop, multiple files and progress.
- **M** Checks on real file content, extension allow-list, size limit per type and a server-generated path.
- **M** SHA-256 hash and a duplicate prompt: "use existing" or "keep both".
- **M** Soft delete, restore and a permission-controlled permanent delete.
- **M** Replace a file without changing the asset ID or its attachments.
- **L** Resumable uploads, virus scanning, version history, S3 storage.
- **M** Restrict the storage plugin's full cleanup command: it deletes file rows with no `foreign_key`.

### C. Explorer and search

- **M** Grid and list views, folder tree, breadcrumbs, sorting, paging and a details panel.
- **M** Indexed filters: filename, title, asset type, MIME type, extension, size, upload date, capture date, owner, folder, duration, dimensions, hash, attached/unattached.
- **M** Search across names, tags, contributors, free-form metadata and template fields.
- **M** Audio playback in the results list. Audio is 71% of the library.
- **M** Bulk move, tag, apply template and set field values.
- **M** Keyboard use, screen-reader labels and a usable phone layout.
- **M** Correct matching of Secwepemctsín characters, with an optional accent-insensitive match.
- **L** Saved searches, filter counts, playlists and bookmarks.

### D. Picker: modal and separate window

Both modes use the same search screen and return the same message:

`{ version, requestId, type: "assets.selected", assetIds: [..] }`

- **M** Options per field: one or many, allowed types, target model and record, role.
- **M** **Modal:** a callable function returns a promise with the selected IDs to the widget that opened it, or null on cancel.
- **M** **Window:** opened by a click and answered through `postMessage`.
  - The sender names the exact STEN origin, never `*`.
  - The receiver checks the origin, that the source is the window it opened, the one-time `requestId`, and the message shape.
  - Opening with `noopener`, or a strict Cross-Origin-Opener-Policy header, breaks this link.
  - It needs a fallback message for blocked pop-ups.
- **M** **Server:** treat IDs as untrusted. For each one, check that it is an integer, exists, is not deleted, may be used by this user, is an allowed type and fits the role. Also check that the user may edit the target record. Save all or none.
- **M** The browser fetches the preview from the server by ID and never trusts names or URLs sent in the message.
- **M** CakePHP events stay on the server: `Asset.uploaded`, `Asset.attached`, `Asset.detached`, `Asset.metadataChanged`, used for extraction, audit and indexing.
- **Watch for:** CakePHP FormProtection rejects a form if JavaScript changes a hidden input. The picker field must be a normal input hidden with CSS, or that one field must be explicitly unlocked.

### E. Metadata

Three separate layers, so automatic, free and regulated data never overwrite each other.

**1. Extracted (read-only)**

- **M** EXIF, IPTC, XMP, ID3, audio duration and image dimensions. Keep the raw value and its source.
- **M** Run in a background job with a timeout. Call the tools with argument lists, not shell strings.
- **M** Skip noise; hide GPS unless the user has permission.

**2. Free-form (no-holds-barred)**

- **M** Any field name and any value, added by authorised users or groups, with autocomplete of existing names.
- **M** Searchable as text. The only limits are length and escaping on display.
- **L** "Promote to template field": turn a popular free-form name into a structured field and convert its values.

**3. Templates (structured)**

- **M** Template builder screen: name, fields, order, help text, required, repeatable, searchable, default.
- **M** Field types: short text, long text, number, yes/no, date, partial date (year only), single choice, multiple choice, URL, language, contributor, and link to a STEN record.
- **M** Assign templates by asset type, folder or user group. An asset can have several.
- **M** Typed value columns, so date ranges, number ranges and relational queries work.
- **M** Input widgets generated from the field type, with the same rules checked on the server.
- **M** Retire fields instead of deleting them when they hold values.
- **L** Template versions, CSV import/export, and mapping of fields to lexinfo or Dublin Core properties.

**Starter templates**

| Template | Fields |
|---|---|
| Language recording | speaker, recorder, language, dialect, recording date, place, transcript, translation, consent, notes |
| Photo or illustration | creator, contributor, date, place, people shown, caption, alt text, rights |
| Document | author, contributor, source, publication date, pages, rights, notes |
| Cultural access | community, permitted audience, restrictions, approver, review date |

Speaker and contributor should link to contributor records, not plain text. That gives you "all recordings by this speaker" even when spellings differed. The old plugin already had speaker, performer, author, creator and appearing roles.

**Tables needed:** `metadata_templates`, `metadata_fields`, `metadata_field_options`, `metadata_template_assignments`, `asset_field_values`.

### F. Permissions and security

- **M** Deny by default, using Usermgmt users and groups.
- **M** Separate rights: browse, view original, upload, edit, attach, delete, share, edit free-form metadata, manage templates, view sensitive metadata.
- **M** The same rule applied to lists, search, preview, download and attach, so search cannot reveal a restricted file.
- **M** Files served through a permission check or a short-lived signed URL. Anyone holding a signed URL can open it until it expires.
- **M** Safe SVG handling. There are 786 SVGs, and an SVG can contain scripts. Show them through an image tag, and add a `nosniff` header and a restrictive content policy. I found neither header in the storage plugin's serving code.
- **M** CSRF and FormProtection on, explicit allowed fields, and an audit log for share, delete and permission changes.
- **L** Share links with expiry and revocation.

Old patterns to drop:

| Old behaviour | Replacement |
|---|---|
| Form tamper check turned off for the whole asset controller | Keep it on |
| `flexsave` patched any posted asset field | Explicit field list per action |
| Any privacy level of 5, 6 or 7 passed the share rule | Group-based permission |
| Files directly reachable under `webroot` | Private storage |
| ffmpeg and exiftool run as shell strings during the upload request | Background job with argument lists |
| Picker state kept in cookies | Options passed per request |

### G. Media helpers

- **M** `image`: thumbnail sizes, alt text, lazy loading.
- **M** `audio` and `video`: player with seek support and transcript link.
- **M** `document`: icon, size and safe download link.
- **M** `gallery` and `attachments`: render a record's media by role.
- **M** `picker`: form control with preview, clear and reorder.
- **M** All helpers escape output, take an asset rather than a path, show a placeholder for missing files and never query or decide permissions in the template.
- **L** Waveforms, PDF viewer and responsive image sets.

### H. Not carried over

- **X** Guessing attachments from filenames during upload. Offer it later as a reviewed bulk suggestion, useful for the 2,748 unattached files.
- **X** Separate classes for image, file, media and document storage.
- **X** HTML built in table classes, duplicate browser templates and the old ViewerJS copy.

## 5. Migration of the live files

1. **Collect:** full live database dump, including `file_storage` and the missing tables above, plus a copy of `webroot/file_storage`.
2. **Audit (no changes):** match each file row to a file on disk. Report missing files, files with no row, size mismatches and broken links.
3. **Convert `file_storage`:** old UUID `id` becomes `uuid`, with a new integer `id`. The UUID must be preserved because storage paths derive from it. The plugin's conversion cannot be reversed, so rehearse on a copy. Its docs require a different route if your table was not created by its own migrations.
4. **Link files to assets:** old `foreign_key` is the asset ID, with model `ImageAsset`, `FileAsset`, `MediaAsset` or `DocumentAsset`. Map these to one `Assets` model with an `Originals` collection. Check that the old text values for owner and asset ID convert cleanly to integers.
5. **Copy files to private storage**, keeping relative paths, and verify SHA-256 before and after.
6. **Normalize attachment names**, and keep a table of old and new values for rollback.
7. **Convert metadata:** clean names, map artists to contributors, rebuild thumbnails.
8. **Compare** counts per type, attachments per model and a sample of entries against the live site.
9. **Switch over:** short upload freeze, copy the changes, go live, and keep the old files read-only until you approve removal.

Old public URLs under `/file_storage/` and `/img/ImageAsset/` will stop working. Add checked redirects if pages or documents link to them.

## 6. Suggested build order

| Slice | Result | Done when |
|---|---|---|
| 1 | Attachment names and registry fixed | Entry pages show the 2,716 existing links whose assets exist |
| 2 | Live data audit | Every file is matched or listed as an exception |
| 3 | Storage plugin, private serving, permissions | A user without rights cannot open a file by any URL |
| 4 | Upload and extraction | Audio, image, SVG and document pass; disguised files are refused |
| 5 | Helpers, search and modal picker | An editor can find and attach audio to an entry without leaving the page |
| 6 | Free-form metadata and templates | "Recordings by speaker X in 2019–2021" returns correct results |
| 7 | Full explorer window | Messages from a wrong origin, window or request are ignored |
| 8 | Migration rehearsal and switch-over | Counts and hashes match |
| 9 | Optional elFinder spike, versions, share links | Separate decision |

## 7. Decisions needed

1. **Browser:** STEN's own explorer (recommended), or elFinder with a custom driver?
2. **Canonical attachment names:** `LexicalEntries` and `Senses` (recommended; the first matches most existing rows), or `Words` and `EntrySense`?
3. **Storage table:** replace the planned `asset_storage` with the plugin's `file_storage`? Recommended: yes.
4. **Default access for old files:** staff only until reviewed (recommended), or visible to all logged-in users?
5. **Artist field:** does "artist" on the old audio mean the speaker?
6. **Template managers:** administrators only, or named groups too?
7. **Live data:** can you provide the full dump and the size of `webroot/file_storage`?

## References

- File storage plugin: https://dereuromark.github.io/cakephp-file-storage/ (see Upgrading, Serving files, Signed URLs)
- elFinder: https://github.com/Studio-42/elFinder and its security advisories page
- CKFinder PHP requirements: https://ckeditor.com/docs/ckfinder/ckfinder3-php/system_requirements.html
