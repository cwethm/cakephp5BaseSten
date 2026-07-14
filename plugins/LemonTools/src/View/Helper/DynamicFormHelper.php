<?php
declare(strict_types=1);

namespace LemonTools\View\Helper;

use Cake\View\Helper;
use InvalidArgumentException;

class DynamicFormHelper extends Helper
{
    public function isAvailable(): bool
    {
        return true;
    }

    public function normalizeFieldName(string $field): string
    {
        $normalized = trim($field);
        if ($normalized === '') {
            throw new InvalidArgumentException('Field name cannot be blank.');
        }

        if (strpos($normalized, '[') === false) {
            return $normalized;
        }

        $normalized = preg_replace('/\]/', '', $normalized);
        $normalized = preg_replace('/\[/', '.', $normalized);

        return $normalized ?? trim($field);
    }

    public function fieldPathSegments(string $field): array
    {
        $normalized = $this->normalizeFieldName($field);

        return array_values(array_filter(explode('.', $normalized), static fn (string $segment): bool => $segment !== ''));
    }

    public function fieldDomId(string $field): string
    {
        return 'dynamic-form-' . implode('-', $this->fieldPathSegments($field));
    }
}
