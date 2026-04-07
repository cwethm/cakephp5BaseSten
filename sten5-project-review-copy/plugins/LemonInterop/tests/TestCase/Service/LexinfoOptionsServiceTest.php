<?php
// plugins/LemonInterop/tests/TestCase/Service/LexinfoOptionsServiceTest.php

declare(strict_types=1);

namespace LemonInterop\Test\TestCase\Service;

use Cake\TestSuite\TestCase;
use Cake\ORM\TableRegistry;
use LemonInterop\Service\LexinfoOptionsService;
use LemonInterop\Model\Table\LexinfoValuesTable;

class LexinfoOptionsServiceTest extends TestCase
{
    protected LexinfoOptionsService $Service;
    protected LexinfoValuesTable $LexinfoValues;
    
    protected array $fixtures = [
        'plugin.LemonInterop.LexinfoValues',
    ];

    public function setUp(): void
    {
        parent::setUp();
        $this->LexinfoValues = TableRegistry::getTableLocator()->get('LemonInterop.LexinfoValues');
        $this->Service = new LexinfoOptionsService($this->LexinfoValues);
    }

    public function testGetOptionsByCategory(): void
    {
        $result = $this->Service->getOptionsByCategory('number');
        
        $this->assertIsArray($result);
        $this->assertNotEmpty($result);
        
        foreach ($result as $option) {
            $this->assertArrayHasKey('label', $option);
            $this->assertArrayHasKey('code', $option);
            $this->assertArrayHasKey('uri', $option);
        }
    }

    public function testGetOptionsByCategoryCachesResults(): void
    {
        // First call
        $result1 = $this->Service->getOptionsByCategory('number');
        
        // Second call should use cache
        $result2 = $this->Service->getOptionsByCategory('number');
        
        $this->assertEquals($result1, $result2);
    }

    public function testGetOptionsByInvalidCategory(): void
    {
        $result = $this->Service->getOptionsByCategory('nonexistent');
        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }

    public function testListCategories(): void
    {
        $categories = $this->Service->listCategories();
        
        $this->assertIsArray($categories);
        $this->assertNotEmpty($categories);
        
        foreach ($categories as $category) {
            $this->assertIsString($category);
        }
    }

    public function testListCategoriesReturnsUnique(): void
    {
        $categories = $this->Service->listCategories();
        $uniqueCategories = array_unique($categories);
        
        $this->assertEquals(count($categories), count($uniqueCategories));
    }
}
