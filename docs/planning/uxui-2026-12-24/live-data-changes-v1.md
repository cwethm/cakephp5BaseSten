# Live data changes on `cakephp_app` — record v1

Date: 2026-12-31. Database: `cakephp_app` on host `db` in the dev Codespace. Run as MySQL user `cake` from the `mysql` CLI (`--default-character-set=utf8mb4`).

Six one-off SQL changes were made to the dev database during the LanguageDictionary data work. Each one now has a LanguageDictionary plugin migration that reproduces it. This record lists exactly what ran, where the backups are, how the migrations were checked, and whether production needs them.

Times are UTC, from the session's tool log. Row counts are the values MySQL reported at the time.

## 1. What ran

### 1.1 `äö` → `x` (08:48:25)

A byte scan found one damaged character, stored as `äö` (`C3A4 C3B6`). The owner said it stands for `x`.

A first attempt at 08:48:16 failed before changing anything (`ERROR 1253: COLLATION 'utf8mb4_bin' is not valid for CHARACTER SET 'utf8mb3'`). The retry that applied:

```sql
SET @p = CONVERT(X'C3A4C3B6' USING utf8mb4) COLLATE utf8mb4_bin;
START TRANSACTION;
UPDATE forms SET written_representation = REPLACE(CONVERT(written_representation USING utf8mb4) COLLATE utf8mb4_bin, @p, 'x'), lock_version = lock_version + 1, modified = NOW()
  WHERE LOCATE(@p, CONVERT(written_representation USING utf8mb4) COLLATE utf8mb4_bin) > 0;          -- 14 rows
UPDATE form_representations SET value = REPLACE(value COLLATE utf8mb4_bin, @p, 'x'), representation = REPLACE(representation COLLATE utf8mb4_bin, @p, 'x'), lock_version = lock_version + 1, modified = NOW()
  WHERE LOCATE(@p, value COLLATE utf8mb4_bin) > 0 OR LOCATE(@p, representation COLLATE utf8mb4_bin) > 0;  -- 14 rows
COMMIT;
UPDATE lexical_entries SET translated = REPLACE(CONVERT(translated USING utf8mb4) COLLATE utf8mb4_bin, @p, 'x'), modified = NOW()
  WHERE LOCATE(@p, CONVERT(translated USING utf8mb4) COLLATE utf8mb4_bin) > 0;                     -- 12 rows (MyISAM)
```

Backup: `cakephp_app-before-aeoe-to-x.sql` (`forms`, `form_representations`, `lexical_entries`).

### 1.2 Merge duplicate languages and assign missing languages (09:15:35)

Before this change, `languages` held:
- 1 `Secwepemctsin`, with no codes;
- 8 `Secwepemctsin`, with code `shs`, inserted on 2026-06-14 by `SeedSecwepemctsinLanguageProfiles`;
- 3 and 4, two identical rows named `eastern`.

```sql
START TRANSACTION;
UPDATE languages k JOIN languages d ON d.id = 8
SET k.native_name = COALESCE(NULLIF(k.native_name,''), d.native_name), k.code = COALESCE(NULLIF(k.code,''), d.code), k.modified = NOW()
WHERE k.id = 1;
UPDATE language_varieties SET language_id = 1, modified = NOW() WHERE language_id = 8;   -- 2 rows
UPDATE orthographies SET language_id = 1 WHERE language_id = 8;                         -- 2 rows
UPDATE languages SET parent_id = 1 WHERE parent_id IN (8);
UPDATE languages SET parent_id = 3 WHERE parent_id = 4;
SELECT @bcp := bcp47_tag, @iso := iso_639_3 FROM languages WHERE id = 8;                -- shs, shs
DELETE FROM languages WHERE id = 8;
UPDATE languages SET bcp47_tag = COALESCE(bcp47_tag, @bcp), iso_639_3 = COALESCE(iso_639_3, @iso) WHERE id = 1;
DELETE FROM languages WHERE id = 4;
UPDATE form_representations r JOIN forms f ON f.id = r.form_id
SET r.language_id = f.language_id WHERE r.language_id IS NULL;                          -- 42 rows
COMMIT;
UPDATE lexical_entries SET language_id = 1 WHERE language_id IS NULL;                   -- 8,038 rows (MyISAM)
```

After this change, every entry and representation pointed at an existing language (0 dangling). All 8,046 entries had `language_id = 1`.

