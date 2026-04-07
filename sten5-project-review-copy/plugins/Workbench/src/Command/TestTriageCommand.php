<?php
declare(strict_types=1);

namespace Workbench\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\Core\Plugin;
use Workbench\Service\TestHarnessService;

/**
 * Rebuild failing_tests.json from existing raw suite reports.
 *
 * MVP: focuses on PHPUnit JUnit parsing.
 */
final class TestTriageCommand extends Command
{
    public function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser = parent::buildOptionParser($parser);

        return $parser
            ->setDescription('Rebuild failing_tests.json from raw reports in an existing report directory.')
            ->addOption('report-dir', [
                'help' => 'Relative path under plugin root, e.g. workbench/generated/reports/<run_id>',
                'default' => null,
            ])
            ->addOption('suite', [
                'help' => 'Test suite to analyze: phpunit,newman,cypress,all',
                'default' => 'all',
            ])
            ->addOption('type', [
                'help' => 'Filter by failure type: fixture,assertion,error,timeout,all',
                'default' => 'all',
            ])
            ->addOption('severity', [
                'help' => 'Filter by severity: critical,high,medium,low,all',
                'default' => 'all',
            ])
            ->addOption('output', [
                'help' => 'Output format: json,table,summary',
                'default' => 'json',
            ])
            ->addOption('latest', [
                'help' => 'Use the latest report directory automatically',
                'boolean' => true,
            ]);
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $rel = (string)($args->getOption('report-dir') ?? '');
        if ($rel === '') {
            $io->err('Missing --report-dir');
            return static::CODE_ERROR;
        }
        $abs = Plugin::path('Workbench') . trim($rel, "/\\") . DIRECTORY_SEPARATOR;
        if (!is_dir($abs)) {
            $io->err('Report directory not found: ' . $abs);
            return static::CODE_ERROR;
        }

        $service = new TestHarnessService();

        // Best-effort: derive run id from folder name.
        $runId = basename(rtrim($abs, DIRECTORY_SEPARATOR));
        $junit = $abs . 'phpunit/junit.xml';

        $failures = [];
        if (is_file($junit)) {
            $parsed = $service->parsePhpunitJunitFile($junit);
            $failures = $parsed['failures'];
        }

        $failing = [
            'schema' => TestHarnessService::SCHEMA_FAILING,
            'schema_version' => '1.0.0',
            'run_id' => $runId,
            'generated_at' => gmdate('c'),
            'failures' => array_values($failures),
        ];

        $service->writeJson($abs . 'failing_tests.json', $failing);
        $io->out('WORKBENCH_REPORT_DIR=' . $rel);
        $io->out('Rebuilt failing_tests.json');

        return static::CODE_SUCCESS;
    }
}
