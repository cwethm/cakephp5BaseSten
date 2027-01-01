<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class VisibilityStatusesFixture extends TestFixture
{
    public array $fields = [
        'id' => ['type' => 'integer'],
        'code' => ['type' => 'string', 'length' => 64, 'null' => false],
        'label' => ['type' => 'string', 'length' => 128, 'null' => false],
        '_indexes' => [
            'uq_visibility_statuses_code' => ['type' => 'unique', 'columns' => ['code']],
        ],
        '_constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id']],
        ],
    ];

    public function init(): void
    {
        $this->records = [
            ['id' => 1, 'code' => 'internal', 'label' => 'Internal'],
            ['id' => 2, 'code' => 'public', 'label' => 'Public'],
        ];

        parent::init();
    }
}
