<?php
declare(strict_types=1);

namespace LemonInterop\Test\TestCase\Semantic;

use LemonInterop\Semantic\SemanticOption;
use LemonInterop\Semantic\SemanticProperty;
use LemonInterop\Semantic\SemanticPropertyKind;
use LemonInterop\Semantic\SemanticValueKind;
use LemonInterop\Vocabulary\LexInfo;
use LemonInterop\Vocabulary\Ontolex;
use PHPUnit\Framework\TestCase;

class SemanticPropertyTest extends TestCase
{
    public function testOntolexNamespaceIsCurrentAndNotObsolete(): void
    {
        self::assertSame('http://www.w3.org/ns/lemon/ontolex#', Ontolex::NAMESPACE_URI);
        self::assertNotSame('http://lemon-model.net/lemon#', Ontolex::NAMESPACE_URI);
    }

    public function testSupportsDomainAndOptionLookup(): void
    {
        $singular = new SemanticOption(LexInfo::SINGULAR, 'Singular', null, false);
        $plural = new SemanticOption(LexInfo::PLURAL, 'Plural', null, false);

        $property = new SemanticProperty(
            uri: LexInfo::NUMBER,
            label: 'Grammatical number',
            description: null,
            kind: SemanticPropertyKind::OBJECT_PROPERTY,
            domainClassUris: [Ontolex::FORM],
            options: [$singular, $plural],
            valueKind: SemanticValueKind::ONTOLOGY_TERM,
            required: false,
            repeatable: false,
            deprecated: false,
        );

        self::assertTrue($property->supportsDomain(Ontolex::FORM));
        self::assertFalse($property->supportsDomain(Ontolex::LEXICAL_ENTRY));
        self::assertSame($plural, $property->findOption(LexInfo::PLURAL));
        self::assertNull($property->findOption('https://example.org/unknown'));
        self::assertTrue($property->allowsOption(LexInfo::SINGULAR));
        self::assertFalse($property->allowsOption('https://example.org/unknown'));
    }

    public function testRequiresAtLeastOneDomain(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new SemanticProperty(
            uri: LexInfo::NUMBER,
            label: 'Grammatical number',
            description: null,
            kind: SemanticPropertyKind::OBJECT_PROPERTY,
            domainClassUris: [],
            options: [],
            valueKind: SemanticValueKind::ONTOLOGY_TERM,
            required: false,
            repeatable: false,
            deprecated: false,
        );
    }
}
