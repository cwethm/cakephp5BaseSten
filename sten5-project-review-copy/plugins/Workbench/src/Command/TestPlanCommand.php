<?php
declare(strict_types=1);

namespace Workbench\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Workbench\Service\TestHarnessService;

/**
 * Build a deterministic test execution plan (mechanical).
 */
final class TestPlanCommand extends Command
{
    public function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser = parent::buildOptionParser($parser);

        return $parser
            ->setDescription('Generate a deterministic workbench test execution plan (plan.json).')
            ->addOption('run-id', ['help' => 'Run identifier (used for report directory).', 'default' => null])
            ->addOption('suite', ['help' => 'Comma-separated suites: phpunit,newman,cypress', 'default' => 'phpunit'])
            ->addOption('mode', ['help' => 'Execution mode: full|smoke|changed_only|focused', 'default' => 'full'])
            ->addOption('tags', ['help' => 'Comma-separated tags (e.g. P0,auth).', 'default' => ''])
            ->addOption('changed-files', ['help' => 'Comma-separated changed file paths.', 'default' => ''])
            ->addOption('include', ['help' => 'Comma-separated selectors (e.g. plugin:LanguageDictionary,path:src).', 'default' => ''])
            ->addOption('exclude', ['help' => 'Comma-separated selectors to exclude.', 'default' => '']);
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

        $plan = $service->buildPlan([
            'run_id' => $runId !== '' ? $runId : null,
            'invoked_by' => 'cli',
            'command' => implode(' ', $_SERVER['argv'] ?? []),
            'cwd' => getcwd(),
            'suites' => $suites,
            'mode' => (string)$args->getOption('mode'),
            'tags' => $tags,
            'changed_files' => $changed,
            'include' => $include,
            'exclude' => $exclude,
        ]);

        $reportDirAbs = $service->makeReportDir($plan['request']['run_id']);
        $service->writeJson($reportDirAbs . 'plan.json', $plan);

        $io->out('WORKBENCH_REPORT_DIR=' . $plan['artifacts']['report_dir']);
        $io->out('Wrote plan.json');

        return static::CODE_SUCCESS;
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
