<?php
declare(strict_types=1);

namespace LemonTools\Test\TestCase\Model\Table;

use Cake\TestSuite\TestCase;
use LemonTools\Model\Table\LemonAttributesTable;

/**
 * LemonTools\Model\Table\LemonAttributesTable Test Case
 */
class LemonAttributesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \LemonTools\Model\Table\LemonAttributesTable
     */
    protected $LemonAttributes;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'plugin.LemonTools.LemonAttributes',
        'plugin.LemonTools.LdProperties',
        'plugin.LemonTools.LemonValueSets',
        'plugin.LemonTools.LinguisticDescriptions',
        'plugin.LemonTools.LinguisticLinks',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('LemonAttributes') ? [] : ['className' => LemonAttributesTable::class];
        $this->LemonAttributes = $this->getTableLocator()->get('LemonAttributes', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->LemonAttributes);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \LemonTools\Model\Table\LemonAttributesTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @uses \LemonTools\Model\Table\LemonAttributesTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
