<?php
namespace LanguageDictionary\Test\TestCase\Model\Table;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Model\Table\WordsTable;

/**
 * LanguageDictionary\Model\Table\WordsTable Test Case
 */
class WordsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \LanguageDictionary\Model\Table\WordsTable
     */
    public $Words;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'plugin.LanguageDictionary.Words',
        'plugin.LanguageDictionary.Dictionaries',
        'plugin.LanguageDictionary.Users',
        'plugin.LanguageDictionary.FlexFields',
        'plugin.LanguageDictionary.Synonyms',
        'plugin.LanguageDictionary.TeamTaskItems'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::getTableLocator()->exists('Words') ? [] : ['className' => WordsTable::class];
        $this->Words = TableRegistry::getTableLocator()->get('Words', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->Words);

        parent::tearDown();
    }

    /**
     * Test initialize method
     *
     * @return void
     */
    public function testInitialize()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test validationDefault method
     *
     * @return void
     */
    public function testValidationDefault()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     */
    public function testBuildRules()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
