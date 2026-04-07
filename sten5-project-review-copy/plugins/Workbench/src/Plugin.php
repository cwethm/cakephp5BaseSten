<?php
declare(strict_types=1);

namespace Workbench;

use Cake\Console\CommandCollection;
use Cake\Core\BasePlugin;
use Cake\Core\Configure;
use Cake\Http\MiddlewareQueue;

use Workbench\Command\TestPlanCommand;
use Workbench\Command\TestRunCommand;
use Workbench\Command\TestSmokeCommand;
use Workbench\Command\TestTriageCommand;
use Workbench\Command\EnvResetCommand;
use Workbench\Command\GenerateBundleCommand;
use Workbench\Command\ValidateCommand;
use Workbench\Command\ExportCommand;
use Workbench\Middleware\WorkbenchDbScopeMiddleware;

final class Plugin extends BasePlugin
{
    /**
     * Test-lab only middleware: allows Postman/Newman/Cypress to scope requests to per-attempt DBs.
     *
     * Enable via: WORKBENCH_ENABLE_DB_SCOPE=1 (and debug=true)
     */
    public function middleware(MiddlewareQueue $middlewareQueue): MiddlewareQueue
    {
        $enabled = (string)env('WORKBENCH_ENABLE_DB_SCOPE', '') === '1' && (bool)Configure::read('debug');
        if ($enabled) {
            // Put early so it applies before controllers/ORM work.
            $middlewareQueue->add(new WorkbenchDbScopeMiddleware());
        }

        return $middlewareQueue;
    }

    public function console(CommandCollection $commands): CommandCollection
    {
        $commands->add('workbench validate', ValidateCommand::class);
        $commands->add('workbench export', ExportCommand::class);

        // Test harness (deterministic outputs for agent tooling)
        $commands->add('workbench test:plan', TestPlanCommand::class);
        $commands->add('workbench test:smoke', TestSmokeCommand::class);
        $commands->add('workbench test:run', TestRunCommand::class);
        $commands->add('workbench test:triage', TestTriageCommand::class);

        // Environment helpers (for agent lab runs)
        $commands->add('workbench env:reset', EnvResetCommand::class);

        // Test generators (template-based test creation)
        $commands->add('workbench generate:bundle', GenerateBundleCommand::class);

        return $commands;
    }
}
