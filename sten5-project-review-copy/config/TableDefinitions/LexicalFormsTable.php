<?php
return [ 
    'tableId' => 'FormsTable', 
    'dataTableName' => 'Forms',
    'model' => 'Forms',
    'context_model' => 'LexicalForm',
    'context_domain' => ':LexicalForm',
    'plugin' => 'LanguageDictionary',
    'contains' => ['LexicalEntry', 'LinguisticDescriptions' => ['LemonAttributes'], 'Languages', 'LemonAttributes' ],
    'columns' => [
        'id' => ['label' => 'ID', 'visible' => false],
        'lexical_entry_id' => ['label' => 'sense id', 'visible' => false],
        'language_id' => [
            'label' => 'Language',
            'visible' => true,
            'type' => 'select', // 👈 This tells DynamicFormHelper to expect options
            'contextual' => true, // 👈 Optional hint that context domain applies
            'formatter' => function ($entity) {
                return $entity->language->name ?? null;
            }
        ],
       'form_type' => [
            'label' => 'Form Type',
            'auto_lemon_options' => true,
            'subPropertyOf' => 'http://lemon-model.net/lemon#lexicalForm',
            'type' => 'select',
        ],
        'written_representation' => [
            'label' => 'written representation',
            'type' => 'text',
            'sortable' => true,
        ],
    ],
    'rowActions' => [
        'edit' => [
            'useModalEdit' => true,
            'url' => ['controller' => 'LinguisticDescriptions', 'action' => 'edit', ':id'],
            'icon' => 'pencil',
            'class' => 'btn btn-sm  btn-outline-primary',
        ],
        'delete' => [
            'url' => ['controller' => 'LinguisticDescriptions', 'action' => 'delete', ':id'],
            'icon' => 'trash',
            'class' => 'btn btn-sm  btn-outline-danger',
            'confirm' => 'Delete this description?',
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
