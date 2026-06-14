<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class ClassificationCategoriesSensesFixture extends TestFixture
{
    public string $table = 'classification_categories_senses';

    public array $fields = [
        'id' => ['type' => 'integer'],
        'sense_id' => ['type' => 'integer', 'null' => false],
        'classification_category_id' => ['type' => 'integer', 'null' => false],
        'created' => ['type' => 'datetime', 'null' => true],
        'modified' => ['type' => 'datetime', 'null' => true],
        '_indexes' => [
            'idx_classification_categories_senses_sense_id' => ['type' => 'index', 'columns' => ['sense_id']],
            'idx_classification_categories_senses_category_id' => ['type' => 'index', 'columns' => ['classification_category_id']],
            'uq_classification_categories_senses_unique' => ['type' => 'unique', 'columns' => ['sense_id', 'classification_category_id']],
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
                'classification_category_id' => 2,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
        ];

        parent::init();
    }
}
