<?php
/**
 * Test suite bootstrap for DigitalAssetManager.
 *
 * This function is used to find the location of CakePHP whether CakePHP
 * has been installed as a dependency of the plugin, or the plugin is itself
 * installed as a dependency of an application.
 */
$findRoot = function ($root) {
    do {
        $lastRoot = $root;
        $root = dirname($root);
        if (is_dir($root . '/vendor/cakephp/cakephp')) {
            return $root;
        }
    } while ($root !== $lastRoot);

    throw new Exception("Cannot find the root of the application, unable to run tests");
};
$root = $findRoot(__FILE__);
unset($findRoot);

chdir($root);
require $root . '/config/bootstrap.php';

define('DATE_FORMAT_SQL', 'Y-m-d H:i:s'); // don't change this!
define('DATE_FORMAT_SHOW', 'Y-m-d H:i'); // see also: dateFormat option
define('DATE_FORMAT_DATE', 'Y-m-d'); // date only for searches

// numeric prefix is for order by
define('STATUS_NEW', '3NEW');
define('STATUS_INPROG', '4PROG');
define('STATUS_DUE', '2DUE');
define('STATUS_LATE', '1LATE');
define('STATUS_DONE', '5DONE');
define('STATUS_ARCHIVED', '6CLOSED');