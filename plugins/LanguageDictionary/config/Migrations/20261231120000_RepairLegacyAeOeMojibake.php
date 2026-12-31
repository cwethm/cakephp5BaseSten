<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * The legacy import damaged one character into the byte sequence `äö` (C3A4 C3B6). The dictionary
 * owner confirmed it stands for `x`. Replaces it in form text, representation text and the legacy
 * `lexical_entries.translated` column. Rows without the sequence are untouched, so the migration is
 * a no-op on clean databases and on a second run.
 */
class RepairLegacyAeOeMojibake extends BaseMigration
{
    private const DAMAGED = "CONVERT(X'C3A4C3B6' USING utf8mb4) COLLATE utf8mb4_bin";

    /**
     * @return void
     */
    public function up(): void
    {
        $p = self::DAMAGED;
        $now = date('Y-m-d H:i:s');
        $counts = [];

        if ($this->hasTable('forms')) {
            $counts['forms'] = $this->execute(
                "UPDATE forms
                SET written_representation = REPLACE(
                        CONVERT(written_representation USING utf8mb4) COLLATE utf8mb4_bin, {$p}, 'x'),
                    lock_version = lock_version + 1, modified = ?
                WHERE LOCATE({$p}, CONVERT(written_representation USING utf8mb4) COLLATE utf8mb4_bin) > 0",
                [$now],
            );
        }
        if ($this->hasTable('form_representations')) {
            $counts['form_representations'] = $this->execute(
                "UPDATE form_representations
                SET value = REPLACE(CONVERT(value USING utf8mb4) COLLATE utf8mb4_bin, {$p}, 'x'),
                    representation = REPLACE(CONVERT(representation USING utf8mb4) COLLATE utf8mb4_bin, {$p}, 'x'),
                    lock_version = lock_version + 1, modified = ?
                WHERE LOCATE({$p}, CONVERT(value USING utf8mb4) COLLATE utf8mb4_bin) > 0
                    OR LOCATE({$p}, CONVERT(representation USING utf8mb4) COLLATE utf8mb4_bin) > 0",
                [$now],
            );
        }
        if ($this->hasTable('lexical_entries') && $this->table('lexical_entries')->hasColumn('translated')) {
            $counts['lexical_entries'] = $this->execute(
                "UPDATE lexical_entries
                SET translated = REPLACE(CONVERT(translated USING utf8mb4) COLLATE utf8mb4_bin, {$p}, 'x'), modified = ?
                WHERE LOCATE({$p}, CONVERT(translated USING utf8mb4) COLLATE utf8mb4_bin) > 0",
                [$now],
            );
        }

        foreach ($counts as $table => $count) {
            $this->getIo()?->out(sprintf('  %s: %d row(s) repaired', $table, $count));
        }
    }

    /**
     * Data repair only; restore the pre-migration backup to undo it.
     *
     * @return void
     */
    public function down(): void
    {
    }
}
