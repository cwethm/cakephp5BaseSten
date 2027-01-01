<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class FormRepresentationsFixture extends TestFixture
{
    public array $fields = [
        'id' => ['type' => 'integer'],
        'form_id' => ['type' => 'integer', 'null' => false],
        'representation' => ['type' => 'string', 'length' => 258, 'null' => false],
        'representation_type' => ['type' => 'string', 'length' => 32, 'null' => false, 'default' => 'written'],
        'is_preferred' => ['type' => 'boolean', 'null' => false, 'default' => false],
        'lock_version' => ['type' => 'integer', 'null' => false, 'default' => 1],
        'created' => ['type' => 'datetime', 'null' => true],
        'modified' => ['type' => 'datetime', 'null' => true],
        '_indexes' => [
            'idx_form_representations_form' => ['type' => 'index', 'columns' => ['form_id']],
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
                'form_id' => 1,
                'representation' => 'Headword One Canonical',
                'representation_type' => 'written',
                'is_preferred' => true,
                'lock_version' => 1,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 2,
                'form_id' => 1,
                'representation' => '/headword-one/',
                'representation_type' => 'phonetic',
                'is_preferred' => true,
                'lock_version' => 1,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 3,
                'form_id' => 2,
                'representation' => 'Non Canonical Entry Two',
                'representation_type' => 'written',
                'is_preferred' => true,
                'lock_version' => 1,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
        ];

        parent::init();
    }
}
