<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class LanguageVarietiesFixture extends TestFixture
{
    public array $fields = [
        'id' => ['type' => 'integer'],
        'language_id' => ['type' => 'integer', 'null' => false],
        'parent_id' => ['type' => 'integer', 'null' => true],
        'name' => ['type' => 'string', 'length' => 255, 'null' => false],
        'code' => ['type' => 'string', 'length' => 50, 'null' => false],
        'description' => ['type' => 'text', 'null' => true],
        'is_active' => ['type' => 'boolean', 'null' => false, 'default' => true],
        'display_order' => ['type' => 'integer', 'null' => true],
        'created' => ['type' => 'datetime', 'null' => true],
        'modified' => ['type' => 'datetime', 'null' => true],
        '_indexes' => [
            'uq_lv_language_code' => ['type' => 'unique', 'columns' => ['language_id', 'code']],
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
                'parent_id' => null,
                'name' => 'Eastern / General',
                'code' => 'eastern',
                'description' => null,
                'is_active' => true,
                'display_order' => 10,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 2,
                'language_id' => 1,
                'parent_id' => null,
                'name' => 'Northern',
                'code' => 'northern',
                'description' => null,
                'is_active' => true,
                'display_order' => 20,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 3,
                'language_id' => 1,
                'parent_id' => 1,
                'name' => 'Eastern Subvariant',
                'code' => 'eastern_sub',
                'description' => null,
                'is_active' => false,
                'display_order' => 30,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
        ];

        parent::init();
    }
}
