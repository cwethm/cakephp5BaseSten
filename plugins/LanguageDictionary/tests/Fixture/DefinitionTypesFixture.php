<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class DefinitionTypesFixture extends TestFixture
{
    public array $fields = [
        'id' => ['type' => 'integer'],
        'code' => ['type' => 'string', 'length' => 64, 'null' => false],
        'label' => ['type' => 'string', 'length' => 128, 'null' => false],
        '_indexes' => [
            'uq_definition_types_code' => ['type' => 'unique', 'columns' => ['code']],
        ],
        '_constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id']],
        ],
    ];

    public function init(): void
    {
        $this->records = [
            ['id' => 1, 'code' => 'gloss', 'label' => 'Gloss'],
            ['id' => 2, 'code' => 'note', 'label' => 'Editorial Note'],
        ];

        parent::init();
    }
}
