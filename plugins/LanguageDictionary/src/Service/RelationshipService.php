<?php
declare(strict_types=1);

namespace LanguageDictionary\Service;

use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\Table;
use Throwable;

class RelationshipService
{
    use LocatorAwareTrait;

    private const ALLOWED_FIELDS = [
        'target_id',
        'relation_type_id',
        'confidence_status_id',
        'source_id',
        'note',
        'lock_version',
    ];

    /**
     * @var array<string, array{sourceTable: string, relationTable: string, sourceField: string, targetField: string}>
     */
    private const SCOPES = [
        'entry' => [
            'sourceTable' => 'LanguageDictionary.LexicalEntries',
            'relationTable' => 'LanguageDictionary.LexicalEntryRelations',
            'sourceField' => 'source_lexical_entry_id',
            'targetField' => 'target_lexical_entry_id',
        ],
        'form' => [
            'sourceTable' => 'LanguageDictionary.Forms',
            'relationTable' => 'LanguageDictionary.FormRelations',
            'sourceField' => 'source_form_id',
            'targetField' => 'target_form_id',
        ],
        'sense' => [
            'sourceTable' => 'LanguageDictionary.Senses',
            'relationTable' => 'LanguageDictionary.SenseRelations',
            'sourceField' => 'source_sense_id',
            'targetField' => 'target_sense_id',
        ],
    ];

    /**
     * @param array<string, mixed> $payload
     */
    public function createForEntry(int $entryId, array $payload): EditorWriteResult
    {
        return $this->create('entry', $entryId, $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function createForForm(int $formId, array $payload): EditorWriteResult
    {
        return $this->create('form', $formId, $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function createForSense(int $senseId, array $payload): EditorWriteResult
    {
        return $this->create('sense', $senseId, $payload);
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function create(string $scope, int $sourceId, array $payload): EditorWriteResult
    {
        $config = self::SCOPES[$scope] ?? null;
        if ($config === null) {
            throw new RecordNotFoundException('Unknown relationship scope.');
        }

        /** @var \Cake\ORM\Table $sourceTable */
        $sourceTable = $this->fetchTable($config['sourceTable']);
        $sourceTable->get($sourceId);

        /** @var \Cake\ORM\Table $relationTable */
        $relationTable = $this->fetchTable($config['relationTable']);

        $data = EditorPayload::allow($payload, self::ALLOWED_FIELDS);
        $data = EditorPayload::emptyStringsToNull($data, self::ALLOWED_FIELDS);
        $data = $this->withRouteBoundSource($data, $config, $sourceId);

        $targetId = $data['target_id'] ?? null;
        if (!is_numeric($targetId)) {
            $entity = $relationTable->newEmptyEntity();
            $entity->setError('target_id', ['required' => 'Please select a relation target.']);

            return EditorWriteResult::failure($entity, 'The relationship could not be saved.');
        }

        if (!$this->targetExists($sourceTable, (int)$targetId)) {
            $entity = $relationTable->newEmptyEntity();
            $entity->setError('target_id', ['missing' => 'The selected relation target does not exist in this scope.']);

            return EditorWriteResult::failure($entity, 'The relationship could not be saved.');
        }

        unset($data['target_id']);
        $data[$config['targetField']] = (int)$targetId;

        $entity = $relationTable->newEntity($data, [
            'fields' => [
                $config['sourceField'],
                $config['targetField'],
                'relation_type_id',
                'confidence_status_id',
                'source_id',
                'note',
                'lock_version',
            ],
            'associated' => [],
        ]);

        if ($entity->hasErrors()) {
            return EditorWriteResult::failure($entity, 'The relationship could not be saved.');
        }

        $connection = $relationTable->getConnection();
        try {
            $saved = $connection->transactional(function () use ($relationTable, $entity): mixed {
                return $relationTable->saveOrFail($entity);
            });
        } catch (Throwable) {
            return EditorWriteResult::failure($entity, 'The relationship could not be saved.');
        }

        return EditorWriteResult::success($saved, 'The relationship has been saved.');
    }

    /**
     * @param array<string, mixed> $data
     * @param array{sourceField: string} $config
     * @return array<string, mixed>
     */
    private function withRouteBoundSource(array $data, array $config, int $sourceId): array
    {
        $data[$config['sourceField']] = $sourceId;

        return $data;
    }

    /**
     * targetExists method.
     */
    private function targetExists(Table $sourceTable, int $targetId): bool
    {
        return $sourceTable->exists(['id' => $targetId]);
    }
}
