<?php
namespace LanguageDictionary\Test\TestCase\Model\Table;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Model\Table\DictionariesLexicalEntriesTable;

/**
 * LanguageDictionary\Model\Table\DictionariesLexicalEntriesTable Test Case
 */
class DictionariesLexicalEntriesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \LanguageDictionary\Model\Table\DictionariesLexicalEntriesTable
     */
    public $DictionariesLexicalEntries;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'plugin.LanguageDictionary.DictionariesLexicalEntries',
        'plugin.LanguageDictionary.Dictionaries',
        'plugin.LanguageDictionary.LexicalEntries'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::getTableLocator()->exists('DictionariesLexicalEntries') ? [] : ['className' => DictionariesLexicalEntriesTable::class];
        $this->DictionariesLexicalEntries = TableRegistry::getTableLocator()->get('DictionariesLexicalEntries', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->DictionariesLexicalEntries);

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
