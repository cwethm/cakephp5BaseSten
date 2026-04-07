<?php
declare(strict_types=1);

namespace LemonTools\View\Helper;

use Cake\View\Helper;
use Cake\Datasource\EntityInterface;
use LemonTools\View\Helper\Trait\DataFormatterTrait;

class RowRendererHelper extends Helper
{
    use DataFormatterTrait; // Reuse _formatValue logic

    public function renderRow(EntityInterface $entity, array $presentationConfig): string
    {
        $columns = $presentationConfig['columns'] ?? [];
        $html = '<tr data-row-id="' . h($entity->id) . '">';

        foreach ($columns as $col) {
            $field = $col['field'] ?? null;
            $value = $field && isset($entity->{$field}) ? $entity->{$field} : null;
            $formatted = $this->_formatValue($value, $col, $entity);
            $html .= '<td>' . $formatted . '</td>';
        }

        $html .= '</tr>';
        return $html;
    }
}
