<?php
declare(strict_types=1);

return [
    'schemaVersion' => '2.0',
    'model' => 'LexicalEntries',
    'plugin' => 'LanguageDictionary',
    'dataTableName' => 'lexical_entries',
    'tableClass' => 'table table-hover table-striped table-sm',
    'columns' => [
        'id' => [
            'label' => 'ID',
            'visible' => false,
        ],
        'name' => [
            'label' => 'Canonical',
            'sortable' => true,
        ],
        'entry_type' => [
            'label' => 'Type',
            'sortable' => true,
            'formatter' => 'badge',
            'formatterOptions' => ['class' => 'badge bg-secondary'],
        ],
        'created' => [
            'label' => 'Created',
            'formatter' => 'date',
            'formatterOptions' => ['format' => 'Y-m-d'],
        ],
    ],
    'rowActions' => [
        'view' => [
            'label' => __('View'),
            'icon' => 'bi bi-eye',
            'class' => 'btn btn-sm btn-outline-info',
        ],
        'edit' => [
            'label' => __('Edit'),
            'icon' => 'bi bi-pencil',
            'class' => 'btn btn-sm btn-outline-primary',
        ],
    ],
    'bulkActions' => false,
    'rdf' => [
        'class' => 'LexicalEntry',
        'domain' => 'http://lemon-model.net/lemon#',
    ],
];
