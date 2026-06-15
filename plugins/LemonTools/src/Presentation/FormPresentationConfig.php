<?php
declare(strict_types=1);

namespace LemonTools\Presentation;

final readonly class FormPresentationConfig
{
    /**
     * @param list<\LemonTools\Presentation\FieldPresentationSpec> $fields
     * @param list<string> $allowedRefreshTargets
     */
    public function __construct(
        public string $key,
        public string $actionUrl,
        public string $method,
        public array $fields,
        public string $submitLabel = 'Save',
        public ?string $lockVersionField = 'lock_version',
        public array $allowedRefreshTargets = [],
        public ?string $validationSummaryTarget = null,
        public ?string $successFocusTarget = null,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'key' => $this->key,
            'actionUrl' => $this->actionUrl,
            'method' => $this->method,
            'fields' => array_map(
                static fn(FieldPresentationSpec $field): array => $field->toArray(),
                $this->fields,
            ),
            'submitLabel' => $this->submitLabel,
            'lockVersionField' => $this->lockVersionField,
            'allowedRefreshTargets' => $this->allowedRefreshTargets,
            'validationSummaryTarget' => $this->validationSummaryTarget,
            'successFocusTarget' => $this->successFocusTarget,
        ];
    }
}
