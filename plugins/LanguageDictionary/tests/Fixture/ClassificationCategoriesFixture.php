<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class ClassificationCategoriesFixture extends TestFixture
{
    public array $fields = [
        'id' => ['type' => 'integer'],
        'parent_id' => ['type' => 'integer', 'null' => true],
        'name' => ['type' => 'string', 'length' => 255, 'null' => false],
        'created' => ['type' => 'datetime', 'null' => true],
        'modified' => ['type' => 'datetime', 'null' => true],
        '_indexes' => [
            'idx_classification_categories_parent_id' => ['type' => 'index', 'columns' => ['parent_id']],
        ],
        '_constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id']],
        ],
    ];

    public function init(): void
    {
        $this->records = [
            ['id' => 1, 'parent_id' => null, 'name' => 'Noun Class', 'created' => '2026-01-01 00:00:00', 'modified' => '2026-01-01 00:00:00'],
            ['id' => 2, 'parent_id' => 1, 'name' => 'Animate', 'created' => '2026-01-01 00:00:00', 'modified' => '2026-01-01 00:00:00'],
        ];

        parent::init();
    }
}
