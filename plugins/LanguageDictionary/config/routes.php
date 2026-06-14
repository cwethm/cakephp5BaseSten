<?php
declare(strict_types=1);

use Cake\Routing\RouteBuilder;

/** @var \Cake\Routing\RouteBuilder $routes */
$routes->plugin(
    'LanguageDictionary',
    ['path' => '/language-dictionary'],
    function (RouteBuilder $builder): void {
        $builder->connect(
            '/lexical-entries/{entryId}/edit',
            ['controller' => 'LexicalEntries', 'action' => 'edit'],
        )
            ->setMethods(['GET'])
            ->setPatterns(['entryId' => '\\d+'])
            ->setPass(['entryId']);

        $builder->connect(
            '/lexical-entries/{entryId}/identity',
            ['controller' => 'LexicalEntries', 'action' => 'identity'],
        )
            ->setMethods(['PATCH'])
            ->setPatterns(['entryId' => '\\d+'])
            ->setPass(['entryId']);

        $builder->connect(
            '/lexical-entries/{entryId}/forms/{formId}/edit',
            ['controller' => 'Forms', 'action' => 'editForEntry'],
        )
            ->setMethods(['GET'])
            ->setPatterns(['entryId' => '\\d+', 'formId' => '\\d+'])
            ->setPass(['entryId', 'formId']);
        $builder->connect(
            '/lexical-entries/{entryId}/forms/{formId}',
            ['controller' => 'Forms', 'action' => 'editForEntry'],
        )
            ->setMethods(['PATCH'])
            ->setPatterns(['entryId' => '\\d+', 'formId' => '\\d+'])
            ->setPass(['entryId', 'formId']);

        $builder->connect(
            '/forms/{formId}/properties/add',
            ['controller' => 'FormPropertyAssignments', 'action' => 'addForForm'],
        )
            ->setMethods(['GET'])
            ->setPatterns(['formId' => '\\d+'])
            ->setPass(['formId']);
        $builder->connect(
            '/forms/{formId}/properties',
            ['controller' => 'FormPropertyAssignments', 'action' => 'addForForm'],
        )
            ->setMethods(['POST'])
            ->setPatterns(['formId' => '\\d+'])
            ->setPass(['formId']);
        $builder->connect(
            '/forms/{formId}/properties/{assignmentId}/edit',
            ['controller' => 'FormPropertyAssignments', 'action' => 'editForForm'],
        )
            ->setMethods(['GET'])
            ->setPatterns(['formId' => '\\d+', 'assignmentId' => '\\d+'])
            ->setPass(['formId', 'assignmentId']);
        $builder->connect(
            '/forms/{formId}/properties/{assignmentId}',
            ['controller' => 'FormPropertyAssignments', 'action' => 'editForForm'],
        )
            ->setMethods(['PATCH'])
            ->setPatterns(['formId' => '\\d+', 'assignmentId' => '\\d+'])
            ->setPass(['formId', 'assignmentId']);
        $builder->connect(
            '/forms/{formId}/properties/{assignmentId}',
            ['controller' => 'FormPropertyAssignments', 'action' => 'deleteForForm'],
        )
            ->setMethods(['DELETE', 'POST'])
            ->setPatterns(['formId' => '\\d+', 'assignmentId' => '\\d+'])
            ->setPass(['formId', 'assignmentId']);

        $builder->connect(
            '/forms/{formId}/representations/{representationId}/edit',
            ['controller' => 'FormRepresentations', 'action' => 'editForForm'],
        )
            ->setMethods(['GET'])
            ->setPatterns(['formId' => '\\d+', 'representationId' => '\\d+'])
            ->setPass(['formId', 'representationId']);
        $builder->connect(
            '/forms/{formId}/representations/{representationId}',
            ['controller' => 'FormRepresentations', 'action' => 'editForForm'],
        )
            ->setMethods(['PATCH'])
            ->setPatterns(['formId' => '\\d+', 'representationId' => '\\d+'])
            ->setPass(['formId', 'representationId']);

        // Languages
        $builder->resources('Languages');
        // Dictionaries
        $builder->resources('Dictionaries');
        // LexicalEntries
        $builder->resources('LexicalEntries');
        // Senses
        $builder->resources('Senses');
        // Forms
        $builder->resources('Forms');
        // FormRepresentations
        $builder->resources('FormRepresentations');

        $builder->fallbacks();
    }
);
