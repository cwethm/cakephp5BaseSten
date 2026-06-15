<?php
declare(strict_types=1);

namespace LanguageDictionary\Service;

use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\Locator\LocatorAwareTrait;
use LanguageDictionary\Model\Table\LexicalEntriesTable;
use LanguageDictionary\Model\Table\SensesTable;

class SenseService
{
    use LocatorAwareTrait;

    private const ALLOWED_FIELDS = [
        'sense_order',
        'workflow_status_id',
        'visibility_status_id',
        'editorial_label',
        'editorial_note',
        'lock_version',
    ];

    /**
     * @param array<string, mixed> $payload
     */
    public function create(int $entryId, array $payload): EditorWriteResult
    {
        $senses = $this->senses();
        $this->lexicalEntries()->get($entryId);

        $data = EditorPayload::allow($payload, self::ALLOWED_FIELDS);
        $data = EditorPayload::emptyStringsToNull($data, [
            'sense_order',
            'workflow_status_id',
            'visibility_status_id',
            'lock_version',
        ]);
        $data = $this->removeUnavailableOptionalColumns($data);
        $data['lexical_entry_id'] = $entryId;

        $sense = $senses->newEntity($data, [
            'fields' => array_merge(self::ALLOWED_FIELDS, ['lexical_entry_id']),
        ]);

        $saved = $senses->save($sense);
        if ($saved === false) {
            return EditorWriteResult::failure($sense, 'The sense could not be saved.');
        }

        return EditorWriteResult::success($saved, 'The sense has been saved.');
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(int $entryId, int $senseId, array $payload): EditorWriteResult
    {
        $senses = $this->senses();
        $sense = $senses->find()
            ->where([
                'Senses.id' => $senseId,
                'Senses.lexical_entry_id' => $entryId,
            ])
            ->first();

        if ($sense === null) {
            throw new RecordNotFoundException('Sense not found in the requested lexical entry.');
        }

        $data = EditorPayload::allow($payload, self::ALLOWED_FIELDS);
        $data = EditorPayload::emptyStringsToNull($data, [
            'sense_order',
            'workflow_status_id',
            'visibility_status_id',
            'lock_version',
        ]);
        $data = $this->removeUnavailableOptionalColumns($data);

        $sense = $senses->patchEntity($sense, $data, [
            'associated' => [],
            'fields' => self::ALLOWED_FIELDS,
        ]);

        $saved = $senses->save($sense);
        if ($saved === false) {
            return EditorWriteResult::failure($sense, 'The sense could not be saved.');
        }

        return EditorWriteResult::success($saved, 'The sense has been saved.');
    }

    /**
     * delete method.
     */
    public function delete(int $entryId, int $senseId): EditorWriteResult
    {
        $senses = $this->senses();
        $sense = $senses->find()
            ->where([
                'Senses.id' => $senseId,
                'Senses.lexical_entry_id' => $entryId,
            ])
            ->first();

        if ($sense === null) {
            throw new RecordNotFoundException('Sense not found in the requested lexical entry.');
        }

        if ($senses->delete($sense) === false) {
            return EditorWriteResult::failure($sense, 'The sense could not be deleted.');
        }

        $sense->set('lexical_entry_id', $entryId);

        return EditorWriteResult::success($sense, 'The sense has been deleted.');
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function removeUnavailableOptionalColumns(array $data): array
    {
        $schema = $this->senses()->getSchema();

        foreach (['sense_order', 'workflow_status_id', 'visibility_status_id', 'editorial_label', 'editorial_note', 'lock_version'] as $field) {
            if (!$schema->hasColumn($field)) {
                unset($data[$field]);
            }
        }

        return $data;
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

    /**
     * lexicalEntries method.
     */
    private function lexicalEntries(): LexicalEntriesTable
    {
        /** @var \LanguageDictionary\Model\Table\LexicalEntriesTable $table */
        $table = $this->fetchTable('LanguageDictionary.LexicalEntries');

        return $table;
    }
}
