<?php
return [
    'tableClass' => 'table table-hover table-striped table-sm',
    'columns' => [
        'id' => [
            'label' => 'ID',
            'visible' => false,
        ],
        'lemon_attribute_id' => [
            'label' => 'lemonAttributes',
            'sortable' => true,
        ],
        'value' => [
            'label' => 'translateable_as',
            'sortable' => true,
        ],
    ],
    'rowActions' => [
        'edit' => [
            'label' => 'Edit',
            'icon' => 'bi bi-pencil',
            'url' => ['plugin' => 'LanguageDictionary', 'controller' => 'LinguisticDescriptions', 'action' => 'edit', ''],
            'class' => 'btn btn-sm btn-outline-primary',
        ],
        'delete' => [
            'label' => 'Delete',
            'icon' => 'bi bi-trash',
            'url' => ['plugin' => 'LanguageDictionary', 'controller' => 'LinguisticDescriptions', 'action' => 'delete', ''],
            'class' => 'btn btn-sm btn-outline-danger',
            'confirm' => 'Are you sure you want to delete this entry?',
        ]
    ]
];
