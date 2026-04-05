<?php
namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * WordsFixture
 */
class WordsFixture extends TestFixture
{
    /**
     * Fields
     *
     * @var array
     */
    // @codingStandardsIgnoreStart
    public $fields = [
        'id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'dictionary_id' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => '3', 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'published' => ['type' => 'boolean', 'length' => null, 'null' => false, 'default' => '0', 'comment' => '', 'precision' => null],
        'slug' => ['type' => 'string', 'length' => 255, 'null' => true, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '', 'precision' => null, 'fixed' => null],
        'tag_count' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'soft_delete' => ['type' => 'boolean', 'length' => null, 'null' => true, 'default' => '0', 'comment' => '', 'precision' => null],
        'canonical_form' => ['type' => 'string', 'length' => 85, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '', 'precision' => null, 'fixed' => null],
        'translateable_as' => ['type' => 'string', 'length' => 258, 'null' => false, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '', 'precision' => null, 'fixed' => null],
        'denotes' => ['type' => 'string', 'length' => 277, 'null' => true, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '', 'precision' => null, 'fixed' => null],
        'other_form' => ['type' => 'string', 'length' => 35, 'null' => true, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '', 'precision' => null, 'fixed' => null],
        'partofspeech' => ['type' => 'string', 'length' => 36, 'null' => true, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '', 'precision' => null, 'fixed' => null],
        'category' => ['type' => 'string', 'length' => 42, 'null' => true, 'default' => null, 'collate' => 'utf8_unicode_ci', 'comment' => '', 'precision' => null, 'fixed' => null],
        'joe' => ['type' => 'string', 'length' => 99, 'null' => true, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '', 'precision' => null, 'fixed' => null],
        'old_comments' => ['type' => 'string', 'length' => 1569, 'null' => true, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '', 'precision' => null, 'fixed' => null],
        'serial_number' => ['type' => 'string', 'length' => 4, 'null' => true, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '', 'precision' => null, 'fixed' => null],
        'last_date_edit' => ['type' => 'string', 'length' => 10, 'null' => true, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '', 'precision' => null, 'fixed' => null],
        'dictionary_level' => ['type' => 'string', 'length' => 40, 'null' => true, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '', 'precision' => null, 'fixed' => null],
        'sample_sentence' => ['type' => 'string', 'length' => 120, 'null' => true, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '', 'precision' => null, 'fixed' => null],
        'subject_1' => ['type' => 'string', 'length' => 131, 'null' => true, 'default' => null, 'collate' => 'utf8_general_ci', 'comment' => '', 'precision' => null, 'fixed' => null],
        'coverimg' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => '0', 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'coversound' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => '0', 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'user_id' => ['type' => 'string', 'length' => 255, 'null' => false, 'default' => '1', 'collate' => 'utf8_unicode_ci', 'comment' => '', 'precision' => null, 'fixed' => null],
        'created_by' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'modified_by' => ['type' => 'integer', 'length' => 11, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'created' => ['type' => 'datetime', 'length' => null, 'null' => false, 'default' => null, 'comment' => '', 'precision' => null],
        'modified' => ['type' => 'datetime', 'length' => null, 'null' => false, 'default' => null, 'comment' => '', 'precision' => null],
        '_indexes' => [
            'canonical_form' => ['type' => 'index', 'columns' => ['canonical_form'], 'length' => []],
            'translateable_as' => ['type' => 'index', 'columns' => ['translateable_as'], 'length' => []],
            'dictionary_id' => ['type' => 'index', 'columns' => ['dictionary_id'], 'length' => []],
            'coverimg' => ['type' => 'index', 'columns' => ['coverimg'], 'length' => []],
            'coversound' => ['type' => 'index', 'columns' => ['coversound'], 'length' => []],
            'canonical_form_2' => ['type' => 'fulltext', 'columns' => ['canonical_form'], 'length' => []],
            'translateable_as_2' => ['type' => 'fulltext', 'columns' => ['translateable_as'], 'length' => []],
            'canonical_form_3' => ['type' => 'fulltext', 'columns' => ['canonical_form'], 'length' => []],
        ],
        '_constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id'], 'length' => []],
        ],
        '_options' => [
            'engine' => 'MyISAM',
            'collation' => 'utf8_unicode_ci'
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
                'dictionary_id' => 1,
                'published' => 1,
                'slug' => 'Lorem ipsum dolor sit amet',
                'tag_count' => 1,
                'soft_delete' => 1,
                'canonical_form' => 'Lorem ipsum dolor sit amet',
                'translateable_as' => 'Lorem ipsum dolor sit amet',
                'denotes' => 'Lorem ipsum dolor sit amet',
                'other_form' => 'Lorem ipsum dolor sit amet',
                'partofspeech' => 'Lorem ipsum dolor sit amet',
                'category' => 'Lorem ipsum dolor sit amet',
                'joe' => 'Lorem ipsum dolor sit amet',
                'old_comments' => 'Lorem ipsum dolor sit amet',
                'serial_number' => 'Lo',
                'last_date_edit' => 'Lorem ip',
                'dictionary_level' => 'Lorem ipsum dolor sit amet',
                'sample_sentence' => 'Lorem ipsum dolor sit amet',
                'subject_1' => 'Lorem ipsum dolor sit amet',
                'coverimg' => 1,
                'coversound' => 1,
                'user_id' => 'Lorem ipsum dolor sit amet',
                'created_by' => 1,
                'modified_by' => 1,
                'created' => '2020-06-09 14:56:32',
                'modified' => '2020-06-09 14:56:32'
            ],
        ];
        parent::init();
    }
}
