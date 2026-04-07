<?php
declare(strict_types=1);

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {
    $routes->plugin(
        'DigitalAssetManager',
        ['path' => '/digital-asset-manager'],
        function (RouteBuilder $builder): void {
            $builder->fallbacks(DashedRoute::class);
        }
    );
};
