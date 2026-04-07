<?php
declare(strict_types=1);

namespace Workbench\Service;

use Cake\Core\Plugin;

/**
 * Generates PHPUnit test bundles from templates.
 *
 * Each bundle is a named set of test templates targeting a UI primitive
 * (e.g. data_bootstrap_card, data_table). Templates use {{placeholder}}
 * syntax and are rendered into the host application's tests/ directory.
 */
final class BundleGeneratorService
{
    /**
     * Registry of known bundles and their templates.
     *
     * @return array<string, array{class_prefix: string, subdirectory: string, templates: list<string>}>
     */
    public function availableBundles(): array
    {
        return [
            'data_bootstrap_card' => [
                'class_prefix' => 'DataBootstrapCard',
                'subdirectory' => 'DataBootstrapCard',
                'templates' => ['RenderTest', 'ActionTest', 'PermissionTest'],
            ],
            'data_table' => [
                'class_prefix' => 'DataTable',
                'subdirectory' => 'DataTable',
                'templates' => ['ColumnRenderTest', 'RowActionTest', 'FilterPresenceTest'],
            ],
        ];
    }

    /**
     * Generate all tests for a given bundle.
     *
     * @param string $bundleName  Bundle key (e.g. data_bootstrap_card)
     * @param string $outputDir   Absolute path to tests output root (e.g. APP/tests/TestCase/Ui)
     * @param bool   $force       Overwrite existing files
     *
     * @return list<array{template: string, output: string, status: string, message?: string}>
     */
    public function generate(string $bundleName, string $outputDir, bool $force = false): array
    {
        $bundles = $this->availableBundles();
        if (!isset($bundles[$bundleName])) {
            throw new \InvalidArgumentException(
                "Unknown bundle '{$bundleName}'. Available: " . implode(', ', array_keys($bundles))
            );
        }

        $bundle = $bundles[$bundleName];
        $templateDir = $this->templateDir($bundleName);
        $targetDir = rtrim($outputDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $bundle['subdirectory'];

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $results = [];
        $vars = $this->buildVars($bundle);

        foreach ($bundle['templates'] as $templateName) {
            $templateFile = $templateDir . DIRECTORY_SEPARATOR . $templateName . '.php.template';
            $outputFile = $targetDir . DIRECTORY_SEPARATOR . $bundle['class_prefix'] . $templateName . '.php';

            if (!is_file($templateFile)) {
                $results[] = [
                    'template' => $templateName,
                    'output' => $outputFile,
                    'status' => 'error',
                    'message' => 'Template file not found: ' . $templateFile,
                ];
                continue;
            }

            if (is_file($outputFile) && !$force) {
                $results[] = [
                    'template' => $templateName,
                    'output' => $outputFile,
                    'status' => 'skipped',
                    'message' => 'File exists (use --force to overwrite)',
                ];
                continue;
            }

            $content = file_get_contents($templateFile);
            if ($content === false) {
                $results[] = [
                    'template' => $templateName,
                    'output' => $outputFile,
                    'status' => 'error',
                    'message' => 'Failed to read template: ' . $templateFile,
                ];
                continue;
            }

            $rendered = $this->render($content, $vars);
            file_put_contents($outputFile, $rendered);

            $results[] = [
                'template' => $templateName,
                'output' => $outputFile,
                'status' => 'created',
                'message' => 'Generated successfully',
            ];
        }

        return $results;
    }

    /**
     * Resolve the template directory for a given bundle.
     */
    public function templateDir(string $bundleName): string
    {
        $root = Plugin::path('Workbench');
        return $root . 'workbench' . DIRECTORY_SEPARATOR . 'templates' . DIRECTORY_SEPARATOR . 'phpunit' . DIRECTORY_SEPARATOR . 'bundles' . DIRECTORY_SEPARATOR . $bundleName;
    }

    /**
     * Build template variables for rendering.
     *
     * @param array{class_prefix: string, subdirectory: string} $bundle
     *
     * @return array<string, mixed>
     */
    private function buildVars(array $bundle): array
    {
        return [
            'class_prefix' => $bundle['class_prefix'],
            'subdirectory' => $bundle['subdirectory'],
            'namespace' => 'App\\Test\\TestCase\\Ui\\' . $bundle['subdirectory'],
            'target_class' => $bundle['class_prefix'],
            'target_namespace' => 'App\\View\\Helper',
            'year' => date('Y'),
        ];
    }

    /**
     * Simple {{placeholder}} template rendering.
     *
     * @param array<string, mixed> $vars
     */
    private function render(string $template, array $vars): string
    {
        foreach ($vars as $key => $value) {
            $placeholder = '{{' . $key . '}}';
            $template = str_replace($placeholder, (string)$value, $template);
        }
        return $template;
    }
}
