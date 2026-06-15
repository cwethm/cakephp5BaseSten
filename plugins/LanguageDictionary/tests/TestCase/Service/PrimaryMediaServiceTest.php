<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Service;

use Cake\Datasource\ConnectionManager;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Service\PrimaryMediaService;

class PrimaryMediaServiceTest extends TestCase
{
    protected array $fixtures = [
        'plugin.LanguageDictionary.Languages',
        'plugin.LanguageDictionary.EntryTypes',
        'plugin.LanguageDictionary.PartsOfSpeech',
        'plugin.LanguageDictionary.WorkflowStatuses',
        'plugin.LanguageDictionary.VisibilityStatuses',
        'plugin.LanguageDictionary.LexicalEntries',
    ];

    public function setUp(): void
    {
        parent::setUp();

        /** @var \Cake\Database\Connection $connection */
        $connection = ConnectionManager::get('test');
        $connection->execute(
            'CREATE TABLE IF NOT EXISTS assets (' .
            'id INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY, ' .
            'asset_type_id INTEGER NOT NULL DEFAULT 1, ' .
            'name VARCHAR(255) NOT NULL, ' .
            'user_id INTEGER NOT NULL DEFAULT 1, ' .
            'created DATETIME NULL, ' .
            'modified DATETIME NULL' .
            ')',
        );
        $connection->execute(
            'CREATE TABLE IF NOT EXISTS attachments (' .
            'id INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY, ' .
            'asset_id INTEGER NOT NULL, ' .
            'model VARCHAR(255) NOT NULL, ' .
            'foreign_key INTEGER NOT NULL, ' .
            'type VARCHAR(100) NULL, ' .
            'active TINYINT(1) NULL DEFAULT 1, ' .
            'created DATETIME NULL, ' .
            'modified DATETIME NULL' .
            ')',
        );

        $imageColumn = $connection->execute("SHOW COLUMNS FROM lexical_entries LIKE 'primary_image_attachment_id'")->fetchAll('assoc');
        if ($imageColumn === []) {
            $connection->execute('ALTER TABLE lexical_entries ADD COLUMN primary_image_attachment_id INTEGER NULL');
        }
        $soundColumn = $connection->execute("SHOW COLUMNS FROM lexical_entries LIKE 'primary_sound_attachment_id'")->fetchAll('assoc');
        if ($soundColumn === []) {
            $connection->execute('ALTER TABLE lexical_entries ADD COLUMN primary_sound_attachment_id INTEGER NULL');
        }

        $connection->execute('DELETE FROM attachments');
        $connection->execute('DELETE FROM assets');

        $connection->execute(
            "INSERT INTO assets (id, asset_type_id, name, user_id, created, modified) VALUES " .
            "(1, 1, 'Image Asset', 1, '2026-01-01 00:00:00', '2026-01-01 00:00:00')," .
            "(2, 2, 'Audio Asset', 1, '2026-01-01 00:00:00', '2026-01-01 00:00:00')",
        );
        $connection->execute(
            "INSERT INTO attachments (id, asset_id, model, foreign_key, type, active, created, modified) VALUES " .
            "(1, 1, 'Words', 1, 'image', 1, '2026-01-01 00:00:00', '2026-01-01 00:00:00')," .
            "(2, 2, 'Words', 1, 'sound', 1, '2026-01-01 00:00:00', '2026-01-01 00:00:00')",
        );
    }

    public function testUpdateAcceptsOwnedCompatibleAttachmentsAndCanClearSound(): void
    {
        $service = new PrimaryMediaService();

        $result = $service->update(1, [
            'primary_image_attachment_id' => 1,
            'primary_sound_attachment_id' => '',
            'lock_version' => 1,
        ]);

        $this->assertTrue($result->isSuccess());

        $entry = TableRegistry::getTableLocator()->get('LanguageDictionary.LexicalEntries')->get(1);
        $this->assertSame(1, $entry->primary_image_attachment_id);
        $this->assertNull($entry->primary_sound_attachment_id);
    }

    public function testUpdateRejectsAttachmentOutsideEntryOwnership(): void
    {
        $service = new PrimaryMediaService();

        $result = $service->update(2, [
            'primary_image_attachment_id' => 1,
            'lock_version' => 1,
        ]);

        $this->assertFalse($result->isSuccess());
        $this->assertArrayHasKey('primary_image_attachment_id', $result->getEntity()->getErrors());
    }

    public function testUpdateRejectsIncompatibleAttachmentType(): void
    {
        $service = new PrimaryMediaService();

        $result = $service->update(1, [
            'primary_image_attachment_id' => 2,
            'lock_version' => 1,
        ]);

        $this->assertFalse($result->isSuccess());
        $this->assertArrayHasKey('primary_image_attachment_id', $result->getEntity()->getErrors());
    }
}
