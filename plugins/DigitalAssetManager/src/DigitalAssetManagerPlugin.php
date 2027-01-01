<?php
declare(strict_types=1);

namespace DigitalAssetManager;

use Cake\Console\CommandCollection;
use Cake\Core\BasePlugin;
use Cake\Core\ContainerInterface;
use Cake\Core\PluginApplicationInterface;
use Cake\Http\MiddlewareQueue;
use Cake\Routing\RouteBuilder;
use DigitalAssetManager\Command\LiveDataAuditCommand;
use DigitalAssetManager\Command\MigrationRehearsalCommand;

/**
 * DigitalAssetManager plugin
 *
 * Canonical CakePHP 5 implementation of the STEN digital asset management
 * subsystem. This is the authoritative plugin class; the legacy reference
 * copy in plugins/cakephp-digital-asset-manager-master is retained for
 * reference only and is NOT loaded.
 *
 * @see docs/DAM-destructive-migration-audit.md  Audit of tables to be cleaned up
 */
class DigitalAssetManagerPlugin extends BasePlugin
{
    /**
     * Routes are defined in config/routes.php.
     *
     * @param \Cake\Routing\RouteBuilder $routes The route builder to update.
     * @return void
     */
    public function routes(RouteBuilder $routes): void
    {
        parent::routes($routes);
    }

    /**
     * @param \Cake\Http\MiddlewareQueue $middlewareQueue The middleware queue to update.
     * @return \Cake\Http\MiddlewareQueue
     */
    public function middleware(MiddlewareQueue $middlewareQueue): MiddlewareQueue
    {
        return $middlewareQueue;
    }

    /**
     * @param \Cake\Console\CommandCollection $commands The command collection to update.
     * @return \Cake\Console\CommandCollection
     */
    public function console(CommandCollection $commands): CommandCollection
    {
        $commands = parent::console($commands);
        $commands->add('digital_asset_manager.live_data_audit', LiveDataAuditCommand::class);
        $commands->add('digital_asset_manager.migration_rehearsal', MigrationRehearsalCommand::class);

        return $commands;
    }

    /**
     * @param \Cake\Core\ContainerInterface $container The Container to update.
     * @return void
     */
    public function services(ContainerInterface $container): void
    {
    }
}
