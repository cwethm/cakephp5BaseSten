<?php
declare(strict_types=1);

namespace LemonInterop\Test\TestCase\Semantic;

use LemonInterop\Semantic\SemanticSeverity;
use LemonInterop\Semantic\SemanticValidationIssue;
use LemonInterop\Semantic\SemanticValidationResult;
use PHPUnit\Framework\TestCase;

class SemanticValidationResultTest extends TestCase
{
    public function testWarningsDoNotInvalidateResult(): void
    {
        $result = new SemanticValidationResult([
            new SemanticValidationIssue(
                code: 'deprecated_value',
                severity: SemanticSeverity::WARNING,
                message: 'Deprecated value.',
                path: 'ontologyTermUri',
                propertyUri: 'https://example.org/property',
                valueUri: 'https://example.org/value',
            ),
        ]);

        self::assertTrue($result->isValid());
        self::assertFalse($result->hasErrors());
        self::assertTrue($result->hasWarnings());
        self::assertCount(0, $result->errors());
        self::assertCount(1, $result->warnings());
    }

    public function testErrorInvalidatesResult(): void
    {
        $result = new SemanticValidationResult([
            new SemanticValidationIssue(
                code: 'missing_value',
                severity: SemanticSeverity::ERROR,
                message: 'Missing value.',
                path: null,
                propertyUri: 'https://example.org/property',
                valueUri: null,
            ),
        ]);

        self::assertFalse($result->isValid());
        self::assertTrue($result->hasErrors());
        self::assertCount(1, $result->errors());
    }
}
