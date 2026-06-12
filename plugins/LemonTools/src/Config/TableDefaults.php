<?php
declare(strict_types=1);

namespace LemonTools\Config;

final class TableDefaults
{
    /**
     * @return array<string,mixed>
     */
    public function getDefaults(): array
    {
        return [
            'tableClass' => 'table table-striped table-bordered table-sm',
            'wrapperClass' => 'table-responsive',
            'emptyMessage' => __('No records found.'),
            'bulkActions' => false,
            'actionSet' => null,
            'rowActions' => null,
            'rdf' => null,
            'actionsColumnLabel' => '',
            'actionsColumnClass' => 'sten-actions-col',
        ];
    }
}
