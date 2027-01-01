<?php
declare(strict_types=1);

namespace LemonInterop\Export\Dto;

final readonly class UsageExampleDto
{
    /**
     * @param list<\LemonInterop\Export\Term\Literal> $values example text and translations, language-tagged
     */
    public function __construct(
        public int $id,
        public array $values,
        public ?int $order = null,
    ) {
    }
}
