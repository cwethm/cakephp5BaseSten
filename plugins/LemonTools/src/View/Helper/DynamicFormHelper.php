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

        $ariaAttribute = '';
        if (isset($options['aria-describedby']) && $options['aria-describedby'] !== '') {
            $ariaAttribute = sprintf(' aria-describedby="%s"', h((string)$options['aria-describedby']));
        }

        $requiredAttribute = !empty($options['required']) ? ' required' : '';

        $invalidAttribute = !empty($options['aria-invalid']) ? ' aria-invalid="true"' : '';

        $maxlengthAttribute = '';
        $maxlength = $options['maxlength'] ?? null;
        if ($maxlength !== null && $maxlength !== 0 && $maxlength !== '') {
            if (
                (!is_int($maxlength) && !is_string($maxlength))
                || filter_var($maxlength, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false
            ) {
                throw new InvalidArgumentException('Maxlength must be a positive integer.');
            }
            $maxlengthAttribute = sprintf(' maxlength="%d"', (int)$maxlength);
        }

        $langAttribute = '';
        if (isset($options['lang']) && $options['lang'] !== '') {
            $langAttribute = sprintf(' lang="%s"', h((string)$options['lang']));
        }

        return sprintf(
            '<input type="text" name="%s" value="%s" id="%s"%s%s%s%s%s%s>',
            h($submittedField),
            h($stringValue),
            h((string)$id),
            $classAttribute,
            $ariaAttribute,
            $requiredAttribute,
            $invalidAttribute,
            $maxlengthAttribute,
            $langAttribute,
        );
    }

    public function labelFor(string $field, string $text, array $options = []): string
    {
        $this->normalizeFieldName($field);

        $labelText = trim($text);
        if ($labelText === '') {
            throw new InvalidArgumentException('Label text cannot be blank.');
        }

        $for = $options['for'] ?? $this->fieldDomId($field);
        $class = $options['class'] ?? 'form-label';

        return sprintf(
            '<label for="%s" class="%s">%s</label>',
            h((string)$for),
            h((string)$class),
            h($labelText),
        );
    }

    public function textField(string $field, mixed $value = '', array $options = []): string
    {
        $segments = $this->fieldPathSegments($field);
        $domId = $options['id'] ?? $this->fieldDomId($field);

        $labelText = $options['label'] ?? ucfirst(str_replace('_', ' ', (string)end($segments)));
        $label = $this->labelFor($field, $labelText, ['for' => $domId]);

        $inputOptions = [
            'id' => $domId,
            'class' => $options['class'] ?? 'form-control',
        ];
        if (!empty($options['required'])) {
            $inputOptions['required'] = true;
        }

        $helpHtml = '';
        $helpText = isset($options['help']) ? trim((string)$options['help']) : '';
        if ($helpText !== '') {
            $helpId = (string)$domId . '-help';
            $inputOptions['aria-describedby'] = $helpId;
            $helpHtml = sprintf('<div id="%s" class="form-text">%s</div>', h($helpId), h($helpText));
        }

        $input = $this->textControl($field, $value, $inputOptions);

        return sprintf('<div class="mb-3">%s%s%s</div>', $label, $input, $helpHtml);
    }

    public function selectControl(string $field, array $choices, mixed $selected = null, array $options = []): string
    {
        $submittedField = trim($field);
        $this->normalizeFieldName($field);

        $id = $options['id'] ?? $this->fieldDomId($field);
        $class = $options['class'] ?? 'form-select';

        $optionsHtml = '';
        if (isset($options['empty']) && $options['empty'] !== '') {
            $optionsHtml .= sprintf('<option value="">%s</option>', h((string)$options['empty']));
        }

        foreach ($choices as $choiceValue => $choiceLabel) {
            $isSelected = $selected !== null && (string)$choiceValue === (string)$selected;
            $optionsHtml .= sprintf(
                '<option value="%s"%s>%s</option>',
                h((string)$choiceValue),
                $isSelected ? ' selected' : '',
                h((string)$choiceLabel),
            );
        }

        return sprintf(
            '<select name="%s" id="%s" class="%s">%s</select>',
            h($submittedField),
            h((string)$id),
            h((string)$class),
            $optionsHtml,
        );
    }

    public function checkboxControl(string $field, bool $checked = false, array $options = []): string
    {
        $submittedField = trim($field);
        $this->normalizeFieldName($field);

        $id = $options['id'] ?? $this->fieldDomId($field);
        $value = $options['value'] ?? '1';
        $class = $options['class'] ?? 'form-check-input';

        return sprintf(
            '<input type="hidden" name="%s" value="0"><input type="checkbox" name="%s" value="%s" id="%s" class="%s"%s>',
            h($submittedField),
            h($submittedField),
            h((string)$value),
            h((string)$id),
            h((string)$class),
            $checked ? ' checked' : '',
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
