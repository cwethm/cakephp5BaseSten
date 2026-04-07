<?php
declare(strict_types=1);

namespace Workbench\Service;

use Cake\Core\Cake;
use Cake\Core\Configure;
use Cake\Core\Plugin;
use Cake\Cache\Cache;
use Cake\Datasource\ConnectionManager;
use Cake\Routing\Router;

/**
 * Workbench test harness.
 *
 * Responsibilities:
 * - Determine an execution plan (mechanical, not feature planning)
 * - Execute suites (PHPUnit supported in MVP)
 * - Write deterministic artifacts: plan.json, summary.json, failing_tests.json + raw reports
 */
final class TestHarnessService
{
    public const SCHEMA_SUMMARY = 'https://crowhollow.team/schemas/workbench/summary/v1.json';
    public const SCHEMA_FAILING = 'https://crowhollow.team/schemas/workbench/failing-tests/v1.json';
    public const SCHEMA_PLAN = 'https://crowhollow.team/schemas/workbench/plan/v1.json';

    /**
     * Build a deterministic report directory (relative paths used inside json).
     */
    public function makeReportDir(string $runId): string
    {
        $root = Plugin::path('Workbench');
        $reportDir = $root . 'workbench/generated/reports/' . $runId . DIRECTORY_SEPARATOR;
        $this->mkdirp($reportDir);
        $this->mkdirp($reportDir . 'phpunit');
        $this->mkdirp($reportDir . 'newman');
        $this->mkdirp($reportDir . 'cypress');
        $this->mkdirp($reportDir . 'logs');
        $this->mkdirp($reportDir . 'evidence');
        $this->mkdirp($reportDir . 'evidence/response_bodies');
        $this->mkdirp($reportDir . 'evidence/screenshots');
        $this->mkdirp($reportDir . 'evidence/videos');
        $this->mkdirp($reportDir . 'evidence/html_dumps');
        return $reportDir;
    }

    /**
     * Create a mechanical plan.json.
     */
    public function buildPlan(array $opts): array
    {
        $runId = (string)($opts['run_id'] ?? $this->defaultRunId());
        $suites = $this->normalizeSuites($opts['suites'] ?? ['phpunit']);
        $mode = (string)($opts['mode'] ?? 'full');
        $tags = array_values(array_unique(array_map('strval', $opts['tags'] ?? [])));
        $changedFiles = array_values(array_unique(array_map('strval', $opts['changed_files'] ?? [])));
        $include = array_values(array_unique(array_map('strval', $opts['include'] ?? [])));
        $exclude = array_values(array_unique(array_map('strval', $opts['exclude'] ?? [])));

        $reportDirAbs = $this->makeReportDir($runId);
        $reportDirRel = $this->toRelReportDir($reportDirAbs);

        $deps = $this->dependencyStatus();
        $resolved = $this->resolveSuiteSelection($suites, $deps, $tags);

        $willWrite = ['plan.json', 'summary.json', 'failing_tests.json'];
        if ($resolved['phpunit']['enabled']) {
            $willWrite[] = 'phpunit/junit.xml';
            $willWrite[] = 'phpunit/output.txt';
        }
        if ($resolved['newman']['enabled']) {
            $willWrite[] = 'newman/results.json';
            $willWrite[] = 'newman/junit.xml';
            $willWrite[] = 'newman/output.txt';
        }
        if ($resolved['cypress']['enabled']) {
            $willWrite[] = 'cypress/output.txt';
        }

        // Preflight checks can be scoped to an effective connection (useful with db-suffix).
        $connection = (string)($opts['connection'] ?? 'test');
        $dbSuffix = $opts['db_suffix'] ?? null;
        $dbSuffix = is_string($dbSuffix) && $dbSuffix !== '' ? $dbSuffix : null;
        $preflight = $this->preflightChecks($connection, $dbSuffix);

        return [
            'schema' => self::SCHEMA_PLAN,
            'schema_version' => '1.0.0',
            'requested_at' => gmdate('c'),
            'request' => [
                'run_id' => $runId,
                'invoked_by' => (string)($opts['invoked_by'] ?? 'cli'),
                'command' => (string)($opts['command'] ?? ''),
                'cwd' => (string)($opts['cwd'] ?? getcwd()),
                'suites' => $suites,
                'mode' => $mode,
                'tags' => $tags,
                'changed_files' => $changedFiles,
                'include' => $include,
                'exclude' => $exclude,
            ],
            'selection' => [
                'resolved' => $resolved,
                'notes' => $this->selectionNotes($resolved),
            ],
            'execution' => [
                'order' => $this->executionOrder($suites),
                'dependencies' => $deps,
                'preflight_checks' => $preflight,
            ],
            'artifacts' => [
                'report_dir' => $reportDirRel,
                'will_write' => array_values(array_unique($willWrite)),
                'paths' => [
                    'summary_json' => 'summary.json',
                    'failing_tests_json' => 'failing_tests.json',
                    'phpunit_junit' => $resolved['phpunit']['enabled'] ? 'phpunit/junit.xml' : null,
                    'phpunit_text' => $resolved['phpunit']['enabled'] ? 'phpunit/output.txt' : null,
                    'newman_json' => $resolved['newman']['enabled'] ? 'newman/results.json' : null,
                    'cypress_json' => null,
                ],
            ],
        ];
    }

    /**
     * Execute according to plan.
     * Returns summary + failures arrays.
     */
    public function run(array $plan, array $options = []): array
    {
        $runId = $plan['request']['run_id'];
        $reportDirAbs = $this->makeReportDir($runId);

        $start = microtime(true);
        $startedAt = gmdate('c');

        $bySuite = [];
        $failures = [];

        // PHPUnit (MVP)
        if (!empty($plan['selection']['resolved']['phpunit']['enabled'])) {
            $phpunitRes = $this->runPhpunit($reportDirAbs, $options);
            $bySuite['phpunit'] = $phpunitRes['suite'];
            $failures = array_merge($failures, $phpunitRes['failures']);
        } else {
            $bySuite['phpunit'] = $this->skippedSuiteResult('phpunit');
        }

        // Newman
        if (!empty($plan['selection']['resolved']['newman']['enabled'])) {
            $newmanRes = $this->runNewman($reportDirAbs, $options);
            $bySuite['newman'] = $newmanRes['suite'];
            $failures = array_merge($failures, $newmanRes['failures']);
        } else {
            $bySuite['newman'] = $this->skippedSuiteResult('newman');
        }

        // Cypress
        if (!empty($plan['selection']['resolved']['cypress']['enabled'])) {
            $cypressRes = $this->runCypress($reportDirAbs, $options);
            $bySuite['cypress'] = $cypressRes['suite'];
            $failures = array_merge($failures, $cypressRes['failures']);
        } else {
            $bySuite['cypress'] = $this->skippedSuiteResult('cypress');
        }

        $totals = $this->totalsFromBySuite($bySuite);

        $endedAt = gmdate('c');
        $durationMs = (int)round((microtime(true) - $start) * 1000);

        $status = $this->overallStatus($bySuite);
        $exitCode = $this->exitCodeForStatus($status);

        $summary = [
            'schema' => self::SCHEMA_SUMMARY,
            'schema_version' => '1.0.0',
            'run' => [
                'run_id' => $runId,
                'started_at' => $startedAt,
                'ended_at' => $endedAt,
                'duration_ms' => $durationMs,
                'exit_code' => $exitCode,
                'status' => $status,
                'trigger' => [
                    'invoked_by' => (string)($plan['request']['invoked_by'] ?? 'cli'),
                    'command' => (string)($plan['request']['command'] ?? ''),
                    'cwd' => (string)($plan['request']['cwd'] ?? getcwd()),
                    'git' => $this->gitInfo(),
                ],
            ],
            'environment' => [
                'app' => [
                    'name' => (string)($plan['request']['app_name'] ?? 'cakephp-app'),
                    'cake_version' => (string)Cake::version(),
                    'php_version' => PHP_VERSION,
                    'debug' => (bool)Configure::read('debug'),
                    'base_url' => null,
                ],
                'paths' => [
                    'workbench_root' => Plugin::path('Workbench'),
                    'report_dir' => $this->toRelReportDir($reportDirAbs),
                    'artifact_dir' => $this->toRelArtifactDir(Plugin::path('Workbench') . 'workbench/generated'),
                    'log_dir' => 'logs',
                ],
            ],
            'plan' => [
                'suites_requested' => $plan['request']['suites'],
                'suites_executed' => $this->executedSuites($bySuite),
                'suites_skipped' => $this->skippedSuites($plan),
            ],
            'results' => [
                'totals' => $totals,
                'by_suite' => $bySuite,
            ],
            'failures' => [
                'count' => count($failures),
                'file' => 'failing_tests.json',
            ],
            'notes' => $this->notesFromPlanAndResults($plan, $bySuite),
        ];

        $failing = [
            'schema' => self::SCHEMA_FAILING,
            'schema_version' => '1.0.0',
            'run_id' => $runId,
            'generated_at' => $endedAt,
            'failures' => array_values($failures),
        ];

        return [
            'report_dir_abs' => $reportDirAbs,
            'summary' => $summary,
            'failing' => $failing,
        ];
    }

