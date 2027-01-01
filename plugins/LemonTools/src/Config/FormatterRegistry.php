<?php
declare(strict_types=1);

namespace LemonTools\Config;

use InvalidArgumentException;

final class FormatterRegistry
{
    /** @var array<string,array{callable:callable,safeHtml:bool}> */
    private array $formatters;

    /**
     * @param array<string,array{callable:callable,safeHtml?:bool}> $formatters
     */
    public function __construct(array $formatters = [])
    {
        $this->formatters = $this->defaultRegistry();
        foreach ($formatters as $name => $definition) {
            $this->register($name, $definition['callable'], $definition['safeHtml'] ?? false);
        }
    }

    public function has(string $name): bool
    {
        return isset($this->formatters[$name]);
    }

    public function isSafeHtml(string $name): bool
    {
        return $this->formatters[$name]['safeHtml'] ?? false;
    }

    public function register(string $name, callable $formatter, bool $safeHtml = false): void
    {
        $this->formatters[$name] = [
            'callable' => $formatter,
            'safeHtml' => $safeHtml,
        ];
    }

    /**
     * @return list<string>
     */
    public function list(): array
    {
        return array_keys($this->formatters);
    }

    public function format(string $name, mixed $value, array $options = [], mixed $entity = null): mixed
    {
        if (!$this->has($name)) {
            throw new InvalidArgumentException(sprintf('Unknown formatter "%s".', $name));
        }

        return ($this->formatters[$name]['callable'])($value, $options, $entity);
    }

    /**
     * @return array<string,array{callable:callable,safeHtml:bool}>
     */
    private function defaultRegistry(): array
    {
        return [
            'date' => [
                'callable' => static function (mixed $value, array $options): string {
                    if ($value === null || $value === '') {
                        return '';
                    }
                    $format = (string)($options['format'] ?? 'Y-m-d');
                    if ($value instanceof \DateTimeInterface) {
                        return $value->format($format);
                    }
                    $timestamp = strtotime((string)$value);
                    return $timestamp === false ? '' : date($format, $timestamp);
                },
                'safeHtml' => false,
            ],
            'boolean' => [
                'callable' => static function (mixed $value): string {
                    return $value ? 'Yes' : 'No';
                },
                'safeHtml' => false,
            ],
            'badge' => [
                'callable' => static function (mixed $value): string {
                    return (string)$value;
                },
                'safeHtml' => false,
            ],
            'truncate' => [
                'callable' => static function (mixed $value, array $options): string {
                    $raw = (string)$value;
                    $length = (int)($options['length'] ?? 80);
                    if (mb_strlen($raw) <= $length) {
                        return $raw;
                    }
                    return mb_substr($raw, 0, $length) . '...';
                },
                'safeHtml' => false,
            ],
        ];
    }
}
