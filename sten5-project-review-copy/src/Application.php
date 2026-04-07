<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     3.3.0
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App;

use Cake\Core\Configure;
use Cake\Core\ContainerInterface;
use Cake\Datasource\FactoryLocator;
use Cake\Error\Middleware\ErrorHandlerMiddleware;
use Cake\Http\BaseApplication;
use Cake\Http\Middleware\BodyParserMiddleware;
use Cake\Http\Middleware\CsrfProtectionMiddleware;
use Cake\Http\MiddlewareQueue;
use Cake\ORM\Locator\TableLocator;
use Cake\Routing\Middleware\AssetMiddleware;
use Cake\Routing\Middleware\RoutingMiddleware;
use Authentication\AuthenticationService;
 use Authentication\AuthenticationServiceInterface;
 use Authentication\AuthenticationServiceProviderInterface;
 use Authentication\Identifier\AbstractIdentifier;
 use Authentication\Identifier\IdentifierInterface;
 use Authentication\Middleware\AuthenticationMiddleware;
 use Cake\Routing\Router;
 use Psr\Http\Message\ServerRequestInterface;
//use App\Traits\FileStorageBootstrapTrait;
use App\Storage\StorageManager;
// use PhpCollective\Infrastructure\Storage\FileStorage;
// use League\Flysystem\Local\LocalFilesystemAdapter;
// use League\Flysystem\Filesystem;
use League\Flysystem\Filesystem;
use League\Flysystem\Local\LocalFilesystemAdapter;
use PhpCollective\Infrastructure\Storage\FileStorage;
use PhpCollective\Infrastructure\Storage\StorageService;
use PhpCollective\Infrastructure\Storage\StorageAdapterFactory;
/**
 * Application setup class.
 *
 * This defines the bootstrapping logic and middleware layers you
 * want to use in your application.
 *
 * @extends \Cake\Http\BaseApplication<\App\Application>
 */
class Application extends BaseApplication implements AuthenticationServiceProviderInterface
{
    //use FileStorageBootstrapTrait;
    /**
     * Load all the application configuration and bootstrap logic.
     *
     * @return void
     */
    public function bootstrap(): void
    {

        // Call parent to load bootstrap from files.
        parent::bootstrap();
        // Inside bootstrap()

        // Create adapter (e.g., for local filesystem)
        $adapter = new LocalFilesystemAdapter(ROOT .DS. 'files');
        $filesystem = new Filesystem($adapter);

        // Instantiate factory and storage service
        $adapterFactory = new StorageAdapterFactory();
        $storageService = new StorageService($adapterFactory);

        // Register adapter config
        $storageService->addAdapterConfig('Local', Filesystem::class, ['adapter' => $adapter]);

        // Create FileStorage and inject services
        $fileStorage = new FileStorage($storageService);

        // Write to Configure so the behavior can use it
        Configure::write('FileStorage.behaviorConfig', [
            'fileStorage' => $fileStorage,
            'defaultStorageConfig' => 'Local',
        ]);
        $this->addPlugin('Workbench');
        $this->addPlugin('Authentication');
        // $this->addPlugin('Dereuromark/FileStorage', ['bootstrap' => true, 'routes' => true]);
//	$this->addPlugin('Corvus/LanguageDictionary');
	//$this->addPlugin('FileStorage');
	// Loads plugins from config/plugins.php
	$this->addPlugin('Usermgmt');
    }

    /**
     * Setup the middleware queue your application will use.
     *
     * @param \Cake\Http\MiddlewareQueue $middlewareQueue The middleware queue to setup.
     * @return \Cake\Http\MiddlewareQueue The updated middleware queue.
     */
    public function middleware(MiddlewareQueue $middlewareQueue): MiddlewareQueue
    {
        $middlewareQueue
            // Catch any exceptions in the lower layers,
            // and make an error page/response
            ->add(new ErrorHandlerMiddleware(Configure::read('Error'), $this))

            // Handle plugin/theme assets like CakePHP normally does.
            ->add(new AssetMiddleware([
                'cacheTime' => Configure::read('Asset.cacheTime'),
            ]))

            // Add routing middleware.
            // If you have a large number of routes connected, turning on routes
            // caching in production could improve performance.
            // See https://github.com/CakeDC/cakephp-cached-routing
            ->add(new RoutingMiddleware($this))

            // Parse various types of encoded request bodies so that they are
            // available as array through $request->getData()
            // https://book.cakephp.org/5/en/controllers/middleware.html#body-parser-middleware
            ->add(new BodyParserMiddleware())
	    ->add(new AuthenticationMiddleware($this))
            // Cross Site Request Forgery (CSRF) Protection Middleware
            // https://book.cakephp.org/5/en/security/csrf.html#cross-site-request-forgery-csrf-middleware
            ->add(new CsrfProtectionMiddleware([
                'httponly' => true,
            ]));

        return $middlewareQueue;
    }

    /**
     * Register application container services.
     *
     * @param \Cake\Core\ContainerInterface $container The Container to update.
     * @return void
     * @link https://book.cakephp.org/5/en/development/dependency-injection.html#dependency-injection
     */
    public function services(ContainerInterface $container): void
    {
    }

    public function getAuthenticationService(ServerRequestInterface $request): AuthenticationServiceInterface
        {
                $service = new AuthenticationService();

                // Define where users should be redirected to when they are not authenticated
                $service->setConfig([
                        'unauthenticatedRedirect' => Router::url([
                                        'prefix' => false,
                                        'plugin' => 'Usermgmt',
                                        'controller' => 'Users',
                                        'action' => 'login',
                        ]),
                        'queryParam' => 'redirect',
                ]);

                // Load the authenticators. Session should be first.
                $service->loadAuthenticator('Authentication.Session');

                return $service;
        }

}
