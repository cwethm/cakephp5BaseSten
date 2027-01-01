<?php
declare(strict_types=1);

namespace LemonInterop\Export\Dto;

final readonly class DefinitionDto
{
    /**
     * @param string|null $typeProperty extra subproperty of skos:definition (e.g. sten:gloss); skos:definition is always emitted
     */
    public function __construct(
        public string $text,
        public string $languageTag,
        public ?string $typeProperty = null,
    ) {
    }
}
