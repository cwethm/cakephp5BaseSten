<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class SensesFixture extends TestFixture
{
    public array $fields = [
        'id' => ['type' => 'integer'],
        'lexical_entry_id' => ['type' => 'integer', 'null' => false],
        'sense_order' => ['type' => 'integer', 'null' => true],
        'workflow_status_id' => ['type' => 'integer', 'null' => true],
        'visibility_status_id' => ['type' => 'integer', 'null' => true],
        'editorial_label' => ['type' => 'string', 'length' => 255, 'null' => true],
        'editorial_note' => ['type' => 'text', 'null' => true],
        'definition' => ['type' => 'text', 'null' => true],
        'lock_version' => ['type' => 'integer', 'null' => false, 'default' => 1],
        'created' => ['type' => 'datetime', 'null' => true],
        'modified' => ['type' => 'datetime', 'null' => true],
        '_indexes' => [
            'idx_senses_lexical_entry' => ['type' => 'index', 'columns' => ['lexical_entry_id']],
            'idx_senses_sense_order' => ['type' => 'index', 'columns' => ['sense_order']],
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
                'sense_order' => 1,
                'workflow_status_id' => 1,
                'visibility_status_id' => 1,
                'editorial_label' => 'Sense One',
                'editorial_note' => 'Meaning one editorial note',
                'definition' => 'Meaning one',
                'lock_version' => 1,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 2,
                'lexical_entry_id' => 2,
                'sense_order' => 1,
                'workflow_status_id' => 1,
                'visibility_status_id' => 2,
                'editorial_label' => 'Sense Two',
                'editorial_note' => 'Meaning two editorial note',
                'definition' => 'Meaning two',
                'lock_version' => 1,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
        ];

        parent::init();
    }
}
