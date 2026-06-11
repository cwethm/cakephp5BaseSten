<?php
declare(strict_types=1);

use Cake\Routing\RouteBuilder;

/** @var \Cake\Routing\RouteBuilder $routes */
$routes->plugin(
    'LanguageDictionary',
    ['path' => '/language-dictionary'],
    function (RouteBuilder $builder): void {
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

        $builder->fallbacks();
    }
);
