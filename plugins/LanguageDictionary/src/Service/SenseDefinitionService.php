<?php
declare(strict_types=1);

namespace LanguageDictionary\Service;

use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\Locator\LocatorAwareTrait;
use LanguageDictionary\Model\Table\SenseDefinitionsTable;
use LanguageDictionary\Model\Table\SensesTable;

class SenseDefinitionService
{
    use LocatorAwareTrait;

    private const ALLOWED_FIELDS = [
        'language_id',
        'definition_type_id',
        'text',
        'definition',
        'source_id',
        'is_preferred',
        'order_index',
        'workflow_status_id',
        'visibility_status_id',
        'lock_version',
    ];

    /**
     * @param array<string, mixed> $payload
     */
    public function create(int $senseId, array $payload): EditorWriteResult
    {
        $definitions = $this->definitions();
        $this->senses()->get($senseId);

        $data = $this->normalizePayload($payload);
        $data['sense_id'] = $senseId;

        $definition = $definitions->newEntity($data, [
            'fields' => array_merge(self::ALLOWED_FIELDS, ['sense_id']),
        ]);

        $saved = $definitions->save($definition);
        if ($saved === false) {
            return EditorWriteResult::failure($definition, 'The definition could not be saved.');
        }

        return EditorWriteResult::success($saved, 'The definition has been saved.');
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(int $senseId, int $definitionId, array $payload): EditorWriteResult
    {
        $definitions = $this->definitions();
        $definition = $definitions->find()
            ->where([
                'SenseDefinitions.id' => $definitionId,
                'SenseDefinitions.sense_id' => $senseId,
            ])
            ->contain(['Senses'])
            ->first();

        if ($definition === null) {
            throw new RecordNotFoundException('Definition not found in the requested sense.');
        }

        $data = $this->normalizePayload($payload);
        $data['sense_id'] = $senseId;

        $definition = $definitions->patchEntity($definition, $data, [
            'associated' => [],
            'fields' => array_merge(self::ALLOWED_FIELDS, ['sense_id']),
        ]);

        $saved = $definitions->save($definition);
        if ($saved === false) {
            return EditorWriteResult::failure($definition, 'The definition could not be saved.');
        }

        return EditorWriteResult::success($saved, 'The definition has been saved.');
    }

    /**
     * delete method.
     */
    public function delete(int $senseId, int $definitionId): EditorWriteResult
    {
        $definitions = $this->definitions();
        $definition = $definitions->find()
            ->where([
                'SenseDefinitions.id' => $definitionId,
                'SenseDefinitions.sense_id' => $senseId,
            ])
            ->contain(['Senses'])
            ->first();

        if ($definition === null) {
            throw new RecordNotFoundException('Definition not found in the requested sense.');
        }

        if ($definitions->delete($definition) === false) {
            return EditorWriteResult::failure($definition, 'The definition could not be deleted.');
        }

        $definition->set('sense_id', $senseId);

        return EditorWriteResult::success($definition, 'The definition has been deleted.');
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    private function normalizePayload(array $payload): array
    {
        $data = EditorPayload::allow($payload, self::ALLOWED_FIELDS);
        $data = EditorPayload::emptyStringsToNull($data, [
            'language_id',
            'definition_type_id',
            'source_id',
            'order_index',
            'workflow_status_id',
            'visibility_status_id',
            'lock_version',
        ]);

        if (!isset($data['text']) && isset($data['definition'])) {
            $data['text'] = $data['definition'];
        }

        if (!isset($data['definition']) && isset($data['text'])) {
            $data['definition'] = $data['text'];
        }

        return $data;
    }

    /**
     * definitions method.
     */
    private function definitions(): SenseDefinitionsTable
    {
        /** @var \LanguageDictionary\Model\Table\SenseDefinitionsTable $table */
        $table = $this->fetchTable('LanguageDictionary.SenseDefinitions');

        return $table;
    }

    /**
     * senses method.
     */
    private function senses(): SensesTable
    {
        /** @var \LanguageDictionary\Model\Table\SensesTable $table */
        $table = $this->fetchTable('LanguageDictionary.Senses');

        return $table;
    }
}
