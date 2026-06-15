<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Service;

use Cake\Datasource\ConnectionManager;
use Cake\Datasource\EntityInterface;
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Service\RelationshipService;
use RuntimeException;

class RelationshipServiceTest extends TestCase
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
        'plugin.LanguageDictionary.LexicalEntryRelations',
        'plugin.LanguageDictionary.FormRelations',
        'plugin.LanguageDictionary.SenseRelations',
    ];

    public function testCreateForEntryBindsSourceToRouteAndSaves(): void
    {
        $service = new RelationshipService();

        $result = $service->createForEntry(1, [
            'source_lexical_entry_id' => 2,
            'target_id' => 2,
            'relation_type_id' => 99,
            'note' => 'linked',
        ]);

        $this->assertTrue($result->isSuccess());

        $saved = TableRegistry::getTableLocator()->get('LanguageDictionary.LexicalEntryRelations')->find()
            ->where([
                'source_lexical_entry_id' => 1,
                'target_lexical_entry_id' => 2,
                'relation_type_id' => 99,
            ])
            ->first();
        $this->assertNotNull($saved);
    }

    public function testCreateForSenseRejectsWrongTargetScope(): void
    {
        $service = new RelationshipService();

        $result = $service->createForSense(1, [
            'target_id' => 999,
            'relation_type_id' => 5,
        ]);

        $this->assertFalse($result->isSuccess());
        $this->assertArrayHasKey('target_id', $result->getEntity()->getErrors());
    }

    public function testCreateForFormRejectsDuplicateEdge(): void
    {
        $service = new RelationshipService();

        $result = $service->createForForm(1, [
            'target_id' => 2,
            'relation_type_id' => 1,
        ]);

        $this->assertFalse($result->isSuccess());
    }

    public function testCreateForEntryRejectsUnknownSource(): void
    {
        $this->expectException(RecordNotFoundException::class);

        (new RelationshipService())->createForEntry(999, [
            'target_id' => 1,
        ]);
    }

    public function testCreateForEntryReturnsFailureWhenTransactionalSaveThrows(): void
    {
        $locator = TableRegistry::getTableLocator();
        $originalConfig = $locator->getConfig('LanguageDictionary.LexicalEntryRelations');

        $locator->remove('LanguageDictionary.LexicalEntryRelations');
        $locator->setConfig('LanguageDictionary.LexicalEntryRelations', [
            'className' => RelationshipServiceFailingLexicalEntryRelationsTable::class,
            'table' => 'lexical_entry_relations',
            'connection' => ConnectionManager::get('test'),
        ]);

        try {
            $relations = $locator->get('LanguageDictionary.LexicalEntryRelations');
            $beforeCount = $relations->find()->count();

            $result = (new RelationshipService())->createForEntry(1, [
                'target_id' => 2,
                'relation_type_id' => 99,
                'note' => 'linked',
            ]);

            $this->assertFalse($result->isSuccess());
            $this->assertSame('The relationship could not be saved.', $result->getMessage());
            $this->assertSame($beforeCount, $relations->find()->count());
        } finally {
            $locator->remove('LanguageDictionary.LexicalEntryRelations');
            if (is_array($originalConfig)) {
                $locator->setConfig('LanguageDictionary.LexicalEntryRelations', $originalConfig);
            }
        }
    }
}

class RelationshipServiceFailingLexicalEntryRelationsTable extends Table
{
    public function saveOrFail(EntityInterface $entity, array $options = []): EntityInterface
    {
        throw new RuntimeException('Simulated transactional save failure.');
    }
}
