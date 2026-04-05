<?php
namespace LanguageDictionary\Test\TestCase\Model\Table;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Model\Table\ClassificationCategoriesSensesTable;

/**
 * LanguageDictionary\Model\Table\ClassificationCategoriesSensesTable Test Case
 */
class ClassificationCategoriesSensesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \LanguageDictionary\Model\Table\ClassificationCategoriesSensesTable
     */
    public $ClassificationCategoriesSenses;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'plugin.LanguageDictionary.ClassificationCategoriesSenses',
        'plugin.LanguageDictionary.Senses',
        'plugin.LanguageDictionary.ClassificationCategories'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::getTableLocator()->exists('ClassificationCategoriesSenses') ? [] : ['className' => ClassificationCategoriesSensesTable::class];
        $this->ClassificationCategoriesSenses = TableRegistry::getTableLocator()->get('ClassificationCategoriesSenses', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->ClassificationCategoriesSenses);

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
