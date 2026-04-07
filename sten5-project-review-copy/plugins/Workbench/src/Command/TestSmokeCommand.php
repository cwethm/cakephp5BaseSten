<?php
declare(strict_types=1);

namespace Workbench\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Workbench\Service\TestHarnessService;

/**
 * Fast preflight checks to fail early when the environment/app cannot run.
 *
 * Writes deterministic artifacts:
 * - plan.json
 * - summary.json
 * - failing_tests.json
 */
final class TestSmokeCommand extends Command
{
    public function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser = parent::buildOptionParser($parser);

        return $parser
            ->setDescription('Run fast smoke/preflight checks and write plan/summary/failing reports.')
            ->addOption('run-id', ['help' => 'Run identifier (used for report directory). Optional.', 'default' => null])
            ->addOption('connection', ['help' => 'Connection name to test (default: test, falling back to default).', 'default' => 'test'])
            ->addOption('db-suffix', ['help' => 'Append suffix to database name for isolated per-attempt DBs (e.g. attempt-001).', 'default' => null]);
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $service = new TestHarnessService();

        $runId = (string)($args->getOption('run-id') ?? '');
        $connection = (string)($args->getOption('connection') ?? 'test');
        $dbSuffix = $args->getOption('db-suffix');
        $dbSuffix = is_string($dbSuffix) && $dbSuffix !== '' ? $dbSuffix : null;

        $tags = ['P0', 'smoke'];
        if ($dbSuffix) {
            $tags[] = 'db-suffix:' . $dbSuffix;
        }
        if ($connection !== 'test') {
            $tags[] = 'connection:' . $connection;
        }

        $plan = $service->buildPlan([
            'run_id' => $runId !== '' ? $runId : null,
            'invoked_by' => 'cli',
            'command' => implode(' ', $_SERVER['argv'] ?? []),
            'cwd' => getcwd(),
            'connection' => $connection,
            'db_suffix' => $dbSuffix,
            // Keep suites present for schema compatibility even though smoke does not execute them.
            'suites' => ['phpunit', 'newman', 'cypress'],
            'mode' => 'smoke',
            'tags' => $tags,
            'changed_files' => [],
            'include' => [],
            'exclude' => [],
        ]);

        $reportDirAbs = $service->makeReportDir($plan['request']['run_id']);
        $service->writeJson($reportDirAbs . 'plan.json', $plan);

        $run = $service->smoke($plan, [
            'connection' => $connection,
            'db_suffix' => $dbSuffix,
        ]);
        $service->writeJson($run['report_dir_abs'] . 'summary.json', $run['summary']);
        $service->writeJson($run['report_dir_abs'] . 'failing_tests.json', $run['failing']);

        $io->out('Wrote plan.json, summary.json, failing_tests.json');

        // Machine-readable tail lines for agent tooling (keep these LAST).
        $io->out('WORKBENCH_REPORT_DIR=' . $run['summary']['environment']['paths']['report_dir']);
        $io->out('WORKBENCH_STATUS=' . $run['summary']['run']['status']);

        return (int)$run['summary']['run']['exit_code'];
    }
}
