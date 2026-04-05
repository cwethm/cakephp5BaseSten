<?php
namespace DigitalAssetManager\Test\TestCase\Model\Table;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use DigitalAssetManager\Model\Table\DamAssetTypesTable;

/**
 * DigitalAssetManager\Model\Table\DamAssetTypesTable Test Case
 */
class DamAssetTypesTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \DigitalAssetManager\Model\Table\DamAssetTypesTable
     */
    public $DamAssetTypes;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'plugin.digital_asset_manager.dam_asset_types',
        'plugin.digital_asset_manager.dams',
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
        $config = TableRegistry::exists('DamAssetTypes') ? [] : ['className' => 'DigitalAssetManager\Model\Table\DamAssetTypesTable'];
        $this->DamAssetTypes = TableRegistry::get('DamAssetTypes', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->DamAssetTypes);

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
