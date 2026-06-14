<?php
declare(strict_types=1);

namespace LemonInterop\Test\TestCase\Service;

use LemonInterop\Semantic\SemanticAssignment;
use LemonInterop\Semantic\SemanticSeverity;
use LemonInterop\Service\ConfiguredSemanticCatalog;
use LemonInterop\Service\SemanticAssignmentValidator;
use LemonInterop\Vocabulary\LexInfo;
use LemonInterop\Vocabulary\Ontolex;
use PHPUnit\Framework\TestCase;

class SemanticAssignmentValidatorTest extends TestCase
{
    public function testReturnsUnsupportedPropertyError(): void
    {
        $validator = $this->validator();

        $result = $validator->validate(new SemanticAssignment(
            targetClassUri: Ontolex::FORM,
            propertyUri: 'https://example.org/unknown',
            ontologyTermUri: LexInfo::SINGULAR,
            literalValue: null,
            languageTag: null,
            datatypeUri: null,
            existingAssignmentCount: 0,
        ));

        self::assertFalse($result->isValid());
        self::assertSame('unsupported_property', $result->errors()[0]->code);
        self::assertSame('propertyUri', $result->errors()[0]->path);
    }

    public function testReturnsExpectedErrorsForInvalidAssignmentShape(): void
    {
        $validator = $this->validator();

        $result = $validator->validate(new SemanticAssignment(
            targetClassUri: Ontolex::LEXICAL_ENTRY,
            propertyUri: LexInfo::NUMBER,
            ontologyTermUri: 'https://example.org/not-allowed',
            literalValue: 'literal',
            languageTag: null,
            datatypeUri: null,
            existingAssignmentCount: 1,
        ));

        $codes = array_map(static fn ($issue): string => $issue->code, $result->issues);

        self::assertContains('invalid_domain', $codes);
        self::assertContains('multiple_value_types', $codes);
        self::assertContains('invalid_value_type', $codes);
        self::assertContains('invalid_controlled_value', $codes);
        self::assertContains('non_repeatable_property', $codes);
    }

    public function testReturnsMissingValueErrorForEmptyLiteralAndNoTerm(): void
    {
        $validator = $this->validator();

        $result = $validator->validate(new SemanticAssignment(
            targetClassUri: Ontolex::FORM,
            propertyUri: LexInfo::NUMBER,
            ontologyTermUri: null,
            literalValue: '   ',
            languageTag: null,
            datatypeUri: null,
            existingAssignmentCount: 0,
        ));

        self::assertSame('missing_value', $result->errors()[0]->code);
    }

    public function testAcceptsPluralNumberForFormDomain(): void
    {
        $validator = $this->validator();

        $result = $validator->validate(new SemanticAssignment(
            targetClassUri: Ontolex::FORM,
            propertyUri: LexInfo::NUMBER,
            ontologyTermUri: LexInfo::PLURAL,
            literalValue: null,
            languageTag: null,
            datatypeUri: null,
            existingAssignmentCount: 0,
        ));

        self::assertTrue($result->isValid());
        self::assertCount(0, $result->errors());
    }

    public function testRejectsNounForFormNumberProperty(): void
    {
        $validator = $this->validator();

        $result = $validator->validate(new SemanticAssignment(
            targetClassUri: Ontolex::FORM,
            propertyUri: LexInfo::NUMBER,
            ontologyTermUri: LexInfo::NOUN,
            literalValue: null,
            languageTag: null,
            datatypeUri: null,
            existingAssignmentCount: 0,
        ));

        self::assertFalse($result->isValid());
        self::assertSame(['invalid_controlled_value'], array_map(static fn ($issue): string => $issue->code, $result->errors()));
    }

    public function testRejectsDuplicateNonRepeatableFormNumberProperty(): void
    {
        $validator = $this->validator();

        $result = $validator->validate(new SemanticAssignment(
            targetClassUri: Ontolex::FORM,
            propertyUri: LexInfo::NUMBER,
            ontologyTermUri: LexInfo::PLURAL,
            literalValue: null,
            languageTag: null,
            datatypeUri: null,
            existingAssignmentCount: 1,
        ));

        self::assertFalse($result->isValid());
        self::assertSame(['non_repeatable_property'], array_map(static fn ($issue): string => $issue->code, $result->errors()));
    }

    public function testRejectsTermAndLiteralTogether(): void
    {
        $validator = $this->validator();

        $result = $validator->validate(new SemanticAssignment(
            targetClassUri: Ontolex::FORM,
            propertyUri: LexInfo::NUMBER,
            ontologyTermUri: LexInfo::PLURAL,
            literalValue: 'plural',
            languageTag: null,
            datatypeUri: null,
            existingAssignmentCount: 0,
        ));

        self::assertContains('multiple_value_types', array_map(static fn ($issue): string => $issue->code, $result->errors()));
    }

    public function testReturnsDeprecatedWarningsWithoutInvalidatingWhenNoErrors(): void
    {
        $catalog = new ConfiguredSemanticCatalog([
            'properties' => [
                [
                    'uri' => LexInfo::NUMBER,
                    'label' => 'Grammatical number',
                    'description' => null,
                    'kind' => 'object_property',
                    'value_kind' => 'ontology_term',
                    'domains' => [Ontolex::FORM],
                    'options' => [
                        ['uri' => LexInfo::SINGULAR, 'label' => 'Singular', 'description' => null, 'deprecated' => true],
                    ],
                    'required' => false,
                    'repeatable' => false,
                    'deprecated' => true,
                ],
            ],
        ]);
        $validator = new SemanticAssignmentValidator($catalog);

        $result = $validator->validate(new SemanticAssignment(
            targetClassUri: Ontolex::FORM,
            propertyUri: LexInfo::NUMBER,
            ontologyTermUri: LexInfo::SINGULAR,
            literalValue: null,
            languageTag: null,
            datatypeUri: null,
            existingAssignmentCount: 0,
        ));

        self::assertTrue($result->isValid());
        self::assertTrue($result->hasWarnings());
        self::assertCount(0, $result->errors());
        self::assertSame([
            'deprecated_property',
            'deprecated_value',
        ], array_map(static fn ($issue): string => $issue->code, $result->warnings()));
        self::assertSame([
            SemanticSeverity::WARNING,
            SemanticSeverity::WARNING,
        ], array_map(static fn ($issue): SemanticSeverity => $issue->severity, $result->warnings()));
    }

    private function validator(): SemanticAssignmentValidator
    {
        return new SemanticAssignmentValidator(
            new ConfiguredSemanticCatalog(require __DIR__ . '/../../../config/semantic_catalog.php'),
        );
    }
}