Backup: `cakephp_app-before-language-merge.sql`. It holds `languages`, `language_varieties`, `orthographies`, `lexical_entries`, `form_representations`, `dictionaries_languages` and `languages_linguistic_descriptions`.

### 1.3 Trash 4 empty forms (09:16:30)

```sql
UPDATE forms SET trashed=NOW(), modified=NOW(), lock_version=lock_version+1
WHERE id IN (7885,13116,13698,16306) AND trashed IS NULL AND is_canonical=0 AND TRIM(COALESCE(written_representation,''))='';  -- 4 rows
```

Afterwards, no untrashed forms with blank text remained. Backup: `cakephp_app-before-trash-empty-forms.sql` (`forms`).

### 1.4 Abbreviation of language 5, "western" (10:32:54)

```sql
UPDATE languages SET abbreviation='secw@w', modified=NOW() WHERE id=5 AND abbreviation='secw@e';  -- 1 row
```

Backup: `language5-before-abbrev.tsv`, which holds the old row (`5 western secw@e …`).

### 1.5 Attachments 7930–7933 (10:37:25)

These rows exist in `stenSG_apr2_2025` with `model = 'Words'`. That database is not on this server, and the rows were missing from the import. At the owner's request they were inserted with model `LanguageDictionary.LexicalEntries`:

```sql
INSERT INTO attachments (id, asset_id, model, foreign_key, type, active, created, modified) VALUES
(7930, 7304, 'LanguageDictionary.LexicalEntries', 8, 'WordMedia', 1, '2024-08-16 14:00:13', '2024-08-16 14:00:15'),
(7931, 6042, 'LanguageDictionary.LexicalEntries', 8, 'WordMedia', 1, '2024-08-16 14:02:31', '2024-08-16 14:02:33'),
(7932, 7305, 'LanguageDictionary.LexicalEntries', 8, 'WordMedia', 1, '2024-08-16 14:03:24', '2024-08-16 14:03:25'),
(7933, 6360, 'LanguageDictionary.LexicalEntries', 8, 'WordMedia', 1, '2024-08-16 14:05:03', '2024-08-16 14:05:05');  -- 4 rows
```

Afterwards the table had 4,096 rows. Backup: `cakephp_app-before-attachments-7930.sql` (`attachments`).

After each change, `bin/cake cache clear_all` was run.

## 2. Backups

All backups are in the Codespace session folder, `/home/vscode/.copilot/session-state/2d5b8142-8e98-476b-9b04-3f70c22d0195/files/`. They contain dictionary data, so they are **not in git**. This folder disappears with the Codespace: copy it somewhere durable before deleting the Codespace.

| File | Taken (UTC) | Bytes | Contents |
|---|---|---:|---|
| `cakephp_app-before-legacy-upgrade.sql` | 07:18 | 11,728,603 | before migration `20261231090000` |
| `cakephp_app-before-canonical-backfill.sql` | 08:00 | 12,049,689 | before migration `20261231100000` |
| `cakephp_app-before-representation-backfill.sql` | 08:23 | 12,060,588 | before migration `20261231110000` |
| `cakephp_app-before-aeoe-to-x.sql` | 08:48 | 7,629,294 | §1.1 |
| `cakephp_app-before-language-merge.sql` | 09:15 | 4,944,873 | §1.2 |
| `cakephp_app-before-trash-empty-forms.sql` | 09:16 | 2,693,287 | §1.3 |
| `language5-before-abbrev.tsv` | 10:32 | 67 | §1.4 |
| `cakephp_app-before-attachments-7930.sql` | 10:37 | 407,010 | §1.5 |
| `cakephp_app-before-oneoff-migrations.sql` | 12:07 | 15,050,272 | full database, before the migrations in §3 were recorded |
| `cakephp_app-before-innodb-conversion.sql` | 12:18 | 1,894,714 | `lexical_entries` (MyISAM) and `language_dictionary_phinxlog`, before §5 |

To undo a change, restore its tables from the matching file, for example `mysql cakephp_app < cakephp_app-before-language-merge.sql`. Restoring an older file also undoes every later change to the same tables.

## 3. Migrations

These are in `plugins/LanguageDictionary/config/Migrations/` and run with `bin/cake migrations migrate -p LanguageDictionary`. They match rows by content and natural keys rather than by this database's ids. Each one skips tables or columns that a database doesn't have, and reports how many rows it changed.

