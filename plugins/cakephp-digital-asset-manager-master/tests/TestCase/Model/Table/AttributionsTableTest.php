<?php
namespace DigitalAssetManager\Test\TestCase\Model\Table;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use DigitalAssetManager\Model\Table\AttributionsTable;

/**
 * DigitalAssetManager\Model\Table\AttributionsTable Test Case
 */
class AttributionsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \DigitalAssetManager\Model\Table\AttributionsTable
     */
    public $Attributions;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'plugin.DigitalAssetManager.Attributions',
        'plugin.DigitalAssetManager.Assets',
        'plugin.DigitalAssetManager.Contributors'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::getTableLocator()->exists('Attributions') ? [] : ['className' => AttributionsTable::class];
        $this->Attributions = TableRegistry::getTableLocator()->get('Attributions', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->Attributions);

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
