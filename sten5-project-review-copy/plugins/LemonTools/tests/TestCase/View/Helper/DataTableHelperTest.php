<?php
declare(strict_types=1);

namespace App\Test\TestCase\View\Helper;

use Cake\TestSuite\TestCase;
use Cake\View\View;
use App\View\Helper\DataTableHelper;
use Cake\ORM\Entity;

class DataTableHelperTest extends TestCase
{
    protected $helper;
    protected $testData;

    public function setUp(): void
    {
        parent::setUp();
        $view = new View();
        $this->helper = new DataTableHelper($view);
        
        // Sample data for testing
        $this->testData = [
            new Entity(['id' => 1, 'name' => 'Test Item', 'created' => new \DateTime('2023-01-01')]),
            new Entity(['id' => 2, 'name' => 'Another Item', 'created' => new \DateTime('2023-01-02')])
        ];
    }

    // Test basic table generation
    public function testCreateTable(): void
    {
        $result = $this->helper->create($this->testData, [
            'model' => 'Items',
            'columns' => ['id', 'name']
        ]);

        $this->assertStringContainsString('<table class="table table-striped table-bordered">', $result);
        $this->assertStringContainsString('<th data-field="id"', $result);
        $this->assertStringContainsString('Test Item</td>', $result);
        $this->assertStringContainsString('data-row-id="1"', $result);
    }

    // Test config loading
    public function testConfigLoading(): void
    {
        // Mock configuration (would normally be in config/TableDefinitions/)
        Configure::write('TableDefinitions.Items', [
            'columns' => [
                'id' => ['visible' => false],
                'name' => ['label' => 'Custom Name']
            ]
        ]);

        $result = $this->helper->create($this->testData, ['model' => 'Items']);
        
        $this->assertStringNotContainsString('<th data-field="id"', $result);
        $this->assertStringContainsString('Custom Name</th>', $result);
    }

    // Test value formatting
    public function testValueFormatting(): void
    {
        $result = $this->helper->create($this->testData, [
            'columns' => [
                'created' => ['formatter' => 'date', 'format' => 'Y-m-d']
            ]
        ]);

        $this->assertStringContainsString('2023-01-01</td>', $result);
    }

    public function tearDown(): void
    {
        unset($this->helper);
        parent::tearDown();
    }
}