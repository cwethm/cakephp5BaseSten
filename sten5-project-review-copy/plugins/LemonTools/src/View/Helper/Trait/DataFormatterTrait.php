<?php
declare(strict_types=1);

namespace LemonTools\View\Helper\Trait;

use Cake\Datasource\EntityInterface;
use Cake\I18n\DateTimeInterface;

trait DataFormatterTrait
{
    public function formatValue($value, array $column, $item = null): string
    {
        $formatter = $column['formatter'] ?? null;
        $options = $column['options'] ?? [];
        $field = $column['field'] ?? 'value';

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

        switch ($formatter) {
            case 'boolean':
                return $value ? '✔' : '✖';

            case 'date':
                if ($value instanceof \DateTimeInterface) {
                    return $value->format($options['format'] ?? 'Y-m-d');
                }
                return '';

            default:
                return is_scalar($value) ? (string)$value : '';
        }
    }

}
