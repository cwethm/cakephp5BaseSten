<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Brings a pre-existing legacy `lexical_entries` table up to the Phase 2 shape that the app
 * migration skipped because the table already existed. Additive only: legacy columns and values
 * are kept, and a database created by the Phase 2 migration is left unchanged. Every step is
 * idempotent because the legacy MyISAM table cannot roll back a partial run.
 */
class UpgradeLegacyLexicalEntries extends BaseMigration
{
    private const LEGACY_DEFAULTS = [
        'workflow_statuses' => ['draft', 'Draft'],
        'visibility_statuses' => ['internal', 'Internal'],
    ];

    /**
     * @return void
     */
    public function up(): void
    {
        if (!$this->hasTable('lexical_entries')) {
            return;
        }

        $table = $this->table('lexical_entries');
        $columns = [
            'entry_type_id' => ['integer', []],
            'part_of_speech_id' => ['integer', []],
            'workflow_status_id' => ['integer', []],
            'visibility_status_id' => ['integer', []],
            'display_headword' => ['string', ['limit' => 255]],
            'sort_key' => ['string', ['limit' => 255]],
            'uri' => ['string', ['limit' => 512]],
            'homograph_number' => ['integer', []],
        ];
        foreach ($columns as $name => [$type, $options]) {
            if (!$table->hasColumn($name)) {
                $table->addColumn($name, $type, $options + ['null' => true, 'default' => null]);
            }
        }
        if (!$table->hasColumn('lock_version')) {
            $table->addColumn('lock_version', 'integer', ['null' => false, 'default' => 1]);
        }
        $table->update();

        $this->relaxLegacyNotNull(['name', 'entry_type']);
        if ($this->hasRowsMissingPhase2References()) {
            $this->seedLookups();
            $this->backfill();
        }

        $table = $this->table('lexical_entries');
        foreach (['entry_type', 'part_of_speech', 'workflow_status', 'visibility_status'] as $prefix) {
            $index = 'idx_lexical_entries_' . $prefix;
            if (!$table->hasIndexByName($index)) {
                $table->addIndex([$prefix . '_id'], ['name' => $index]);
            }
        }
        // No unique `uri` index here: legacy MyISAM keys cannot exceed 1000 bytes.
        // ConvertLexicalEntriesToInnoDb adds it after converting the table.
        $table->update();
    }

    /**
     * Native Phase 2 rows always carry these references, so only legacy rows are backfilled.
     *
     * @return bool
     */
    private function hasRowsMissingPhase2References(): bool
    {
        return $this->fetchAll(
            'SELECT id FROM lexical_entries
            WHERE entry_type_id IS NULL OR workflow_status_id IS NULL OR visibility_status_id IS NULL
            LIMIT 1',
        ) !== [];
    }

    /**
     * Not reversible: the upgraded columns are indistinguishable from a native Phase 2 table.
     * Restore the pre-upgrade backup instead.
     *
     * @return void
     */
    public function down(): void
    {
    }

    /**
     * Phase 2 defines these legacy columns as nullable; legacy tables made them NOT NULL without
     * defaults, which rejects every Phase 2 insert.
     *
     * @param list<string> $columns Column names
     * @return void
     */
    private function relaxLegacyNotNull(array $columns): void
    {
        if ($this->getAdapter()->getAdapterType() !== 'mysql') {
            return;
        }

        foreach ($columns as $column) {
            $definition = $this->fetchRow(sprintf(
                "SELECT COLUMN_TYPE, CHARACTER_SET_NAME, COLLATION_NAME, IS_NULLABLE
                FROM information_schema.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'lexical_entries' AND COLUMN_NAME = '%s'",
                $column,
            ));
            if (!$definition || $definition['IS_NULLABLE'] === 'YES') {
                continue;
            }

            $charset = $definition['CHARACTER_SET_NAME']
                ? sprintf(
                    ' CHARACTER SET %s COLLATE %s',
                    $definition['CHARACTER_SET_NAME'],
                    $definition['COLLATION_NAME'],
                )
                : '';
            $this->execute(sprintf(
                'ALTER TABLE lexical_entries MODIFY `%s` %s%s NULL DEFAULT NULL',
                $column,
                $definition['COLUMN_TYPE'],
                $charset,
            ));
        }
    }

    /**
     * @return void
     */
    private function seedLookups(): void
    {
        $this->ensureCodes('entry_types', [['word', 'Word'], ['phrase', 'Phrase']]);
        foreach (self::LEGACY_DEFAULTS as $lookup => $code) {
            $this->ensureCodes($lookup, [$code]);
        }

        $entryTypes = [];
        foreach ($this->legacyValues('entry_type') as $row) {
            $code = $this->legacyEntryTypeCode((string)$row['entry_type']);
            $entryTypes[$code] = [$code, ucfirst($code)];
        }
        $this->ensureCodes('entry_types', array_values($entryTypes));

        $partsOfSpeech = [];
        foreach ($this->legacyValues('part_of_speech') as $row) {
            $label = $this->legacyPartOfSpeechLabel((string)$row['part_of_speech']);
            if ($label !== null) {
                $code = $this->partOfSpeechCode($label);
                $partsOfSpeech[$code] = [$code, $label];
            }
        }
        $this->ensureCodes('parts_of_speech', array_values($partsOfSpeech));
    }

