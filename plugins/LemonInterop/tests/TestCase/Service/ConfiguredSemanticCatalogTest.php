<?php
declare(strict_types=1);

namespace LemonInterop\Test\TestCase\Service;

use LemonInterop\Exception\InvalidSemanticCatalogException;
use LemonInterop\Exception\UnsupportedSemanticPropertyException;
use LemonInterop\Service\ConfiguredSemanticCatalog;
use LemonInterop\Semantic\SemanticPropertyKind;
use LemonInterop\Semantic\SemanticValueKind;
use LemonInterop\Vocabulary\LexInfo;
use PHPUnit\Framework\TestCase;

class ConfiguredSemanticCatalogTest extends TestCase
{
    public function testLoadsCuratedPropertiesFromConfig(): void
    {
        $config = require __DIR__ . '/../../../config/semantic_catalog.php';
        $catalog = new ConfiguredSemanticCatalog($config);

        self::assertTrue($catalog->supportsProperty(LexInfo::NUMBER));
        $property = $catalog->getProperty(LexInfo::NUMBER);
        self::assertSame(SemanticPropertyKind::OBJECT_PROPERTY, $property->kind);
        self::assertSame(SemanticValueKind::ONTOLOGY_TERM, $property->valueKind);
        self::assertSame([
            LexInfo::SINGULAR,
            LexInfo::PLURAL,
            LexInfo::DUAL,
        ], array_map(static fn ($option): string => $option->uri, $catalog->getAllowedValues(LexInfo::NUMBER)));
    }

    public function testUnsupportedPropertyThrowsExpectedException(): void
    {
        $config = require __DIR__ . '/../../../config/semantic_catalog.php';
        $catalog = new ConfiguredSemanticCatalog($config);

        $this->expectException(UnsupportedSemanticPropertyException::class);
        $catalog->getProperty('https://example.org/unknown');
    }

    public function testInvalidConfigurationIsRejected(): void
    {
        $invalid = [
            'properties' => [
                [
                    'uri' => LexInfo::NUMBER,
                    'label' => 'Grammatical number',
                    'description' => null,
                    'kind' => 'object_property',
                    'value_kind' => 'ontology_term',
                    'domains' => [],
                    'options' => [],
                    'required' => false,
                    'repeatable' => false,
                    'deprecated' => false,
                ],
            ],
        ];

        $this->expectException(InvalidSemanticCatalogException::class);
        new ConfiguredSemanticCatalog($invalid);
    }
}
