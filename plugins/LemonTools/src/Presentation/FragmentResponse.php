<?php
declare(strict_types=1);

namespace LemonTools\Presentation;

final readonly class FragmentResponse
{
    /**
     * @param list<\LemonTools\Presentation\FragmentSpec> $fragments
     * @param array<string, mixed> $resource
     * @param array{closeModal: bool, focusTarget: string|null} $state
     * @param array<string, list<string>> $errors
     * @param list<array<string, string|null>> $warnings
     */
    public function __construct(
        public bool $success,
        public string $kind,
        public string $message,
        public array $resource = [],
        public array $fragments = [],
        public array $state = ['closeModal' => false, 'focusTarget' => null],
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
            'success' => $this->success,
            'kind' => $this->kind,
            'message' => $this->message,
            'resource' => $this->resource,
            'fragments' => array_map(
                static fn(FragmentSpec $item): array => $item->toArray(),
                $this->fragments,
            ),
            'state' => $this->state,
            'errors' => $this->errors,
            'warnings' => $this->warnings,
        ];
    }
}
