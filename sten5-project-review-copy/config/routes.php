<?php
/*/**
 * Routes configuration.
 * 
 * CakePHP 5 Media Management System Routes
 * (including Uploads, Admin Media Browser, Secure Downloads)
 */
// use Cake\Routing\Route\DashedRoute;
// use Cake\Routing\RouteBuilder;

// return function (RouteBuilder $routes): void {
//     $routes->setRouteClass(DashedRoute::class);

//     $routes->scope('/', function (RouteBuilder $builder): void {
//         $builder->connect('/', ['controller' => 'Pages', 'action' => 'display', 'home']);
//         $builder->connect('/pages/*', 'Pages::display');
//         $builder->connect(
//             '/detach/:joinTable/:id',
//             ['controller' => 'Attachments', 'action' => 'detach']
//         )
//         ->setPass(['joinTable', 'id'])
//         ->setMethods(['POST']);

//         $builder->fallbacks(); // Regular fallback
//     });
// };*/
?>
<?php
/**
 * Routes configuration.
 * 
 * CakePHP 5 Media Management System Routes
 * (including Uploads, Admin Media Browser, Secure Downloads)
 */
use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        // Homepage route
        $builder->connect('/', [
            'controller' => 'Pages', 
            'action' => 'display', 
            'home'
        ]);

        // Pages controller catch-all
        $builder->connect('/pages/*', 
            ['controller' => 'Pages', 'action' => 'display']
        );


        // Plugin route for detaching attachments
        $builder->connect(
            '/detach/{joinTable}/{id}',
            [
                'plugin' => 'DigitalAssetManager', // Add plugin key
                'controller' => 'Attachments', 
                'action' => 'detach'
            ]
        )
        ->setPass(['joinTable', 'id'])
        ->setMethods(['POST'])
        ->setPatterns([
            'id' => '[0-9]+',
            'joinTable' => '[a-zA-Z_]+'
        ]);
        $builder->connect(
            '/attach/record/:table',
            ['controller' => 'Attach', 'action' => 'record'],
            ['pass' => ['table']]
        );

        // Fallback routes
        $builder->fallbacks(DashedRoute::class);
    });
    // in plugins/LemonTools/config/routes.php
    $routes->connect('/options/value', ['controller' => 'Options', 'action' => 'value', 'plugin' => 'LemonTools']);
    // config/routes.php
    $routes->setExtensions(['json']); // allow .json
    $routes->scope('/options', function ($routes) {
        $routes->connect('/value-for-attribute/:id', ['controller' => 'Options', 'action' => 'valueForAttribute'])
               ->setPass(['id'])
               ->setMethods(['GET']);
    });


    // Optional: Add plugin routes here if needed
    // $routes->scope('/plugin', function (RouteBuilder $builder) {
    //     $builder->fallbacks(DashedRoute::class);
    // });
};