| Change | Migration | How it matches | `down()` |
|---|---|---|---|
| §1.1 | `20261231120000_RepairLegacyAeOeMojibake` | rows containing the `C3A4C3B6` bytes | none: restore the backup |
| §1.2 merge | `20261231130000_MergeDuplicateLanguages` | (a) the seeded `shs` "Secwepemctsin" row is merged into the legacy "Secwepemctsin" row that has no codes; (b) rows identical in name, parent, codes, abbreviation and native name are merged into the lowest id. It repoints every `*language_id` column and `languages.parent_id`, found through `information_schema`. A duplicate join row is removed only in `dictionaries_languages` and `languages_linguistic_descriptions`; any other leftover aborts the migration. | none: restore the backup |
| §1.2 assign | `20261231140000_AssignMissingLanguages` | representations without a language take their form's language; entries without a language get the `shs` language | none: restore the backup |
| §1.3 | `20261231150000_TrashEmptyLegacyForms` | untrashed forms that are not canonical, have blank text and have no representations | none: restore the backup |
| §1.4 | `20261231160000_FixWesternLanguageAbbreviation` | `name='western' AND code='@w' AND abbreviation='secw@e'` | sets it back to `secw@e` |
| §1.5 | `20261231170000_RestoreEntry8MediaAttachments` | inserts each row only if its id is free, its asset exists under the expected file name, and entry 8 is `ck̓ecméllcw`. It never changes existing rows. | deletes only those exact rows |

### Checks

1. **They reproduce the one-off SQL.**
   - I built a scratch copy of `cakephp_app` and restored the earliest backup of each affected table over it. This rebuilds the state before §1.1–§1.5.
   - The migrations then reported the same counts as the one-off SQL:
     - 14, 14 and 12 for §1.1;
     - 8 merged into 1, and 4 merged into 3;
     - 42 representations and 8,038 entries;
     - 4 forms, 1 abbreviation and 4 attachments.
   - The first comparison with live `cakephp_app` ignored `modified` and `lock_version`, and its "matched" summary was wrong: its own output also showed `language_varieties` 1 and 2 differing. The merge migration was edited afterwards, so I rehearsed everything again.
   - **Final rehearsal** (scratch database `ld_rehearsal_oneoff`, now dropped). I loaded `cakephp_app-before-oneoff-migrations.sql`, then restored the earliest backup of each affected table: `attachments-7930`, then `language-merge`, then `aeoe-to-x`. I also set language 5's abbreviation back to `secw@e` and its `modified` to `2025-09-19 02:38:46`, from `language5-before-abbrev.tsv`. The migrations reported the same counts as above.
   - I then compared every column of every row in the nine affected tables with live, by primary key. No rows were missing on either side. The differences were:

     | Table | Column | Rows | Cause |
     |---|---|---|---|
     | `forms` | `trashed`, `modified` | 7885, 13116, 13698, 16306 (`trashed` set in both) and the 14 repaired forms | `NOW()` at a different time |
     | `form_representations` | `modified` | the 14 repaired representations and 45 | `NOW()` at a different time |
     | `lexical_entries` | `modified` | the 12 repaired entries | `NOW()` at a different time |
     | `languages` | `modified` | 1 and 5 | `NOW()` at a different time |
     | `language_varieties` | `modified` | 1 and 2 | The one-off SQL set `modified = NOW()` when it repointed them from language 8 (live: `2026-12-31 09:15:36`). The migration repoints every `*language_id` column with a plain `UPDATE` and leaves `modified` unchanged (rehearsal: `2026-06-14 17:35:15`). The column has no `ON UPDATE`. |
     | `form_representations` | `language_id`, `lock_version` | 45 | Changed to language 3 through the editor at 14:52 (`lock_version` 2). This is not part of these changes. |

   - Apart from these timestamp columns and the representation 45 editor edit, the migrations produce exactly the live data. I left the `language_varieties` timestamp difference in place, because `modified` drives no behaviour and the migration has already been recorded as applied on `cakephp_app`.
2. **They are no-ops on `cakephp_app`.**
   - I took a full backup, then ran the migrations on `cakephp_app`. Every migration reported 0 rows, so nothing changed.
   - `language_dictionary_phinxlog` now records all six as applied.
