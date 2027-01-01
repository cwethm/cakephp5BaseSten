<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class LexicalEntryRelationsFixture extends TestFixture
{
    public array $fields = [
        'id' => ['type' => 'integer'],
        'source_lexical_entry_id' => ['type' => 'integer', 'null' => false],
        'target_lexical_entry_id' => ['type' => 'integer', 'null' => false],
        'relation_type_id' => ['type' => 'integer', 'null' => true],
        'confidence_status_id' => ['type' => 'integer', 'null' => true],
        'source_id' => ['type' => 'integer', 'null' => true],
        'note' => ['type' => 'text', 'null' => true],
        'lock_version' => ['type' => 'integer', 'null' => false, 'default' => 1],
        'created' => ['type' => 'datetime', 'null' => true],
        'modified' => ['type' => 'datetime', 'null' => true],
        '_indexes' => [
            'idx_lexical_entry_relations_source' => ['type' => 'index', 'columns' => ['source_lexical_entry_id']],
            'idx_lexical_entry_relations_target' => ['type' => 'index', 'columns' => ['target_lexical_entry_id']],
            'uq_lexical_entry_relations_edge' => ['type' => 'unique', 'columns' => ['source_lexical_entry_id', 'target_lexical_entry_id', 'relation_type_id']],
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
                'source_lexical_entry_id' => 1,
                'target_lexical_entry_id' => 2,
                'relation_type_id' => 1,
                'confidence_status_id' => null,
                'source_id' => null,
                'note' => 'Related entries',
                'lock_version' => 1,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
        ];

        parent::init();
    }
}
