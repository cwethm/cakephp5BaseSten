<?php
declare(strict_types=1);

namespace LemonInterop\Semantic;

use InvalidArgumentException;

readonly class SemanticFieldDefinition
{
    /**
     * @param list<SemanticOption> $options
     */
    public function __construct(
        public string $propertyUri,
        public string $label,
        public ?string $description,
        public SemanticValueKind $valueKind,
        public bool $required,
        public bool $repeatable,
        public array $options,
    ) {
        if (trim($this->propertyUri) === '') {
            throw new InvalidArgumentException('Semantic field definition propertyUri must not be empty.');
        }
        if (trim($this->label) === '') {
            throw new InvalidArgumentException('Semantic field definition label must not be empty.');
        }
        foreach ($this->options as $option) {
            if (!$option instanceof SemanticOption) {
                throw new InvalidArgumentException('Semantic field definition options must contain SemanticOption instances.');
            }
        }
    }
}
