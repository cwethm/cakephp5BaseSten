<?php
declare(strict_types=1);

namespace LemonInterop\Semantic;

use InvalidArgumentException;

readonly class SemanticFieldContext
{
    public function __construct(
        public string $rdfClassUri,
        public string $propertyUri,
        public ?string $existingValueUri,
    ) {
        if (trim($this->rdfClassUri) === '') {
            throw new InvalidArgumentException('Semantic field context rdfClassUri must not be empty.');
        }
        if (trim($this->propertyUri) === '') {
            throw new InvalidArgumentException('Semantic field context propertyUri must not be empty.');
        }
    }
}
