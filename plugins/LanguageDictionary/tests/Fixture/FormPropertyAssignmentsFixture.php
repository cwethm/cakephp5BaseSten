<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class FormPropertyAssignmentsFixture extends TestFixture
{
    public array $fields = [
        'id' => ['type' => 'integer'],
        'form_id' => ['type' => 'integer', 'null' => false],
        'property_uri' => ['type' => 'string', 'length' => 512, 'null' => false],
        'value_uri' => ['type' => 'string', 'length' => 512, 'null' => true],
        'literal_value' => ['type' => 'text', 'null' => true],
        'literal_language_tag' => ['type' => 'string', 'length' => 35, 'null' => true],
        'datatype_uri' => ['type' => 'string', 'length' => 512, 'null' => true],
        'source_id' => ['type' => 'integer', 'null' => true],
        'lock_version' => ['type' => 'integer', 'null' => false, 'default' => 1],
        'creator_id' => ['type' => 'integer', 'null' => true],
        'modifier_id' => ['type' => 'integer', 'null' => true],
        'created' => ['type' => 'datetime', 'null' => true],
        'modified' => ['type' => 'datetime', 'null' => true],
        '_indexes' => [
            'idx_form_property_assignments_form_id' => ['type' => 'index', 'columns' => ['form_id']],
            'idx_form_property_assignments_property_uri' => ['type' => 'index', 'columns' => ['property_uri']],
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
                'property_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#number',
                'value_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#plural',
                'literal_value' => null,
                'literal_language_tag' => null,
                'datatype_uri' => null,
                'source_id' => null,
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
