<?php
namespace DigitalAssetManager\Test\TestCase\Model\Table;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use DigitalAssetManager\Model\Table\DamsTable;

/**
 * DigitalAssetManager\Model\Table\DamsTable Test Case
 */
class DamsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \DigitalAssetManager\Model\Table\DamsTable
     */
    public $Dams;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'plugin.digital_asset_manager.dams',
        'plugin.digital_asset_manager.dam_asset_types',
        'plugin.digital_asset_manager.users'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('Dams') ? [] : ['className' => 'DigitalAssetManager\Model\Table\DamsTable'];
        $this->Dams = TableRegistry::get('Dams', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->Dams);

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
