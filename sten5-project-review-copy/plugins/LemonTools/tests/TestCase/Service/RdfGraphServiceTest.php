<?php
// plugins/LemonTools/tests/TestCase/Service/RdfGraphServiceTest.php

declare(strict_types=1);

namespace LemonTools\Test\TestCase\Service;

use Cake\TestSuite\TestCase;
use LemonTools\Service\RdfGraphService;

class RdfGraphServiceTest extends TestCase
{
    protected RdfGraphService $Service;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Use mock paths for testing
        $lemonPath = TESTS . 'Fixture' . DS . 'lemon.rdf';
        $lexinfoPath = TESTS . 'Fixture' . DS . 'lexinfo.ttl';
        
        // Create dummy files if they don't exist
        if (!file_exists($lemonPath)) {
            file_put_contents($lemonPath, $this->getDummyRdfContent());
        }
        if (!file_exists($lexinfoPath)) {
            file_put_contents($lexinfoPath, $this->getDummyTurtleContent());
        }
        
        $this->Service = new RdfGraphService($lemonPath, $lexinfoPath);
    }

    public function testGetPropertiesForCanonicalForm(): void
    {
        $classUri = 'http://www.w3.org/ns/lemon/ontolex#CanonicalForm';
        $properties = $this->Service->getPropertiesForClass($classUri);

        $this->assertIsArray($properties);
        
        if (!empty($properties)) {
            foreach ($properties as $prop) {
                $this->assertArrayHasKey('uri', $prop);
                $this->assertArrayHasKey('label', $prop);
                $this->assertIsString($prop['uri']);
                $this->assertIsString($prop['label']);
            }
        }
    }

    public function testGetPropertiesForLexinfoClass(): void
    {
        $classUri = 'http://www.lexinfo.net/ontology/2.0/lexinfo#PartOfSpeech';
        $properties = $this->Service->getPropertiesForClass($classUri);

        $this->assertIsArray($properties);
    }

    public function testGetPropertiesForUnknownClassReturnsEmpty(): void
    {
        $properties = $this->Service->getPropertiesForClass('http://example.org/UnknownClass');
        $this->assertIsArray($properties);
        $this->assertEmpty($properties);
    }

    public function testGetClassesInNamespace(): void
    {
        $namespace = 'http://www.w3.org/ns/lemon/ontolex#';
        $classes = $this->Service->getClassesInNamespace($namespace);

        $this->assertIsArray($classes);
        
        foreach ($classes as $class) {
            $this->assertArrayHasKey('uri', $class);
            $this->assertArrayHasKey('label', $class);
            $this->assertStringStartsWith($namespace, $class['uri']);
        }
    }

    public function testValidateRdfData(): void
    {
        $rdfData = [
            'subject' => 'http://example.org/entry1',
            'predicate' => 'http://www.w3.org/1999/02/22-rdf-syntax-ns#type',
            'object' => 'http://www.w3.org/ns/lemon/ontolex#LexicalEntry'
        ];

        $result = $this->Service->validateRdfData($rdfData);
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('valid', $result);
        $this->assertArrayHasKey('errors', $result);
    }

    public function testExportGraph(): void
    {
        $format = 'turtle';
        $result = $this->Service->exportGraph($format);
        
        $this->assertIsString($result);
        $this->assertNotEmpty($result);
    }

    private function getDummyRdfContent(): string
    {
        return '<?xml version="1.0"?>
<rdf:RDF xmlns:rdf="http://www.w3.org/1999/02/22-rdf-syntax-ns#"
         xmlns:ontolex="http://www.w3.org/ns/lemon/ontolex#">
  <ontolex:CanonicalForm rdf:about="http://example.org/form1">
    <ontolex:writtenForm>test</ontolex:writtenForm>
  </ontolex:CanonicalForm>
</rdf:RDF>';
    }

    private function getDummyTurtleContent(): string
    {
        return '@prefix ontolex: <http://www.w3.org/ns/lemon/ontolex#> .
@prefix lexinfo: <http://www.lexinfo.net/ontology/2.0/lexinfo#> .

ontolex:CanonicalForm a rdfs:Class .
lexinfo:PartOfSpeech a rdfs:Class .';
    }
}
