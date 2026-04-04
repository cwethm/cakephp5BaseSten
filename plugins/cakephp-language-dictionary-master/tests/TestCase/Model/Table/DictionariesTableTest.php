<?php
namespace LanguageDictionary\Test\TestCase\Model\Table;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Model\Table\DictionariesTable;

/**
 * LanguageDictionary\Model\Table\DictionariesTable Test Case
 */
class DictionariesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \LanguageDictionary\Model\Table\DictionariesTable
     */
    public $Dictionaries;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'plugin.LanguageDictionary.Dictionaries',
        'plugin.LanguageDictionary.Users',
        'plugin.LanguageDictionary.Buwords',
        'plugin.LanguageDictionary.Synonyms',
        'plugin.LanguageDictionary.Words',
        'plugin.LanguageDictionary.Languages',
        'plugin.LanguageDictionary.LexicalEntries',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::getTableLocator()->exists('Dictionaries') ? [] : ['className' => DictionariesTable::class];
        $this->Dictionaries = TableRegistry::getTableLocator()->get('Dictionaries', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->Dictionaries);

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
