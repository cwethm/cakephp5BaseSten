<?php
declare(strict_types=1);

namespace LemonInterop\Test\TestCase\Semantic;

use LemonInterop\Semantic\SemanticFieldDefinition;
use LemonInterop\Semantic\SemanticOption;
use LemonInterop\Semantic\SemanticValueKind;
use LemonInterop\Vocabulary\LexInfo;
use PHPUnit\Framework\TestCase;

class SemanticFieldDefinitionTest extends TestCase
{
    public function testCreatesImmutableUiNeutralDefinition(): void
    {
        $option = new SemanticOption(LexInfo::SINGULAR, 'Singular', null, false);

        $definition = new SemanticFieldDefinition(
            propertyUri: LexInfo::NUMBER,
            label: 'Grammatical number',
            description: 'The grammatical number represented by the form.',
            valueKind: SemanticValueKind::ONTOLOGY_TERM,
            required: false,
            repeatable: false,
            options: [$option],
        );

        self::assertSame(LexInfo::NUMBER, $definition->propertyUri);
        self::assertSame('Grammatical number', $definition->label);
        self::assertSame([$option], $definition->options);
    }

    public function testRejectsInvalidOptionTypes(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new SemanticFieldDefinition(
            propertyUri: LexInfo::NUMBER,
            label: 'Grammatical number',
            description: null,
            valueKind: SemanticValueKind::ONTOLOGY_TERM,
            required: false,
            repeatable: false,
            options: [new \stdClass()],
        );
    }
}
