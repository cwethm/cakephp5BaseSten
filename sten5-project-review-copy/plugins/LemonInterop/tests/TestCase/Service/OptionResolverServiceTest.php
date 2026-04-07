<?php
// plugins/LemonInterop/tests/TestCase/Service/OptionResolverServiceTest.php

declare(strict_types=1);

namespace LemonInterop\Test\TestCase\Service;

use Cake\TestSuite\TestCase;
use Cake\ORM\TableRegistry;
use LemonInterop\Service\OptionResolverService;

class OptionResolverServiceTest extends TestCase
{
    protected OptionResolverService $Service;
    
    protected array $fixtures = [
        'plugin.LemonInterop.LexinfoValues',
    ];

    public function setUp(): void
    {
        parent::setUp();
        $this->Service = new OptionResolverService();
    }

    public function testResolveStaticValues(): void
    {
        $property = [
            'predicate' => 'lemon:entryType',
            'values' => ['word', 'phrase', 'part']
        ];

        $result = $this->Service->resolve($property);
        
        $this->assertCount(3, $result);
        $this->assertSame('word', $result[0]['value']);
        $this->assertSame('Word', $result[0]['label']);
        $this->assertSame('phrase', $result[1]['value']);
        $this->assertSame('Phrase', $result[1]['label']);
    }

    public function testResolveFromLexinfoValues(): void
    {
        $property = [
            'predicate' => 'lexinfo:number',
            'source' => [
                'table' => 'LexinfoValues',
                'category' => 'number',
            ]
        ];

        $result = $this->Service->resolve($property);
        
        $this->assertIsArray($result);
        $this->assertNotEmpty($result);
        
        foreach ($result as $option) {
            $this->assertArrayHasKey('value', $option);
            $this->assertArrayHasKey('label', $option);
        }
    }

    public function testResolveFromGenericTable(): void
    {
        $property = [
            'predicate' => 'custom:source',
            'source' => [
                'table' => 'TestTable',
                'labelField' => 'name',
                'valueField' => 'id'
            ]
        ];

        $result = $this->Service->resolve($property);
        
        $this->assertIsArray($result);
    }

    public function testResolveWithConstraints(): void
    {
        $property = [
            'predicate' => 'lexinfo:number',
            'source' => [
                'table' => 'LexinfoValues',
                'category' => 'number',
            ],
            'constraints' => [
                'only' => ['singular', 'plural']
            ]
        ];

        $result = $this->Service->resolve($property);
        
        $this->assertNotEmpty($result);
        $values = array_column($result, 'value');
        $this->assertContains('singular', $values);
        $this->assertContains('plural', $values);
    }

    public function testResolveWithCardinalityConstraints(): void
    {
        $property = [
            'predicate' => 'lexinfo:number',
            'source' => [
                'table' => 'LexinfoValues',
                'category' => 'number',
            ],
            'constraints' => [
                'minCardinality' => 1,
                'maxCardinality' => 3
            ]
        ];

        $result = $this->Service->resolve($property);
        
        $this->assertGreaterThanOrEqual(1, count($result));
        $this->assertLessThanOrEqual(3, count($result));
    }

    public function testResolveEmptyPropertyReturnsEmpty(): void
    {
        $result = $this->Service->resolve([]);
        $this->assertEmpty($result);
    }

    public function testResolveInvalidSourceReturnsMock(): void
    {
        $property = [
            'predicate' => 'lemon:unknown',
            'source' => [
                'table' => 'NonExistentTable'
            ]
        ];

        $result = $this->Service->resolve($property);
        
        $this->assertNotEmpty($result);
        $this->assertSame('dev-fallback', $result[0]['value']);
    }
}
