<?php
declare(strict_types=1);

namespace LanguageDictionary\Service;

use Cake\ORM\Locator\LocatorAwareTrait;
use LanguageDictionary\Model\Table\LexicalEntriesTable;

class LexicalEntryIdentityService
{
    use LocatorAwareTrait;

    private const ALLOWED_FIELDS = [
        'language_id',
        'entry_type_id',
        'part_of_speech_id',
        'workflow_status_id',
        'visibility_status_id',
        'homograph_number',
        'lock_version',
    ];

    /**
     * @param array<string, mixed> $payload
     */
    public function update(int $entryId, array $payload): EditorWriteResult
    {
        $lexicalEntries = $this->lexicalEntries();
        $entry = $lexicalEntries->get($entryId);
        $data = EditorPayload::allow($payload, self::ALLOWED_FIELDS);
        $data = EditorPayload::emptyStringsToNull($data, ['part_of_speech_id', 'homograph_number']);

        $entry = $lexicalEntries->patchEntity($entry, $data, [
            'associated' => [],
            'fields' => self::ALLOWED_FIELDS,
        ]);

        $saved = $lexicalEntries->save($entry);
        if ($saved === false) {
            return EditorWriteResult::failure($entry, 'The lexical entry identity could not be saved.');
        }

        return EditorWriteResult::success($saved, 'The lexical entry identity has been saved.');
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
