<?php
declare(strict_types=1);

namespace LemonInterop\Export\Dto;

final readonly class LexicalRelationDto
{
    /**
     * Describe a directed relation between two lexical entries.
     */
    public function __construct(
        public int $id,
        public int $sourceEntryId,
        public int $targetEntryId,
        public ?string $category = null,
        public ?string $note = null,
    ) {
    }
}
