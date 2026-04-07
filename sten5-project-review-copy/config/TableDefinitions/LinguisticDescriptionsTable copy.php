<?php
return [ 
    'tableId' => 'linguisticDescriptionsTable',
    'dataTableName' => 'linguistic_descriptions',
    'model' => 'LinguisticDescriptions',
    'context_model' => 'LinguisticDescriptions',
    'context_domain' => 'LexicalForm',
    'plugin' => 'LemonTools',
    'contains' => ['Languages', 'LemonAttributes'],
    'columns' => [
        'id' => ['label' => 'ID', 'visible' => false],
        'sense_id' => ['label' => 'sense id', 'visible' => false],
        'form_id' => [
            'label' => 'form id', 
            'visible' => false
        ],
        'lemon_attribute_id' => [
            'label' => 'Attribute',
            'type' => 'select',
            'auto_lemon_options' => true,
            'subPropertyOf' => '',
            'keyField' => 'id',
            'valueField' => 'local_name',
        ],
        'value' => [
            'label' => 'Value',
            'searchable' => true,
            'formatter' => 'rdfLiteral',
        ],
        'language.name' => [
            'label' => 'Language',
            'formatter' => function ($entity) {
                if (is_array($entity)) {
                    return $entity['language_id'] ?? null;
                }
                return $entity->language_id ?? null;
            }
        ],
    ],
    'rowActions' => [
        'viewModal' => [
            'label' => __('View'),
            'icon'  => 'bi bi-eye',
            'class' => 'btn btn-outline-secondary',
            // no url — helper routes to LemonTools/Modal::form and bakes the ID
            'data'  => [
                'deps'    => 'modalPresent,iconsPresent',
                'context' => 'LexicalForm',
            ],
        ],

        'edit' => [
            'label'        => __('Edit'),
            'icon'         => 'bi bi-pencil',
            'class'        => 'btn btn-outline-primary',
            'useModalEdit' => true, // helper treats as modalized edit
            'data'         => [
                'deps'    => 'modalPresent',
                'context' => 'LexicalForm',
            ],
        ],

        'delete' => [
            'label'   => __('Delete'),
            'icon'    => 'bi bi-trash',
            'class'   => 'btn btn-outline-danger',
            'confirm' => __('Delete this description?'),
            // no url — helper builds /lemon-tools/linguistic-descriptions/delete/:id
        ],
    ],
    'bulkActions' => [
        'delete' => [
            'url' => ['controller' => 'LinguisticDescriptions', 'action' => 'deleteMultiple'],
            'label' => 'Delete Selected',
            'icon' => 'trash',
            'class' => 'btn-danger',
        ],
    ],
];
