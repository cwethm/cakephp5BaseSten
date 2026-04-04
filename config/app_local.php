<?php

use function Cake\Core\env;

return [
    'debug' => filter_var(env('DEBUG', true), FILTER_VALIDATE_BOOLEAN),

    'Security' => [
        'salt' => env('SECURITY_SALT', 'c0446db4bca036bd8ff5120412e0ce2bff00a7f50564ede575a0771353ce3b93'),
    ],

    'Datasources' => [
        'default' => [
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'username' => env('DB_USERNAME', 'cake'),
            'password' => env('DB_PASSWORD', 'cake'),
            'database' => env('DB_DATABASE', 'cakephp_app'),
            'url' => env('DATABASE_URL', null),
        ],

        'test' => [
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'username' => env('DB_USERNAME', 'cake'),
            'password' => env('DB_PASSWORD', 'cake'),
            'database' => env('DB_TEST_DATABASE', 'cakephp_test'),
            'url' => env('DATABASE_TEST_URL', null),
        ],
    ],

    'EmailTransport' => [
        'default' => [
            'host' => 'localhost',
            'port' => 25,
            'username' => null,
            'password' => null,
            'client' => null,
            'url' => env('EMAIL_TRANSPORT_DEFAULT_URL', null),
        ],
    ],
    'DebugKit' => [
        'safeTld' => ['test', 'localhost', 'invalid', 'example', 'internal', 'space', 'team', 'quest','best','xyz', 'pus'],
    ],
];

