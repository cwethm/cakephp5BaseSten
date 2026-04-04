<?php
namespace DigitalAssetManager\Test\TestCase\Model\Table;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use DigitalAssetManager\Model\Table\CollectedAssetsTable;

/**
 * DigitalAssetManager\Model\Table\CollectedAssetsTable Test Case
 */
class CollectedAssetsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \DigitalAssetManager\Model\Table\CollectedAssetsTable
     */
    public $CollectedAssets;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'plugin.digital_asset_manager.collected_assets',
        'plugin.digital_asset_manager.assets',
        'plugin.digital_asset_manager.tagged',
        'plugin.digital_asset_manager.assets_tags',
        'plugin.digital_asset_manager.tags',
        'plugin.digital_asset_manager.tags_tagged',
        'plugin.digital_asset_manager.users',
        'plugin.digital_asset_manager.social_accounts',
        'plugin.digital_asset_manager.comments',
        'plugin.digital_asset_manager.asset_types',
        'plugin.digital_asset_manager.image_assets',
        'plugin.digital_asset_manager.file_assets',
        'plugin.digital_asset_manager.raster_img_assets',
        'plugin.digital_asset_manager.vector_img_assets',
        'plugin.digital_asset_manager.media_assets',
        'plugin.digital_asset_manager.document_assets',
        'plugin.digital_asset_manager.data_blobs',
        'plugin.digital_asset_manager.meta_infos',
        'plugin.digital_asset_manager.assets_meta_infos',
        'plugin.digital_asset_manager.collected_asset'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('CollectedAssets') ? [] : ['className' => CollectedAssetsTable::class];
        $this->CollectedAssets = TableRegistry::get('CollectedAssets', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->CollectedAssets);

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
