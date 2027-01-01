<?php
declare(strict_types=1);

namespace LemonTools\Presentation;

final readonly class ActionPresentationSpec
{
    /**
     * @param list<string> $allowedTargets
     */
    public function __construct(
        public string $key,
        public string $label,
        public string $url,
        public string $method = 'GET',
        public string $mode = 'replace',
        public array $allowedTargets = [],
        public ?string $fallbackUrl = null,
        public ?string $confirmationText = null,
        public bool $visible = true,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'key' => $this->key,
            'label' => $this->label,
            'url' => $this->url,
            'method' => $this->method,
            'mode' => $this->mode,
            'allowedTargets' => $this->allowedTargets,
            'fallbackUrl' => $this->fallbackUrl,
            'confirmationText' => $this->confirmationText,
            'visible' => $this->visible,
        ];
    }
}
