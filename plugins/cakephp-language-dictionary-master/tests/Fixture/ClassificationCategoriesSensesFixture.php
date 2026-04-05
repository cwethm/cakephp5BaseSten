<?php
namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ClassificationCategoriesSensesFixture
 */
class ClassificationCategoriesSensesFixture extends TestFixture
{
    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'sense_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'classification_category_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => true, 'default' => null, 'comment' => '', 'precision' => null],
        '_indexes' => [
            'sense_id' => ['type' => 'index', 'columns' => ['sense_id'], 'length' => []],
            'classification_category_id' => ['type' => 'index', 'columns' => ['classification_category_id'], 'length' => []],
        ],
        '_constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id'], 'length' => []],
            'category' => ['type' => 'foreign', 'columns' => ['classification_category_id'], 'references' => ['classification_categories', 'id'], 'update' => 'restrict', 'delete' => 'restrict', 'length' => []],
            'sense' => ['type' => 'foreign', 'columns' => ['sense_id'], 'references' => ['senses', 'id'], 'update' => 'restrict', 'delete' => 'restrict', 'length' => []],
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
                'sense_id' => 1,
                'classification_category_id' => 1,
                'created' => '2020-04-30 11:31:51',
                'modified' => '2020-04-30 11:31:51'
            ],
        ];
        parent::init();
    }
}
