<?php
declare(strict_types=1);

namespace LemonInterop\Export\Dto;

final readonly class SenseDto
{
    /**
     * @param list<\LemonInterop\Export\Dto\DefinitionDto> $definitions
     * @param list<\LemonInterop\Export\Dto\UsageExampleDto> $examples
     * @param list<int> $categoryIds
     */
    public function __construct(
        public int $id,
        public array $definitions = [],
        public array $examples = [],
        public array $categoryIds = [],
        public ?int $order = null,
    ) {
    }
}
