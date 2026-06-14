<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class SenseDefinitionsFixture extends TestFixture
{
    public array $fields = [
        'id' => ['type' => 'integer'],
        'sense_id' => ['type' => 'integer', 'null' => false],
        'language_id' => ['type' => 'integer', 'null' => true],
        'definition_type_id' => ['type' => 'integer', 'null' => true],
        'text' => ['type' => 'text', 'null' => true],
        'definition' => ['type' => 'text', 'null' => false],
        'source_id' => ['type' => 'integer', 'null' => true],
        'is_preferred' => ['type' => 'boolean', 'null' => false, 'default' => false],
        'order_index' => ['type' => 'integer', 'null' => true],
        'workflow_status_id' => ['type' => 'integer', 'null' => true],
        'visibility_status_id' => ['type' => 'integer', 'null' => true],
        'lock_version' => ['type' => 'integer', 'null' => false, 'default' => 1],
        'created' => ['type' => 'datetime', 'null' => true],
        'modified' => ['type' => 'datetime', 'null' => true],
        '_indexes' => [
            'idx_sense_definitions_sense' => ['type' => 'index', 'columns' => ['sense_id']],
            'idx_sense_definitions_language_id' => ['type' => 'index', 'columns' => ['language_id']],
            'idx_sense_definitions_definition_type_id' => ['type' => 'index', 'columns' => ['definition_type_id']],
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
                'language_id' => 1,
                'definition_type_id' => 1,
                'text' => 'Sense 1 definition A',
                'definition' => 'Sense 1 definition A',
                'source_id' => null,
                'is_preferred' => true,
                'order_index' => 1,
                'workflow_status_id' => 1,
                'visibility_status_id' => 1,
                'lock_version' => 1,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 2,
                'sense_id' => 1,
                'language_id' => 1,
                'definition_type_id' => 2,
                'text' => 'Sense 1 definition B',
                'definition' => 'Sense 1 definition B',
                'source_id' => null,
                'is_preferred' => false,
                'order_index' => 2,
                'workflow_status_id' => 1,
                'visibility_status_id' => 1,
                'lock_version' => 1,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 3,
                'sense_id' => 2,
                'language_id' => 1,
                'definition_type_id' => 1,
                'text' => 'Sense 2 definition',
                'definition' => 'Sense 2 definition',
                'source_id' => null,
                'is_preferred' => true,
                'order_index' => 1,
                'workflow_status_id' => 1,
                'visibility_status_id' => 2,
                'lock_version' => 1,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
        ];

        parent::init();
    }
}