    /**
     * Execute only smoke/preflight checks (no suites).
     *
     * @return array{report_dir_abs: string, summary: array, failing: array}
     */
    public function smoke(array $plan, array $options = []): array
    {
        $runId = (string)$plan['request']['run_id'];
        $reportDirAbs = $this->makeReportDir($runId);

        $start = microtime(true);
        $startedAt = gmdate('c');

        $connection = (string)($options['connection'] ?? 'test');
        $dbSuffix = $options['db_suffix'] ?? null;
        $dbSuffix = is_string($dbSuffix) && $dbSuffix !== '' ? $dbSuffix : null;

        $preflight = $this->preflightChecks($connection, $dbSuffix);
        $failures = $this->failuresFromPreflight($preflight);

        // Suites are not executed in smoke mode.
        $bySuite = [
            'phpunit' => $this->skippedSuiteResult('phpunit'),
            'newman' => $this->skippedSuiteResult('newman'),
            'cypress' => $this->skippedSuiteResult('cypress'),
        ];

        $endedAt = gmdate('c');
        $durationMs = (int)round((microtime(true) - $start) * 1000);

        $status = $this->statusFromPreflight($preflight);
        $exitCode = $this->exitCodeForStatus($status);

        $summary = [
            'schema' => self::SCHEMA_SUMMARY,
            'schema_version' => '1.0.0',
            'run' => [
                'run_id' => $runId,
                'started_at' => $startedAt,
                'ended_at' => $endedAt,
                'duration_ms' => $durationMs,
                'exit_code' => $exitCode,
                'status' => $status,
                'trigger' => [
                    'invoked_by' => (string)($plan['request']['invoked_by'] ?? 'cli'),
                    'command' => (string)($plan['request']['command'] ?? ''),
                    'cwd' => (string)($plan['request']['cwd'] ?? getcwd()),
                    'git' => $this->gitInfo(),
                ],
            ],
            'environment' => [
                'app' => [
                    'name' => (string)($plan['request']['app_name'] ?? 'cakephp-app'),
                    'cake_version' => (string)Cake::version(),
                    'php_version' => PHP_VERSION,
                    'debug' => (bool)Configure::read('debug'),
                    'base_url' => (string)(Configure::read('App.fullBaseUrl') ?? '') ?: null,
                ],
                'paths' => [
                    'workbench_root' => Plugin::path('Workbench'),
                    'report_dir' => $this->toRelReportDir($reportDirAbs),
                    'artifact_dir' => $this->toRelArtifactDir(Plugin::path('Workbench') . 'workbench/generated'),
                    'log_dir' => 'logs',
                ],
            ],
            'plan' => [
                'suites_requested' => $plan['request']['suites'],
                'suites_executed' => [],
                'suites_skipped' => $this->skippedSuites($plan),
            ],
            'results' => [
                'totals' => [
                    'tests' => 0,
                    'assertions' => 0,
                    'passed' => 0,
                    'failed' => 0,
                    'errors' => 0,
                    'skipped' => 0,
                    'warnings' => 0,
                ],
                'by_suite' => $bySuite,
            ],
            'failures' => [
                'count' => count($failures),
                'file' => 'failing_tests.json',
            ],
            'notes' => $this->notesFromPreflight($preflight),
        ];

        $failing = [
            'schema' => self::SCHEMA_FAILING,
            'schema_version' => '1.0.0',
            'run_id' => $runId,
            'generated_at' => $endedAt,
            'failures' => array_values($failures),
        ];

        return [
            'report_dir_abs' => $reportDirAbs,
            'summary' => $summary,
            'failing' => $failing,
        ];
    }

    /**
     * Reset environment to a known baseline.
     *
     * This is intended for an isolated agent "lab" loop.
     * Steps are best-effort; failures are captured in failing_tests.json.
     *
     * Options:
     * - connection: string (default: test)
     * - db_suffix: ?string (append suffix to database name and use derived connection for this run)
     * - drop_create: bool
     * - migrate: bool
     * - clear_cache: bool
     * - clear_tmp: bool
     *
     * @return array{report_dir_abs: string, summary: array, failing: array}
     */
    public function envReset(array $plan, array $options): array
    {
        $runId = (string)$plan['request']['run_id'];
        $reportDirAbs = $this->makeReportDir($runId);

        $start = microtime(true);
        $startedAt = gmdate('c');

        $connection = (string)($options['connection'] ?? 'test');
        $dbSuffix = $options['db_suffix'] ?? null;
        $dbSuffix = is_string($dbSuffix) && $dbSuffix !== '' ? $dbSuffix : null;
        $dropCreate = (bool)($options['drop_create'] ?? false);
        $doMigrate = (bool)($options['migrate'] ?? true);
        $timeoutSeconds = (int)($options['timeout'] ?? 300);
        $clearCache = (bool)($options['clear_cache'] ?? true);
        $clearTmp = (bool)($options['clear_tmp'] ?? true);

        $logPath = $reportDirAbs . 'logs/env_reset.log';
        $log = [];
        $failures = [];

        // 0) Optional per-attempt DB suffix: create a derived connection and ensure DB exists.
        $effectiveConnection = $connection;
        if ($dbSuffix !== null) {
            try {
                $resolved = $this->resolveConnectionWithDbSuffix($connection, $dbSuffix, $dropCreate, $log);
                $effectiveConnection = $resolved['connection_name'];
                $log[] = '[OK] Using derived connection for this run: ' . $effectiveConnection . ' (db=' . $resolved['database'] . ')';
            } catch (\Throwable $e) {
                $log[] = '[FAIL] db-suffix setup: ' . $e->getMessage();
                $failures[] = $this->envFailure('db_suffix', $e->getMessage(), $logPath);
            }
        }

        // 1) Clear Cake caches
        if ($clearCache) {
            try {
                Cache::clearAll();
                $log[] = '[OK] Cache::clearAll()';
            } catch (\Throwable $e) {
                $log[] = '[FAIL] Cache::clearAll(): ' . $e->getMessage();
                $failures[] = $this->envFailure('cache_clear', $e->getMessage(), $logPath);
            }
        } else {
            $log[] = '[SKIP] clear-cache disabled';
        }

        // 2) Clear tmp/cache directories (best-effort)
        if ($clearTmp) {
            foreach ([
                defined('CACHE') ? (string)CACHE : null,
                defined('TMP') ? (string)TMP : null,
            ] as $dir) {
                if ($dir === null || $dir === '') {
                    continue;
                }
                try {
                    $this->clearDirectoryContents($dir);
                    $log[] = '[OK] Cleared directory contents: ' . $dir;
                } catch (\Throwable $e) {
                    $log[] = '[FAIL] Clear directory ' . $dir . ': ' . $e->getMessage();
                    $failures[] = $this->envFailure('tmp_clear', $e->getMessage(), $logPath);
                }
            }
        } else {
            $log[] = '[SKIP] clear-tmp disabled';
        }

        // 3) Optional drop/create database
        // If db-suffix is active, drop/create (or create-if-needed) has already been handled.
        if ($dropCreate && $dbSuffix === null) {
            try {
                $this->dropCreateDatabase($effectiveConnection, $log);
                $log[] = '[OK] drop-create database complete';
            } catch (\Throwable $e) {
                $log[] = '[FAIL] drop-create database: ' . $e->getMessage();
                $failures[] = $this->envFailure('db_drop_create', $e->getMessage(), $logPath);
            }
        } else {
            $log[] = $dropCreate ? '[SKIP] drop-create handled by db-suffix setup' : '[SKIP] drop-create disabled';
        }

        // 4) Run migrations
        if ($doMigrate) {
            try {
                $this->runMigrations($effectiveConnection, $reportDirAbs, $log, $timeoutSeconds);
                $log[] = '[OK] migrations migrate complete';
            } catch (\Throwable $e) {
                $log[] = '[FAIL] migrations migrate: ' . $e->getMessage();
                $failures[] = $this->envFailure('migrations', $e->getMessage(), $logPath);
            }
        } else {
            $log[] = '[SKIP] migrate disabled';
        }

        file_put_contents($logPath, implode("\n", $log) . "\n");

        $endedAt = gmdate('c');
        $durationMs = (int)round((microtime(true) - $start) * 1000);

        // Suites are not executed by env:reset.
        $bySuite = [
            'phpunit' => $this->skippedSuiteResult('phpunit'),
            'newman' => $this->skippedSuiteResult('newman'),
            'cypress' => $this->skippedSuiteResult('cypress'),
        ];

        $status = empty($failures) ? 'green' : 'error';
        $exitCode = $this->exitCodeForStatus($status);

        $summary = [
            'schema' => self::SCHEMA_SUMMARY,
            'schema_version' => '1.0.0',
            'run' => [
                'run_id' => $runId,
                'started_at' => $startedAt,
                'ended_at' => $endedAt,
                'duration_ms' => $durationMs,
                'exit_code' => $exitCode,
                'status' => $status,
                'trigger' => [
                    'invoked_by' => (string)($plan['request']['invoked_by'] ?? 'cli'),
                    'command' => (string)($plan['request']['command'] ?? ''),
                    'cwd' => (string)($plan['request']['cwd'] ?? getcwd()),
                    'git' => $this->gitInfo(),
                ],
            ],
            'environment' => [
                'app' => [
                    'name' => (string)($plan['request']['app_name'] ?? 'cakephp-app'),
                    'cake_version' => (string)Cake::version(),
                    'php_version' => PHP_VERSION,
                    'debug' => (bool)Configure::read('debug'),
                    'base_url' => (string)(Configure::read('App.fullBaseUrl') ?? '') ?: null,
                ],
                'paths' => [
                    'workbench_root' => Plugin::path('Workbench'),
                    'report_dir' => $this->toRelReportDir($reportDirAbs),
                    'artifact_dir' => $this->toRelArtifactDir(Plugin::path('Workbench') . 'workbench/generated'),
                    'log_dir' => 'logs',
                ],
            ],
            'plan' => [
                'suites_requested' => $plan['request']['suites'],
                'suites_executed' => [],
                'suites_skipped' => $this->skippedSuites($plan),
            ],
            'results' => [
                'totals' => [
                    'tests' => 0,
                    'assertions' => 0,
                    'passed' => 0,
                    'failed' => 0,
                    'errors' => 0,
                    'skipped' => 0,
                    'warnings' => 0,
                ],
                'by_suite' => $bySuite,
            ],
            'failures' => [
                'count' => count($failures),
                'file' => 'failing_tests.json',
            ],
            'notes' => $this->notesFromEnvReset($effectiveConnection, $dropCreate, $doMigrate, $clearCache, $clearTmp, $logPath),
        ];

        $failing = [
            'schema' => self::SCHEMA_FAILING,
            'schema_version' => '1.0.0',
            'run_id' => $runId,
            'generated_at' => $endedAt,
            'failures' => array_values($failures),
        ];

        return [
            'report_dir_abs' => $reportDirAbs,
            'summary' => $summary,
            'failing' => $failing,
        ];
    }

