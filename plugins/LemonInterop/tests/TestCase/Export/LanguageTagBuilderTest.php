<?php
declare(strict_types=1);

namespace LemonInterop\Test\TestCase\Export;

use LemonInterop\Export\ExportConfig;
use LemonInterop\Export\LanguageTagBuilder;
use PHPUnit\Framework\TestCase;

class LanguageTagBuilderTest extends TestCase
{
    private LanguageTagBuilder $tags;

    protected function setUp(): void
    {
        $this->tags = new LanguageTagBuilder(ExportConfig::fromFile(__DIR__ . '/../../../config/ontolex_export.php'));
    }

    public function testBuildsTagsFromLanguageVarietyAndKind(): void
    {
        self::assertSame('shs', $this->tags->build('shs'));
        self::assertSame('shs-x-eastern', $this->tags->build('shs', 'eastern'));
        self::assertSame('shs-fonipa', $this->tags->build('shs', null, true));
        self::assertSame('shs-fonipa-x-northern', $this->tags->build('shs', 'northern', true));
    }

    public function testRefusesMissingLanguagesAndUnknownVarieties(): void
    {
        self::assertNull($this->tags->build(null));
        self::assertNull($this->tags->build(''));
        self::assertNull($this->tags->build('shs', 'southern'));
    }

    public function testValidatesBcp47(): void
    {
        self::assertTrue(LanguageTagBuilder::isValid('en'));
        self::assertTrue(LanguageTagBuilder::isValid('shs-fonipa-x-eastern'));
        // Private-use subtags are at most 8 characters: the tag used in the first mapping draft was invalid.
        self::assertFalse(LanguageTagBuilder::isValid('shs-x-ortho-practical'));
        self::assertFalse(LanguageTagBuilder::isValid('@secw-e'));
        self::assertFalse(LanguageTagBuilder::isValid('shs_eastern'));
    }
}
