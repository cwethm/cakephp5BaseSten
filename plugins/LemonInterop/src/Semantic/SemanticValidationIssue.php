<?php
declare(strict_types=1);

namespace LemonInterop\Semantic;

use InvalidArgumentException;

readonly class SemanticValidationIssue
{
    public function __construct(
        public string $code,
        public SemanticSeverity $severity,
        public string $message,
        public ?string $path,
        public ?string $propertyUri,
        public ?string $valueUri,
    ) {
        if (trim($this->code) === '') {
            throw new InvalidArgumentException('Semantic validation issue code must not be empty.');
        }
        if (trim($this->message) === '') {
            throw new InvalidArgumentException('Semantic validation issue message must not be empty.');
        }
    }
}
