<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Service;

use Cake\TestSuite\TestCase;
use LanguageDictionary\Service\DefaultOrthographyNormalizationService;
use LanguageDictionary\Service\OrthographyContext;

class OrthographyNormalizationServiceTest extends TestCase
{
    protected DefaultOrthographyNormalizationService $service;

    public function setUp(): void
    {
        parent::setUp();
        $this->service = new DefaultOrthographyNormalizationService();
    }

    public function testNormalizesToNfc(): void
    {
        $context = new OrthographyContext('nfc', 'uca_root', 'shs');
        $value = "e\u{0301}";

        $normalized = $this->service->normalizeStoredValue($value, $context);

        $this->assertNotSame($value, $normalized);
    }

    public function testCreatesCaseFoldedSearchValue(): void
    {
        $context = new OrthographyContext('nfc', 'uca_root', 'shs');

        $result = $this->service->createSearchValue('Secwepemctsin', $context);
        $this->assertSame('secwepemctsin', $result);
    }

    public function testHandlesConfiguredApostropheVariants(): void
    {
        $context = new OrthographyContext('shs_practical', 'shs_alphabetical', 'shs');

        $result = $this->service->normalizeStoredValue("k\u{2019}w", $context);
        $this->assertSame("k'w", $result);
    }

    public function testPreservesAuthoritativeSourceSpelling(): void
    {
        $context = new OrthographyContext('nfc', 'uca_root', 'shs');
        $value = 'tsíll';

        $this->assertSame('tsíll', $this->service->normalizeStoredValue($value, $context));
    }
}
