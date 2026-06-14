<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class SenseDefinitionsFixture extends TestFixture
{
    public array $fields = [
        'id' => ['type' => 'integer'],
        'sense_id' => ['type' => 'integer', 'null' => false],
        'definition' => ['type' => 'text', 'null' => false],
        'definition_type' => ['type' => 'string', 'length' => 32, 'null' => false, 'default' => 'gloss'],
        'created' => ['type' => 'datetime', 'null' => true],
        'modified' => ['type' => 'datetime', 'null' => true],
        '_indexes' => [
            'idx_sense_definitions_sense' => ['type' => 'index', 'columns' => ['sense_id']],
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
                'sense_id' => 1,
                'definition' => 'Sense 1 definition A',
                'definition_type' => 'gloss',
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 2,
                'sense_id' => 1,
                'definition' => 'Sense 1 definition B',
                'definition_type' => 'note',
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 3,
                'sense_id' => 2,
                'definition' => 'Sense 2 definition',
                'definition_type' => 'gloss',
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
        ];

        parent::init();
    }
}
