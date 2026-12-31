<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Removes duplicate `languages` rows on legacy databases.
 *
 * 1. `SeedSecwepemctsinLanguageProfiles` inserts an `shs` row when no language carries that tag, so
 *    a legacy database whose own "Secwepemctsin" row lacks the tag ends up with two. The legacy row
 *    is kept (existing data points at it) and takes over the seeded row's codes and native name.
 * 2. Rows identical in name, code, abbreviation and parent are merged into the lowest id.
 *
 * Every reference to a removed row is repointed first. No-op when there are no duplicates.
 */
class MergeDuplicateLanguages extends BaseMigration
{
    /**
     * Join tables whose unique keys can make a repointed row redundant.
     */
    private const JOIN_TABLES = ['dictionaries_languages', 'languages_linguistic_descriptions'];

    /**
     * @return void
     */
    public function up(): void
    {
        if (!$this->hasTable('languages')) {
            return;
        }

        $this->execute('START TRANSACTION');
        try {
            $this->mergeSeededSecwepemctsin();
            $this->mergeIdenticalRows();
            $this->execute('COMMIT');
        } catch (Throwable $exception) {
            $this->execute('ROLLBACK');
            throw $exception;
        }
    }

    /**
     * @return void
     */
    private function mergeSeededSecwepemctsin(): void
    {
        if (!$this->table('languages')->hasColumn('code')) {
            return;
        }
        $seeded = $this->fetchRow(
            "SELECT id, native_name, bcp47_tag, iso_639_3, code FROM languages
            WHERE bcp47_tag = 'shs' AND name = 'Secwepemctsin' LIMIT 1",
        );
        if ($seeded === false) {
            return;
        }
        $legacy = $this->fetchRow(sprintf(
            "SELECT id FROM languages
            WHERE name = 'Secwepemctsin' AND bcp47_tag IS NULL AND iso_639_3 IS NULL AND id <> %d
            ORDER BY id LIMIT 1",
            (int)$seeded['id'],
        ));
        if ($legacy === false) {
            return;
        }

        $keepId = (int)$legacy['id'];
        $dropId = (int)$seeded['id'];
        $now = date('Y-m-d H:i:s');
        $this->execute(
            "UPDATE languages
            SET native_name = COALESCE(NULLIF(native_name, ''), ?), code = COALESCE(NULLIF(code, ''), ?), modified = ?
            WHERE id = ?",
            [$seeded['native_name'], $seeded['code'], $now, $keepId],
        );
        $this->mergeInto($dropId, $keepId);
        // bcp47_tag and iso_639_3 are unique, so they move only after the seeded row is gone.
        $this->execute(
            'UPDATE languages SET bcp47_tag = COALESCE(bcp47_tag, ?), iso_639_3 = COALESCE(iso_639_3, ?) WHERE id = ?',
            [$seeded['bcp47_tag'], $seeded['iso_639_3'], $keepId],
        );
        $this->getIo()?->out(sprintf('  merged seeded Secwepemctsin %d into legacy %d', $dropId, $keepId));
    }

    /**
     * @return void
     */
    private function mergeIdenticalRows(): void
    {
        $columns = $this->table('languages');
        $match = ['l.name = k.name'];
        foreach (['parent_id', 'bcp47_tag', 'code', 'abbreviation', 'native_name', 'iso_639_3'] as $column) {
            if ($columns->hasColumn($column)) {
                $match[] = "l.{$column} <=> k.{$column}";
            }
        }
        $duplicates = $this->fetchAll(
            'SELECT l.id AS drop_id, MIN(k.id) AS keep_id FROM languages l
            JOIN languages k ON k.id < l.id AND ' . implode(' AND ', $match) . '
            GROUP BY l.id ORDER BY l.id',
        );
        foreach ($duplicates as $row) {
            $this->mergeInto((int)$row['drop_id'], (int)$row['keep_id']);
            $this->getIo()?->out(sprintf('  merged duplicate language %d into %d', $row['drop_id'], $row['keep_id']));
        }
    }

    /**
     * @param int $dropId Language removed
     * @param int $keepId Language kept
     * @return void
     */
    private function mergeInto(int $dropId, int $keepId): void
    {
        foreach ($this->languageReferences() as [$table, $column]) {
            $this->execute("UPDATE IGNORE `{$table}` SET `{$column}` = ? WHERE `{$column}` = ?", [$keepId, $dropId]);
            $left = $this->fetchRow(
                sprintf('SELECT COUNT(*) AS n FROM `%s` WHERE `%s` = %d', $table, $column, $dropId),
            );
            if ((int)$left['n'] === 0) {
                continue;
            }
            if (!in_array($table, self::JOIN_TABLES, true)) {
                throw new RuntimeException(sprintf('Cannot repoint %s.%s from language %d', $table, $column, $dropId));
            }
            $this->execute("DELETE FROM `{$table}` WHERE `{$column}` = ?", [$dropId]);
        }
        $this->execute('DELETE FROM languages WHERE id = ?', [$dropId]);
    }

    /**
     * @return list<array{0: string, 1: string}>
     */
    private function languageReferences(): array
    {
        $rows = $this->fetchAll(
            "SELECT table_name AS t, column_name AS c FROM information_schema.columns
            WHERE table_schema = DATABASE()
                AND (column_name LIKE '%language\\_id' OR (table_name = 'languages' AND column_name = 'parent_id'))
            ORDER BY table_name, column_name",
        );

        return array_map(static fn(array $row): array => [(string)$row['t'], (string)$row['c']], $rows);
    }

    /**
     * Data merge only; restore the pre-migration backup to undo it.
     *
     * @return void
     */
    public function down(): void
    {
    }
}
