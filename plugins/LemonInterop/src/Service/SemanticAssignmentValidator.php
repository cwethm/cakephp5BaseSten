<?php
declare(strict_types=1);

namespace LemonInterop\Service;

use LemonInterop\Contract\SemanticAssignmentValidatorInterface;
use LemonInterop\Contract\SemanticCatalogInterface;
use LemonInterop\Exception\UnsupportedSemanticPropertyException;
use LemonInterop\Semantic\SemanticAssignment;
use LemonInterop\Semantic\SemanticSeverity;
use LemonInterop\Semantic\SemanticValueKind;
use LemonInterop\Semantic\SemanticValidationIssue;
use LemonInterop\Semantic\SemanticValidationResult;

readonly class SemanticAssignmentValidator implements SemanticAssignmentValidatorInterface
{
    public function __construct(private SemanticCatalogInterface $catalog)
    {
    }

    public function validate(SemanticAssignment $assignment): SemanticValidationResult
    {
        $issues = [];

        try {
            $property = $this->catalog->getProperty($assignment->propertyUri);
        } catch (UnsupportedSemanticPropertyException) {
            $issues[] = $this->error(
                code: 'unsupported_property',
                message: sprintf('Semantic property "%s" is not supported.', $assignment->propertyUri),
                path: 'propertyUri',
                propertyUri: $assignment->propertyUri,
            );

            return new SemanticValidationResult($issues);
        }

        if (!$property->supportsDomain($assignment->targetClassUri)) {
            $issues[] = $this->error(
                code: 'invalid_domain',
                message: sprintf(
                    'Property "%s" cannot be assigned to class "%s".',
                    $assignment->propertyUri,
                    $assignment->targetClassUri,
                ),
                path: 'targetClassUri',
                propertyUri: $assignment->propertyUri,
            );
        }

        $termUri = $this->normalizedString($assignment->ontologyTermUri);
        $literalValue = $this->normalizedString($assignment->literalValue);
        $hasTerm = $termUri !== null;
        $hasLiteral = $literalValue !== null;

        if (!$hasTerm && !$hasLiteral) {
            $issues[] = $this->error(
                code: 'missing_value',
                message: 'A semantic assignment requires either ontologyTermUri or literalValue.',
                path: null,
                propertyUri: $assignment->propertyUri,
            );
        }

        if ($hasTerm && $hasLiteral) {
            $issues[] = $this->error(
                code: 'multiple_value_types',
                message: 'A semantic assignment cannot provide both ontologyTermUri and literalValue.',
                path: null,
                propertyUri: $assignment->propertyUri,
            );
        }

        if ($assignment->existingAssignmentCount > 0 && !$property->repeatable) {
            $issues[] = $this->error(
                code: 'non_repeatable_property',
                message: sprintf('Property "%s" is not repeatable.', $assignment->propertyUri),
                path: 'existingAssignmentCount',
                propertyUri: $assignment->propertyUri,
            );
        }

        if ($property->deprecated) {
            $issues[] = $this->warning(
                code: 'deprecated_property',
                message: sprintf('Property "%s" is deprecated.', $assignment->propertyUri),
                path: 'propertyUri',
                propertyUri: $assignment->propertyUri,
            );
        }

        if ($property->valueKind === SemanticValueKind::ONTOLOGY_TERM) {
            if ($hasLiteral) {
                $issues[] = $this->error(
                    code: 'invalid_value_type',
                    message: sprintf('Property "%s" expects an ontology term URI.', $assignment->propertyUri),
                    path: 'literalValue',
                    propertyUri: $assignment->propertyUri,
                );
            }

            if ($hasTerm) {
                $option = $property->findOption($termUri);
                if ($option === null) {
                    $issues[] = $this->error(
                        code: 'invalid_controlled_value',
                        message: sprintf(
                            'Value "%s" is not allowed for property "%s".',
                            $termUri,
                            $assignment->propertyUri,
                        ),
                        path: 'ontologyTermUri',
                        propertyUri: $assignment->propertyUri,
                        valueUri: $termUri,
                    );
                } elseif ($option->deprecated) {
                    $issues[] = $this->warning(
                        code: 'deprecated_value',
                        message: sprintf(
                            'Value "%s" for property "%s" is deprecated.',
                            $termUri,
                            $assignment->propertyUri,
                        ),
                        path: 'ontologyTermUri',
                        propertyUri: $assignment->propertyUri,
                        valueUri: $termUri,
                    );
                }
            }
        } elseif ($hasTerm) {
            $issues[] = $this->error(
                code: 'invalid_value_type',
                message: sprintf('Property "%s" does not accept ontology term URI values.', $assignment->propertyUri),
                path: 'ontologyTermUri',
                propertyUri: $assignment->propertyUri,
                valueUri: $termUri,
            );
        }

        return new SemanticValidationResult($issues);
    }

    private function normalizedString(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }

    private function error(
        string $code,
        string $message,
        ?string $path,
        ?string $propertyUri = null,
        ?string $valueUri = null,
    ): SemanticValidationIssue {
        return new SemanticValidationIssue(
            code: $code,
            severity: SemanticSeverity::ERROR,
            message: $message,
            path: $path,
            propertyUri: $propertyUri,
            valueUri: $valueUri,
        );
    }

    private function warning(
        string $code,
        string $message,
        ?string $path,
        ?string $propertyUri = null,
        ?string $valueUri = null,
    ): SemanticValidationIssue {
        return new SemanticValidationIssue(
            code: $code,
            severity: SemanticSeverity::WARNING,
            message: $message,
            path: $path,
            propertyUri: $propertyUri,
            valueUri: $valueUri,
        );
    }
}
