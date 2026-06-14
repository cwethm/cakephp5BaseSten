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
            '/lexical-entries/{entryId}/senses/add',
            ['controller' => 'Senses', 'action' => 'addForEntry'],
        )
            ->setMethods(['GET'])
            ->setPatterns(['entryId' => '\\d+'])
            ->setPass(['entryId']);
        $builder->connect(
            '/lexical-entries/{entryId}/senses',
            ['controller' => 'Senses', 'action' => 'addForEntry'],
        )
            ->setMethods(['POST'])
            ->setPatterns(['entryId' => '\\d+'])
            ->setPass(['entryId']);
        $builder->connect(
            '/lexical-entries/{entryId}/senses/{senseId}/edit',
            ['controller' => 'Senses', 'action' => 'editForEntry'],
        )
            ->setMethods(['GET'])
            ->setPatterns(['entryId' => '\\d+', 'senseId' => '\\d+'])
            ->setPass(['entryId', 'senseId']);
        $builder->connect(
            '/lexical-entries/{entryId}/senses/{senseId}',
            ['controller' => 'Senses', 'action' => 'editForEntry'],
        )
            ->setMethods(['PATCH'])
            ->setPatterns(['entryId' => '\\d+', 'senseId' => '\\d+'])
            ->setPass(['entryId', 'senseId']);
        $builder->connect(
            '/lexical-entries/{entryId}/senses/{senseId}',
            ['controller' => 'Senses', 'action' => 'deleteForEntry'],
        )
            ->setMethods(['DELETE', 'POST'])
            ->setPatterns(['entryId' => '\\d+', 'senseId' => '\\d+'])
            ->setPass(['entryId', 'senseId']);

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

        $builder->connect(
            '/senses/{senseId}/definitions/add',
            ['controller' => 'SenseDefinitions', 'action' => 'addForSense'],
        )
            ->setMethods(['GET'])
            ->setPatterns(['senseId' => '\\d+'])
            ->setPass(['senseId']);
        $builder->connect(
            '/senses/{senseId}/definitions',
            ['controller' => 'SenseDefinitions', 'action' => 'addForSense'],
        )
            ->setMethods(['POST'])
            ->setPatterns(['senseId' => '\\d+'])
            ->setPass(['senseId']);
        $builder->connect(
            '/senses/{senseId}/definitions/{definitionId}/edit',
            ['controller' => 'SenseDefinitions', 'action' => 'editForSense'],
        )
            ->setMethods(['GET'])
            ->setPatterns(['senseId' => '\\d+', 'definitionId' => '\\d+'])
            ->setPass(['senseId', 'definitionId']);
        $builder->connect(
            '/senses/{senseId}/definitions/{definitionId}',
            ['controller' => 'SenseDefinitions', 'action' => 'editForSense'],
        )
            ->setMethods(['PATCH'])
            ->setPatterns(['senseId' => '\\d+', 'definitionId' => '\\d+'])
            ->setPass(['senseId', 'definitionId']);
        $builder->connect(
            '/senses/{senseId}/definitions/{definitionId}',
            ['controller' => 'SenseDefinitions', 'action' => 'deleteForSense'],
        )
            ->setMethods(['DELETE', 'POST'])
            ->setPatterns(['senseId' => '\\d+', 'definitionId' => '\\d+'])
            ->setPass(['senseId', 'definitionId']);

        $builder->connect(
            '/senses/{senseId}/categories/edit',
            ['controller' => 'SenseCategories', 'action' => 'editForSense'],
        )
            ->setMethods(['GET'])
            ->setPatterns(['senseId' => '\\d+'])
            ->setPass(['senseId']);
        $builder->connect(
            '/senses/{senseId}/categories',
            ['controller' => 'SenseCategories', 'action' => 'editForSense'],
        )
            ->setMethods(['PATCH'])
            ->setPatterns(['senseId' => '\\d+'])
            ->setPass(['senseId']);

        $builder->connect(
            '/senses/{senseId}/examples/add',
            ['controller' => 'UsageExamples', 'action' => 'addForSense'],
        )
            ->setMethods(['GET'])
            ->setPatterns(['senseId' => '\\d+'])
            ->setPass(['senseId']);
        $builder->connect(
            '/senses/{senseId}/examples',
            ['controller' => 'UsageExamples', 'action' => 'addForSense'],
        )
            ->setMethods(['POST'])
            ->setPatterns(['senseId' => '\\d+'])
            ->setPass(['senseId']);
        $builder->connect(
            '/senses/{senseId}/examples/{exampleId}/edit',
            ['controller' => 'UsageExamples', 'action' => 'editForSense'],
        )
            ->setMethods(['GET'])
            ->setPatterns(['senseId' => '\\d+', 'exampleId' => '\\d+'])
            ->setPass(['senseId', 'exampleId']);
        $builder->connect(
            '/senses/{senseId}/examples/{exampleId}',
            ['controller' => 'UsageExamples', 'action' => 'editForSense'],
        )
            ->setMethods(['PATCH'])
            ->setPatterns(['senseId' => '\\d+', 'exampleId' => '\\d+'])
            ->setPass(['senseId', 'exampleId']);
        $builder->connect(
            '/senses/{senseId}/examples/{exampleId}',
            ['controller' => 'UsageExamples', 'action' => 'deleteForSense'],
        )
            ->setMethods(['DELETE', 'POST'])
            ->setPatterns(['senseId' => '\\d+', 'exampleId' => '\\d+'])
            ->setPass(['senseId', 'exampleId']);
        // Forms
        $builder->resources('Forms');
        // FormRepresentations
        $builder->resources('FormRepresentations');

        $builder->fallbacks();
    }
);
