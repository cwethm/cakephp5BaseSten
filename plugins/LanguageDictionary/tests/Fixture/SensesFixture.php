<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class SensesFixture extends TestFixture
{
    public array $fields = [
        'id' => ['type' => 'integer'],
        'lexical_entry_id' => ['type' => 'integer', 'null' => false],
        'entry_name' => ['type' => 'string', 'length' => 42, 'null' => true],
        'definition' => ['type' => 'text', 'null' => true],
        'created' => ['type' => 'datetime', 'null' => true],
        'modified' => ['type' => 'datetime', 'null' => true],
        '_indexes' => [
            'idx_senses_lexical_entry' => ['type' => 'index', 'columns' => ['lexical_entry_id']],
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
                'entry_name' => 'Headword One',
                'definition' => 'Meaning one',
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 2,
                'lexical_entry_id' => 2,
                'entry_name' => 'Headword Two',
                'definition' => 'Meaning two',
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
        ];

        parent::init();
    }
}
