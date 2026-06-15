<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Service;

use Cake\Datasource\ConnectionManager;
use Cake\Datasource\EntityInterface;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use DigitalAssetManager\Model\Table\AttachmentsTable;
use LanguageDictionary\Service\MediaAttachmentService;
use RuntimeException;

class MediaAttachmentServiceTest extends TestCase
{
    protected array $fixtures = [
        'plugin.LanguageDictionary.Languages',
        'plugin.LanguageDictionary.EntryTypes',
        'plugin.LanguageDictionary.PartsOfSpeech',
        'plugin.LanguageDictionary.WorkflowStatuses',
        'plugin.LanguageDictionary.VisibilityStatuses',
        'plugin.LanguageDictionary.LexicalEntries',
        'plugin.LanguageDictionary.Forms',
        'plugin.LanguageDictionary.Senses',
        'plugin.LanguageDictionary.UsageExamples',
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

        $connection->execute('DELETE FROM attachments');
        $connection->execute('DELETE FROM assets');

        $connection->execute(
            'INSERT INTO assets (id, asset_type_id, name, user_id, created, modified) VALUES ' .
            "(1, 1, 'Image Asset', 1, '2026-01-01 00:00:00', '2026-01-01 00:00:00')," .
            "(2, 2, 'Audio Asset', 1, '2026-01-01 00:00:00', '2026-01-01 00:00:00')",
        );
    }

    public function testCreateForEntryBindsRouteOwnedModelAndForeignKey(): void
    {
        $service = new MediaAttachmentService();

        $result = $service->createForEntry(1, [
            'asset_id' => 1,
            'type' => 'image',
            'active' => '1',
            'model' => 'EntrySense',
            'foreign_key' => 999,
        ]);

        $this->assertTrue($result->isSuccess());

        $saved = TableRegistry::getTableLocator()->get('DigitalAssetManager.Attachments')->find()
            ->where([
                'asset_id' => 1,
                'model' => AttachmentsTable::ATTACHMENT_MODEL_LEXICAL_ENTRY,
                'foreign_key' => 1,
                'type' => 'image',
            ])
            ->first();
        $this->assertNotNull($saved);
    }

    public function testCreateForSenseBindsRouteOwnedModelAndForeignKey(): void
    {
        $service = new MediaAttachmentService();

        $result = $service->createForSense(1, [
            'asset_id' => 2,
            'type' => 'sound',
            'active' => '1',
            'model' => 'Words',
            'foreign_key' => 99,
        ]);

        $this->assertTrue($result->isSuccess());

        $saved = TableRegistry::getTableLocator()->get('DigitalAssetManager.Attachments')->find()
            ->where([
                'asset_id' => 2,
                'model' => AttachmentsTable::ATTACHMENT_MODEL_SENSE,
                'foreign_key' => 1,
                'type' => 'sound',
            ])
            ->first();
        $this->assertNotNull($saved);
    }

    public function testCreateForFormReturnsUnsupportedTargetFailureWithoutSaving(): void
    {
        $attachments = TableRegistry::getTableLocator()->get('DigitalAssetManager.Attachments');
        $beforeCount = $attachments->find()->count();

        $service = new MediaAttachmentService();
        $result = $service->createForForm(1, [
            'asset_id' => 1,
            'type' => 'image',
            'active' => '1',
        ]);

        $this->assertFalse($result->isSuccess());
        $this->assertArrayHasKey('asset_id', $result->getEntity()->getErrors());
        $this->assertSame($beforeCount, $attachments->find()->count());
    }

    public function testCreateForExampleReturnsUnsupportedTargetFailureWithoutSaving(): void
    {
        $attachments = TableRegistry::getTableLocator()->get('DigitalAssetManager.Attachments');
        $beforeCount = $attachments->find()->count();

        $service = new MediaAttachmentService();
        $result = $service->createForExample(1, [
            'asset_id' => 1,
            'type' => 'image',
            'active' => '1',
        ]);

        $this->assertFalse($result->isSuccess());
        $this->assertArrayHasKey('asset_id', $result->getEntity()->getErrors());
        $this->assertSame($beforeCount, $attachments->find()->count());
    }

    public function testCreateForEntryReturnsFailureWhenTransactionalSaveThrows(): void
    {
        $locator = TableRegistry::getTableLocator();
        $originalConfig = $locator->getConfig('DigitalAssetManager.Attachments');

        $locator->remove('DigitalAssetManager.Attachments');
        $locator->setConfig('DigitalAssetManager.Attachments', [
            'className' => MediaAttachmentServiceFailingAttachmentsTable::class,
            'table' => 'attachments',
            'connection' => ConnectionManager::get('test'),
        ]);

        try {
            $attachments = $locator->get('DigitalAssetManager.Attachments');
            $beforeCount = $attachments->find()->count();

            $service = new MediaAttachmentService();
            $result = $service->createForEntry(1, [
                'asset_id' => 1,
                'type' => 'image',
                'active' => '1',
            ]);

            $this->assertFalse($result->isSuccess());
            $this->assertSame('The attachment could not be saved.', $result->getMessage());
            $this->assertSame($beforeCount, $attachments->find()->count());
        } finally {
            $locator->remove('DigitalAssetManager.Attachments');
            if (is_array($originalConfig)) {
                $locator->setConfig('DigitalAssetManager.Attachments', $originalConfig);
            }
        }
    }
}

class MediaAttachmentServiceFailingAttachmentsTable extends AttachmentsTable
{
    public function saveOrFail(EntityInterface $entity, array $options = []): EntityInterface
    {
        throw new RuntimeException('Simulated transactional save failure.');
    }
}
