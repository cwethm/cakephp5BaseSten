<?php
declare(strict_types=1);

use Cake\Routing\RouteBuilder;

/** @var \Cake\Routing\RouteBuilder $routes */
$routes->plugin(
    'DigitalAssetManager',
    ['path' => '/digital-asset-manager'],
    function (RouteBuilder $builder): void {
        // Private download endpoint (permission-gated, controller-served)
        $builder->connect('/assets/{id}/download', [
            'controller' => 'Assets',
            'action' => 'download',
        ], [
            'methods' => ['GET'],
            'id' => '\d+',
            'pass' => ['id'],
        ]);
        $builder->connect('/assets/upload-validate', [
            'controller' => 'Assets',
            'action' => 'uploadValidate',
        ], [
            'methods' => ['POST'],
        ]);
        $builder->connect('/assets/picker-search', [
            'controller' => 'Assets',
            'action' => 'pickerSearch',
        ], [
            'methods' => ['GET'],
        ]);
        $builder->connect('/attachments/attach', [
            'controller' => 'Attachments',
            'action' => 'attach',
        ], [
            'methods' => ['POST'],
        ]);

        // Phase 1/2: read-only asset browsing
        $builder->resources('Assets', [
            'only' => ['index', 'view'],
        ]);
        $builder->resources('AssetTypes', ['only' => ['index', 'view']]);

        $builder->fallbacks();
    }
);