3. **They are no-ops on a fresh database.** I ran the app migrations and then the plugin migrations on an empty database, and all six migrations ran without error.
   - On a fresh database, the older migrations `20260614090001`–`090006` stop with a duplicate `native_name` and have to be marked as migrated first. This problem predates this change.
4. The scratch databases were dropped afterwards.

## 4. Does production need them?

I have no access to production, so this decision rests on one assumption: production is a legacy database like the one `cakephp_app` was imported from, and the plugin migrations will run on it. Before running them, take a full backup.

| Change | Decision | Why |
|---|---|---|
| §1.1 `äö` → `x` | **Apply** | The damage comes from the legacy data, so production probably has it too. Where the byte sequence is absent, nothing changes. |
| §1.2 merge | **Apply (required)** | The duplicate is created by our own seed migration, `SeedSecwepemctsinLanguageProfiles`, on any legacy database whose "Secwepemctsin" row has no `shs` tag. Production will get it too. Without the merge, the dictionary is split across two "Secwepemctsin" rows. The identical-row step only removes exact copies. |
| §1.2 assign | **Apply** | This is an owner decision: entries without a language belong to the Secwepemctsin dictionary. It is the same dictionary in production. |
| §1.3 trash | **Apply** | This follows a rule, not a list of ids, and only touches forms that have nothing in them. It is harmless: no app code reads `forms.trashed` yet. |
| §1.4 abbreviation | **Apply** | It only fixes the exact miscopied value. |
| §1.5 attachments | **Safe to run; owner decision on `model` still open** | If production already has rows 7930–7933 (as `stenSG_apr2_2025` does), nothing changes. If the assets or entry 8 differ, nothing changes either. See the open item below. |

### Open items for the owner

- **Attachments `model`.** `LexicalEntriesTable` reads attachments where `Attachments.model = 'Words'`, which matches only 1 row in `cakephp_app`. Of the rest, 2,919 rows use `LexicalEntries` and 10 use `LanguageDictionary.LexicalEntries`, including 7930–7933. So these attachments don't appear in the editor yet, in dev or in production. Choose one canonical model name. Then change the association and convert the other rows in a later migration.
- **Migrations `090001`–`090006` on fresh databases.** These are pre-existing. They have to be marked as migrated after the app's Phase 2 migration.

## 5. Storage engine of `lexical_entries` (12:18)

This change was not one-off SQL. It is a schema migration, run on `cakephp_app` with a backup. It is recorded here because it changes the live database.

### Why

Before §5, `cakephp_app` had 42 InnoDB and 20 MyISAM tables. MyISAM ignores transactions.

The table below lists every table that LanguageDictionary uses, with its engine from `information_schema.tables` before §5. That means:
- tables created by the plugin's migrations or by the Phase 2 app migration;
- the tables behind its Table classes;
- its join tables;
- its migration log.

Only `lexical_entries` changed in §5. The backup records it as `ENGINE=MyISAM`.

| Table | Engine before §5 |
|---|---|
| `attachments` (owned by DigitalAssetManager; written by LanguageDictionary) | InnoDB |
| `classification_categories` | InnoDB |
| `classification_categories_senses` | InnoDB |
| `definition_types` | InnoDB |
| `dictionaries` | InnoDB |
| `dictionaries_languages` | InnoDB |
| `dictionaries_lexical_entries` | InnoDB |
| `entry_types` | InnoDB |
| `form_property_assignments` | InnoDB |
| `form_relations` | InnoDB |
| `form_representation_writes` | InnoDB |
| `form_representations` | InnoDB |
| `form_roles` | InnoDB |
| `forms` | InnoDB |
| `language_dictionary_phinxlog` | InnoDB |
| `language_varieties` | InnoDB |
| `languages` | InnoDB |
| `languages_linguistic_descriptions` | InnoDB |
| `lemon_value_sets` | InnoDB |
| `lexical_entries` | **MyISAM** |
| `lexical_entries_word_lists` | InnoDB |
| `lexical_entry_relations` | InnoDB |
| `linguistic_descriptions` | InnoDB |
| `orthographies` | InnoDB |
| `parts_of_speech` | InnoDB |
| `representation_types` | InnoDB |
| `sense_definitions` | InnoDB |
| `sense_relations` | InnoDB |
| `senses` | InnoDB |
| `usage_examples` | InnoDB |
| `visibility_statuses` | InnoDB |
| `workflow_statuses` | InnoDB |

