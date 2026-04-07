<?php
namespace DigitalAssetManager\Test\TestCase\Model\Table;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use DigitalAssetManager\Model\Table\ContributorsTable;

/**
 * DigitalAssetManager\Model\Table\ContributorsTable Test Case
 */
class ContributorsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \DigitalAssetManager\Model\Table\ContributorsTable
     */
    public $Contributors;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'plugin.DigitalAssetManager.Contributors',
        'plugin.DigitalAssetManager.Attributions'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::getTableLocator()->exists('Contributors') ? [] : ['className' => ContributorsTable::class];
        $this->Contributors = TableRegistry::getTableLocator()->get('Contributors', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->Contributors);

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
