<?php
declare(strict_types=1);

/**
 * Test bootstrap for the DigitalAssetManager plugin.
 *
 * DB-free tests only — no database connection or full application
 * bootstrap required. Registers just the namespaces needed by the
 * Table/Entity classes under test.
 *
 * Resolution order:
 *  1. Parent application vendor/  (composer install ran in app root)
 *  2. Sibling plugin vendor/cakephp/cakephp  (standalone dev environment)
 */

$pluginRoot = dirname(__DIR__);

// -----------------------------------------------------------------
// Locate a directory that contains vendor/cakephp/cakephp
// -----------------------------------------------------------------
$findCakePHPRoot = function (string $start): ?string {
    // Walk up the tree
    $dir  = $start;
    $last = null;
    while ($dir !== $last) {
        if (is_dir($dir . '/vendor/cakephp/cakephp')) {
            return $dir;
        }
        $last = $dir;
        $dir  = dirname($dir);
    }
    // Scan siblings (plugin-local vendor)
    $siblingsDir = dirname($start);
    foreach (scandir($siblingsDir) as $entry) {
        $candidate = $siblingsDir . '/' . $entry;
        if (is_dir($candidate . '/vendor/cakephp/cakephp')) {
            return $candidate;
        }
    }
    return null;
};

$cakeRoot = $findCakePHPRoot($pluginRoot);
unset($findCakePHPRoot);

if ($cakeRoot === null) {
    throw new RuntimeException(
        'Cannot locate vendor/cakephp/cakephp. ' .
        'Run `composer install` in the application root.'
    );
}

$vendorDir   = $cakeRoot . '/vendor';
$cakePhpSrc  = $vendorDir . '/cakephp/cakephp/src';
$chronosSrc  = $vendorDir . '/cakephp/chronos/src';

// -----------------------------------------------------------------
// Minimal PSR-4 autoloader — avoids loading broken/partial laminas
// install present in the legacy plugin vendor directory.
// -----------------------------------------------------------------
spl_autoload_register(function (string $class) use ($cakePhpSrc, $chronosSrc, $pluginRoot): void {
    $prefixes = [
        'Cake\\'              => $cakePhpSrc,
        'Cake\\Chronos\\'     => $chronosSrc,
        'DigitalAssetManager\\' => $pluginRoot . '/src',
    ];

    foreach ($prefixes as $prefix => $base) {
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            continue;
        }
        $relative = str_replace('\\', '/', substr($class, $len));
        $file     = $base . '/' . $relative . '.php';
        if (is_file($file)) {
            require $file;
            return;
        }
    }
}, prepend: true);

// Load CakePHP global helper functions (pluginSplit, h, pr, etc.)
require $cakePhpSrc . '/Core/functions.php';
require $cakePhpSrc . '/Core/functions_global.php';

// Load lightweight I18n stubs that bypass the real I18n/Cache/Laminas
// stack (unavailable in this sandboxed environment).
require __DIR__ . '/i18n_stubs.php';

// Register the ORM table locator so Table class associations can be
// constructed without a database connection.
use Cake\Datasource\FactoryLocator;
use Cake\ORM\Locator\TableLocator;

FactoryLocator::add('Table', new TableLocator());

// Minimal CakePHP configuration required for Table/Entity instantiation.
use Cake\Core\Configure;

Configure::write('App.namespace', 'App');
Configure::write('debug', true);
