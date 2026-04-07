<?php
declare(strict_types=1);

namespace LemonInterop\Test\TestCase\Model\Table;

use Cake\TestSuite\TestCase;
use LemonInterop\Model\Table\LexinfoValuesTable;

/**
 * LemonInterop\Model\Table\LexinfoValuesTable Test Case
 */
class LexinfoValuesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \LemonInterop\Model\Table\LexinfoValuesTable
     */
    protected $LexinfoValues;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'plugin.LemonInterop.LexinfoValues',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('LexinfoValues') ? [] : ['className' => LexinfoValuesTable::class];
        $this->LexinfoValues = $this->getTableLocator()->get('LexinfoValues', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->LexinfoValues);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \LemonInterop\Model\Table\LexinfoValuesTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
