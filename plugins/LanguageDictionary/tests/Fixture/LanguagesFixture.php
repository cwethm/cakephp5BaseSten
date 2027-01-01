<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class LanguagesFixture extends TestFixture
{
    public array $fields = [
        'id' => ['type' => 'integer'],
        'name' => ['type' => 'string', 'length' => 255, 'null' => false],
        'native_name' => ['type' => 'string', 'length' => 255, 'null' => true],
        'bcp47_tag' => ['type' => 'string', 'length' => 35, 'null' => true],
        'iso_639_3' => ['type' => 'string', 'length' => 3, 'null' => true],
        'direction' => ['type' => 'string', 'length' => 3, 'null' => false, 'default' => 'ltr'],
        'is_active' => ['type' => 'boolean', 'null' => false, 'default' => true],
        'created' => ['type' => 'datetime', 'null' => true],
        'modified' => ['type' => 'datetime', 'null' => true],
        '_indexes' => [
            'uq_languages_name' => ['type' => 'unique', 'columns' => ['name']],
            'uq_languages_bcp47' => ['type' => 'unique', 'columns' => ['bcp47_tag']],
            'uq_languages_iso639_3' => ['type' => 'unique', 'columns' => ['iso_639_3']],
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
                'name' => 'Secwepemctsin',
                'native_name' => 'Secwepemctsín',
                'bcp47_tag' => 'shs',
                'iso_639_3' => 'shs',
                'direction' => 'ltr',
                'is_active' => true,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 2,
                'name' => 'English',
                'native_name' => 'English',
                'bcp47_tag' => 'en',
                'iso_639_3' => 'eng',
                'direction' => 'ltr',
                'is_active' => true,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 3,
                'name' => 'Arabic',
                'native_name' => 'العربية',
                'bcp47_tag' => 'ar',
                'iso_639_3' => 'ara',
                'direction' => 'rtl',
                'is_active' => false,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
        ];

        parent::init();
    }
}
