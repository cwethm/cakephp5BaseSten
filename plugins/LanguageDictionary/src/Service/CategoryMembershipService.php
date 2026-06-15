<?php
declare(strict_types=1);

namespace LanguageDictionary\Service;

use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\Locator\LocatorAwareTrait;
use LanguageDictionary\Model\Table\SensesTable;

class CategoryMembershipService
{
    use LocatorAwareTrait;

    private const ALLOWED_FIELDS = [
        'classification_categories',
        'lock_version',
    ];

    /**
     * @param array<string, mixed> $payload
     */
    public function update(int $senseId, array $payload): EditorWriteResult
    {
        $senses = $this->senses();
        $sense = $senses->find()
            ->where(['Senses.id' => $senseId])
            ->contain(['LexicalEntries', 'ClassificationCategories'])
            ->first();

        if ($sense === null) {
            throw new RecordNotFoundException('Sense not found for category membership update.');
        }

        $data = EditorPayload::allow($payload, self::ALLOWED_FIELDS);
        if (!array_key_exists('classification_categories', $data)) {
            return EditorWriteResult::success($sense, 'The categories have been saved.');
        }

        $shape = $data['classification_categories'];
        if (!is_array($shape) || !array_key_exists('_ids', $shape) || !is_array($shape['_ids'])) {
            $sense->setError('classification_categories', [
                'shape' => 'Categories must be submitted as classification_categories[_ids].',
            ]);

            return EditorWriteResult::failure($sense, 'The categories could not be saved.');
        }

        $ids = array_values(array_unique(array_map(
            static fn(mixed $id): int => (int)$id,
            array_filter($shape['_ids'], static fn(mixed $id): bool => $id !== '' && $id !== null),
        )));

        $sense = $senses->patchEntity(
            $sense,
            ['classification_categories' => ['_ids' => $ids]],
            [
                'associated' => ['ClassificationCategories' => ['onlyIds' => true]],
                'fields' => ['classification_categories'],
            ],
        );

        $saved = $senses->save($sense);
        if ($saved === false) {
            return EditorWriteResult::failure($sense, 'The categories could not be saved.');
        }

        return EditorWriteResult::success($saved, 'The categories have been saved.');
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
