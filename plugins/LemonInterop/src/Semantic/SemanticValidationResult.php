<?php
declare(strict_types=1);

namespace LemonInterop\Semantic;

use InvalidArgumentException;

readonly class SemanticValidationResult
{
    /**
     * @param list<SemanticValidationIssue> $issues
     */
    public function __construct(
        public array $issues,
    ) {
        foreach ($this->issues as $issue) {
            if (!$issue instanceof SemanticValidationIssue) {
                throw new InvalidArgumentException('Semantic validation result issues must contain SemanticValidationIssue instances.');
            }
        }
    }

    public function isValid(): bool
    {
        return !$this->hasErrors();
    }

    public function hasErrors(): bool
    {
        return $this->errors() !== [];
    }

    public function hasWarnings(): bool
    {
        return $this->warnings() !== [];
    }

    /**
     * @return list<SemanticValidationIssue>
     */
    public function errors(): array
    {
        return array_values(array_filter(
            $this->issues,
            static fn (SemanticValidationIssue $issue): bool => $issue->severity === SemanticSeverity::ERROR,
        ));
    }

    /**
     * @return list<SemanticValidationIssue>
     */
    public function warnings(): array
    {
        return array_values(array_filter(
            $this->issues,
            static fn (SemanticValidationIssue $issue): bool => $issue->severity === SemanticSeverity::WARNING,
        ));
    }
}
