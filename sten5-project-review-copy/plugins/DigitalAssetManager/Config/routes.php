<?php
use Cake\Routing\RouteBuilder;
use Cake\Routing\Router;

return static function (RouteBuilder $routes) {
    $routes->plugin(
        'DigitalAssetManager',
        ['path' => '/digital-asset-manager'],
        function (RouteBuilder $builder) {
            // Example detach route
            $builder->connect('/attachments/detach/:id', [
                'controller' => 'Attachments',
                'action' => 'detach',
            ])->setPass(['id'])->setMethods(['POST', 'GET']);
        }
    );
};
