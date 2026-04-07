<?php
declare(strict_types=1);

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return static function (RouteBuilder $routes): void {
    $routes->setRouteClass(DashedRoute::class);

    // Explicitly scope all routes under /lemon-tools for this plugin
    $routes->plugin('LemonTools', ['path' => '/lemon-tools'], function (RouteBuilder $builder): void {
        // Optional home
        $builder->connect('/', ['controller' => 'LinguisticDescriptions', 'action' => 'index']);

        // Your modal route
        $builder->connect(
            '/modal/form/:model/:id/:context',
            ['controller' => 'Modal', 'action' => 'form'],
            [
                'pass' => ['model', 'id', 'context'],
                'id' => '\d+',
            ]
        );

        // Fallbacks like /lemon-tools/{controller}/{action}/*
        $builder->fallbacks(DashedRoute::class);
    });
};