`LdPropertiesTable` maps to `ld_properties`, but that table does not exist in `cakephp_app`.

The other 19 MyISAM tables are outside LanguageDictionary:
- `assets` (DigitalAssetManager);
- `login_tokens`, `scheduled_email_recipients`, `scheduled_emails`, `setting_options`, `static_pages`;
- `user_activities`, `user_contacts`, `user_details`, `user_email_recipients`, `user_email_signatures`, `user_email_templates`, `user_emails`, `user_group_permissions`, `user_groups`, `user_setting_options`, `user_settings`, `user_socials`, `users` (Usermgmt and site tables).

After §5 the totals are 43 InnoDB and 19 MyISAM.

| Claim | Tables written inside the transaction | Held on live before §5? |
|---|---|---|
| R05: the version claim rolls back with a failed save | `form_representations` (InnoDB) | yes |
| M6: the write-log row commits with the save | `form_representations`, `form_representation_writes` (InnoDB) | yes |
| Add Entry: entry, canonical form and representation commit together | `lexical_entries` (**MyISAM**), `forms`, `form_representations` | **no**. A failed form or representation save left the entry behind. The cleanup on `false` or `Throwable` in `05a8e21d` deletes it afterwards, but that is compensation, not a transaction. |
| Media attachment and relationship saves | `attachments`, `lexical_entry_relations` (InnoDB) | yes |

Most tests use the test database, where migrations create `lexical_entries` as InnoDB, so they cannot show this. One test does switch the table to MyISAM: `Slice2EditorControllerTest::testAddLexicalEntryRemovesMyIsamEntryWhenCanonicalFormSaveThrows`, added in `05a8e21d`. It shows only that the compensating cleanup removes the leftover entry. It does not show that the save is atomic, and it cannot, because MyISAM has no transactions.

### What ran

Migration `20261231180000_ConvertLexicalEntriesToInnoDb`:
- runs `ALTER TABLE lexical_entries ENGINE=InnoDB` if the table is not already InnoDB;
- then adds the unique index `uq_lexical_entries_uri` that the Phase 2 schema declares. MyISAM's 1000-byte key limit had prevented it; `varchar(512)` utf8mb3 is 1,536 bytes, within InnoDB's 3,072-byte limit. If any `uri` value is duplicated, the migration stops with an error instead.
- On a database created by the Phase 2 migration, the table is already InnoDB with that index, and the migration does nothing.
- `down()` does nothing. Restore the backup to undo it.

The rollback cleanup in `LexicalEntriesController::saveWithCanonicalForm` stays, for any database where the migration has not run yet. On InnoDB it deletes nothing.

### Checks

1. **Rehearsal** on a full copy of `cakephp_app` (`ld_rehearsal_innodb`, now dropped).
   - The table was converted and the index added. A second `migrate` did nothing.
   - `CHECKSUM TABLE` matched live (4006077256), and there were still 8,046 rows.
   - All three FULLTEXT indexes survived. No app code uses `MATCH … AGAINST`, so InnoDB's different full-text word-length and stopword rules do not affect search.
   - An `INSERT` followed by `ROLLBACK` left 0 rows, which MyISAM could not do.
2. **Live.** I took the backup above at 12:18:15 and ran the migration. `lexical_entries` is now InnoDB with `uq_lexical_entries_uri`. `CHECKSUM TABLE` is unchanged (4006077256), the row count is still 8,046, and `language_dictionary_phinxlog` records `20261231180000` as applied at 12:18:18. Then I ran `bin/cake cache clear_all`.
3. **Phase 2 schema.** On a schema-only copy of `cakephp_test`, where the table was created by the Phase 2 migration, the migration printed nothing and `SHOW CREATE TABLE lexical_entries` was byte-identical before and after.
4. Both PHPUnit suites pass. They include `testAddLexicalEntryRemovesMyIsamEntryWhenCanonicalFormSaveThrows`, which still checks the cleanup on an unconverted MyISAM table.

### Production

**Apply.** Production is assumed to come from the same legacy database, so its `lexical_entries` is MyISAM too, and Add Entry is not atomic there. Take a backup first.
- The conversion rebuilds the table. It took about 3 seconds for 8,046 rows here, and writes to the table are blocked while it runs.
- `assets` and the user tables are also MyISAM. They are outside LanguageDictionary, and no LanguageDictionary transaction writes them, so I left them as they are.
