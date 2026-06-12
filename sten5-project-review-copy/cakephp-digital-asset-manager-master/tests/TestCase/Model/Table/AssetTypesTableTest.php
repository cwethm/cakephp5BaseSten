<?php
namespace DigitalAssetManager\Test\TestCase\Model\Table;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use DigitalAssetManager\Model\Table\AssetTypesTable;

/**
 * DigitalAssetManager\Model\Table\AssetTypesTable Test Case
 */
class AssetTypesTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \DigitalAssetManager\Model\Table\AssetTypesTable
     */
    public $AssetTypes;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'plugin.digital_asset_manager.asset_types',
        'plugin.digital_asset_manager.assets',
        'plugin.digital_asset_manager.users',
        'plugin.digital_asset_manager.assets_collected_assets',
        'plugin.digital_asset_manager.collected_assets',
        'plugin.digital_asset_manager.data_blobs',
        'plugin.digital_asset_manager.meta_infos',
        'plugin.digital_asset_manager.assets_meta_infos'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('AssetTypes') ? [] : ['className' => 'DigitalAssetManager\Model\Table\AssetTypesTable'];
        $this->AssetTypes = TableRegistry::get('AssetTypes', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->AssetTypes);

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
