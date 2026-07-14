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

    public function hiddenControl(string $field, mixed $value, array $options = []): string
    {
        $submittedField = trim($field);
        $this->normalizeFieldName($field);

        $id = $options['id'] ?? $this->fieldDomId($field);
        $stringValue = $this->stringifyValue($value);

        return sprintf(
            '<input type="hidden" name="%s" value="%s" id="%s">',
            h($submittedField),
            h($stringValue),
            h((string)$id),
        );
    }

    public function textControl(string $field, mixed $value = '', array $options = []): string
    {
        $submittedField = trim($field);
        $this->normalizeFieldName($field);

        $id = $options['id'] ?? $this->fieldDomId($field);
        $stringValue = $this->stringifyValue($value);

        $classAttribute = '';
        if (isset($options['class']) && $options['class'] !== '') {
            $classAttribute = sprintf(' class="%s"', h((string)$options['class']));
        }

        return sprintf(
            '<input type="text" name="%s" value="%s" id="%s"%s>',
            h($submittedField),
            h($stringValue),
            h((string)$id),
            $classAttribute,
        );
    }

    private function stringifyValue(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        if (is_scalar($value)) {
            return (string)$value;
        }

        return json_encode($value) ?: '';
    }
}
