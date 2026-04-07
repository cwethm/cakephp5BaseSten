<?php
declare(strict_types=1);

namespace DigitalAssetManager\Test\TestCase\Model\Table;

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
    protected $AssetTypes;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'plugin.DigitalAssetManager.AssetTypes',
        'plugin.DigitalAssetManager.Assets',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('AssetTypes') ? [] : ['className' => AssetTypesTable::class];
        $this->AssetTypes = $this->getTableLocator()->get('AssetTypes', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->AssetTypes);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \DigitalAssetManager\Model\Table\AssetTypesTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
