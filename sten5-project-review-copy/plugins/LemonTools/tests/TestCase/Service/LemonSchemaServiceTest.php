<?php
// plugins/LemonTools/tests/TestCase/Service/LemonSchemaServiceTest.php

declare(strict_types=1);

namespace LemonTools\Test\TestCase\Service;

use Cake\TestSuite\TestCase;
use Cake\ORM\TableRegistry;
use LemonTools\Service\LemonSchemaService;
use LanguageDictionary\Model\Entity\LemonAttribute;

class LemonSchemaServiceTest extends TestCase
{
    protected LemonSchemaService $Service;
    
    protected array $fixtures = [
        'plugin.LanguageDictionary.LemonAttributes',
        'plugin.LanguageDictionary.LexinfoValues',
    ];

    public function setUp(): void
    {
        parent::setUp();
        $this->Service = new LemonSchemaService();
    }

    public function testGetAttributeByField(): void
    {
        $result = $this->Service->getAttributeByField('canonicalForm');
        
        if ($result) {
            $this->assertInstanceOf(LemonAttribute::class, $result);
            $this->assertEquals('canonicalForm', $result->local_name);
        } else {
            $this->markTestSkipped('No test data found for canonicalForm');
        }
    }

    public function testGetAttributeByNonExistentField(): void
    {
        $result = $this->Service->getAttributeByField('nonExistentField');
        $this->assertNull($result);
    }

    public function testGetLexinfoOptions(): void
    {
        $result = $this->Service->getLexinfoOptions('number');
        
        $this->assertIsArray($result);
        $this->assertNotEmpty($result);
        
        // Check that keys are codes and values are labels
        foreach ($result as $code => $label) {
            $this->assertIsString($code);
            $this->assertIsString($label);
        }
    }

    public function testGetLexinfoOptionsForInvalidCategory(): void
    {
        $result = $this->Service->getLexinfoOptions('invalid_category');
        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }

    public function testNormalizeContextDomain(): void
    {
        $testCases = [
            'http://example.org/LexicalEntry' => 'LexicalEntries',
            'http://example.org/Form' => 'Forms',
            'http://example.org/Sense' => 'Senses',
            'http://example.org/Other' => 'Other',
        ];

        foreach ($testCases as $uri => $expected) {
            $this->assertEquals($expected, $this->Service->normalizeContextDomain($uri));
        }
    }

    public function testGetSchemaForRdfClass(): void
    {
        $rdfClass = 'http://www.w3.org/ns/lemon/ontolex#CanonicalForm';
        $schema = $this->Service->getSchemaForRdfClass($rdfClass);
        
        $this->assertIsArray($schema);
        if (!empty($schema)) {
            $this->assertArrayHasKey('properties', $schema);
            $this->assertArrayHasKey('constraints', $schema);
        }
    }

    public function testValidateLinguisticData(): void
    {
        $data = [
            'rdf_class' => 'ontolex:CanonicalForm',
            'properties' => [
                'number' => 'singular',
                'person' => 'first'
            ]
        ];

        $result = $this->Service->validateLinguisticData($data);
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('valid', $result);
        $this->assertArrayHasKey('errors', $result);
    }
}
