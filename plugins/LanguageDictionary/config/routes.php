<?php
declare(strict_types=1);

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {
    $routes->plugin(
        'LanguageDictionary',
        ['path' => '/language-dictionary'],
        function (RouteBuilder $builder): void {
            $builder->setExtensions(['csv', 'json', 'xml']);
            $builder->fallbacks(DashedRoute::class);
        }
    );
};
