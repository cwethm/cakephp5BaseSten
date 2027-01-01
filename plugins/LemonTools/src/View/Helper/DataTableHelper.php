<?php
declare(strict_types=1);

namespace LemonTools\View\Helper;

use Cake\Datasource\EntityInterface;
use Cake\View\Helper;
use LemonTools\View\Helper\Trait\DataFormatterTrait;

/**
 * @property \Cake\View\Helper\FormHelper $Form
 */
class DataTableHelper extends Helper
{
    use DataFormatterTrait;

    public array $helpers = ['Html', 'Form'];

    protected array $presentationConfig = [];

    protected ?RowRendererHelper $rowRendererHelper = null;

    protected function rowRenderer(): RowRendererHelper
    {
        if ($this->rowRendererHelper === null) {
            $this->rowRendererHelper = new RowRendererHelper($this->getView());
        }

        return $this->rowRendererHelper;
    }

    public function create(iterable $data, array $presentationConfig = [], array $searchOptions = []): string
    {
        unset($searchOptions);

        $config = $presentationConfig;
        $config['columns'] ??= [];
        $config['tableClass'] ??= 'table table-striped table-bordered';
        $config['dataTableName'] ??= 'data_table';

        $this->presentationConfig = $config;

        return $this->renderTable($data, $config);
    }

    protected function renderTable(iterable $data, array $config): string
    {
        $table = sprintf(
            '<div class="table-container"><table class="%s" data-datatable="true" data-data-table-name="%s">%s%s</table>',
            h((string)$config['tableClass']),
            h((string)$config['dataTableName']),
            $this->renderHeader($config),
            $this->renderBody($data, $config),
        );

        if (!empty($config['bulkActions'])) {
            $table .= '</div>';

            return $table;
        }

        return $table . '</div>';
    }

    protected function renderHeader(array $config): string
    {
        $cells = '';

        if (!empty($config['bulkActions'])) {
            $cells .= $this->Html->tag('th', $this->Form->checkbox('select_all', [
                'class' => 'select-all',
                'hiddenField' => false,
                'data-bulk-action' => 'select-all',
            ]), ['width' => '40px']);
        }

        foreach ($config['columns'] as $field => $column) {
            if (!($column['visible'] ?? true)) {
                continue;
            }

            $cells .= $this->Html->tag('th', h((string)($column['label'] ?? ucfirst((string)$field))), [
                'data-field' => (string)$field,
                'data-sortable' => ($column['sortable'] ?? false) ? 'true' : 'false',
            ]);
        }

        if (!empty($config['rowActions'])) {
            $cells .= $this->Html->tag('th', 'Actions');
        }

        return '<thead><tr>' . $cells . '</tr></thead>';
    }

    protected function renderBody(iterable $data, array $config): string
    {
        $rows = '';
        foreach ($data as $item) {
            if ($item instanceof EntityInterface) {
                $rows .= $this->renderRow($item, $config);
            }
        }

        return '<tbody>' . $rows . '</tbody>';
    }

    protected function renderRow(EntityInterface $item, array $config): string
    {
        return $this->rowRenderer()->renderRow($item, $config, [
            'extractValue' => fn(EntityInterface $entity, string $field): mixed => $this->extractValue($entity, $field),
            'formatValue' => fn(mixed $value, array $column, EntityInterface $entity): string => $this->formatColumnValue($value, $column, $entity),
            'renderActions' => fn(EntityInterface $entity, array $actions): string => $this->renderActions($entity, $actions),
        ]);
    }

    protected function extractValue(EntityInterface $item, string $field): mixed
    {
        return $item->get($field);
    }

    protected function formatColumnValue(mixed $value, array $column, ?EntityInterface $item = null): string
    {
        $formatter = $column['formatter'] ?? null;

        if (is_string($formatter) && method_exists($this, $formatter)) {
            $result = $this->{$formatter}($item);

            return h(is_scalar($result) ? (string)$result : '');
        }

        return h($this->formatValue($value, $column, $item));
    }

    protected function renderActions(EntityInterface $item, array $actions): string
    {
        $buttons = '';
        $contextModel = (string)($this->presentationConfig['context_model'] ?? $this->presentationConfig['model'] ?? '');
        $contextDomain = (string)($this->presentationConfig['context_domain'] ?? '');

        foreach ($actions as $action => $actionConfig) {
            if (is_int($action)) {
                $action = (string)$actionConfig;
                $actionConfig = [];
            }

            $actionConfig = is_array($actionConfig) ? $actionConfig : [];
            $data = isset($actionConfig['data']) && is_array($actionConfig['data']) ? $actionConfig['data'] : [];
            $attributes = [
                'type' => 'button',
                'class' => 'btn btn-sm btn-secondary',
                'data-action' => (string)$action,
                'data-url' => (string)($actionConfig['url'] ?? ''),
            ];

            if ($contextModel !== '') {
                $attributes['data-model'] = $contextModel;
            }
            if ($contextDomain !== '') {
                $attributes['data-context'] = $contextDomain;
                $attributes['data-context_domain'] = $contextDomain;
            }
            foreach ($data as $key => $value) {
                $attributes['data-' . (string)$key] = (string)$value;
            }

            $buttons .= $this->Html->tag('button', h((string)($actionConfig['label'] ?? ucfirst((string)$action))), $attributes);
        }

        unset($item);

        return $this->Html->tag('div', $buttons, [
            'class' => 'btn-group btn-group-sm data-table-row-actions',
            'role' => 'group',
        ]);
    }
}
