<?php
declare(strict_types=1);

namespace DigitalAssetManager\Test\TestCase\Model\Table;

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
    protected $MetaInfos;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'plugin.DigitalAssetManager.MetaInfos',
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
        $config = $this->getTableLocator()->exists('MetaInfos') ? [] : ['className' => MetaInfosTable::class];
        $this->MetaInfos = $this->getTableLocator()->get('MetaInfos', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->MetaInfos);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \DigitalAssetManager\Model\Table\MetaInfosTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @uses \DigitalAssetManager\Model\Table\MetaInfosTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
