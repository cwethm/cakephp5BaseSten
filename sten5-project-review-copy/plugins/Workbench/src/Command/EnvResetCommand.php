<?php
declare(strict_types=1);

namespace Workbench\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Workbench\Service\TestHarnessService;

/**
 * Reset the test environment to a known-good baseline for agent lab loops.
 *
 * Responsibilities (best-effort):
 * - Clear Cake caches
 * - Clear tmp/cache directories
 * - (Optional) drop/create database
 * - Run migrations
 * - Write deterministic artifacts: plan.json, summary.json, failing_tests.json
 */
final class EnvResetCommand extends Command
{
    public function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser = parent::buildOptionParser($parser);

        return $parser
            ->setDescription('Reset environment (cache/tmp, migrations, optional DB drop/create) and write reports.')
            ->addOption('run-id', ['help' => 'Run identifier (used for report directory). Optional.', 'default' => null])
            ->addOption('connection', ['help' => 'Connection name to migrate (default: test, falling back to default).', 'default' => 'test'])
            ->addOption('db-suffix', ['help' => 'Append suffix to database name for isolated per-attempt DBs (e.g. attempt-001).', 'default' => null])
            ->addOption('drop-create', ['help' => 'Attempt to drop & recreate database (requires privileges).', 'boolean' => true, 'default' => false])
            ->addOption('migrate', ['help' => 'Run migrations (default true).', 'boolean' => true, 'default' => true])
            ->addOption('clear-cache', ['help' => 'Clear Cake caches (default true).', 'boolean' => true, 'default' => true])
            ->addOption('clear-tmp', ['help' => 'Clear tmp/cache directories (default true).', 'boolean' => true, 'default' => true]);
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $service = new TestHarnessService();

        $runId = (string)($args->getOption('run-id') ?? '');
        $connection = (string)($args->getOption('connection') ?? 'test');
        $dbSuffix = $args->getOption('db-suffix');
        $dbSuffix = is_string($dbSuffix) && $dbSuffix !== '' ? $dbSuffix : null;

        $plan = $service->buildPlan([
            'run_id' => $runId !== '' ? $runId : null,
            'invoked_by' => 'cli',
            'command' => implode(' ', $_SERVER['argv'] ?? []),
            'cwd' => getcwd(),
            // This command doesn't execute suites; keep a stable suites list for contract consistency.
            'suites' => ['phpunit'],
            'mode' => 'focused',
            'tags' => array_values(array_filter([
                'envreset',
                $dbSuffix ? ('db-suffix:' . $dbSuffix) : null,
            ])),
            'include' => ['app'],
            'exclude' => [],
        ]);

        $reportDirAbs = $service->makeReportDir($plan['request']['run_id']);
        $service->writeJson($reportDirAbs . 'plan.json', $plan);

        $res = $service->envReset($plan, [
            'connection' => $connection,
            'db_suffix' => $dbSuffix,
            'drop_create' => (bool)$args->getOption('drop-create'),
            'migrate' => (bool)$args->getOption('migrate'),
            'clear_cache' => (bool)$args->getOption('clear-cache'),
            'clear_tmp' => (bool)$args->getOption('clear-tmp'),
        ]);

        $service->writeJson($res['report_dir_abs'] . 'summary.json', $res['summary']);
        $service->writeJson($res['report_dir_abs'] . 'failing_tests.json', $res['failing']);

        $io->out('Wrote plan.json, summary.json, failing_tests.json');

        // Machine-readable tail lines for agent tooling (keep these LAST).
        $io->out('WORKBENCH_REPORT_DIR=' . $res['summary']['environment']['paths']['report_dir']);
        $io->out('WORKBENCH_STATUS=' . $res['summary']['run']['status']);

        return (int)$res['summary']['run']['exit_code'];
    }
}
