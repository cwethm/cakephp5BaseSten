<?php
return [
    'tableId' => 'LexicalEntriesTable',
    'dataTableName' => 'LexicalEntries',
    'model' => 'LexicalEntries',
    'tableClass' => 'table table-hover table-striped table-sm',
    'plugin' => 'LanguageDictionary',
    'contains' => [
            'Senses' => [
                'CoverImageAsset' => [
                    'MediaAsset'
                ],
                'CoverSoundAsset' => [
                    'MediaAsset'
                ]
            ]
        ],
    'columns' => [
        'cover' => [
            'label' => '',
            'formatter' => 'coverPreview',
            'visible' => true
        ],
        'name' => [
            'label' => 'Canonical',
            'type' => 'text',
            'sortable' => true,
        ],
        'translated' => [
            'label' => 'translateable_as',
            'type' => 'text',
            'sortable' => true,
        ],
        'entry_type' => [
            'label' => 'Type',
            'sortable' => true,
            'formatter' => 'badge',
        ],
        'part_of_speech' => [
            'label' => 'Part of Speech',
            'sortable' => true,
            'formatter' => 'badge',
        ]
    ],
    'bulkActions' => [
        'delete' => [
            'label' => 'Delete Selected',
            'url' => ['action' => 'deleteMultiple'],
            'class' => 'btn-danger'
        ]
    ],
    'rowActions' => [
        'edit' => [
            'label' => 'Edit',
            'icon' => 'bi bi-pencil',
            'url' => ['plugin' => 'LanguageDictionary', 'controller' => 'LexicalEntries', 'action' => 'edit', ''],
            'class' => 'btn btn-sm btn-outline-primary',
        ],
        'delete' => [
            'label' => 'Delete',
            'icon' => 'bi bi-trash',
            'url' => ['plugin' => 'LanguageDictionary', 'controller' => 'LexicalEntries', 'action' => 'delete', ''],
            'class' => 'btn btn-sm btn-outline-danger',
            'confirm' => 'Are you sure you want to delete this entry?',
        ]
    ]
];
