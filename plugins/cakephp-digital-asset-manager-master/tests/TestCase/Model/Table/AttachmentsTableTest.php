<?php
namespace DigitalAssetManager\Test\TestCase\Model\Table;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use DigitalAssetManager\Model\Table\AttachmentsTable;

/**
 * DigitalAssetManager\Model\Table\AttachmentsTable Test Case
 */
class AttachmentsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \DigitalAssetManager\Model\Table\AttachmentsTable
     */
    public $Attachments;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'plugin.digital_asset_manager.attachments',
        'plugin.digital_asset_manager.dams',
        'plugin.digital_asset_manager.tagged',
        'plugin.digital_asset_manager.tags',
        'plugin.digital_asset_manager.tags_tagged',
        'plugin.digital_asset_manager.dams_tags',
        'plugin.digital_asset_manager.dam_asset_types',
        'plugin.digital_asset_manager.users',
        'plugin.digital_asset_manager.social_accounts',
        'plugin.digital_asset_manager.dam_images',
        'plugin.digital_asset_manager.dam_documents',
        'plugin.digital_asset_manager.data_dams',
        'plugin.digital_asset_manager.collection_links'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('Attachments') ? [] : ['className' => 'DigitalAssetManager\Model\Table\AttachmentsTable'];
        $this->Attachments = TableRegistry::get('Attachments', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->Attachments);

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
