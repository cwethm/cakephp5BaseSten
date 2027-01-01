<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Legacy `lexical_entries` tables are MyISAM, which ignores transactions: Add Entry's rollback
 * could leave an entry without its canonical form. Converting to InnoDB makes the entry, form and
 * representation commit or roll back together, and lifts MyISAM's 1000-byte key limit so the
 * unique `uri` index that the Phase 2 schema declares can be added.
 * Databases created by the Phase 2 migration are already InnoDB with that index and are left unchanged.
 */
class ConvertLexicalEntriesToInnoDb extends BaseMigration
{
    private const URI_INDEX = 'uq_lexical_entries_uri';

    /**
     * @return void
     */
    public function up(): void
    {
        if (!$this->hasTable('lexical_entries')) {
            return;
        }

        $row = $this->fetchRow(
            "SELECT engine FROM information_schema.tables
            WHERE table_schema = DATABASE() AND table_name = 'lexical_entries'",
        );
        $engine = (string)($row['engine'] ?? $row['ENGINE'] ?? '');
        if (strcasecmp($engine, 'InnoDB') !== 0) {
            $this->execute('ALTER TABLE lexical_entries ENGINE=InnoDB');
            $this->getIo()?->out(sprintf('  lexical_entries: converted from %s to InnoDB', $engine));
        }

        $table = $this->table('lexical_entries');
        if (!$table->hasColumn('uri') || $table->hasIndexByName(self::URI_INDEX)) {
            return;
        }
        $duplicates = $this->fetchRow(
            'SELECT COUNT(*) AS n FROM (SELECT uri FROM lexical_entries WHERE uri IS NOT NULL
            GROUP BY uri HAVING COUNT(*) > 1) d',
        );
        if ((int)$duplicates['n'] > 0) {
            throw new RuntimeException(sprintf(
                'lexical_entries has %d duplicated uri value(s); resolve them before adding %s.',
                (int)$duplicates['n'],
                self::URI_INDEX,
            ));
        }
        $table->addIndex(['uri'], ['name' => self::URI_INDEX, 'unique' => true])->update();
        $this->getIo()?->out(sprintf('  lexical_entries: added %s', self::URI_INDEX));
    }

    /**
     * Intentionally irreversible: going back to MyISAM would reintroduce the non-atomic Add Entry,
     * and Phase 2 databases were never MyISAM. Restore the pre-migration backup to undo it.
     *
     * @return void
     */
    public function down(): void
    {
    }
}
