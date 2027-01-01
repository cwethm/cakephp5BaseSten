<?php
declare(strict_types=1);

namespace LanguageDictionary\Service;

use Cake\Datasource\EntityInterface;
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\Locator\LocatorAwareTrait;
use LanguageDictionary\Model\Table\SensesTable;
use LanguageDictionary\Model\Table\UsageExamplesTable;

class UsageExampleService
{
    use LocatorAwareTrait;

    private const ALLOWED_FIELDS = [
        'language_id',
        'language_variety_id',
        'orthography_id',
        'text',
        'translation',
        'translation_language_id',
        'speaker_contributor_id',
        'source_id',
        'visibility_status_id',
        'order_index',
        'lock_version',
    ];

    /**
     * @param array<string, mixed> $payload
     */
    public function create(int $senseId, array $payload): EditorWriteResult
    {
        $examples = $this->examples();
        $this->senses()->get($senseId);

        $data = $this->normalizePayload($payload);
        $data['sense_id'] = $senseId;

        $example = $examples->newEntity($data, [
            'fields' => array_merge(self::ALLOWED_FIELDS, ['sense_id']),
        ]);
        $this->applyTranslationRule($example, $data);

        if ($example->hasErrors()) {
            return EditorWriteResult::failure($example, 'The usage example could not be saved.');
        }

        $saved = $examples->save($example);
        if ($saved === false) {
            return EditorWriteResult::failure($example, 'The usage example could not be saved.');
        }

        return EditorWriteResult::success($saved, 'The usage example has been saved.');
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(int $senseId, int $exampleId, array $payload): EditorWriteResult
    {
        $examples = $this->examples();
        $example = $examples->find()
            ->where([
                'UsageExamples.id' => $exampleId,
                'UsageExamples.sense_id' => $senseId,
            ])
            ->contain(['Senses'])
            ->first();

        if ($example === null) {
            throw new RecordNotFoundException('Usage example not found in the requested sense.');
        }

        $data = $this->normalizePayload($payload);
        $data['sense_id'] = $senseId;

        $example = $examples->patchEntity($example, $data, [
            'associated' => [],
            'fields' => array_merge(self::ALLOWED_FIELDS, ['sense_id']),
        ]);
        $this->applyTranslationRule($example, $data);

        if ($example->hasErrors()) {
            return EditorWriteResult::failure($example, 'The usage example could not be saved.');
        }

        $saved = $examples->save($example);
        if ($saved === false) {
            return EditorWriteResult::failure($example, 'The usage example could not be saved.');
        }

        return EditorWriteResult::success($saved, 'The usage example has been saved.');
    }

    /**
     * delete method.
     */
    public function delete(int $senseId, int $exampleId): EditorWriteResult
    {
        $examples = $this->examples();
        $example = $examples->find()
            ->where([
                'UsageExamples.id' => $exampleId,
                'UsageExamples.sense_id' => $senseId,
            ])
            ->contain(['Senses'])
            ->first();

        if ($example === null) {
            throw new RecordNotFoundException('Usage example not found in the requested sense.');
        }

        if ($examples->delete($example) === false) {
            return EditorWriteResult::failure($example, 'The usage example could not be deleted.');
        }

        $example->set('sense_id', $senseId);

        return EditorWriteResult::success($example, 'The usage example has been deleted.');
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
            'language_variety_id',
            'orthography_id',
            'translation_language_id',
            'speaker_contributor_id',
            'source_id',
            'visibility_status_id',
            'order_index',
            'lock_version',
        ]);

        return $this->removeUnavailableOptionalColumns($data);
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function removeUnavailableOptionalColumns(array $data): array
    {
        $schema = $this->examples()->getSchema();

        foreach (self::ALLOWED_FIELDS as $field) {
            if (!$schema->hasColumn($field)) {
                unset($data[$field]);
            }
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function applyTranslationRule(EntityInterface $example, array $data): void
    {
        $translation = $data['translation'] ?? null;
        if (!is_string($translation) || trim($translation) === '') {
            return;
        }

        $translationLanguageId = $data['translation_language_id'] ?? null;
        if ($translationLanguageId === null || $translationLanguageId === '') {
            $example->setError('translation_language_id', [
                'requiredWhenTranslationProvided' => 'Please select a translation language when translation text is provided.',
            ]);
        }
    }

    /**
     * examples method.
     */
    private function examples(): UsageExamplesTable
    {
        /** @var \LanguageDictionary\Model\Table\UsageExamplesTable $table */
        $table = $this->fetchTable('LanguageDictionary.UsageExamples');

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
