<?php
namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * LinguisticDescriptionsFixture
 */
class LinguisticDescriptionsFixture extends TestFixture
{
    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'lexical_entry_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'sense_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'form_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'lemon_attribute_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'value' => ['type' => 'string', 'length' => 255, 'null' => true, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '', 'precision' => null, 'fixed' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '', 'precision' => null],
        '_indexes' => [
            'lemon_attribute_id' => ['type' => 'index', 'columns' => ['lemon_attribute_id'], 'length' => []],
            'value' => ['type' => 'index', 'columns' => ['value'], 'length' => []],
            'form_id' => ['type' => 'index', 'columns' => ['form_id'], 'length' => []],
            'form_id_2' => ['type' => 'index', 'columns' => ['form_id', 'lemon_attribute_id'], 'length' => []],
            'lexical_entry_id' => ['type' => 'index', 'columns' => ['lexical_entry_id'], 'length' => []],
            'sense_id' => ['type' => 'index', 'columns' => ['sense_id'], 'length' => []],
        ],
        '_constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id'], 'length' => []],
        ],
        '_options' => [
            'engine' => 'InnoDB',
            'collation' => 'utf8_general_ci'
        ],
    ];
    // @codingStandardsIgnoreEnd
    /**
     * Init method
     *
     * @return void
     */
    public function init()
    {
        $this->records = [
            [
                'id' => 1,
                'lexical_entry_id' => 1,
                'sense_id' => 1,
                'form_id' => 1,
                'lemon_attribute_id' => 1,
                'value' => 'Lorem ipsum dolor sit amet',
                'created' => '2023-02-24 05:27:41',
                'modified' => '2023-02-24 05:27:41',
            ],
        ];
        parent::init();
    }
}
