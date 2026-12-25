<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class FormRepresentationWritesFixture extends TestFixture
{
    public array $fields = [
        'id' => ['type' => 'integer'],
        'form_representation_id' => ['type' => 'integer', 'null' => false],
        'write_id' => ['type' => 'string', 'length' => 64, 'null' => false],
        'resulting_lock_version' => ['type' => 'integer', 'null' => false],
        'created' => ['type' => 'datetime', 'null' => false],
        '_indexes' => [
            'idx_form_representation_writes_representation' => ['type' => 'index', 'columns' => ['form_representation_id']],
        ],
        '_constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id']],
            'uniq_form_representation_writes_write_id' => ['type' => 'unique', 'columns' => ['write_id']],
        ],
    ];

    public function init(): void
    {
        $this->records = [];
        parent::init();
    }
}
