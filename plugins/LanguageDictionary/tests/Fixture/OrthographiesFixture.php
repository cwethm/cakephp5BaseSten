<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class OrthographiesFixture extends TestFixture
{
    public array $fields = [
        'id' => ['type' => 'integer'],
        'language_id' => ['type' => 'integer', 'null' => false],
        'language_variety_id' => ['type' => 'integer', 'null' => true],
        'name' => ['type' => 'string', 'length' => 255, 'null' => false],
        'code' => ['type' => 'string', 'length' => 100, 'null' => false],
        'description' => ['type' => 'text', 'null' => true],
        'normalization_profile' => ['type' => 'string', 'length' => 100, 'null' => true],
        'collation_profile' => ['type' => 'string', 'length' => 100, 'null' => true],
        'is_default' => ['type' => 'boolean', 'null' => false, 'default' => false],
        'is_active' => ['type' => 'boolean', 'null' => false, 'default' => true],
        'display_order' => ['type' => 'integer', 'null' => true],
        'created' => ['type' => 'datetime', 'null' => true],
        'modified' => ['type' => 'datetime', 'null' => true],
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
                'language_variety_id' => null,
                'name' => 'Practical Orthography',
                'code' => 'practical',
                'description' => null,
                'normalization_profile' => 'shs_practical',
                'collation_profile' => 'shs_alphabetical',
                'is_default' => true,
                'is_active' => true,
                'display_order' => 10,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 2,
                'language_id' => 1,
                'language_variety_id' => 1,
                'name' => 'Eastern Practical',
                'code' => 'eastern_practical',
                'description' => null,
                'normalization_profile' => 'shs_practical',
                'collation_profile' => 'shs_alphabetical',
                'is_default' => true,
                'is_active' => true,
                'display_order' => 20,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
        ];

        parent::init();
    }
}
