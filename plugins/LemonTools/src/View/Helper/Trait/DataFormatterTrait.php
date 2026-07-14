<?php
declare(strict_types=1);

namespace LemonTools\View\Helper\Trait;

trait DataFormatterTrait
{
    public function formatValue(mixed $value, array $column, mixed $item = null): string
    {
        $formatter = $column['formatter'] ?? null;
        $options = $column['options'] ?? [];

        if ($value === null && $item !== null && isset($column['field']) && isset($item->{$column['field']})) {
            $value = $item->{$column['field']};
        }

        if (!is_string($formatter) && is_callable($formatter)) {
            $result = $formatter($item);

            return is_scalar($result) ? (string)$result : '';
        }

        if (!is_string($formatter)) {
            return is_scalar($value) ? (string)$value : '';
        }

        return match ($formatter) {
            'boolean' => $value ? '✔' : '✖',
            'date' => $value instanceof \DateTimeInterface ? $value->format((string)($options['format'] ?? 'Y-m-d')) : '',
            default => is_scalar($value) ? (string)$value : '',
        };
    }
}
