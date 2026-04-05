<?php
namespace LanguageDictionary\Test\TestCase\Model\Table;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Model\Table\LexicalEntriesTable;

/**
 * LanguageDictionary\Model\Table\LexicalEntriesTable Test Case
 */
class LexicalEntriesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \LanguageDictionary\Model\Table\LexicalEntriesTable
     */
    public $LexicalEntries;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'plugin.LanguageDictionary.LexicalEntries',
        'plugin.LanguageDictionary.Languages',
        'plugin.Usermgmt.Users',
        'plugin.LanguageDictionary.Forms',
        'plugin.LanguageDictionary.LegacyWords',
        'plugin.LanguageDictionary.LinguisticDescriptions',
        'plugin.LanguageDictionary.LinguisticLinks',
        'plugin.LanguageDictionary.Senses',
        'plugin.DigitalAssetManager.Assets',
        'plugin.LanguageDictionary.Dictionaries',
        'plugin.LanguageDictionary.WordLists',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::getTableLocator()->exists('LexicalEntries') ? [] : ['className' => LexicalEntriesTable::class];
        $this->LexicalEntries = TableRegistry::getTableLocator()->get('LexicalEntries', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->LexicalEntries);

        parent::tearDown();
    }

    /**
     * Test initialize method
     *
     * @return void
     * /
    public function testInitialize()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * /
    public function testValidationDefault()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * /
    public function testBuildRules()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
    /**
     * test finder searchWords
     * 
     */
    
     public function testFindSearchWords()
     {
        $options = [
            'search_q' => 'pus',
            'search_type' => 'exact'
        ];
         $query = $this->LexicalEntries->find('searchWords', $options);
         $this->assertInstanceOf('Cake\ORM\Query', $query);
         $result = $query->enableHydration(false)->toArray();
         $expected = [
            [ 'id'  => 2, 'slug' => 'pus', 'entry_type' => 'word', 'name' => 'pus', 'translated' => 'cat', 'part_of_speech' => 'noun', 'language_id' => 1, 'coverimg' => 0, 'coversound' => 0, 'tag_count' => 0, 'trashed' => null, 'user_id' => 1, 'created_by' => 1, 'modified_by' => 1, 'created' => '2012-02-24 01:35:51', 'modified' => '2021-02-24 01:35:51' ]
         ];
         
        
         return  $this->assertEquals($expected[0]['name'], $result[0]['name']);
     }
    /**
     * test finder first letters
     * 
     */
    
     public function testFindFirstLetters()
     {
         $result = $this->LexicalEntries->find('firstLetters');
         //$this->assertInstanceOf('Cake\ORM\Query', $query);
//         $result = $query->enableHydration(false)->toArray();
         $expected = [
            0 => 'p'
         ];
         
        return $this->assertEquals($expected, $result[1]);
     }
}
