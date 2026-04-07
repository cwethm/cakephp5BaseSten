<?php
declare(strict_types=1);

namespace Workbench\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Workbench\Service\TestHarnessService;

/**
 * Execute tests and produce deterministic artifacts:
 * - plan.json
 * - summary.json
 * - failing_tests.json
 */
final class TestRunCommand extends Command
{
    public function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser = parent::buildOptionParser($parser);

        return $parser
            ->setDescription('Run workbench test suites and write plan/summary/failing reports.')
            ->addOption('run-id', ['help' => 'Run identifier (used for report directory).', 'default' => null])
            ->addOption('suite', ['help' => 'Comma-separated suites: phpunit,newman,cypress', 'default' => 'phpunit'])
            ->addOption('mode', ['help' => 'Execution mode: full|smoke|changed_only|focused', 'default' => 'full'])
            ->addOption('tags', ['help' => 'Comma-separated tags (e.g. P0,auth).', 'default' => ''])
            ->addOption('changed-files', ['help' => 'Comma-separated changed file paths.', 'default' => ''])
            ->addOption('include', ['help' => 'Comma-separated selectors (e.g. plugin:LanguageDictionary,path:src).', 'default' => ''])
            ->addOption('exclude', ['help' => 'Comma-separated selectors to exclude.', 'default' => ''])
            ->addOption('connection', ['help' => 'Connection name for DB-scoped runs (default: test, falling back to default).', 'default' => 'test'])
            ->addOption('db-suffix', ['help' => 'Append suffix to database name for isolated per-attempt DBs (e.g. attempt-001).', 'default' => null])
            ->addOption('filter', ['help' => 'Filter tests by name or pattern (e.g. OptionResolverServiceTest).', 'default' => null])
            ->addOption('coverage', ['help' => 'Generate code coverage reports.', 'boolean' => true])
            ->addOption('parallel', ['help' => 'Run tests in parallel processes.', 'boolean' => false])
            ->addOption('timeout', ['help' => 'Test execution timeout in seconds.', 'default' => 300])
            ->addOption('environment', ['help' => 'Test environment: default|isolated', 'default' => 'default'])
            ->addOption('report-format', ['help' => 'Report format: json|junit|html', 'default' => 'json']);
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $service = new TestHarnessService();

        $runId = (string)($args->getOption('run-id') ?? '');
        $suites = $this->csv($args->getOption('suite'));
        $tags = $this->csv($args->getOption('tags'));
        $changed = $this->csv($args->getOption('changed-files'));
        $include = $this->csv($args->getOption('include'));
        $exclude = $this->csv($args->getOption('exclude'));

        $connection = (string)($args->getOption('connection') ?? 'test');
        $dbSuffix = $args->getOption('db-suffix');
        $dbSuffix = is_string($dbSuffix) && $dbSuffix !== '' ? $dbSuffix : null;
        
        // Additional options
        $filter = (string)($args->getOption('filter') ?? '');
        $coverage = (bool)($args->getOption('coverage') ?? true);
        $parallel = (bool)($args->getOption('parallel') ?? false);
        $timeout = (int)($args->getOption('timeout') ?? 300);
        $environment = (string)($args->getOption('environment') ?? 'default');
        $reportFormat = (string)($args->getOption('report-format') ?? 'json');

        // Add traceability tags (does not affect execution semantics).
        if ($dbSuffix) {
            $tags[] = 'db-suffix:' . $dbSuffix;
        }
        if ($connection !== 'test') {
            $tags[] = 'connection:' . $connection;
        }
        $tags = array_values(array_unique($tags));

        $plan = $service->buildPlan([
            'run_id' => $runId !== '' ? $runId : null,
            'invoked_by' => 'cli',
            'command' => implode(' ', $_SERVER['argv'] ?? []),
            'cwd' => getcwd(),
            'connection' => $connection,
            'db_suffix' => $dbSuffix,
            'suites' => $suites,
            'mode' => (string)$args->getOption('mode'),
            'tags' => $tags,
            'changed_files' => $changed,
            'include' => $include,
            'exclude' => $exclude,
            'filter' => $filter,
            'coverage' => $coverage,
            'parallel' => $parallel,
            'timeout' => $timeout,
            'environment' => $environment,
            'report_format' => $reportFormat,
        ]);

        $reportDirAbs = $service->makeReportDir($plan['request']['run_id']);
        $service->writeJson($reportDirAbs . 'plan.json', $plan);

        $run = $service->run($plan, [
            'connection' => $connection,
            'db_suffix' => $dbSuffix,
            'filter' => $filter,
            'coverage' => $coverage,
            'parallel' => $parallel,
            'timeout' => $timeout,
            'environment' => $environment,
            'report_format' => $reportFormat,
        ]);
        $service->writeJson($run['report_dir_abs'] . 'summary.json', $run['summary']);
        $service->writeJson($run['report_dir_abs'] . 'failing_tests.json', $run['failing']);

        $io->out('Wrote plan.json, summary.json, failing_tests.json');

        // Machine-readable tail lines for agent tooling (keep these LAST).
        $io->out('WORKBENCH_REPORT_DIR=' . $run['summary']['environment']['paths']['report_dir']);
        $io->out('WORKBENCH_STATUS=' . $run['summary']['run']['status']);

        return (int)$run['summary']['run']['exit_code'];
    }

    /** @return list<string> */
    private function csv(mixed $value): array
    {
        $s = trim((string)($value ?? ''));
        if ($s === '') {
            return [];
        }
        return array_values(array_filter(array_map('trim', explode(',', $s)), fn($v) => $v !== ''));
    }
}
