<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class UsageExamplesFixture extends TestFixture
{
    public array $fields = [
        'id' => ['type' => 'integer'],
        'sense_id' => ['type' => 'integer', 'null' => false],
        'language_id' => ['type' => 'integer', 'null' => true],
        'language_variety_id' => ['type' => 'integer', 'null' => true],
        'orthography_id' => ['type' => 'integer', 'null' => true],
        'text' => ['type' => 'text', 'null' => false],
        'translation' => ['type' => 'text', 'null' => true],
        'translation_language_id' => ['type' => 'integer', 'null' => true],
        'speaker_contributor_id' => ['type' => 'integer', 'null' => true],
        'source_id' => ['type' => 'integer', 'null' => true],
        'visibility_status_id' => ['type' => 'integer', 'null' => true],
        'order_index' => ['type' => 'integer', 'null' => true],
        'lock_version' => ['type' => 'integer', 'null' => false, 'default' => 1],
        'creator_id' => ['type' => 'integer', 'null' => true],
        'modifier_id' => ['type' => 'integer', 'null' => true],
        'created' => ['type' => 'datetime', 'null' => true],
        'modified' => ['type' => 'datetime', 'null' => true],
        '_indexes' => [
            'idx_usage_examples_sense_id' => ['type' => 'index', 'columns' => ['sense_id']],
            'idx_usage_examples_language_id' => ['type' => 'index', 'columns' => ['language_id']],
            'idx_usage_examples_visibility_status_id' => ['type' => 'index', 'columns' => ['visibility_status_id']],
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
                'language_id' => 1,
                'language_variety_id' => 1,
                'orthography_id' => 1,
                'text' => 'k̓wét7 re tmicw',
                'translation' => 'The earth is warm.',
                'translation_language_id' => 2,
                'speaker_contributor_id' => null,
                'source_id' => null,
                'visibility_status_id' => 1,
                'order_index' => 1,
                'lock_version' => 1,
                'creator_id' => 10,
                'modifier_id' => 10,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
        ];

        parent::init();
    }
}
