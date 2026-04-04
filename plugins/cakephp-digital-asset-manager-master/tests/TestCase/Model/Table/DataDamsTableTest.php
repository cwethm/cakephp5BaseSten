<?php
namespace DigitalAssetManager\Test\TestCase\Model\Table;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use DigitalAssetManager\Model\Table\DataDamsTable;

/**
 * DigitalAssetManager\Model\Table\DataDamsTable Test Case
 */
class DataDamsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \DigitalAssetManager\Model\Table\DataDamsTable
     */
    public $DataDams;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'plugin.digital_asset_manager.data_dams',
        'plugin.digital_asset_manager.dams',
        'plugin.digital_asset_manager.tagged',
        'plugin.digital_asset_manager.dams_tags',
        'plugin.digital_asset_manager.tags',
        'plugin.digital_asset_manager.tags_tagged',
        'plugin.digital_asset_manager.dam_asset_types',
        'plugin.digital_asset_manager.users',
        'plugin.digital_asset_manager.social_accounts',
        'plugin.digital_asset_manager.dam_images',
        'plugin.digital_asset_manager.dam_documents'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('DataDams') ? [] : ['className' => 'DigitalAssetManager\Model\Table\DataDamsTable'];
        $this->DataDams = TableRegistry::get('DataDams', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->DataDams);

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
