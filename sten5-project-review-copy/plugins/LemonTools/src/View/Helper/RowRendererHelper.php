<?php
declare(strict_types=1);

namespace LemonTools\View\Helper;

use Cake\View\Helper;
use Cake\Datasource\EntityInterface;

class RowRendererHelper extends Helper
{
    public array $helpers = ['Html', 'Form'];

    public function renderRow(EntityInterface $entity, array $presentationConfig, array $callbacks = []): string
    {
        $columns = $presentationConfig['columns'] ?? [];
        $formatValue = isset($callbacks['formatValue']) && is_callable($callbacks['formatValue'])
            ? $callbacks['formatValue']
            : static fn(mixed $value): string => h((string)$value);
        $extractValue = isset($callbacks['extractValue']) && is_callable($callbacks['extractValue'])
            ? $callbacks['extractValue']
            : static fn(EntityInterface $item, string $field): mixed => $item->get($field);
        $renderActions = isset($callbacks['renderActions']) && is_callable($callbacks['renderActions'])
            ? $callbacks['renderActions']
            : static fn(): string => '';

        $cells = '';

        if (!empty($presentationConfig['bulkActions'])) {
            $id = $entity->get('id');
            $cells .= $this->Html->tag('td',
                $this->Form->checkbox('selected[]', [
                    'value' => is_scalar($id) ? (string)$id : '',
                    'hiddenField' => false,
                    'class' => 'row-selector',
                ])
            );
        }

        foreach ($columns as $field => $column) {
            if (!($column['visible'] ?? true)) {
                continue;
            }

            $value = $extractValue($entity, (string)$field);
            $formatted = $formatValue($value, $column, $entity);
            $classAttr = isset($column['class']) ? ' class="' . h((string)$column['class']) . '"' : '';

            $cells .= "<td{$classAttr}>{$formatted}</td>";
        }

        if (!empty($presentationConfig['rowActions'])) {
            $cells .= $this->Html->tag('td', $renderActions($entity, (array)$presentationConfig['rowActions']));
        }

        $id = $entity->get('id');
        return $this->Html->tag('tr', $cells, [
            'data-row-id' => h(is_scalar($id) ? (string)$id : ''),
        ]);
    }
}
