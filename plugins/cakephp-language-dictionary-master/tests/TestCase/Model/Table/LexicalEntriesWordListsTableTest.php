<?php
namespace LanguageDictionary\Test\TestCase\Model\Table;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Model\Table\LexicalEntriesWordListsTable;

/**
 * LanguageDictionary\Model\Table\LexicalEntriesWordListsTable Test Case
 */
class LexicalEntriesWordListsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \LanguageDictionary\Model\Table\LexicalEntriesWordListsTable
     */
    public $LexicalEntriesWordLists;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'plugin.LanguageDictionary.LexicalEntriesWordLists',
        'plugin.LanguageDictionary.LexicalEntries',
        'plugin.LanguageDictionary.WordLists'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::getTableLocator()->exists('LexicalEntriesWordLists') ? [] : ['className' => LexicalEntriesWordListsTable::class];
        $this->LexicalEntriesWordLists = TableRegistry::getTableLocator()->get('LexicalEntriesWordLists', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->LexicalEntriesWordLists);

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
