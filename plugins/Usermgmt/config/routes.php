<?php
use Cake\Routing\RouteBuilder;
use Cake\Routing\Route\DashedRoute;

return static function (RouteBuilder $routes) {
	$routes->connect('/login/*', ['controller'=>'Users', 'action'=>'login', 'plugin'=>'Usermgmt']);
	$routes->connect('/logout', ['controller'=>'Users', 'action'=>'logout', 'plugin'=>'Usermgmt']);
	$routes->connect('/forgotPassword', ['controller'=>'Users', 'action'=>'forgotPassword', 'plugin'=>'Usermgmt']);
	$routes->connect('/emailVerification', ['controller'=>'Users', 'action'=>'emailVerification', 'plugin'=>'Usermgmt']);
	$routes->connect('/activatePassword', ['controller'=>'Users', 'action'=>'activatePassword', 'plugin'=>'Usermgmt']);
	$routes->connect('/register', ['controller'=>'Users', 'action'=>'register', 'plugin'=>'Usermgmt']);
	$routes->connect('/dashboard', ['controller'=>'Users', 'action'=>'dashboard', 'plugin'=>'Usermgmt']);
	$routes->connect('/contactUs', ['controller'=>'UserContacts', 'action'=>'contactUs', 'plugin'=>'Usermgmt']);
	$routes->connect('/userVerification/*', ['controller'=>'Users', 'action'=>'userVerification', 'plugin'=>'Usermgmt']);
	$routes->connect('/accessDenied', ['controller'=>'Users', 'action'=>'accessDenied', 'plugin'=>'Usermgmt']);
	$routes->connect('/myprofile', ['controller'=>'Users', 'action'=>'myprofile', 'plugin'=>'Usermgmt']);
	$routes->connect('/editProfile', ['controller'=>'Users', 'action'=>'editProfile', 'plugin'=>'Usermgmt']);
	$routes->connect('/StaticPages/*', ['controller'=>'StaticPages', 'action'=>'preview', 'plugin'=>'Usermgmt']);

    $routes->plugin(
        'Usermgmt',
        ['path' => '/usermgmt'],
        function (RouteBuilder $routes) {
            $routes->fallbacks();
        }
    );
};