    public function writeJson(string $path, array $data): void
    {
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        if ($json === false) {
            throw new \RuntimeException('Failed to encode JSON: ' . json_last_error_msg());
        }
        file_put_contents($path, $json . "\n");
    }

    /**
     * Parse an existing PHPUnit JUnit XML file into normalized failures.
     * This does not execute tests.
     *
     * @return array{suite: array, failures: list<array>}
     */
    public function parsePhpunitJunitFile(string $junitFile): array
    {
        $suite = [
            'status' => 'green',
            'tests' => 0,
            'passed' => 0,
            'failed' => 0,
            'errors' => 0,
            'skipped' => 0,
            'duration_ms' => 0,
            'reports' => [
                'junit_xml' => 'phpunit/junit.xml',
                'raw_text' => 'phpunit/output.txt',
                'raw_json' => null,
            ],
        ];
        if (!is_file($junitFile)) {
            return ['suite' => $suite, 'failures' => []];
        }
        [$suite, $failures] = $this->parsePhpunitJunit($junitFile, $suite);
        return ['suite' => $suite, 'failures' => $failures];
    }

    // ----------------------- internal helpers -----------------------

    private function defaultRunId(): string
    {
        // RFC3339-based (filesystem-safe): use UTC timestamp with : replaced.
        // Example: 2026-02-16T20-15-24Z
        return gmdate('Y-m-d\TH-i-s\Z');
    }

    private function envFailure(string $step, string $message, string $logPath): array
    {
        $title = 'Environment reset step failed: ' . $step;
        return [
            'id' => 'envreset-' . $step,
            'suite' => 'other',
            'kind' => 'env_error',
            'severity' => 'blocker',
            'status' => 'error',
            'title' => $title,
            'message' => $message,
            'location' => [
                'file' => null,
                'line' => null,
                'class' => null,
                'method' => null,
                'test_name' => null,
                'spec' => null,
            ],
            'expectation' => [
                'type' => 'custom',
                'expected' => 'success',
                'actual' => 'failure',
            ],
            'context' => [
                'component' => 'cli',
                'area' => 'app',
                'tags' => ['envreset', $step],
            ],
            'evidence' => [
                'stack_trace' => null,
                'stdout' => 'logs/env_reset.log',
                'stderr' => null,
                'log_snippets' => [
                    ['source' => 'workbench', 'path' => 'logs/env_reset.log', 'excerpt' => $message],
                ],
                'http' => null,
                'screenshots' => [],
                'videos' => [],
                'html_dump' => null,
            ],
            'fingerprint' => $this->fingerprint([
                'suite' => 'other',
                'kind' => 'env_error',
                'id' => $step,
                'message' => $title . '|' . $message,
            ]),
            'raw' => [
                'suite_payload_path' => null,
                'suite_case_id' => $step,
                'extra' => [
                    'log_path' => $this->relFromReportDir($logPath),
                ],
            ],
        ];
    }

    private function notesFromEnvReset(string $connection, bool $dropCreate, bool $migrate, bool $clearCache, bool $clearTmp, string $logPath): array
    {
        $notes = [
            ['level' => 'info', 'code' => 'ENVRESET', 'message' => 'Environment reset executed. See logs/env_reset.log for details.'],
            ['level' => 'info', 'code' => 'ENVRESET_OPTS', 'message' => 'connection=' . $connection . ' drop_create=' . ($dropCreate ? '1' : '0') . ' migrate=' . ($migrate ? '1' : '0') . ' clear_cache=' . ($clearCache ? '1' : '0') . ' clear_tmp=' . ($clearTmp ? '1' : '0')],
        ];
        return $notes;
    }

