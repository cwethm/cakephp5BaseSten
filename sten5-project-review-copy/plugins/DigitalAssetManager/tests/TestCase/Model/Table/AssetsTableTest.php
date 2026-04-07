<?php
declare(strict_types=1);

namespace DigitalAssetManager\Test\TestCase\Model\Table;

use Cake\TestSuite\TestCase;
use DigitalAssetManager\Model\Table\AssetsTable;

/**
 * DigitalAssetManager\Model\Table\AssetsTable Test Case
 */
class AssetsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \DigitalAssetManager\Model\Table\AssetsTable
     */
    protected $Assets;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'plugin.DigitalAssetManager.Assets',
        'plugin.DigitalAssetManager.AssetTypes',
        'plugin.DigitalAssetManager.Users',
        'plugin.DigitalAssetManager.Attachments',
        'plugin.DigitalAssetManager.MetaInfos',
        'plugin.DigitalAssetManager.Tested-assetMetadata',
        'plugin.DigitalAssetManager.Trested-attachments',
        'plugin.DigitalAssetManager.Trested-metaInfos',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Assets') ? [] : ['className' => AssetsTable::class];
        $this->Assets = $this->getTableLocator()->get('Assets', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Assets);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \DigitalAssetManager\Model\Table\AssetsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @uses \DigitalAssetManager\Model\Table\AssetsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
