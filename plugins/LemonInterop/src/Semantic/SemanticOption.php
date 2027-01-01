<?php
declare(strict_types=1);

namespace LemonInterop\Semantic;

use InvalidArgumentException;

readonly class SemanticOption
{
    public function __construct(
        public string $uri,
        public string $label,
        public ?string $description,
        public bool $deprecated,
    ) {
        if (trim($this->uri) === '') {
            throw new InvalidArgumentException('Semantic option URI must not be empty.');
        }
        if (trim($this->label) === '') {
            throw new InvalidArgumentException('Semantic option label must not be empty.');
        }
    }
}
