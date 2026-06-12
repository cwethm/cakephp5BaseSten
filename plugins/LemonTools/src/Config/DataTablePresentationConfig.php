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
        'context_model' => 'context_model is deprecated. Use rdf.class instead.',
        'context_domain' => 'context_domain is deprecated. Use rdf.domain instead.',
        'tableId' => 'tableId is deprecated and ignored by v2 contract.',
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
        'rdf',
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
