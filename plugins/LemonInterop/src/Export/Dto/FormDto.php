<?php
declare(strict_types=1);

namespace LemonInterop\Export\Dto;

final readonly class FormDto
{
    /**
     * @param list<\LemonInterop\Export\Dto\RepresentationDto> $representations
     * @param array<string, string> $features property IRI => value IRI (e.g. lexinfo:number => lexinfo:plural)
     */
    public function __construct(
        public int $id,
        public array $representations,
        public array $features = [],
        public ?int $order = null,
    ) {
    }
}
