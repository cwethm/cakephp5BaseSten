<?php
declare(strict_types=1);

namespace LanguageDictionary\Service;

use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\Locator\LocatorAwareTrait;
use LanguageDictionary\Model\Table\FormsTable;

class FormService
{
    use LocatorAwareTrait;

    private const ALLOWED_FIELDS = [
        'form_role_id',
        'is_canonical',
        'order_index',
        'lock_version',
    ];

    /**
     * @param array<string, mixed> $payload
     */
    public function update(int $entryId, int $formId, array $payload): EditorWriteResult
    {
        $forms = $this->forms();
        $form = $forms->find()
            ->where([
                'Forms.id' => $formId,
                'Forms.lexical_entry_id' => $entryId,
            ])
            ->first();

        if ($form === null) {
            throw new RecordNotFoundException('Form not found in the requested lexical entry.');
        }

        $data = EditorPayload::allow($payload, self::ALLOWED_FIELDS);
        $data = EditorPayload::emptyStringsToNull($data, ['form_role_id', 'order_index']);
        $data = $this->removeUnavailableOptionalColumns($data);

        $form = $forms->patchEntity($form, $data, [
            'associated' => [],
            'fields' => self::ALLOWED_FIELDS,
        ]);

        if ($this->wouldCreateSecondCanonicalForm($entryId, $formId, $form->get('is_canonical'))) {
            $form->setError('is_canonical', ['uniqueCanonical' => 'Only one canonical form is allowed per lexical entry.']);

            return EditorWriteResult::failure($form, 'The form could not be saved.');
        }

        $saved = $forms->save($form);
        if ($saved === false) {
            return EditorWriteResult::failure($form, 'The form could not be saved.');
        }

        return EditorWriteResult::success($saved, 'The form has been saved.');
    }

    /**
     * wouldCreateSecondCanonicalForm method.
     */
    private function wouldCreateSecondCanonicalForm(int $entryId, int $formId, mixed $isCanonical): bool
    {
        if (!in_array($isCanonical, [true, 1, '1'], true)) {
            return false;
        }

        return $this->forms()->find()
            ->where([
                'lexical_entry_id' => $entryId,
                'is_canonical' => true,
                'id !=' => $formId,
            ])
            ->count() > 0;
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function removeUnavailableOptionalColumns(array $data): array
    {
        $schema = $this->forms()->getSchema();

        foreach (['form_role_id', 'order_index', 'lock_version'] as $field) {
            if (!$schema->hasColumn($field)) {
                unset($data[$field]);
            }
        }

        return $data;
    }

    /**
     * forms method.
     */
    private function forms(): FormsTable
    {
        /** @var \LanguageDictionary\Model\Table\FormsTable $table */
        $table = $this->fetchTable('LanguageDictionary.Forms');

        return $table;
    }
}
