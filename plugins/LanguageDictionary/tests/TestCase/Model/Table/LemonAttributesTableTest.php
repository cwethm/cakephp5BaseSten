<?php
namespace LanguageDictionary\Test\TestCase\Model\Table;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Model\Table\LemonAttributesTable;

/**
 * LanguageDictionary\Model\Table\LemonAttributesTable Test Case
 */
class LemonAttributesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \LanguageDictionary\Model\Table\LemonAttributesTable
     */
    public $LemonAttributes;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'plugin.LanguageDictionary.LemonAttributes',
        'plugin.LanguageDictionary.LemonValueSets',
        'plugin.LanguageDictionary.LinguisticDescriptions',
        'plugin.LanguageDictionary.LinguisticLinks'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::getTableLocator()->exists('LemonAttributes') ? [] : ['className' => LemonAttributesTable::class];
        $this->LemonAttributes = TableRegistry::getTableLocator()->get('LemonAttributes', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->LemonAttributes);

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
}
