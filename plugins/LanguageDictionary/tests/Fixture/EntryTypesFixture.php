<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class EntryTypesFixture extends TestFixture
{
    public array $fields = [
        'id' => ['type' => 'integer'],
        'code' => ['type' => 'string', 'length' => 64, 'null' => false],
        'label' => ['type' => 'string', 'length' => 128, 'null' => false],
        '_indexes' => [
            'uq_entry_types_code' => ['type' => 'unique', 'columns' => ['code']],
        ],
        '_constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id']],
        ],
    ];

    public function init(): void
    {
        $this->records = [
            ['id' => 1, 'code' => 'word', 'label' => 'Word'],
            ['id' => 2, 'code' => 'phrase', 'label' => 'Phrase'],
        ];

        parent::init();
    }
}
