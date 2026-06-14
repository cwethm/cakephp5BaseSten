<?php
declare(strict_types=1);

namespace LemonTools\Config;

final class DataTablePresentationConfig
{
    /** @var list<string> */
    public const REQUIRED_KEYS = [
        'model',
        'columns',
    ];

    /** @var array<string,string> */
    public const DEPRECATED_KEYS = [
        'contains' => 'contains is deprecated in presentation config. Move query concerns to controller/table query logic.',
        'context_model' => 'context_model is deprecated. Supply presentation context through a provider or runtime overrides.',
        'context_domain' => 'context_domain is deprecated. Supply presentation context through a provider or runtime overrides.',
        'tableId' => 'tableId is deprecated and ignored by the v2 presentation contract.',
    ];

    /** @var list<string> */
    public const ALLOWED_TOP_LEVEL_KEYS = [
        'model',
        'plugin',
        'controller',
        'dataTableName',
        'tableClass',
        'wrapperClass',
        'emptyMessage',
        'rowClass',
        'columns',
        'actionSet',
        'rowActions',
        'actionsColumnLabel',
        'actionsColumnClass',
        'bulkActions',
        'schemaVersion',
    ];

    /** @var list<string> */
    public const ALLOWED_COLUMN_KEYS = [
        'label',
        'visible',
        'sortable',
        'class',
        'headerClass',
        'cellClass',
        'formatter',
        'formatterOptions',
        'form.type',
        'form',
        'width',
    ];
}
