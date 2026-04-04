<?php
namespace LanguageDictionary\Test\TestCase\Model\Table;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Model\Table\LinguisticLinksTable;

/**
 * LanguageDictionary\Model\Table\LinguisticLinksTable Test Case
 */
class LinguisticLinksTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \LanguageDictionary\Model\Table\LinguisticLinksTable
     */
    public $LinguisticLinks;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'plugin.LanguageDictionary.LinguisticLinks',
        'plugin.LanguageDictionary.LexicalEntries',
        'plugin.LanguageDictionary.Fks',
        'plugin.LanguageDictionary.LemonAttributes'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::getTableLocator()->exists('LinguisticLinks') ? [] : ['className' => LinguisticLinksTable::class];
        $this->LinguisticLinks = TableRegistry::getTableLocator()->get('LinguisticLinks', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->LinguisticLinks);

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
