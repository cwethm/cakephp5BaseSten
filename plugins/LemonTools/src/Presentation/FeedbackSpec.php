<?php
declare(strict_types=1);

namespace LemonTools\Presentation;

final readonly class FeedbackSpec
{
    /**
     * @param array<string, mixed> $meta
     */
    public function __construct(
        public string $kind,
        public string $message,
        public ?string $field = null,
        public ?string $code = null,
        public array $meta = [],
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'kind' => $this->kind,
            'message' => $this->message,
            'field' => $this->field,
            'code' => $this->code,
            'meta' => $this->meta,
        ];
    }
}