    /**
     * @return void
     */
    private function backfill(): void
    {
        foreach ($this->legacyValues('entry_type') as $row) {
            $this->execute(
                'UPDATE lexical_entries SET entry_type_id = ? WHERE entry_type = ? AND entry_type_id IS NULL',
                [
                    $this->lookupId('entry_types', $this->legacyEntryTypeCode((string)$row['entry_type'])),
                    $row['entry_type'],
                ],
            );
        }
        $this->execute(
            'UPDATE lexical_entries SET entry_type_id = ? WHERE entry_type_id IS NULL',
            [$this->lookupId('entry_types', 'unspecified', 'Unspecified')],
        );

        foreach ($this->legacyValues('part_of_speech') as $row) {
            $label = $this->legacyPartOfSpeechLabel((string)$row['part_of_speech']);
            if ($label === null) {
                continue;
            }
            $this->execute(
                'UPDATE lexical_entries SET part_of_speech_id = ?
                WHERE part_of_speech = ? AND part_of_speech_id IS NULL',
                [$this->lookupId('parts_of_speech', $this->partOfSpeechCode($label)), $row['part_of_speech']],
            );
        }

        foreach (self::LEGACY_DEFAULTS as $lookup => [$code]) {
            $column = $lookup === 'workflow_statuses' ? 'workflow_status_id' : 'visibility_status_id';
            $this->execute(
                "UPDATE lexical_entries SET {$column} = ? WHERE {$column} IS NULL",
                [$this->lookupId($lookup, $code)],
            );
        }

        $this->execute(
            "UPDATE lexical_entries SET display_headword = name
            WHERE (display_headword IS NULL OR display_headword = '') AND name IS NOT NULL AND name <> ''",
        );
    }

    /**
     * @param string $column Legacy text column
     * @return array<int, array<string, mixed>>
     */
    private function legacyValues(string $column): array
    {
        return $this->fetchAll(sprintf(
            'SELECT DISTINCT %1$s FROM lexical_entries WHERE %1$s IS NOT NULL',
            $column,
        ));
    }

    /**
     * @param string $value Legacy `entry_type` value
     * @return string
     */
    private function legacyEntryTypeCode(string $value): string
    {
        $code = strtolower(trim($value));

        return $code === '' || $code === '0' ? 'unspecified' : mb_substr($code, 0, 64);
    }

    /**
     * Legacy values carry a `POS` suffix (`VerbPOS`); empty, `NULL` and punctuation-only stems
     * such as `?POS` mean "no part of speech" and are left unmapped.
     *
     * @param string $value Legacy `part_of_speech` value
     * @return string|null
     */
    private function legacyPartOfSpeechLabel(string $value): ?string
    {
        $stem = trim((string)preg_replace('/POS$/', '', trim($value)));
        if (!preg_match('/^[A-Za-z][A-Za-z .]*$/', $stem) || strcasecmp($stem, 'NULL') === 0) {
            return null;
        }

        return mb_substr($stem, 0, 128);
    }

    /**
     * @param string $label Part of speech label
     * @return string
     */
    private function partOfSpeechCode(string $label): string
    {
        return mb_substr(trim((string)preg_replace('/[^a-z]+/', '_', strtolower($label)), '_'), 0, 64);
    }

    /**
     * @param string $table Lookup table
     * @param list<array{0: string, 1: string}> $codes Code/label pairs
     * @return void
     */
    private function ensureCodes(string $table, array $codes): void
    {
        foreach ($codes as [$code, $label]) {
            if ($this->findLookupId($table, $code) === null) {
                $this->execute(sprintf('INSERT INTO %s (code, label) VALUES (?, ?)', $table), [$code, $label]);
            }
        }
    }

    /**
     * @param string $table Lookup table
     * @param string $code Lookup code
     * @param string|null $label Label used when the code must be created
     * @return int
     */
    private function lookupId(string $table, string $code, ?string $label = null): int
    {
        if ($label !== null) {
            $this->ensureCodes($table, [[$code, $label]]);
        }

        return (int)$this->findLookupId($table, $code);
    }

    /**
     * @param string $table Lookup table
     * @param string $code Lookup code
     * @return int|null
     */
    private function findLookupId(string $table, string $code): ?int
    {
        $row = $this->query(sprintf('SELECT id FROM %s WHERE code = ?', $table), [$code])->fetch('assoc');

        return $row ? (int)$row['id'] : null;
    }
}
