<?php
declare(strict_types=1);

namespace LemonTools\Presentation;

final readonly class FragmentSpec
{
    /**
     * __construct method.
     */
    public function __construct(
        public string $key,
        public string $target,
        public string $mode,
        public string $html,
    ) {
        if (trim($this->key) === '' || trim($this->target) === '' || trim($this->mode) === '') {
            throw new \InvalidArgumentException('FragmentSpec key, target, and mode must be non-empty strings.');
        }
    }

    /**
     * @return array<string, string>
     */
    public function toArray(): array
    {
        return [
            'key' => $this->key,
            'target' => $this->target,
            'mode' => $this->mode,
            'html' => $this->html,
        ];
    }
}
