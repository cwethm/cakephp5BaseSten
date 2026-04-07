<?php
// plugins/Workbench/config/test_suites.php

return [
    'phpunit' => [
        'command' => 'vendor/bin/phpunit',
        'options' => [
            '--coverage-html' => 'coverage',
            '--log-junit' => 'junit.xml',
            '--testdox-text' => 'testdox.txt',
        ],
        'timeout' => 300,
        'environments' => [
            'default' => [
                'phpunit' => 'vendor/bin/phpunit',
                'bootstrap' => 'tests/bootstrap.php',
            ],
            'isolated' => [
                'phpunit' => 'vendor/bin/phpunit',
                'bootstrap' => 'tests/bootstrap.php',
                'env' => [
                    'WORKBENCH_DB_SUFFIX' => 'test-isolated',
                ],
            ],
        ],
    ],
    'newman' => [
        'command' => 'newman',
        'options' => [
            '--reporters' => 'cli,junit',
            '--reporter-junit-export' => 'newman-results.xml',
        ],
        'timeout' => 600,
        'environments' => [
            'default' => [
                'collection' => 'workbench/generated/postman/collection.json',
                'environment' => null,
            ],
        ],
    ],
    'cypress' => [
        'command' => 'cypress',
        'options' => [
            '--reporter' => 'junit',
            '--reporter-options' => 'mochaFile=cypress-results.xml',
        ],
        'timeout' => 900,
        'environments' => [
            'default' => [
                'config' => 'cypress.config.js',
                'spec' => 'workbench/generated/cypress/e2e/generated/*.cy.js',
            ],
        ],
    ],
];
