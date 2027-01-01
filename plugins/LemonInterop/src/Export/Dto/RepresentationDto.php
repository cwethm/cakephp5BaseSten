<?php
declare(strict_types=1);

namespace LemonInterop\Export\Dto;

final readonly class RepresentationDto
{
    public const WRITTEN = 'written';
    public const PHONETIC = 'phonetic';

    /**
     * Describe a written or phonetic form representation.
     */
    public function __construct(
        public string $kind,
        public string $value,
        public string $languageTag,
        public bool $preferred = false,
    ) {
    }
}
