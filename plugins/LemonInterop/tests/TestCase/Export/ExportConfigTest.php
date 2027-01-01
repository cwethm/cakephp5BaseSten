<?php
declare(strict_types=1);

namespace LemonInterop\Test\TestCase\Export;

use LemonInterop\Export\ExportConfig;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ExportConfigTest extends TestCase
{
    private const CONFIG = __DIR__ . '/../../../config/ontolex_export.php';

    public function testConfigFileCanBeLoadedTwice(): void
    {
        // Regression: top-level const declarations broke a second load.
        $first = ExportConfig::fromFile(self::CONFIG);
        $second = ExportConfig::fromFile(self::CONFIG);

        self::assertSame($first->baseUri(), $second->baseUri());
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function codes(): array
    {
        return [
            'legacy suffix' => ['VerbPOS', 'verb'],
            'empty legacy' => ['POS', ''],
            'trailing dot' => ['adv.POS', 'adv'],
            'live underscores' => ['measure_word_or_classifier', 'measure word or classifier'],
            'case and space' => [' NounPOS ', 'noun'],
        ];
    }

    #[DataProvider('codes')]
    public function testNormalisesLegacyAndLiveCodes(string $raw, string $expected): void
    {
        self::assertSame($expected, ExportConfig::normaliseCode($raw));
    }

    public function testLegacyAndLiveCodesResolveToTheSameEntries(): void
    {
        $config = ExportConfig::fromFile(self::CONFIG);

        self::assertTrue($config->entryType('0')['skip'] ?? null);
        self::assertTrue($config->entryType('unspecified')['skip'] ?? null);
        self::assertSame($config->partOfSpeech('VerbPOS'), $config->partOfSpeech('verb'));
        self::assertNull($config->partOfSpeech('POS'));
        self::assertSame(['uri' => null], $config->partOfSpeech('NULLPOS'));
        self::assertSame(['uri' => null], $config->partOfSpeech('?POS'));
        self::assertSame(['uri' => null], $config->partOfSpeech('!POS'));
        self::assertSame(['uri' => null], $config->partOfSpeech('nat'));
    }

    public function testUsesTheW3cSkosNamespace(): void
    {
        self::assertStringNotContainsString('2004/02/skos#', (string)file_get_contents(self::CONFIG));
    }
}
