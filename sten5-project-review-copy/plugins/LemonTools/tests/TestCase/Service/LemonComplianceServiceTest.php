<?php
// plugins/LemonTools/tests/TestCase/Service/LemonComplianceServiceTest.php

declare(strict_types=1);

namespace LemonTools\Test\TestCase\Service;

use Cake\TestSuite\TestCase;
use LemonTools\Service\LemonComplianceService;

class LemonComplianceServiceTest extends TestCase
{
    protected LemonComplianceService $Service;

    public function setUp(): void
    {
        parent::setUp();
        $this->Service = new LemonComplianceService();
    }

    public function testValidateLexicalEntry(): void
    {
        $data = [
            'rdf_type' => 'ontolex:LexicalEntry',
            'forms' => [
                ['writtenForm' => 'test', 'phoneticForm' => '/tɛst/']
            ],
            'senses' => [
                ['definition' => 'A test entry']
            ]
        ];

        $result = $this->Service->validateLexicalEntry($data);
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('valid', $result);
        $this->assertArrayHasKey('errors', $result);
        $this->assertTrue($result['valid']);
    }

    public function testValidateLexicalEntryMissingRequiredFields(): void
    {
        $data = [
            'rdf_type' => 'ontolex:LexicalEntry',
            'forms' => [], // Empty forms should fail
        ];

        $result = $this->Service->validateLexicalEntry($data);
        
        $this->assertFalse($result['valid']);
        $this->assertNotEmpty($result['errors']);
    }

    public function testValidateCanonicalForm(): void
    {
        $data = [
            'writtenForm' => 'test',
            'phoneticForm' => '/tɛst/',
            'number' => 'singular'
        ];

        $result = $this->Service->validateCanonicalForm($data);
        
        $this->assertIsArray($result);
        $this->assertTrue($result['valid']);
    }

    public function testValidateCanonicalFormInvalidData(): void
    {
        $data = [
            'writtenForm' => '', // Empty written form should fail
            'number' => 'invalid_number'
        ];

        $result = $this->Service->validateCanonicalForm($data);
        
        $this->assertFalse($result['valid']);
        $this->assertNotEmpty($result['errors']);
    }

    public function testCheckComplianceWithLexinfo(): void
    {
        $data = [
            'number' => 'singular',
            'person' => 'first',
            'gender' => 'masculine'
        ];

        $result = $this->Service->checkComplianceWithLexinfo($data);
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('compliant', $result);
        $this->assertArrayHasKey('violations', $result);
    }

    public function testGenerateComplianceReport(): void
    {
        $data = [
            'entries' => [
                [
                    'id' => 1,
                    'type' => 'LexicalEntry',
                    'data' => ['writtenForm' => 'test']
                ]
            ]
        ];

        $report = $this->Service->generateComplianceReport($data);
        
        $this->assertIsArray($report);
        $this->assertArrayHasKey('summary', $report);
        $this->assertArrayHasKey('details', $report);
        $this->assertArrayHasKey('total_entries', $report['summary']);
        $this->assertArrayHasKey('compliant_entries', $report['summary']);
    }
}
