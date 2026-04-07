<?php
declare(strict_types=1);

/**
 * Workbench PHPUnit bootstrap wrapper.
 *
 * Purpose:
 * Allow Workbench to run PHPUnit against a per-attempt DB (db-suffix mode)
 * without requiring callers to manually edit app test datasource config.
 *
 * How it works:
 * - Reads env WORKBENCH_CONNECTION (default: test)
 * - Reads env WORKBENCH_DB_SUFFIX (required for this wrapper to do anything)
 * - If suffix provided: rewrites the configured database name to <base>_<suffix>
 * - Then includes the application's tests/bootstrap.php (Cake's normal bootstrap)
 */

$root = getcwd() ?: __DIR__;

// Ensure composer autoload is present.
$autoload = $root . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';
if (is_file($autoload)) {
    require_once $autoload;
}

$connection = getenv('WORKBENCH_CONNECTION') ?: 'test';
$dbSuffix = getenv('WORKBENCH_DB_SUFFIX') ?: '';

if ($dbSuffix !== '') {
    try {
        /** @noinspection PhpFullyQualifiedNameUsageInspection */
        $suffixSafe = strtolower(trim($dbSuffix));
        $suffixSafe = preg_replace('/[^a-z0-9_\-]+/', '_', $suffixSafe) ?? '';
        $suffixSafe = trim($suffixSafe, '_-');
        if (strlen($suffixSafe) > 32) {
            $suffixSafe = substr($suffixSafe, 0, 32);
        }

        if ($suffixSafe !== '') {
            $baseConn = null;
            try {
                $baseConn = \Cake\Datasource\ConnectionManager::get($connection);
            } catch (\Throwable) {
                $baseConn = \Cake\Datasource\ConnectionManager::get('default');
            }
            $cfg = $baseConn->config();
            $baseDb = (string)($cfg['database'] ?? '');
            if ($baseDb !== '') {
                $cfg['database'] = $baseDb . '_' . $suffixSafe;
                \Cake\Datasource\ConnectionManager::setConfig($connection, $cfg);
            }
        }
    } catch (\Throwable) {
        // Intentionally ignore: failing here should not block test bootstrap.
    }
}

$testsBootstrap = $root . DIRECTORY_SEPARATOR . 'tests' . DIRECTORY_SEPARATOR . 'bootstrap.php';
if (is_file($testsBootstrap)) {
    require_once $testsBootstrap;
}
