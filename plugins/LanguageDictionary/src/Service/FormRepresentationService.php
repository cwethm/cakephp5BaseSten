<?php
declare(strict_types=1);

namespace LanguageDictionary\Service;

use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\Locator\LocatorAwareTrait;
use LanguageDictionary\Model\Table\FormRepresentationsTable;

class FormRepresentationService
{
    use LocatorAwareTrait;

    private const ALLOWED_FIELDS = [
        'representation_type_id',
        'language_id',
        'language_variety_id',
        'orthography_id',
        'value',
        'is_preferred',
        'order_index',
        'lock_version',
    ];

    /**
     * @param array<string, mixed> $payload
     */
    public function update(int $formId, int $representationId, array $payload): EditorWriteResult
    {
        $representations = $this->representations();
        $representation = $representations->find()
            ->where([
                'FormRepresentations.id' => $representationId,
                'FormRepresentations.form_id' => $formId,
            ])
            ->first();

        if ($representation === null) {
            throw new RecordNotFoundException('Representation not found in the requested form.');
        }

        $data = EditorPayload::allow($payload, self::ALLOWED_FIELDS);
        $data = EditorPayload::emptyStringsToNull($data, [
            'representation_type_id',
            'language_id',
            'language_variety_id',
            'orthography_id',
            'order_index',
        ]);
        $data = $this->removeUnavailableOptionalColumns($data);

        if (array_key_exists('value', $data)) {
            $data['representation'] = $data['value'];
        }

        $representation = $representations->patchEntity($representation, $data, [
            'associated' => [],
            'fields' => array_merge(self::ALLOWED_FIELDS, ['representation']),
        ]);

        if ($this->wouldCreateSecondPreferredRepresentation($formId, $representationId, $representation)) {
            $representation->setError('is_preferred', ['uniquePreferred' => 'Only one preferred representation is allowed per form.']);

            return EditorWriteResult::failure($representation, 'The representation could not be saved.');
        }

        $saved = $representations->save($representation);
        if ($saved === false) {
            return EditorWriteResult::failure($representation, 'The representation could not be saved.');
        }

        return EditorWriteResult::success($saved, 'The representation has been saved.');
    }

    /**
     * wouldCreateSecondPreferredRepresentation method.
     */
    private function wouldCreateSecondPreferredRepresentation(int $formId, int $representationId, mixed $representation): bool
    {
        $isPreferred = $representation->get('is_preferred');
        if (!in_array($isPreferred, [true, 1, '1'], true)) {
            return false;
        }

        $conditions = [
            'form_id' => $formId,
            'is_preferred' => true,
            'id !=' => $representationId,
        ];

        $representationType = $representation->get('representation_type');
        if (is_string($representationType) && $representationType !== '') {
            $conditions['representation_type'] = $representationType;
        }

        return $this->representations()->find()
            ->where($conditions)
            ->count() > 0;
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function removeUnavailableOptionalColumns(array $data): array
    {
        $schema = $this->representations()->getSchema();

        foreach (['representation_type_id', 'language_id', 'language_variety_id', 'orthography_id', 'order_index', 'lock_version'] as $field) {
            if (!$schema->hasColumn($field)) {
                unset($data[$field]);
            }
        }

        return $data;
    }

    /**
     * representations method.
     */
    private function representations(): FormRepresentationsTable
    {
        /** @var \LanguageDictionary\Model\Table\FormRepresentationsTable $table */
        $table = $this->fetchTable('LanguageDictionary.FormRepresentations');

        return $table;
    }
}
