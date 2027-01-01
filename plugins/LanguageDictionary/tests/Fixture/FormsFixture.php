<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class FormsFixture extends TestFixture
{
    public array $fields = [
        'id' => ['type' => 'integer'],
        'lexical_entry_id' => ['type' => 'integer', 'null' => false],
        'language_id' => ['type' => 'integer', 'null' => false, 'default' => 1],
        'form_type' => ['type' => 'string', 'length' => 64, 'null' => false],
        'written_representation' => ['type' => 'string', 'length' => 258, 'null' => false],
        'is_canonical' => ['type' => 'boolean', 'null' => false, 'default' => false],
        'created' => ['type' => 'datetime', 'null' => true],
        'modified' => ['type' => 'datetime', 'null' => true],
        '_indexes' => [
            'idx_forms_lexical_entry' => ['type' => 'index', 'columns' => ['lexical_entry_id']],
            'idx_forms_language' => ['type' => 'index', 'columns' => ['language_id']],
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
                'lexical_entry_id' => 1,
                'language_id' => 1,
                'form_type' => 'LexicalForm',
                'written_representation' => 'Headword One',
                'is_canonical' => true,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 2,
                'lexical_entry_id' => 2,
                'language_id' => 1,
                'form_type' => 'LexicalForm',
                'written_representation' => 'Headword Two NonCanonical',
                'is_canonical' => false,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
        ];

        parent::init();
    }
}
