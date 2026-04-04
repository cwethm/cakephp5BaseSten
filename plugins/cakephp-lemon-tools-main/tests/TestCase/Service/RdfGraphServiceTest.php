<?php
namespace LemonTools\Test\TestCase\Service;

use Cake\TestSuite\TestCase;
use LemonTools\Service\RdfGraphService;

class RdfGraphServiceTest extends TestCase
{
    protected RdfGraphService $Service;

    protected function setUp(): void
    {
        parent::setUp();
        $lemonPath = WWW_ROOT . 'rdf/lemon.rdf';
        $lexinfoPath = WWW_ROOT . 'rdf/lexinfo.ttl';
        $this->Service = new RdfGraphService($lemonPath, $lexinfoPath);
    }

    public function testGetPropertiesForCanonicalForm(): void
    {
        $classUri = 'http://www.w3.org/ns/lemon/ontolex#CanonicalForm';
        $properties = $this->Service->getPropertiesForClass($classUri);

        $this->assertIsArray($properties);
        $this->assertNotEmpty($properties, 'Expected some properties for CanonicalForm');

        foreach ($properties as $prop) {
            $this->assertArrayHasKey('uri', $prop);
            $this->assertArrayHasKey('label', $prop);
            $this->assertIsString($prop['uri']);
            $this->assertIsString($prop['label']);
        }
    }

    public function testGetPropertiesForLexinfoClass(): void
    {
        $classUri = 'http://www.lexinfo.net/ontology/2.0/lexinfo#PartOfSpeech';
        $properties = $this->Service->getPropertiesForClass($classUri);

        $this->assertIsArray($properties);
        $this->assertNotEmpty($properties, 'Expected some properties for a Lexinfo class');
    }

    public function testGetPropertiesForUnknownClassReturnsEmpty(): void
    {
        $properties = $this->Service->getPropertiesForClass('http://example.org/UnknownClass');
        $this->assertIsArray($properties);
        $this->assertEmpty($properties);
    }
}
