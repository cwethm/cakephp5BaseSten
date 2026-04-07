<?php
return [
    'tableClass'     => 'table table-hover table-striped table-sm',
    'dataTableName'  => 'lexical_entries',
    'model'          => 'lexical_entries',                          // -> controller inferred
    'plugin'         => 'LanguageDictionary',                      // table-level default plugin
    'context_model'  => 'lexical_entries',
    'context_domain' => 'LexicalEntry',

    'contains' => [
        'Senses' => [
            'CoverImageAsset' => ['MediaAsset'],
            'CoverSoundAsset' => ['MediaAsset']
        ]
    ],

    'columns' => [
        'cover' => [
            'label' => 'Media',
            'formatter' => 'coverPreview',
            'class' => 'preview-td'
        ],
        'name' => [
            'label' => 'Canonical',
            'type' => 'text',
            'sortable' => true,
        ],
        'translated' => [
            'label' => 'Translateable As',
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
        ],
    ],

    'bulkActions' => [
        'delete' => [
            'label' => 'Delete Selected',
            'url'   => ['action' => 'deleteMultiple'],             // controller/plugin inferred
            'class' => 'btn-danger'
        ]
    ],

    'rowActions' => [
        // View in modal (LemonTools.Modal::form(..., mode=view))
        'viewModal' => [
            'label' => __('View'),
            'icon'  => 'bi bi-eye',
            'class' => 'btn btn-sm btn-outline-info',
            // No 'url' needed; helper routes to LemonTools/Modal::form
            'data'  => [
                // optional runtime checks; omit if you don't want fallback/auto-hide
                // 'deps' => 'modalPresent,iconsPresent',
                'context' => 'LexicalEntry',
            ],
        ],

        // Edit as a normal page (plain link to LanguageDictionary/LexicalEntries/edit/:id)
        'edit' => [
            'label' => __('Edit'),
            'icon'  => 'bi bi-pencil',
            'class' => 'btn btn-sm btn-outline-primary',
            // no 'url' → helper builds from table defaults
        ],

        // JS-handled delete (fetch + toast); helper emits resolved data-url to delete/:id
        'delete' => [
            'label'   => __('Delete'),
            'icon'    => 'bi bi-trash',
            'class'   => 'btn btn-sm btn-outline-danger',
            'confirm' => __('Are you sure you want to delete this entry?'),
        ],
    ],
];
