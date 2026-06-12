<?php
namespace DigitalAssetManager\Test\TestCase\Model\Table;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use DigitalAssetManager\Model\Table\DataBlobsTable;

/**
 * DigitalAssetManager\Model\Table\DataBlobsTable Test Case
 */
class DataBlobsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \DigitalAssetManager\Model\Table\DataBlobsTable
     */
    public $DataBlobs;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'plugin.digital_asset_manager.data_blobs',
        'plugin.digital_asset_manager.assets',
        'plugin.digital_asset_manager.users',
        'plugin.digital_asset_manager.asset_types',
        'plugin.digital_asset_manager.assets_collected_assets',
        'plugin.digital_asset_manager.collected_assets',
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
        $config = TableRegistry::exists('DataBlobs') ? [] : ['className' => 'DigitalAssetManager\Model\Table\DataBlobsTable'];
        $this->DataBlobs = TableRegistry::get('DataBlobs', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->DataBlobs);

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
