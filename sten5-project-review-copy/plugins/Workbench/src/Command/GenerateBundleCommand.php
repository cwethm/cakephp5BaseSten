<?php
declare(strict_types=1);

namespace Workbench\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Workbench\Service\BundleGeneratorService;

/**
 * Generate PHPUnit test bundles for UI primitives.
 *
 * Usage:
 *   bin/cake workbench generate:bundle data_bootstrap_card
 *   bin/cake workbench generate:bundle data_table --force
 *   bin/cake workbench generate:bundle --list
 */
final class GenerateBundleCommand extends Command
{
    public function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser = parent::buildOptionParser($parser);

        return $parser
            ->setDescription('Generate PHPUnit test bundles for UI primitives.')
            ->addArgument('bundle', [
                'help' => 'Bundle name (e.g. data_bootstrap_card, data_table) or --list to see available bundles',
                'required' => false,
            ])
            ->addOption('list', [
                'help' => 'List available bundles',
                'short' => 'l',
                'boolean' => true,
            ])
            ->addOption('output-dir', [
                'help' => 'Output directory for generated tests (default: tests/TestCase/Ui)',
                'default' => 'tests/TestCase/Ui',
            ])
            ->addOption('force', [
                'help' => 'Overwrite existing files',
                'short' => 'f',
                'boolean' => true,
            ]);
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $service = new BundleGeneratorService();

        // List available bundles
        if ($args->getOption('list')) {
            $this->listBundles($service, $io);
            return static::CODE_SUCCESS;
        }

        $bundleName = $args->getArgument('bundle');
        if (!$bundleName) {
            $io->err('❌ Bundle name required. Use --list to see available bundles.');
            return static::CODE_ERROR;
        }

        $outputDir = (string)$args->getOption('output-dir');
        $force = (bool)$args->getOption('force');

        // Resolve relative paths from current working directory
        if (!str_starts_with($outputDir, '/')) {
            $outputDir = getcwd() . DIRECTORY_SEPARATOR . $outputDir;
        }

        try {
            $results = $service->generate($bundleName, $outputDir, $force);
        } catch (\Throwable $e) {
            $io->err('❌ Generation failed: ' . $e->getMessage());
            return static::CODE_ERROR;
        }

        $this->displayResults($results, $io);

        $hasErrors = array_filter($results, fn($r) => $r['status'] === 'error');
        return empty($hasErrors) ? static::CODE_SUCCESS : static::CODE_ERROR;
    }

    private function listBundles(BundleGeneratorService $service, ConsoleIo $io): void
    {
        $bundles = $service->availableBundles();
        
        $io->out('📦 Available test bundles:');
        $io->out('');
        
        foreach ($bundles as $name => $config) {
            $io->out("  <info>{$name}</info>");
            $io->out("    Class prefix: {$config['class_prefix']}");
            $io->out("    Templates: " . implode(', ', $config['templates']));
            $io->out('');
        }
        
        $io->out('Usage:');
        $io->out('  bin/cake workbench generate:bundle <bundle_name>');
        $io->out('  bin/cake workbench generate:bundle <bundle_name> --force');
    }

    private function displayResults(array $results, ConsoleIo $io): void
    {
        $io->out('');
        $io->out('📋 Generation results:');
        $io->out('');

        foreach ($results as $result) {
            $status = match ($result['status']) {
                'created' => '✅',
                'skipped' => '⏭️ ',
                'error' => '❌',
                default => '❓',
            };

            $template = $result['template'];
            $output = $this->relativePath($result['output']);
            
            $io->out("  {$status} {$template} → {$output}");
            
            if (isset($result['message'])) {
                $io->out("     {$result['message']}");
            }
        }

        $created = count(array_filter($results, fn($r) => $r['status'] === 'created'));
        $skipped = count(array_filter($results, fn($r) => $r['status'] === 'skipped'));
        $errors = count(array_filter($results, fn($r) => $r['status'] === 'error'));

        $io->out('');
        $io->out("Summary: {$created} created, {$skipped} skipped, {$errors} errors");
    }

    private function relativePath(string $absolutePath): string
    {
        $cwd = getcwd() . DIRECTORY_SEPARATOR;
        if (str_starts_with($absolutePath, $cwd)) {
            return substr($absolutePath, strlen($cwd));
        }
        return $absolutePath;
    }
}
