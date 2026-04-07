<?php
declare(strict_types=1);

namespace Workbench\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Workbench\Service\WorkbenchService;

final class ExportCommand extends Command
{
    public function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser = parent::buildOptionParser($parser);

        $parser->setDescription('Export Workbench artifacts (Structurizr/Postman/Cypress).')
            ->addArgument('target', [
                'help' => 'What to export: all|structurizr|postman|cypress',
                'required' => false,
                'default' => 'all',
            ])
            ->addOption('run', [
                'help' => 'After exporting Structurizr DSL, run the Structurizr CLI. '
                    . 'Value is the CLI sub-command: validate|export|push|pull (default: validate).',
                'default' => '',
            ])
            ->addOption('cli-args', [
                'help' => 'Extra arguments forwarded to structurizr.sh (comma-separated key=value pairs, e.g. "-format=json,-output=/tmp/out").',
                'default' => '',
            ]);

        return $parser;
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $target = strtolower((string)($args->getArgument('target') ?? 'all'));
        $svc = new WorkbenchService();

        try {
            match ($target) {
                'all' => $svc->exportAll(),
                'structurizr' => $svc->exportStructurizr(),
                'postman' => $svc->exportPostman(),
                'cypress' => $svc->exportCypress(),
                default => throw new \InvalidArgumentException("Unknown target '{$target}'"),
            };
        } catch (\Throwable $e) {
            $io->err('❌ Export failed: ' . $e->getMessage());
            return self::CODE_ERROR;
        }

        $io->out("✅ Export complete: {$target}");

        // Optionally run the Structurizr CLI after export
        $run = (string)$args->getOption('run');
        if ($run !== '' && in_array($target, ['all', 'structurizr'], true)) {
            $io->out("🔧 Running Structurizr CLI: {$run}");

            $extraArgs = [];
            $cliArgsRaw = (string)$args->getOption('cli-args');
            if ($cliArgsRaw !== '') {
                foreach (explode(',', $cliArgsRaw) as $pair) {
                    $parts = explode('=', $pair, 2);
                    $extraArgs[trim($parts[0])] = trim($parts[1] ?? '');
                }
            }

            $result = $svc->runStructurizrCli($run, $extraArgs);

            if ($result['output'] !== '') {
                $io->out($result['output']);
            }

            if ($result['exit_code'] !== 0) {
                $io->err("❌ Structurizr CLI exited with code {$result['exit_code']}");
                return self::CODE_ERROR;
            }

            $io->out('✅ Structurizr CLI completed successfully.');
        }

        return self::CODE_SUCCESS;
    }
}
