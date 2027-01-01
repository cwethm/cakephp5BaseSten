<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class LexicalEntriesFixture extends TestFixture
{
    public array $fields = [
        'id' => ['type' => 'integer'],
        'language_id' => ['type' => 'integer', 'null' => false],
        'entry_type_id' => ['type' => 'integer', 'null' => false],
        'part_of_speech_id' => ['type' => 'integer', 'null' => true],
        'workflow_status_id' => ['type' => 'integer', 'null' => false],
        'visibility_status_id' => ['type' => 'integer', 'null' => false],
        'display_headword' => ['type' => 'string', 'length' => 255, 'null' => true],
        'sort_key' => ['type' => 'string', 'length' => 255, 'null' => true],
        'uri' => ['type' => 'string', 'length' => 512, 'null' => true],
        'homograph_number' => ['type' => 'integer', 'null' => true],
        'lock_version' => ['type' => 'integer', 'null' => false, 'default' => 1],
        'created' => ['type' => 'datetime', 'null' => true],
        'modified' => ['type' => 'datetime', 'null' => true],
        '_indexes' => [
            'idx_lexical_entries_language' => ['type' => 'index', 'columns' => ['language_id']],
            'idx_lexical_entries_entry_type' => ['type' => 'index', 'columns' => ['entry_type_id']],
            'idx_lexical_entries_part_of_speech' => ['type' => 'index', 'columns' => ['part_of_speech_id']],
            'idx_lexical_entries_workflow_status' => ['type' => 'index', 'columns' => ['workflow_status_id']],
            'idx_lexical_entries_visibility_status' => ['type' => 'index', 'columns' => ['visibility_status_id']],
            'uq_lexical_entries_uri' => ['type' => 'unique', 'columns' => ['uri']],
        ],
        '_constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id']],
        ],
    ];

    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'language_id' => 1,
                'entry_type_id' => 1,
                'part_of_speech_id' => 1,
                'workflow_status_id' => 1,
                'visibility_status_id' => 1,
                'display_headword' => 'Headword One',
                'sort_key' => 'headword-one',
                'uri' => 'https://example.test/entries/1',
                'homograph_number' => null,
                'lock_version' => 1,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 2,
                'language_id' => 1,
                'entry_type_id' => 1,
                'part_of_speech_id' => null,
                'workflow_status_id' => 1,
                'visibility_status_id' => 2,
                'display_headword' => 'Headword Two',
                'sort_key' => 'headword-two',
                'uri' => 'https://example.test/entries/2',
                'homograph_number' => 2,
                'lock_version' => 1,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
        ];

        parent::init();
    }
}
