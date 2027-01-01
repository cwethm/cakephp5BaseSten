<?php
declare(strict_types=1);

namespace LemonInterop\Semantic;

use InvalidArgumentException;

readonly class SemanticAssignment
{
    public function __construct(
        public string $targetClassUri,
        public string $propertyUri,
        public ?string $ontologyTermUri,
        public ?string $literalValue,
        public ?string $languageTag,
        public ?string $datatypeUri,
        public int $existingAssignmentCount,
    ) {
        if (trim($this->targetClassUri) === '') {
            throw new InvalidArgumentException('Semantic assignment targetClassUri must not be empty.');
        }
        if (trim($this->propertyUri) === '') {
            throw new InvalidArgumentException('Semantic assignment propertyUri must not be empty.');
        }
        if ($this->existingAssignmentCount < 0) {
            throw new InvalidArgumentException('Semantic assignment existingAssignmentCount must be zero or greater.');
        }
    }
}
