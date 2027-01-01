<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Restores the four media attachments of entry 8 (`ck̓ecméllcw`, the meat-drying shack) that exist
 * in the `stenSG_apr2_2025` database but were missing from the legacy import. A row is inserted only
 * when its id is free, its asset exists under the expected file name and entry 8 is that headword.
 * Existing rows are never changed, so databases that already have them keep their own `model`.
 */
class RestoreEntry8MediaAttachments extends BaseMigration
{
    private const ENTRY_ID = 8;
    private const ENTRY_NAME = 'ck̓ecméllcw';
    private const MODEL = 'LanguageDictionary.LexicalEntries';

    /**
     * id => [asset_id, asset file name, created, modified]
     */
    private const ROWS = [
        7930 => [7304, 'Shack_For_Drying_Meat.jpg', '2024-08-16 14:00:13', '2024-08-16 14:00:15'],
        7931 => [6042, 'shckfordryingmeat_sec.mp3', '2024-08-16 14:02:31', '2024-08-16 14:02:33'],
        7932 => [7305, 'we will build a smokehouse.mp3', '2024-08-16 14:03:24', '2024-08-16 14:03:25'],
        7933 => [
            6360,
            'is the salmon drying shed similar to the meat drying shed.mp3',
            '2024-08-16 14:05:03',
            '2024-08-16 14:05:05',
        ],
    ];

    /**
     * @return void
     */
    public function up(): void
    {
        foreach (['attachments', 'assets', 'lexical_entries'] as $table) {
            if (!$this->hasTable($table)) {
                return;
            }
        }
        $entry = $this->fetchRow(sprintf('SELECT name FROM lexical_entries WHERE id = %d', self::ENTRY_ID));
        if ($entry === false || $entry['name'] !== self::ENTRY_NAME) {
            $this->getIo()?->out('  attachments: entry 8 is not ck̓ecméllcw here; skipped');

            return;
        }

        $inserted = 0;
        foreach (self::ROWS as $id => [$assetId, $assetName, $created, $modified]) {
            if ($this->fetchRow(sprintf('SELECT id FROM attachments WHERE id = %d', $id)) !== false) {
                continue;
            }
            $asset = $this->fetchRow(sprintf('SELECT name FROM assets WHERE id = %d', $assetId));
            if ($asset === false || $asset['name'] !== $assetName) {
                continue;
            }
            $inserted += $this->execute(
                "INSERT INTO attachments (id, asset_id, model, foreign_key, type, active, created, modified)
                VALUES (?, ?, ?, ?, 'WordMedia', 1, ?, ?)",
                [$id, $assetId, self::MODEL, self::ENTRY_ID, $created, $modified],
            );
        }
        $this->getIo()?->out(sprintf('  attachments: %d row(s) restored', $inserted));
    }

    /**
     * @return void
     */
    public function down(): void
    {
        if (!$this->hasTable('attachments')) {
            return;
        }

        foreach (self::ROWS as $id => [$assetId, , $created]) {
            $this->execute(
                'DELETE FROM attachments
                WHERE id = ? AND asset_id = ? AND model = ? AND foreign_key = ? AND created = ?',
                [$id, $assetId, self::MODEL, self::ENTRY_ID, $created],
            );
        }
    }
}
