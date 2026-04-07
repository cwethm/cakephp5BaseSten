<?php
// plugins/LemonInterop/config/routes.php

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return static function (RouteBuilder $routes) {
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/options', function (RouteBuilder $builder) {
        $builder->connect('/:type/:field', ['controller' => 'Options', 'action' => 'category'])
            ->setPass(['type', 'field'])
            ->setExtensions(['json']);
    });
};
