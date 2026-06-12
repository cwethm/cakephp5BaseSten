<?php
declare(strict_types=1);

use Cake\Routing\RouteBuilder;

/** @var \Cake\Routing\RouteBuilder $routes */
$routes->plugin(
    'DigitalAssetManager',
    ['path' => '/digital-asset-manager'],
    function (RouteBuilder $builder): void {
        // Phase 1: read-only asset browsing
        $builder->resources('Assets', ['only' => ['index', 'view']]);
        $builder->resources('AssetTypes', ['only' => ['index', 'view']]);

        $builder->fallbacks();
    }
);
