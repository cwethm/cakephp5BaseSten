<?php
namespace DigitalAssetManager\Test\TestCase\Model\Table;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use DigitalAssetManager\Model\Table\MetaInfosTable;

/**
 * DigitalAssetManager\Model\Table\MetaInfosTable Test Case
 */
class MetaInfosTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \DigitalAssetManager\Model\Table\MetaInfosTable
     */
    public $MetaInfos;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'plugin.digital_asset_manager.meta_infos',
        'plugin.digital_asset_manager.assets',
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
        $config = TableRegistry::exists('MetaInfos') ? [] : ['className' => 'DigitalAssetManager\Model\Table\MetaInfosTable'];
        $this->MetaInfos = TableRegistry::get('MetaInfos', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->MetaInfos);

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