    private function clearDirectoryContents(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }
        $it = new \FilesystemIterator($dir, \FilesystemIterator::SKIP_DOTS);
        foreach ($it as $item) {
            $path = $item->getPathname();
            // Avoid deleting gitkeep files if present
            if (basename($path) === '.gitkeep') {
                continue;
            }
            if ($item->isDir() && !$item->isLink()) {
                $this->rrmdir($path);
            } else {
                @unlink($path);
            }
        }
    }

    private function rrmdir(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }
        $it = new \FilesystemIterator($dir, \FilesystemIterator::SKIP_DOTS);
        foreach ($it as $item) {
            $path = $item->getPathname();
            if ($item->isDir() && !$item->isLink()) {
                $this->rrmdir($path);
            } else {
                @unlink($path);
            }
        }
        @rmdir($dir);
    }

    private function dropCreateDatabase(string $connectionName, array &$log): void
    {
        // Best-effort: works for common MySQL/MariaDB setups when credentials have privileges.
        $conn = $this->getConnectionFallback($connectionName);
        $cfg = $conn->config();
        $dbName = (string)($cfg['database'] ?? '');
        if ($dbName === '') {
            throw new \RuntimeException('Connection has no database configured.');
        }

        $driver = strtolower((string)($cfg['driver'] ?? ''));
        if (!str_contains($driver, 'mysql') && !str_contains($driver, 'mariadb')) {
            throw new \RuntimeException('drop-create currently supports MySQL/MariaDB only (driver=' . $driver . ').');
        }

        $host = (string)($cfg['host'] ?? 'localhost');
        $port = (string)($cfg['port'] ?? '3306');
        $user = (string)($cfg['username'] ?? '');
        $pass = (string)($cfg['password'] ?? '');
        $charset = (string)($cfg['encoding'] ?? 'utf8mb4');
        $collation = $this->resolveCollation($cfg, $charset);

        $dsn = 'mysql:host=' . $host . ';port=' . $port . ';charset=' . $charset;
        $pdo = new \PDO($dsn, $user, $pass, [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);

        $quotedDb = str_replace('`', '``', $dbName);
        $pdo->exec('DROP DATABASE IF EXISTS `' . $quotedDb . '`');
        $sql = 'CREATE DATABASE `' . $quotedDb . '` CHARACTER SET ' . $charset;
        if ($collation !== null) {
            $sql .= ' COLLATE ' . $collation;
        }
        $pdo->exec($sql);
        $log[] = '[OK] Dropped/created database: ' . $dbName;

        // Ensure Cake reconnects cleanly.
        ConnectionManager::drop($connectionName);
        ConnectionManager::setConfig($connectionName, $cfg);
        ConnectionManager::get($connectionName)->connect();
    }

    /**
     * Create a derived connection name and database name using a suffix.
     *
     * This enables parallel agent attempts without DB collisions.
     *
     * Behavior:
     * - Derives DB name: <base_database>_<suffix>
     * - Derives connection name: <connectionName>__<suffix>
     * - Ensures the derived DB exists (CREATE DATABASE IF NOT EXISTS)
     * - If $dropCreate is true: DROP DATABASE IF EXISTS + CREATE DATABASE
     *
     * @return array{connection_name: string, database: string}
     */
    private function resolveConnectionWithDbSuffix(string $connectionName, string $suffix, bool $dropCreate, array &$log): array
    {
        $suffixSafe = $this->sanitizeDbSuffix($suffix);
        if ($suffixSafe === '') {
            throw new \RuntimeException('db-suffix is empty after sanitization.');
        }

        $baseConn = $this->getConnectionFallback($connectionName);
        $baseCfg = $baseConn->config();
        $baseDb = (string)($baseCfg['database'] ?? '');
        if ($baseDb === '') {
            throw new \RuntimeException('Base connection has no database configured.');
        }

        $driver = strtolower((string)($baseCfg['driver'] ?? ''));
        if (!str_contains($driver, 'mysql') && !str_contains($driver, 'mariadb')) {
            throw new \RuntimeException('db-suffix currently supports MySQL/MariaDB only (driver=' . $driver . ').');
        }

        $derivedDb = $baseDb . '_' . $suffixSafe;
        $derivedConnName = $connectionName . '__' . $suffixSafe;

        // Ensure DB exists (or drop/create).
        $this->createDatabaseMySql($baseCfg, $derivedDb, $dropCreate, $log);

        // Register derived connection config (same credentials/host, different database)
        $derivedCfg = $baseCfg;
        $derivedCfg['database'] = $derivedDb;

        // Recreate connection config to ensure clean state.
        try {
            ConnectionManager::drop($derivedConnName);
        } catch (\Throwable $e) {
            // ignore
        }
        ConnectionManager::setConfig($derivedConnName, $derivedCfg);
        ConnectionManager::get($derivedConnName)->connect();

        return [
            'connection_name' => $derivedConnName,
            'database' => $derivedDb,
        ];
    }

    private function sanitizeDbSuffix(string $suffix): string
    {
        // Keep it filesystem + MySQL identifier friendly.
        $s = strtolower(trim($suffix));
        $s = preg_replace('/[^a-z0-9_\-]+/', '_', $s) ?? '';
        $s = trim($s, '_-');

        // Limit to a reasonable length to avoid exceeding identifier limits when appended.
        if (strlen($s) > 32) {
            $s = substr($s, 0, 32);
        }

        return $s;
    }

    /**
     * Best-effort CREATE/DROP+CREATE for MySQL/MariaDB.
     *
     * @param array $cfg Connection config
     */
    private function createDatabaseMySql(array $cfg, string $dbName, bool $dropCreate, array &$log): void
    {
        $host = (string)($cfg['host'] ?? 'localhost');
        $port = (string)($cfg['port'] ?? '3306');
        $user = (string)($cfg['username'] ?? '');
        $pass = (string)($cfg['password'] ?? '');
        $charset = (string)($cfg['encoding'] ?? 'utf8mb4');
        $collation = $this->resolveCollation($cfg, $charset);

        $dsn = 'mysql:host=' . $host . ';port=' . $port . ';charset=' . $charset;
        $pdo = new \PDO($dsn, $user, $pass, [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);

        $quotedDb = str_replace('`', '``', $dbName);
        if ($dropCreate) {
            $pdo->exec('DROP DATABASE IF EXISTS `' . $quotedDb . '`');
            $log[] = '[OK] Dropped database (if existed): ' . $dbName;
        }

        // Collation chosen to match utf8mb4_unicode_ci default expectation.
        $sql = 'CREATE DATABASE IF NOT EXISTS `' . $quotedDb . '` CHARACTER SET ' . $charset;
        if ($collation !== null) {
            $sql .= ' COLLATE ' . $collation;
        }
        $pdo->exec($sql);
        $log[] = '[OK] Ensured database exists: ' . $dbName;
    }

    private function runMigrations(string $connectionName, string $reportDirAbs, array &$log, int $timeoutSeconds = 300): void
    {
        $root = (string)($planCwd = getcwd());
        $binCake = rtrim($root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . 'cake';
        if (!is_file($binCake)) {
            // Fallback: try ./bin/cake (common)
            $binCake = $root . DIRECTORY_SEPARATOR . 'bin/cake';
        }
        if (!is_file($binCake)) {
            throw new \RuntimeException('Could not find bin/cake in current working directory.');
        }

        $php = PHP_BINARY ?: 'php';
        $args = [
            escapeshellarg($php),
            escapeshellarg($binCake),
            'migrations',
            'migrate',
            '--no-interaction',
            '--quiet',
        ];

        // Prefer the requested connection if it exists; otherwise let Cake pick default.
        if ($this->connectionExists($connectionName)) {
            $args[] = '-c';
            $args[] = escapeshellarg($connectionName);
        } else {
            $log[] = '[WARN] Connection "' . $connectionName . '" not found; running migrations on default connection.';
        }

        $cmd = implode(' ', $args);
        $log[] = '[RUN] ' . $cmd;

        $outFile = $reportDirAbs . 'logs/migrations.out.log';
        $errFile = $reportDirAbs . 'logs/migrations.err.log';

        $descriptorSpec = [
            1 => ['file', $outFile, 'w'],
            2 => ['file', $errFile, 'w'],
        ];
        $proc = proc_open($cmd, $descriptorSpec, $pipes, $root);
        if (!is_resource($proc)) {
            throw new \RuntimeException('Failed to start migrations process.');
        }
        $start = microtime(true);
        $timedOut = false;
        while (true) {
            $status = proc_get_status($proc);
            if (!$status['running']) {
                break;
            }
            if ($timeoutSeconds > 0 && (microtime(true) - $start) > $timeoutSeconds) {
                $timedOut = true;
                proc_terminate($proc);
                usleep(100000);
                $status = proc_get_status($proc);
                if ($status['running']) {
                    proc_terminate($proc, 9);
                }
                break;
            }
            usleep(100000);
        }
        $code = proc_close($proc);
        if ($timedOut) {
            throw new \RuntimeException('migrations migrate timed out after ' . $timeoutSeconds . 's (see logs/migrations.*.log)');
        }
        if ($code !== 0) {
            throw new \RuntimeException('migrations migrate exited with code ' . $code . ' (see logs/migrations.*.log)');
        }
    }

    private function connectionExists(string $name): bool
    {
        try {
            ConnectionManager::get($name);
            return true;
        } catch (\Throwable) {
            return false;
        }
    }

    private function getConnectionFallback(string $preferred): \Cake\Datasource\ConnectionInterface
    {
        try {
            return ConnectionManager::get($preferred);
        } catch (\Throwable) {
            return ConnectionManager::get('default');
        }
    }

    private function relFromReportDir(string $absPath): string
    {
        // Best-effort: return trailing path segment under report dir if possible.
        $needle = DIRECTORY_SEPARATOR . 'reports' . DIRECTORY_SEPARATOR;
        $pos = strpos($absPath, $needle);
        if ($pos === false) {
            return $absPath;
        }
        return substr($absPath, $pos + 1);
    }

    private function normalizeSuites(array $suites): array
    {
        $out = [];
        foreach ($suites as $s) {
            $s = strtolower((string)$s);
            if (!in_array($s, ['phpunit', 'newman', 'cypress', 'other'], true)) {
                continue;
            }
            $out[] = $s;
        }
        return array_values(array_unique($out ?: ['phpunit']));
    }

    private function dependencyStatus(): array
    {
        return [
            'phpunit' => $this->binStatus('phpunit', 'vendor/bin/phpunit'),
            'newman' => $this->binStatus('newman', 'newman'),
            'cypress' => $this->binStatus('cypress', 'cypress'),
        ];
    }

    private function binStatus(string $name, string $candidate): array
    {
        $path = $this->which($candidate);
        if ($path === null && str_starts_with($candidate, 'vendor/')) {
            $root = getcwd() ?: '';
            $maybe = rtrim($root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $candidate;
            if (is_file($maybe) && is_executable($maybe)) {
                $path = $maybe;
            }
        }
        return [
            'available' => $path !== null,
            'name' => $name,
            'version' => null,
            'message' => $path !== null ? 'OK' : 'not found on PATH',
        ];
    }

    private function resolveSuiteSelection(array $requestedSuites, array $deps, array $tags): array
    {
        $resolved = [
            'phpunit' => ['enabled' => false, 'reason' => 'auto_excluded', 'filters' => ['include_paths' => [], 'exclude_paths' => [], 'tags' => $tags]],
            'newman' => ['enabled' => false, 'reason' => 'auto_excluded', 'filters' => ['include_paths' => [], 'exclude_paths' => [], 'tags' => $tags]],
            'cypress' => ['enabled' => false, 'reason' => 'auto_excluded', 'filters' => ['include_paths' => [], 'exclude_paths' => [], 'tags' => $tags]],
        ];
        foreach (['phpunit', 'newman', 'cypress'] as $suite) {
            $requested = in_array($suite, $requestedSuites, true);
            if (!$requested) {
                continue;
            }
            if (!$deps[$suite]['available']) {
                $resolved[$suite]['enabled'] = false;
                $resolved[$suite]['reason'] = 'missing_dependency';
                continue;
            }
            $resolved[$suite]['enabled'] = true;
            $resolved[$suite]['reason'] = 'requested';
        }
        return $resolved;
    }

    private function selectionNotes(array $resolved): array
    {
        $notes = [];
        foreach ($resolved as $suite => $info) {
            if ($info['enabled']) {
                continue;
            }
            if ($info['reason'] === 'missing_dependency') {
                $notes[] = [
                    'level' => 'warning',
                    'code' => 'SUITE_SKIPPED',
                    'message' => $suite . ' not available; suite will be skipped',
                ];
            }
        }
        return $notes;
    }

    private function executionOrder(array $requestedSuites): array
    {
        $order = ['phpunit', 'newman', 'cypress'];
        $set = array_flip($requestedSuites);
        return array_values(array_filter($order, fn($s) => isset($set[$s])));
    }

    private function preflightChecks(string $connection = 'test', ?string $dbSuffix = null): array
    {
        // app_boot is treated as a composite: boot + routes loaded + plugin loaded.
        $bootOk = class_exists(Configure::class);

        $routesOk = false;
        $routesMsg = '';
        try {
            $routes = Router::routes();
            $routesOk = is_array($routes) && count($routes) > 0;
            $routesMsg = $routesOk ? 'routes:ok' : 'routes:empty';
        } catch (\Throwable $e) {
            $routesOk = false;
            $routesMsg = 'routes:error:' . $e->getMessage();
        }

        $pluginOk = Plugin::isLoaded('Workbench');
        $pluginMsg = $pluginOk ? 'plugin:Workbench:loaded' : 'plugin:Workbench:not_loaded';

        $appBootOk = $bootOk && $routesOk && $pluginOk;
        $checks = [
            [
                'check' => 'app_boot',
                'required' => true,
                'status' => $appBootOk ? 'ok' : 'fail',
                'message' => $appBootOk
                    ? 'Application boot OK (' . $routesMsg . ', ' . $pluginMsg . ')'
                    : 'Application boot failed (' . ($bootOk ? 'boot:ok' : 'boot:fail') . ', ' . $routesMsg . ', ' . $pluginMsg . ')',
            ],
        ];

        // db_connect
        $dbOk = true;
        $dbMsg = 'DB connect OK';
        try {
            $effectiveConnName = $this->effectiveConnectionName($connection, $dbSuffix);
            $conn = $this->getConnectionFallback($effectiveConnName);
            $conn->connect();
            $conn->execute('SELECT 1');
            $dbMsg = 'DB connect OK (' . $effectiveConnName . ')';
        } catch (\Throwable $e) {
            $dbOk = false;
            $dbMsg = 'DB connect failed (' . $connection . ($dbSuffix ? (' + db-suffix:' . $dbSuffix) : '') . '): ' . $e->getMessage();
        }
        $checks[] = [
            'check' => 'db_connect',
            'required' => true,
            'status' => $dbOk ? 'ok' : 'fail',
            'message' => $dbMsg,
        ];

        // tmp_writable (Cake TMP)
        $tmpOk = defined('TMP') ? is_writable(TMP) : is_writable(sys_get_temp_dir());
        $checks[] = [
            'check' => 'tmp_writable',
            'required' => true,
            'status' => $tmpOk ? 'ok' : 'fail',
            'message' => $tmpOk ? 'TMP writable' : 'TMP not writable',
        ];

        // cache_writable
        $cacheOk = $this->isCacheWritable();
        $checks[] = [
            'check' => 'cache_writable',
            'required' => true,
            'status' => $cacheOk ? 'ok' : 'fail',
            'message' => $cacheOk ? 'Cache directory writable' : 'Cache directory not writable',
        ];

        // base_url_known (optional)
        $checks[] = [
            'check' => 'base_url_known',
            'required' => false,
            'status' => (Configure::read('App.fullBaseUrl') ? 'ok' : 'warn'),
            'message' => Configure::read('App.fullBaseUrl') ? 'App.fullBaseUrl configured' : 'App.fullBaseUrl not configured',
        ];

        // migrations_up (optional for now)
        $checks[] = [
            'check' => 'migrations_up',
            'required' => false,
            'status' => 'warn',
            'message' => 'Migrations not checked in smoke (use workbench env:reset for a clean migrated baseline).',
        ];

        return $checks;
    }

    /**
     * Return an effective connection name, applying db-suffix if provided.
     *
     * For db-suffix runs we register a derived connection config (same credentials/host, different database)
     * but do not create the database here (env:reset is responsible for provisioning).
     */
    private function effectiveConnectionName(string $connectionName, ?string $suffix): string
    {
        $connectionName = $connectionName !== '' ? $connectionName : 'test';
        if ($suffix === null || $suffix === '') {
            // If preferred doesn't exist, fallback will happen in getConnectionFallback().
            return $connectionName;
        }

        $suffixSafe = $this->sanitizeDbSuffix($suffix);
        if ($suffixSafe === '') {
            return $connectionName;
        }

        $baseConn = $this->getConnectionFallback($connectionName);
        $baseCfg = $baseConn->config();
        $baseDb = (string)($baseCfg['database'] ?? '');
        if ($baseDb === '') {
            return $connectionName;
        }

        $derivedDb = $baseDb . '_' . $suffixSafe;
        $derivedConnName = $connectionName . '__' . $suffixSafe;

        // Register derived config if not present.
        if (!$this->connectionExists($derivedConnName)) {
            $derivedCfg = $baseCfg;
            $derivedCfg['database'] = $derivedDb;
            ConnectionManager::setConfig($derivedConnName, $derivedCfg);
        }

        return $derivedConnName;
    }

    private function isCacheWritable(): bool
    {
        if (!defined('TMP')) {
            return is_writable(sys_get_temp_dir());
        }
        $cacheDir = rtrim(TMP, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'cache';
        return is_dir($cacheDir) && is_writable($cacheDir);
    }

    /**
     * Determine status from preflight checks.
     */
    private function statusFromPreflight(array $checks): string
    {
        foreach ($checks as $c) {
            if (!empty($c['required']) && ($c['status'] ?? '') === 'fail') {
                return 'error';
            }
        }
        return 'green';
    }

    /** @return list<array> */
    private function failuresFromPreflight(array $checks): array
    {
        $failures = [];
        $i = 0;
        foreach ($checks as $c) {
            if (!empty($c['required']) && ($c['status'] ?? '') === 'fail') {
                $check = (string)($c['check'] ?? 'unknown');
                $msg = (string)($c['message'] ?? 'Preflight check failed');
                $failures[] = $this->makeEnvFailure(++$i, $check, $msg);
            }
        }
        return $failures;
    }

    private function makeEnvFailure(int $i, string $check, string $message): array
    {
        $title = 'Smoke check failed: ' . $check;
        $fingerprint = $this->fingerprint(['smoke', 'env_error', $check, $message]);

        return [
            'id' => 'smoke-' . str_pad((string)$i, 4, '0', STR_PAD_LEFT),
            'suite' => 'other',
            'kind' => 'env_error',
            'severity' => 'blocker',
            'status' => 'error',
            'title' => $title,
            'message' => $message,
            'location' => [
                'file' => null,
                'line' => null,
                'class' => null,
                'method' => null,
                'test_name' => null,
                'spec' => null,
            ],
            'expectation' => [
                'type' => 'unknown',
                'expected' => 'preflight ok',
                'actual' => 'preflight fail',
            ],
            'context' => [
                'component' => 'cli',
                'area' => 'app',
                'tags' => ['P0', 'smoke'],
            ],
            'evidence' => [
                'stack_trace' => null,
                'stdout' => null,
                'stderr' => null,
                'log_snippets' => [],
                'http' => null,
                'screenshots' => [],
                'videos' => [],
                'html_dump' => null,
            ],
            'fingerprint' => $fingerprint,
            'raw' => [
                'suite_payload_path' => null,
                'suite_case_id' => $check,
                'extra' => [
                    'check' => $check,
                ],
            ],
        ];
    }

    /** @return list<array{level: string, code: string, message: string}> */
    private function notesFromPreflight(array $checks): array
    {
        $notes = [];
        foreach ($checks as $c) {
            if (($c['status'] ?? '') === 'warn') {
                $notes[] = [
                    'level' => 'warning',
                    'code' => 'PREFLIGHT_WARN',
                    'message' => (string)($c['message'] ?? 'Preflight warning') . ' (' . (string)($c['check'] ?? 'unknown') . ')',
                ];
            }
            if (($c['status'] ?? '') === 'fail') {
                $notes[] = [
                    'level' => 'error',
                    'code' => 'PREFLIGHT_FAIL',
                    'message' => (string)($c['message'] ?? 'Preflight failed') . ' (' . (string)($c['check'] ?? 'unknown') . ')',
                ];
            }
        }
        if ($notes === []) {
            $notes[] = [
                'level' => 'info',
                'code' => 'PREFLIGHT_OK',
                'message' => 'Smoke checks passed.',
            ];
        }
        return $notes;
    }

    
private function baseUrl(): string
{
    $base = (string)(Configure::read('App.fullBaseUrl') ?? '');
    return $base !== '' ? rtrim($base, '/') : 'http://localhost:8765';
}

/**
 * Run Newman (Postman CLI).
 *
 * Passthrough: db_suffix + connection are exported into the Newman environment as variables
 * AND provided as process env vars (WORKBENCH_DB_SUFFIX / WORKBENCH_CONNECTION) for downstream tooling.
 */
private function runNewman(string $reportDirAbs, array $options = []): array
{
    $outFile = $reportDirAbs . 'newman/output.txt';
    $jsonFile = $reportDirAbs . 'newman/results.json';
    $junitFile = $reportDirAbs . 'newman/junit.xml';

    $newmanPath = $this->which('newman');
    if ($newmanPath === null) {
        return ['suite' => $this->skippedSuiteResult('newman'), 'failures' => []];
    }

    $collectionSrc = Plugin::path('Workbench') . 'workbench/generated/postman/collection.json';
    $envSrc = Plugin::path('Workbench') . 'workbench/generated/postman/environment.json';

    if (!is_file($collectionSrc) || !is_file($envSrc)) {
        return ['suite' => $this->skippedSuiteResult('newman'), 'failures' => []];
    }

    $collectionOut = $reportDirAbs . 'newman/collection.json';
    @copy($collectionSrc, $collectionOut);

    // Inject a collection-level prerequest script that automatically sends DB scope headers
    // when workbenchDbSuffix/workbenchConnection variables are present.
    $this->injectPostmanPrerequestHeaders($collectionOut);

    $baseUrl = $this->baseUrl();
    $connection = (string)($options['connection'] ?? 'test');
    $dbSuffix = $options['db_suffix'] ?? null;
    $dbSuffix = is_string($dbSuffix) && $dbSuffix !== '' ? $dbSuffix : null;

    $env = json_decode((string)file_get_contents($envSrc), true);
    if (!is_array($env)) {
        $env = ['name' => 'Workbench Env', 'values' => []];
    }
    $values = $env['values'] ?? [];
    if (!is_array($values)) {
        $values = [];
    }

    $setVar = function (string $key, string $value) use (&$values): void {
        foreach ($values as &$row) {
            if (is_array($row) && ($row['key'] ?? null) === $key) {
                $row['value'] = $value;
                $row['enabled'] = true;
                return;
            }
        }
        $values[] = ['key' => $key, 'value' => $value, 'enabled' => true];
    };

    $setVar('baseUrl', $baseUrl);
    $setVar('workbenchConnection', $connection);
    if ($dbSuffix !== null) {
        $setVar('workbenchDbSuffix', $dbSuffix);
    }

    $env['values'] = $values;
    $envOut = $reportDirAbs . 'newman/environment.json';
    file_put_contents($envOut, json_encode($env, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

    $cmdParts = [
        escapeshellcmd($newmanPath),
        'run',
        escapeshellarg($reportDirAbs . 'newman/collection.json'),
        '-e',
        escapeshellarg($envOut),
        '-r',
        'json,junit',
        '--reporter-json-export',
        escapeshellarg($jsonFile),
        '--reporter-junit-export',
        escapeshellarg($junitFile),
    ];

    $procEnv = array_merge($_ENV, [
        'WORKBENCH_CONNECTION' => $connection,
        'WORKBENCH_DB_SUFFIX' => $dbSuffix ?? '',
        'WORKBENCH_BASE_URL' => $baseUrl,
    ]);

    $timeout = (int)($options['timeout'] ?? 300);
    $result = $this->execToFile(implode(' ', $cmdParts), $outFile, $procEnv, $timeout);

    $suite = [
        'status' => $result['exit_code'] === 0 ? 'green' : 'failed',
        'tests' => 0,
        'passed' => 0,
        'failed' => $result['exit_code'] === 0 ? 0 : 1,
        'errors' => 0,
        'skipped' => 0,
        'duration_ms' => $result['duration_ms'],
        'reports' => [
            'junit_xml' => is_file($junitFile) ? 'newman/junit.xml' : null,
            'raw_text' => 'newman/output.txt',
            'raw_json' => is_file($jsonFile) ? 'newman/results.json' : null,
        ],
    ];

    $failures = [];
    if ($result['exit_code'] !== 0) {
        $fingerprint = $this->fingerprint(['newman', 'runner_error', (string)$result['exit_code']]);
        $failures[] = [
            'id' => 'newman-0001',
            'suite' => 'newman',
            'kind' => 'runner_error',
            'severity' => 'high',
            'status' => 'error',
            'title' => 'Newman run failed',
            'message' => 'Newman exited with code ' . $result['exit_code'],
            'location' => ['file' => null, 'line' => null, 'class' => null, 'method' => null, 'test_name' => null, 'spec' => null],
            'expectation' => ['type' => 'unknown', 'expected' => null, 'actual' => null],
            'context' => ['component' => 'cli', 'area' => 'api', 'tags' => []],
            'evidence' => [
                'stack_trace' => null,
                'stdout' => 'newman/output.txt',
                'stderr' => null,
                'log_snippets' => [],
                'http' => null,
                'screenshots' => [],
                'videos' => [],
                'html_dump' => null,
            ],
            'fingerprint' => 'sha256:' . $fingerprint,
            'raw' => [
                'suite_payload_path' => is_file($jsonFile) ? 'newman/results.json' : null,
                'suite_case_id' => null,
                'extra' => ['exit_code' => $result['exit_code']],
            ],
        ];
    }

    return ['suite' => $suite, 'failures' => $failures];
}

/**
 * Run Cypress.
 *
 * Passthrough: db_suffix + connection are provided as --env vars and process env vars.
 */
private function runCypress(string $reportDirAbs, array $options = []): array
{
    $outFile = $reportDirAbs . 'cypress/output.txt';

    $cypressPath = $this->which('cypress');
    if ($cypressPath === null) {
        return ['suite' => $this->skippedSuiteResult('cypress'), 'failures' => []];
    }

    $specSrc = Plugin::path('Workbench') . 'workbench/generated/cypress/e2e/generated/workbench.generated.cy.js';
    if (!is_file($specSrc)) {
        return ['suite' => $this->skippedSuiteResult('cypress'), 'failures' => []];
    }

    $specOut = $reportDirAbs . 'cypress/workbench.generated.cy.js';
    @copy($specSrc, $specOut);

    $baseUrl = $this->baseUrl();
    $connection = (string)($options['connection'] ?? 'test');
    $dbSuffix = $options['db_suffix'] ?? null;
    $dbSuffix = is_string($dbSuffix) && $dbSuffix !== '' ? $dbSuffix : null;

    $envPairs = [
        'baseUrl=' . $baseUrl,
        'workbenchConnection=' . $connection,
    ];
    if ($dbSuffix !== null) {
        $envPairs[] = 'workbenchDbSuffix=' . $dbSuffix;
    }

    // Prepend a tiny helper to the generated spec so browser navigation requests are scoped
    // via cookie, and cy.request calls automatically include headers.
    $this->prependCypressWorkbenchHelper($specOut);

    $screensDir = $reportDirAbs . 'evidence/screenshots';
    $videosDir = $reportDirAbs . 'evidence/videos';

    $cmdParts = [
        escapeshellcmd($cypressPath),
        'run',
        '--spec',
        escapeshellarg($reportDirAbs . 'cypress/workbench.generated.cy.js'),
        '--env',
        escapeshellarg(implode(',', $envPairs)),
        '--config',
        escapeshellarg('screenshotsFolder=' . $screensDir . ',videosFolder=' . $videosDir),
    ];

    $procEnv = array_merge($_ENV, [
        'WORKBENCH_CONNECTION' => $connection,
        'WORKBENCH_DB_SUFFIX' => $dbSuffix ?? '',
        'WORKBENCH_BASE_URL' => $baseUrl,
    ]);

    $timeout = (int)($options['timeout'] ?? 300);
    $result = $this->execToFile(implode(' ', $cmdParts), $outFile, $procEnv, $timeout);

    $suite = [
        'status' => $result['exit_code'] === 0 ? 'green' : 'failed',
        'tests' => 0,
        'passed' => 0,
        'failed' => $result['exit_code'] === 0 ? 0 : 1,
        'errors' => 0,
        'skipped' => 0,
        'duration_ms' => $result['duration_ms'],
        'reports' => [
            'junit_xml' => null,
            'raw_text' => 'cypress/output.txt',
            'raw_json' => null,
        ],
    ];

    $failures = [];
    if ($result['exit_code'] !== 0) {
        $fingerprint = $this->fingerprint(['cypress', 'runner_error', (string)$result['exit_code']]);
        $failures[] = [
            'id' => 'cypress-0001',
            'suite' => 'cypress',
            'kind' => 'runner_error',
            'severity' => 'high',
            'status' => 'error',
            'title' => 'Cypress run failed',
            'message' => 'Cypress exited with code ' . $result['exit_code'],
            'location' => ['file' => null, 'line' => null, 'class' => null, 'method' => null, 'test_name' => null, 'spec' => 'cypress/workbench.generated.cy.js'],
            'expectation' => ['type' => 'unknown', 'expected' => null, 'actual' => null],
            'context' => ['component' => 'cli', 'area' => 'ui', 'tags' => []],
            'evidence' => [
                'stack_trace' => null,
                'stdout' => 'cypress/output.txt',
                'stderr' => null,
                'log_snippets' => [],
                'http' => null,
                'screenshots' => [],
                'videos' => [],
                'html_dump' => null,
            ],
            'fingerprint' => 'sha256:' . $fingerprint,
            'raw' => [
                'suite_payload_path' => null,
                'suite_case_id' => null,
                'extra' => ['exit_code' => $result['exit_code']],
            ],
        ];
    }

    return ['suite' => $suite, 'failures' => $failures];
}

private function runPhpunit(string $reportDirAbs, array $options = []): array
    {
        $outFile = $reportDirAbs . 'phpunit/output.txt';
        $junitFile = $reportDirAbs . 'phpunit/junit.xml';

        $phpunitPath = $this->which('vendor/bin/phpunit') ?? $this->which('phpunit');
        if ($phpunitPath === null) {
            return [
                'suite' => $this->skippedSuiteResult('phpunit'),
                'failures' => [],
            ];
        }

        $filter = (string)($options['filter'] ?? '');
        $coverage = (bool)($options['coverage'] ?? false);
        $parallel = (bool)($options['parallel'] ?? false);

        $cmdParts = [
            escapeshellcmd($phpunitPath),
            '--log-junit',
            escapeshellarg($junitFile),
        ];
        if ($filter !== '') {
            $cmdParts[] = '--filter';
            $cmdParts[] = escapeshellarg($filter);
        }
        if ($parallel) {
            $cmdParts[] = '--parallel';
        }
        if ($coverage) {
            $coverageXml = $reportDirAbs . 'phpunit/coverage.xml';
            $cmdParts[] = '--coverage-text';
            $cmdParts[] = '--coverage-clover';
            $cmdParts[] = escapeshellarg($coverageXml);
        }

        // If db-suffix is provided, run phpunit with a Workbench bootstrap wrapper so the tests
        // use the same per-attempt DB without requiring manual app config changes.
        $connection = (string)($options['connection'] ?? 'test');
        $dbSuffix = $options['db_suffix'] ?? null;
        $dbSuffix = is_string($dbSuffix) && $dbSuffix !== '' ? $dbSuffix : null;

        $env = null;
        if ($dbSuffix !== null) {
            $bootstrap = Plugin::path('Workbench') . 'workbench/phpunit/workbench_bootstrap.php';
            if (is_file($bootstrap)) {
                $cmdParts[] = '--bootstrap';
                $cmdParts[] = escapeshellarg($bootstrap);
                $env = array_merge($_ENV, [
                    'WORKBENCH_CONNECTION' => $connection,
                    'WORKBENCH_DB_SUFFIX' => $dbSuffix,
                ]);
            }
        }

        $cmd = implode(' ', $cmdParts);
        // Capture output deterministically.
        $timeout = (int)($options['timeout'] ?? 300);
        $result = $this->execToFile($cmd, $outFile, $env, $timeout);

        $suite = [
            'status' => $result['exit_code'] === 0 ? 'green' : 'failed',
            'tests' => 0,
            'passed' => 0,
            'failed' => 0,
            'errors' => 0,
            'skipped' => 0,
            'duration_ms' => $result['duration_ms'],
            'reports' => [
                'junit_xml' => 'phpunit/junit.xml',
                'raw_text' => 'phpunit/output.txt',
                'raw_json' => null,
            ],
        ];

        $failures = [];
        if (is_file($junitFile)) {
            [$suite, $failures] = $this->parsePhpunitJunit($junitFile, $suite);
        }

        return [
            'suite' => $suite,
            'failures' => $failures,
        ];
    }

    private function parsePhpunitJunit(string $junitFile, array $suite): array
    {
        $xml = @simplexml_load_file($junitFile);
        if ($xml === false) {
            return [$suite, []];
        }

        // PHPUnit may wrap in <testsuites>.
        $testSuites = [];
        if ($xml->getName() === 'testsuites') {
            foreach ($xml->testsuite as $ts) {
                $testSuites[] = $ts;
            }
        } elseif ($xml->getName() === 'testsuite') {
            $testSuites[] = $xml;
        }

        $tests = 0;
        $fail = 0;
        $err = 0;
        $skipped = 0;
        $failures = [];
        $i = 0;

        foreach ($testSuites as $ts) {
            $tests += (int)($ts['tests'] ?? 0);
            $fail += (int)($ts['failures'] ?? 0);
            $err += (int)($ts['errors'] ?? 0);
            $skipped += (int)($ts['skipped'] ?? 0);

            foreach ($ts->xpath('.//testcase') ?: [] as $tc) {
                $failureNode = $tc->failure[0] ?? null;
                $errorNode = $tc->error[0] ?? null;
                if ($failureNode === null && $errorNode === null) {
                    continue;
                }
                $node = $failureNode ?? $errorNode;
                $kind = $failureNode !== null ? 'assertion_failed' : 'exception';
                $status = $failureNode !== null ? 'failed' : 'error';

                $class = (string)($tc['class'] ?? null);
                $name = (string)($tc['name'] ?? null);
                $testName = $class && $name ? ($class . '::' . $name) : ($name ?: null);

                $message = (string)($node['message'] ?? 'Test failed');
                $trace = trim((string)$node);

                $fingerprint = $this->fingerprint([
                    'phpunit',
                    $kind,
                    (string)($testName ?? ''),
                    $message,
                ]);

                $failures[] = [
                    'id' => sprintf('phpunit-%04d', ++$i),
                    'suite' => 'phpunit',
                    'kind' => $kind,
                    'severity' => 'high',
                    'status' => $status,
                    'title' => $testName ?? 'PHPUnit failure',
                    'message' => $message,
                    'location' => [
                        'file' => null,
                        'line' => null,
                        'class' => $class ?: null,
                        'method' => $name ?: null,
                        'test_name' => $testName,
                        'spec' => null,
                    ],
                    'expectation' => [
                        'type' => 'unknown',
                        'expected' => null,
                        'actual' => null,
                    ],
                    'context' => [
                        'component' => 'unknown',
                        'area' => 'app',
                        'tags' => [],
                    ],
                    'evidence' => [
                        'stack_trace' => $trace ?: null,
                        'stdout' => 'phpunit/output.txt',
                        'stderr' => null,
                        'log_snippets' => [],
                        'http' => null,
                        'screenshots' => [],
                        'videos' => [],
                        'html_dump' => null,
                    ],
                    'fingerprint' => 'sha256:' . $fingerprint,
                    'raw' => [
                        'suite_payload_path' => 'phpunit/junit.xml',
                        'suite_case_id' => $testName,
                        'extra' => [
                            'type' => $failureNode !== null ? 'failure' : 'error',
                        ],
                    ],
                ];
            }
        }

        $suite['tests'] = $tests;
        $suite['failed'] = $fail;
        $suite['errors'] = $err;
        $suite['skipped'] = $skipped;
        $suite['passed'] = max(0, $tests - $fail - $err - $skipped);
        $suite['status'] = ($fail + $err) > 0 ? 'failed' : 'green';

        return [$suite, $failures];
    }

    private function totalsFromBySuite(array $bySuite): array
    {
        $tests = 0;
        $passed = 0;
        $failed = 0;
        $errors = 0;
        $skipped = 0;
        $assertions = 0; // not available in MVP parsing
        $warnings = 0;
        foreach ($bySuite as $suite) {
            $tests += (int)($suite['tests'] ?? 0);
            $passed += (int)($suite['passed'] ?? 0);
            $failed += (int)($suite['failed'] ?? 0);
            $errors += (int)($suite['errors'] ?? 0);
            $skipped += (int)($suite['skipped'] ?? 0);
        }
        return [
            'tests' => $tests,
            'assertions' => $assertions,
            'passed' => $passed,
            'failed' => $failed,
            'errors' => $errors,
            'skipped' => $skipped,
            'warnings' => $warnings,
        ];
    }

    private function skippedSuiteResult(string $suite): array
    {
        return [
            'status' => 'skipped',
            'tests' => 0,
            'passed' => 0,
            'failed' => 0,
            'errors' => 0,
            'skipped' => 0,
            'duration_ms' => 0,
            'reports' => ['junit_xml' => null, 'raw_text' => null, 'raw_json' => null],
        ];
    }

    private function runnerNotImplementedSuiteResult(string $suite): array
    {
        return [
            'status' => 'error',
            'tests' => 0,
            'passed' => 0,
            'failed' => 0,
            'errors' => 1,
            'skipped' => 0,
            'duration_ms' => 0,
            'reports' => ['junit_xml' => null, 'raw_text' => null, 'raw_json' => null],
        ];
    }

    private function overallStatus(array $bySuite): string
    {
        $anyExecuted = false;
        $anyError = false;
        $anyFailed = false;
        foreach ($bySuite as $suite) {
            $st = $suite['status'] ?? 'skipped';
            if ($st !== 'skipped') {
                $anyExecuted = true;
            }
            if ($st === 'error') {
                $anyError = true;
            }
            if ($st === 'failed') {
                $anyFailed = true;
            }
        }
        if (!$anyExecuted) {
            return 'skipped';
        }
        if ($anyError) {
            return 'error';
        }
        if ($anyFailed) {
            return 'failed';
        }
        return 'green';
    }

    private function exitCodeForStatus(string $status): int
    {
        return match ($status) {
            'green' => 0,
            'failed' => 1,
            'error' => 2,
            'skipped' => 4,
            default => 2,
        };
    }

    private function executedSuites(array $bySuite): array
    {
        $out = [];
        foreach ($bySuite as $name => $suite) {
            if (($suite['status'] ?? 'skipped') !== 'skipped') {
                $out[] = $name;
            }
        }
        return $out;
    }

    private function skippedSuites(array $plan): array
    {
        $skipped = [];
        foreach (['phpunit', 'newman', 'cypress'] as $suite) {
            $sel = $plan['selection']['resolved'][$suite] ?? null;
            if (!$sel || !empty($sel['enabled'])) {
                continue;
            }
            $reason = (string)($sel['reason'] ?? 'disabled');
            if ($reason === 'missing_dependency') {
                $skipped[] = ['suite' => $suite, 'reason' => 'missing_dependency', 'message' => $suite . ' not found on PATH'];
            } else {
                $skipped[] = ['suite' => $suite, 'reason' => 'disabled', 'message' => $suite . ' disabled'];
            }
        }
        return $skipped;
    }

    private function notesFromPlanAndResults(array $plan, array $bySuite): array
    {
        $notes = [];
        foreach (($plan['selection']['notes'] ?? []) as $n) {
            $notes[] = [
                'level' => $n['level'],
                'code' => $n['code'],
                'message' => $n['message'],
            ];
        }
        foreach (['newman', 'cypress'] as $suite) {
            if (($bySuite[$suite]['status'] ?? 'skipped') === 'error') {
                $notes[] = [
                    'level' => 'warning',
                    'code' => 'SUITE_NOT_IMPLEMENTED',
                    'message' => $suite . ' runner not implemented in MVP',
                ];
            }
        }
        return $notes;
    }

    private function gitInfo(): array
    {
        $repoRoot = getcwd() ?: '';
        $branch = $this->gitExec('rev-parse --abbrev-ref HEAD') ?? 'unknown';
        $commit = $this->gitExec('rev-parse HEAD') ?? '0000000';
        $dirty = ($this->gitExec('status --porcelain') ?? '') !== '';
        return [
            'repo_root' => $repoRoot,
            'branch' => $branch,
            'commit' => $commit,
            'dirty' => $dirty,
        ];
    }

    private function gitExec(string $args): ?string
    {
        $cmd = 'git ' . $args . ' 2>/dev/null';
        $out = @shell_exec($cmd);
        $out = is_string($out) ? trim($out) : '';
        return $out !== '' ? $out : null;
    }

    private function fingerprint(array $parts): string
    {
        $norm = implode("\n", array_map(fn($p) => trim((string)$p), $parts));
        return hash('sha256', $norm);
    }

    private function which(string $bin): ?string
    {
        // If this is a relative path and exists, accept it.
        if (str_contains($bin, '/') || str_contains($bin, DIRECTORY_SEPARATOR)) {
            $p = $bin;
            if (is_file($p) && is_executable($p)) {
                return $p;
            }
        }
        $out = @shell_exec('command -v ' . escapeshellarg($bin) . ' 2>/dev/null');
        $out = is_string($out) ? trim($out) : '';
        return $out !== '' ? $out : null;
    }

    private function execToFile(string $cmd, string $outFile, ?array $env = null, ?int $timeoutSeconds = null): array
    {
        $start = microtime(true);
        $descriptorSpec = [
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];
        $proc = proc_open($cmd, $descriptorSpec, $pipes, getcwd() ?: null, $env);
        if (!is_resource($proc)) {
            file_put_contents($outFile, "Failed to start process: {$cmd}\n");
            return ['exit_code' => 2, 'duration_ms' => 0, 'timed_out' => false];
        }
        foreach ($pipes as $pipe) {
            stream_set_blocking($pipe, false);
        }

        $stdout = '';
        $stderr = '';
        $timedOut = false;
        $timeoutSeconds = $timeoutSeconds !== null ? (int)$timeoutSeconds : 0;

        while (true) {
            $status = proc_get_status($proc);
            $stdout .= (string)stream_get_contents($pipes[1]);
            $stderr .= (string)stream_get_contents($pipes[2]);

            if (!$status['running']) {
                break;
            }

            if ($timeoutSeconds > 0 && (microtime(true) - $start) > $timeoutSeconds) {
                $timedOut = true;
                proc_terminate($proc);
                usleep(100000);
                $status = proc_get_status($proc);
                if ($status['running']) {
                    proc_terminate($proc, 9);
                }
                break;
            }

            usleep(100000);
        }

        $stdout .= (string)stream_get_contents($pipes[1]);
        $stderr .= (string)stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);

        $exitCode = proc_close($proc);
        if ($timedOut) {
            $exitCode = 124;
        }
        $durationMs = (int)round((microtime(true) - $start) * 1000);
        $timeoutNote = $timedOut ? "[timeout] Process exceeded {$timeoutSeconds}s and was terminated.\n" : '';
        file_put_contents($outFile, $timeoutNote . ($stdout ?? '') . ($stderr ? "\n[stderr]\n" . $stderr : '') . "\n");
        return ['exit_code' => (int)$exitCode, 'duration_ms' => $durationMs, 'timed_out' => $timedOut];
    }

    private function resolveCollation(array $cfg, string $charset): ?string
    {
        $explicit = $cfg['collation'] ?? null;
        if (is_string($explicit) && $explicit !== '') {
            return $explicit;
        }

        $charset = strtolower($charset);
        if ($charset === 'utf8mb4') {
            return 'utf8mb4_unicode_ci';
        }
        if ($charset === 'utf8') {
            return 'utf8_unicode_ci';
        }

        return null;
    }

    private function mkdirp(string $dir): void
    {
        if (is_dir($dir)) {
            return;
        }
        if (!@mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new \RuntimeException('Failed to create directory: ' . $dir);
        }
    }

    private function toRelReportDir(string $abs): string
    {
        $root = Plugin::path('Workbench');
        return ltrim(str_replace($root, '', $abs), DIRECTORY_SEPARATOR);
    }

    private function toRelArtifactDir(string $abs): string
    {
        $root = Plugin::path('Workbench');
        return ltrim(str_replace($root, '', $abs), DIRECTORY_SEPARATOR);
    }
}

/**
 * Ensure a Postman collection has a collection-level prerequest script that
 * upserts Workbench DB scoping headers.
 *
 * This makes parallel --db-suffix runs end-to-end real when the app has
 * WorkbenchDbScopeMiddleware enabled.
 */
private function injectPostmanPrerequestHeaders(string $collectionPath): void
{
    if (!is_file($collectionPath)) {
        return;
    }

    $data = json_decode((string)file_get_contents($collectionPath), true);
    if (!is_array($data)) {
        return;
    }

    $script = [
        "// Workbench: auto-scope requests to a per-attempt DB when variables are set",
        "const suffix = pm.environment.get('workbenchDbSuffix') || pm.collectionVariables.get('workbenchDbSuffix');",
        "const conn = pm.environment.get('workbenchConnection') || pm.collectionVariables.get('workbenchConnection');",
        "if (suffix) { pm.request.headers.upsert({ key: 'X-Workbench-Db-Suffix', value: String(suffix) }); }",
        "if (conn) { pm.request.headers.upsert({ key: 'X-Workbench-Connection', value: String(conn) }); }",
    ];

    $event = [
        'listen' => 'prerequest',
        'script' => [
            'type' => 'text/javascript',
            'exec' => $script,
        ],
    ];

    // Postman v2.1 collections use top-level "event".
    $events = $data['event'] ?? [];
    if (!is_array($events)) {
        $events = [];
    }

    // Replace existing Workbench prerequest event if present, else append.
    $replaced = false;
    foreach ($events as $i => $e) {
        if (is_array($e) && ($e['listen'] ?? null) === 'prerequest') {
            $exec = $e['script']['exec'] ?? null;
            if (is_array($exec) && isset($exec[0]) && is_string($exec[0]) && str_contains($exec[0], 'Workbench: auto-scope')) {
                $events[$i] = $event;
                $replaced = true;
                break;
            }
        }
    }
    if (!$replaced) {
        $events[] = $event;
    }

    $data['event'] = $events;
    file_put_contents($collectionPath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}

/**
 * Prepend helper code to a Cypress spec so UI navigation requests can carry DB scope via cookie,
 * and cy.request() calls automatically include Workbench scoping headers.
 */
private function prependCypressWorkbenchHelper(string $specPath): void
{
    if (!is_file($specPath)) {
        return;
    }

    $orig = (string)file_get_contents($specPath);
    if (str_contains($orig, 'WORKBENCH_CYPRESS_HELPER')) {
        return; // already injected
    }

    $helper = <<<'JS'
// WORKBENCH_CYPRESS_HELPER
// Auto-scope Cypress runs to a per-attempt DB.
// - For browser navigation requests (no custom headers): set cookies the middleware can read.
// - For cy.request(): inject X-Workbench-* headers automatically.

const __wbSuffix = Cypress.env('workbenchDbSuffix');
const __wbConn = Cypress.env('workbenchConnection');

beforeEach(() => {
  if (__wbSuffix) {
    cy.setCookie('workbench_db_suffix', String(__wbSuffix));
  }
  if (__wbConn) {
    cy.setCookie('workbench_connection', String(__wbConn));
  }
});

// Wrap cy.request to auto-include Workbench headers.
const __origRequest = Cypress.Commands._commands.request;
if (__origRequest) {
  Cypress.Commands.overwrite('request', (originalFn, ...args) => {
    const headers = {};
    if (__wbSuffix) headers['X-Workbench-Db-Suffix'] = String(__wbSuffix);
    if (__wbConn) headers['X-Workbench-Connection'] = String(__wbConn);

    if (args.length === 1 && typeof args[0] === 'object') {
      args[0].headers = { ...(args[0].headers || {}), ...headers };
      return originalFn(...args);
    }

    // signature: (method, url, body, options)
    const options = (args.length >= 4 && typeof args[3] === 'object') ? args[3] : {};
    options.headers = { ...(options.headers || {}), ...headers };
    if (args.length >= 4) {
      args[3] = options;
    } else {
      args.push(options);
    }
    return originalFn(...args);
  });
}

JS;

    file_put_contents($specPath, $helper . "\n" . $orig);
}
