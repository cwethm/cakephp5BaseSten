<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Service;

use LemonInterop\Contract\SemanticAssignmentValidatorInterface;
use LemonInterop\Semantic\SemanticAssignment;
use LemonInterop\Semantic\SemanticSeverity;
use LemonInterop\Semantic\SemanticValidationIssue;
use LemonInterop\Semantic\SemanticValidationResult;

class DeprecatedWarningsOnlyValidator implements SemanticAssignmentValidatorInterface
{
    public function validate(SemanticAssignment $assignment): SemanticValidationResult
    {
        return new SemanticValidationResult([
            new SemanticValidationIssue(
                code: 'deprecated_property',
                severity: SemanticSeverity::WARNING,
                message: 'This property is deprecated.',
                path: 'propertyUri',
                propertyUri: (string)$assignment->propertyUri,
                valueUri: null,
            ),
            new SemanticValidationIssue(
                code: 'deprecated_value',
                severity: SemanticSeverity::WARNING,
                message: 'This value is deprecated.',
                path: 'ontologyTermUri',
                propertyUri: (string)$assignment->propertyUri,
                valueUri: $assignment->ontologyTermUri,
            ),
        ]);
    }
}
