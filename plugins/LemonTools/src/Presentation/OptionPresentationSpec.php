<?php
declare(strict_types=1);

namespace LemonTools\Presentation;

final readonly class OptionPresentationSpec
{
    /**
     * @param array<string, mixed> $attributes
     */
    public function __construct(
        public string|int $value,
        public string $label,
        public ?string $description = null,
        public bool $disabled = false,
        public bool $deprecated = false,
        public array $attributes = [],
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'value' => $this->value,
            'label' => $this->label,
            'description' => $this->description,
            'disabled' => $this->disabled,
            'deprecated' => $this->deprecated,
            'attributes' => $this->attributes,
        ];
    }
}
