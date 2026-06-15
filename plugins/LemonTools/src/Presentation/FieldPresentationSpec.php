<?php
declare(strict_types=1);

namespace LemonTools\Presentation;

final readonly class FieldPresentationSpec
{
    /**
     * @param list<\LemonTools\Presentation\OptionPresentationSpec> $options
     * @param array<string, mixed> $attributes
     * @param array<string, mixed> $errors
     * @param array<string, mixed> $warnings
     */
    public function __construct(
        public string $path,
        public string $widget,
        public string $label,
        public mixed $value = null,
        public array $options = [],
        public bool $required = false,
        public bool $disabled = false,
        public bool $readonly = false,
        public bool $submitEmptyCollection = false,
        public array $attributes = [],
        public array $errors = [],
        public array $warnings = [],
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'path' => $this->path,
            'widget' => $this->widget,
            'label' => $this->label,
            'value' => $this->value,
            'options' => array_map(
                static fn(OptionPresentationSpec $option): array => $option->toArray(),
                $this->options,
            ),
            'required' => $this->required,
            'disabled' => $this->disabled,
            'readonly' => $this->readonly,
            'submitEmptyCollection' => $this->submitEmptyCollection,
            'attributes' => $this->attributes,
            'errors' => $this->errors,
            'warnings' => $this->warnings,
        ];
    }
}
