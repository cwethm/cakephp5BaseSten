<?php
// plugins/LemonInterop/tests/TestCase/Service/LemonSchemaAdapterServiceTest.php

declare(strict_types=1);

namespace LemonInterop\Test\TestCase\Service;

use LemonInterop\Service\LemonSchemaAdapterService;
use Cake\TestSuite\TestCase;

class LemonSchemaAdapterServiceTest extends TestCase
{
    protected LemonSchemaAdapterService $Service;

    public function setUp(): void
    {
        parent::setUp();
        $this->Service = new LemonSchemaAdapterService();
    }

    public function testGetSchemaMapReturnsExpectedStructure(): void
    {
        $map = $this->Service->getSchemaMap();

        $this->assertIsArray($map);
        $this->assertArrayHasKey('LexicalEntry', $map);
        $this->assertArrayHasKey('LexicalForm', $map);
        $this->assertArrayHasKey('CanonicalForm', $map);

        // Test structure of each schema entry
        foreach (['LexicalEntry', 'LexicalForm', 'CanonicalForm'] as $key) {
            $this->assertArrayHasKey('properties', $map[$key]);
            $this->assertArrayHasKey('constraints', $map[$key]);
            $this->assertArrayHasKey('source', $map[$key]);
            $this->assertIsArray($map[$key]['properties']);
        }
    }

    public function testGetPrefixesIncludesRequiredNamespaces(): void
    {
        $prefixes = $this->Service->getPrefixes();

        $this->assertIsArray($prefixes);
        $this->assertArrayHasKey('lemon', $prefixes);
        $this->assertArrayHasKey('lexinfo', $prefixes);
        $this->assertArrayHasKey('ontolex', $prefixes);
        
        $this->assertEquals('http://lemon-model.net/lemon#', $prefixes['lemon']);
        $this->assertEquals('http://www.lexinfo.net/ontology/2.0/lexinfo#', $prefixes['lexinfo']);
        $this->assertEquals('http://www.w3.org/ns/lemon/ontolex#', $prefixes['ontolex']);
    }

    public function testClassUriForKnownClasses(): void
    {
        $testCases = [
            'CanonicalForm' => 'ontolex:CanonicalForm',
            'LexicalForm' => 'ontolex:LexicalForm',
            'LexicalEntry' => 'ontolex:LexicalEntry',
        ];

        foreach ($testCases as $class => $expectedUri) {
            $this->assertEquals($expectedUri, $this->Service->classUriFor($class));
        }
    }

    public function testClassUriForUnknownClass(): void
    {
        $this->assertNull($this->Service->classUriFor('UnknownModel'));
    }

    public function testResolveCanonicalFormSchema(): void
    {
        $rdfClass = 'ontolex:CanonicalForm';
        $resolved = $this->Service->resolve($rdfClass);

        $this->assertIsArray($resolved);
        $this->assertArrayHasKey('properties', $resolved);
        $this->assertArrayHasKey('constraints', $resolved);
        
        // Check for expected properties
        $this->assertArrayHasKey('number', $resolved['properties']);
        $this->assertArrayHasKey('person', $resolved['properties']);
    }

    public function testResolveLexicalEntrySchema(): void
    {
        $rdfClass = 'ontolex:LexicalEntry';
        $resolved = $this->Service->resolve($rdfClass);

        $this->assertIsArray($resolved);
        $this->assertArrayHasKey('properties', $resolved);
        $this->assertArrayHasKey('sense', $resolved['properties']);
    }

    public function testResolveUnknownClassReturnsNull(): void
    {
        $resolved = $this->Service->resolve('http://example.org/UnknownClass');
        $this->assertNull($resolved);
    }

    public function testExpandCurie(): void
    {
        $this->assertEquals(
            'http://www.w3.org/ns/lemon/ontolex#CanonicalForm',
            $this->Service->expandCurie('ontolex:CanonicalForm')
        );
        
        $this->assertEquals(
            'http://www.lexinfo.net/ontology/2.0/lexinfo#number',
            $this->Service->expandCurie('lexinfo:number')
        );
    }

    public function testExpandCurieUnknownPrefix(): void
    {
        $result = $this->Service->expandCurie('unknown:property');
        $this->assertNull($result);
    }
}
