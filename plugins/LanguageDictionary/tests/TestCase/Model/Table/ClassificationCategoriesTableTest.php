<?php
namespace LanguageDictionary\Test\TestCase\Model\Table;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Model\Table\ClassificationCategoriesTable;

/**
 * LanguageDictionary\Model\Table\ClassificationCategoriesTable Test Case
 */
class ClassificationCategoriesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \LanguageDictionary\Model\Table\ClassificationCategoriesTable
     */
    public $ClassificationCategories;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'plugin.LanguageDictionary.ClassificationCategories',
        'plugin.LanguageDictionary.Senses'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::getTableLocator()->exists('ClassificationCategories') ? [] : ['className' => ClassificationCategoriesTable::class];
        $this->ClassificationCategories = TableRegistry::getTableLocator()->get('ClassificationCategories', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->ClassificationCategories);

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
