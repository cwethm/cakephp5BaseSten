<?php
declare(strict_types=1);

namespace LemonInterop\Test\TestCase\Service;

use LemonInterop\Exception\SemanticCatalogException;
use LemonInterop\Semantic\SemanticFieldContext;
use LemonInterop\Service\ConfiguredSemanticCatalog;
use LemonInterop\Service\SemanticFieldDefinitionProvider;
use LemonInterop\Vocabulary\LexInfo;
use LemonInterop\Vocabulary\Ontolex;
use PHPUnit\Framework\TestCase;

class SemanticFieldDefinitionProviderTest extends TestCase
{
    public function testReturnsDefinitionForSupportedDomain(): void
    {
        $catalog = new ConfiguredSemanticCatalog(require __DIR__ . '/../../../config/semantic_catalog.php');
        $provider = new SemanticFieldDefinitionProvider($catalog);

        $definition = $provider->getDefinition(new SemanticFieldContext(
            rdfClassUri: Ontolex::FORM,
            propertyUri: LexInfo::NUMBER,
            existingValueUri: null,
        ));

        self::assertSame(LexInfo::NUMBER, $definition->propertyUri);
        self::assertSame([
            LexInfo::SINGULAR,
            LexInfo::PLURAL,
            LexInfo::DUAL,
        ], array_map(static fn ($option): string => $option->uri, $definition->options));
    }

    public function testThrowsForInvalidDomain(): void
    {
        $catalog = new ConfiguredSemanticCatalog(require __DIR__ . '/../../../config/semantic_catalog.php');
        $provider = new SemanticFieldDefinitionProvider($catalog);

        $this->expectException(SemanticCatalogException::class);
        $provider->getDefinition(new SemanticFieldContext(
            rdfClassUri: Ontolex::LEXICAL_ENTRY,
            propertyUri: LexInfo::NUMBER,
            existingValueUri: null,
        ));
    }

    public function testRetainsDeprecatedExistingValue(): void
    {
        $config = [
            'properties' => [
                [
                    'uri' => LexInfo::NUMBER,
                    'label' => 'Grammatical number',
                    'description' => null,
                    'kind' => 'object_property',
                    'value_kind' => 'ontology_term',
                    'domains' => [Ontolex::FORM],
                    'options' => [
                        ['uri' => LexInfo::SINGULAR, 'label' => 'Singular', 'description' => null, 'deprecated' => false],
                        ['uri' => LexInfo::DUAL, 'label' => 'Dual', 'description' => null, 'deprecated' => true],
                    ],
                    'required' => false,
                    'repeatable' => false,
                    'deprecated' => false,
                ],
            ],
        ];
        $provider = new SemanticFieldDefinitionProvider(new ConfiguredSemanticCatalog($config));

        $definition = $provider->getDefinition(new SemanticFieldContext(
            rdfClassUri: Ontolex::FORM,
            propertyUri: LexInfo::NUMBER,
            existingValueUri: LexInfo::DUAL,
        ));

        self::assertSame([LexInfo::SINGULAR, LexInfo::DUAL], array_map(static fn ($option): string => $option->uri, $definition->options));
    }
}
