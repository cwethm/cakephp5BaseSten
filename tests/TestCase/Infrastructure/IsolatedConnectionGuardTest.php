<?php
declare(strict_types=1);

namespace App\Test\TestCase\Infrastructure;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class IsolatedConnectionGuardTest extends TestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function unsafeContexts(): array
    {
        return [
            'wrong default database' => ['default database'],
            'wrong test database' => ['test database'],
            'wrong default host' => ['default host'],
            'wrong test user' => ['test user'],
            'malformed approved run' => ['run'],
            'missing approved host' => ['missing host'],
            'shared approved database' => ['shared target'],
            'root approved account' => ['root account'],
            'socket override' => ['socket'],
            'connection init command' => ['init command'],
            'connection flags' => ['flags'],
            'separate read connection' => ['read connection'],
            'configuration URL' => ['config url'],
            'false-like configuration URL' => ['false-like url'],
            'missing password' => ['missing password'],
            'unexpected connection' => ['extra connection'],
            'unexpected alias' => ['extra alias'],
            'wrong alias target' => ['wrong alias'],
            'database URL override' => ['url'],
            'root credential environment' => ['root environment'],
            'wrong server' => ['server'],
            'wrong authenticated account' => ['account'],
            'wrong selected database' => ['selected database'],
            'wrong server port' => ['server port'],
            'wrong second connection' => ['second connection'],
            'connection failure' => ['connection failure'],
        ];
    }

    /**
     * @param string $scenario Context change to exercise.
     */
    #[DataProvider('unsafeContexts')]
    public function testUnsafeContextNeverReachesMigration(string $scenario): void
    {
        [$migrated, $error] = $this->simulateMigration($scenario);

        $this->assertFalse($migrated, 'Unsafe context must be rejected before migration.');
        $this->assertNotSame('', $error);
        $this->assertStringNotContainsString('secret-value', $error);
    }

    public function testApprovedContextCanReachMigration(): void
    {
        [$migrated, $error] = $this->simulateMigration('valid');

        $this->assertTrue($migrated);
        $this->assertSame('', $error);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function approvedContexts(): array
    {
        return [
            'before aliases' => ['before aliases'],
            'browser' => ['valid browser'],
            'seed builder' => ['valid seed'],
        ];
    }

    /**
     * @param string $scenario Context change to exercise.
     */
    #[DataProvider('approvedContexts')]
    public function testApprovedContextIsAccepted(string $scenario): void
    {
        [$migrated, $error, $probes] = $this->simulateMigration($scenario);

        $this->assertTrue($migrated);
        $this->assertSame('', $error);
        $this->assertSame(['default', 'test'], $probes);
    }

    public function testWrongConfigurationIsRejectedBeforeConnecting(): void
    {
        [$migrated, , $probes] = $this->simulateMigration('test database');

        $this->assertFalse($migrated);
        $this->assertSame([], $probes);
    }

    public function testCakeConfigurationAndTestAliasAreCheckedWithoutConnecting(): void
    {
        $script = <<<'PHP'
use Cake\Datasource\ConnectionManager;
use Cake\TestSuite\ConnectionHelper;

require $argv[1] . '/vendor/autoload.php';

$approved = [
            'run' => 'a1b2c3d4',
            'host' => '192.0.2.10',
            'port' => 3306,
            'serverUuid' => '11111111-2222-3333-4444-555555555555',
            'serverPort' => 3306,
            'username' => 'ld_test_a1b2c3d4',
            'currentUser' => 'ld_test_a1b2c3d4@192.0.2.20',
            'unit' => 'ld_ssec_unit_a1b2c3d4',
            'seed' => 'ld_ssec_seed_a1b2c3d4',
            'browser' => 'ld_browser_a1b2c3d4',
            'target' => 'unit',
        ];
        $config = [
            'className' => 'Cake\Database\Connection',
            'driver' => 'Cake\Database\Driver\Mysql',
            'host' => $approved['host'],
            'port' => $approved['port'],
            'username' => $approved['username'],
            'password' => 'secret-value',
            'database' => $approved['unit'],
            'flags' => [],
            'persistent' => false,
        ];
$guard = require $argv[1] . '/scripts/test-db/verify-isolated-context.php';
ConnectionManager::setConfig('default', $config);
ConnectionManager::setConfig('test', $config);
$configs = [
    'default' => ConnectionManager::getConfig('default'),
    'test' => ConnectionManager::getConfig('test'),
];
$probes = [];
$probe = static function (string $name) use ($approved, &$probes): array {
    $probes[] = $name;

    return [
        'database' => $approved['unit'],
        'currentUser' => $approved['currentUser'],
        'serverUuid' => $approved['serverUuid'],
        'serverPort' => $approved['serverPort'],
    ];
};
$guard($approved, $configs, ConnectionManager::aliases(), [], $probe, false);
ConnectionHelper::addTestAliases();
$guard($approved, $configs, ConnectionManager::aliases(), [], $probe, true);
echo implode(',', $probes);
PHP;
        $process = proc_open(
            [PHP_BINARY, '-r', $script, dirname(__DIR__, 3)],
            [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
            null,
            ['PATH' => '', 'HOME' => sys_get_temp_dir(), 'TMPDIR' => sys_get_temp_dir()],
        );
        if (!is_resource($process)) {
            throw new RuntimeException('Could not start the fake Cake alias runtime.');
        }
        fclose($pipes[0]);
        $output = stream_get_contents($pipes[1]);
        $error = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $this->assertSame(0, proc_close($process), $error === false ? 'Unreadable subprocess error' : $error);
        $this->assertSame('default,test,default,test', $output);
    }

    /**
     * @return array<string, array{string, string, int}>
     */
    public static function runtimeContexts(): array
    {
        return [
            'approved runtime' => ['valid', 'accepted', 2],
            'environment URL override' => ['override', 'Unexpected database environment override.', 0],
            'server URL override' => ['server-url', 'Unexpected database environment override.', 0],
            'environment root credential' => ['env-root', 'Unexpected database environment override.', 0],
            'configured URL override' => ['raw-url', 'Unexpected raw database configuration.', 0],
            'missing raw configuration' => ['missing-raw', 'Unexpected raw database configuration.', 0],
            'home outside task' => ['outside-home', 'Unexpected isolated filesystem context.', 0],
            'home symlink escapes task' => ['symlink-home', 'Unexpected isolated filesystem context.', 0],
            'temporary directory outside task' => ['outside-tmp', 'Unexpected isolated filesystem context.', 0],
            'cache outside task' => ['outside-cache', 'Unexpected isolated filesystem context.', 0],
            'task directory is not private' => ['insecure-root', 'Unexpected isolated filesystem context.', 0],
            'session outside task' => ['outside-session', 'Unexpected isolated filesystem context.', 0],
            'checkout outside task' => ['outside-checkout', 'Unexpected isolated filesystem context.', 0],
            'wrong second identity' => ['wrong-second', 'Unexpected isolated database identity.', 2],
        ];
    }

    /**
     * @param string $scenario Context change to exercise.
     * @param string $expected Expected status or redacted rejection.
     * @param int $queryCount Expected identity queries.
     */
    #[DataProvider('runtimeContexts')]
    public function testCakeAdapterChecksRuntimeContext(string $scenario, string $expected, int $queryCount): void
    {
        $script = <<<'PHP'
namespace Cake\Database {
    class Connection {
        public function __construct(private string $name) {}
        public function execute(string $sql): \FakeStatement {
            \FakeState::$names[] = $this->name;
            \FakeState::$queries[] = $sql;
            return new \FakeStatement($this->name);
        }
    }
}
namespace Cake\Datasource {
    class ConnectionManager {
        public static function configured(): array { return ['default', 'test']; }
        public static function aliases(): array { return ['default' => 'test']; }
        public static function getConfig(string $name): array {
            return [
                'className' => 'Cake\Database\Connection',
                'driver' => 'Cake\Database\Driver\Mysql',
                'host' => '192.0.2.10',
                'port' => 3306,
                'username' => 'ld_test_a1b2c3d4',
                'password' => 'secret-value',
                'database' => 'ld_ssec_unit_a1b2c3d4',
                'flags' => [],
                'persistent' => false,
            ];
        }
        public static function get(string $name): \Cake\Database\Connection {
            return new \Cake\Database\Connection($name);
        }
    }
}
namespace {
    class FakeState {
        public static array $names = [];
        public static array $queries = [];
    }
    class FakeStatement {
        public function __construct(private string $name) {}
        public function fetch(string $mode): array {
            if ($mode !== 'assoc') { throw new \RuntimeException('Unexpected fetch mode.'); }
            return [
                'database_name' => 'ld_ssec_unit_a1b2c3d4',
                'account_name' => 'ld_test_a1b2c3d4@192.0.2.20',
                'server_uuid' => $GLOBALS['scenario'] === 'wrong-second' && $this->name === 'test'
                    ? 'aaaaaaaa-bbbb-cccc-dddd-eeeeeeeeeeee'
                    : '11111111-2222-3333-4444-555555555555',
                'server_port' => 3306,
            ];
        }
    }
    $scenario = $argv[2];
    if ($scenario === 'server-url') {
        $_SERVER['DATABASE_TEST_URL'] = 'mysql://root:secret-value@192.0.2.11/live';
    }
    if ($scenario === 'env-root') {
        $_ENV['DB_ROOT_PASSWORD'] = 'secret-value';
    }
    $taskRoot = $argv[3];
    define('ROOT', $scenario === 'outside-checkout' ? dirname($taskRoot) : $taskRoot . '/checkout');
    define('TMP', ROOT . '/tmp/');
    define('CACHE', TMP . 'cache/');
    define('LOGS', ROOT . '/logs/');
    ini_set('session.save_path', $scenario === 'outside-session' ? dirname($taskRoot) : $taskRoot . '/sessions');
    $approved = [
        'run' => 'a1b2c3d4',
        'host' => '192.0.2.10',
        'port' => 3306,
        'serverUuid' => '11111111-2222-3333-4444-555555555555',
        'serverPort' => 3306,
        'username' => 'ld_test_a1b2c3d4',
        'currentUser' => 'ld_test_a1b2c3d4@192.0.2.20',
        'unit' => 'ld_ssec_unit_a1b2c3d4',
        'seed' => 'ld_ssec_seed_a1b2c3d4',
        'browser' => 'ld_browser_a1b2c3d4',
        'target' => 'unit',
    ];
    try {
        $rawConfigs = [
            'default' => \Cake\Datasource\ConnectionManager::getConfig('default'),
            'test' => \Cake\Datasource\ConnectionManager::getConfig('test'),
        ];
        if ($scenario === 'raw-url') {
            $rawConfigs['default']['url'] = 'mysql://ld_test_a1b2c3d4:secret-value@192.0.2.10/ld_ssec_unit_a1b2c3d4';
        }
        if ($scenario === 'missing-raw') {
            unset($rawConfigs['test']);
        }
        $guard = require $argv[1];
        $guard($approved, [], [], [], null, true, $rawConfigs, [
            'taskRoot' => $taskRoot,
            'checkout' => $taskRoot . '/checkout',
            'sessions' => $taskRoot . '/sessions',
        ]);
        $result = 'accepted';
    } catch (\Throwable $exception) {
        $result = $exception->getMessage();
    }
    echo json_encode(['result' => $result, 'names' => FakeState::$names, 'queries' => FakeState::$queries]);
}
PHP;
        $guardPath = dirname(__DIR__, 3) . '/scripts/test-db/verify-isolated-context.php';
        $root = sys_get_temp_dir() . '/ld-cake-context-' . bin2hex(random_bytes(8));
        $directories = [
            $root,
            $root . '/checkout',
            $root . '/checkout/tmp',
            $root . '/checkout/tmp/cache',
            $root . '/checkout/logs',
            $root . '/home',
            $root . '/tmp',
            $root . '/cache',
            $root . '/config',
            $root . '/sessions',
        ];
        foreach ($directories as $directory) {
            if (!mkdir($directory, 0700)) {
                throw new RuntimeException('Could not create the Cake runtime fixture.');
            }
        }
        $escape = $root . '/escape';
        if ($scenario === 'symlink-home' && !symlink(dirname($root), $escape)) {
            throw new RuntimeException('Could not create the Cake runtime symlink fixture.');
        }
        if ($scenario === 'insecure-root' && !chmod($root, 0755)) {
            throw new RuntimeException('Could not change the Cake runtime fixture permissions.');
        }
        $environment = [
            'PATH' => '',
            'HOME' => match ($scenario) {
                'outside-home' => dirname($root),
                'symlink-home' => $escape,
                default => $root . '/home',
            },
            'TMPDIR' => $scenario === 'outside-tmp' ? dirname($root) : $root . '/tmp',
            'XDG_CACHE_HOME' => $scenario === 'outside-cache' ? dirname($root) : $root . '/cache',
            'XDG_CONFIG_HOME' => $root . '/config',
        ];
        if ($scenario === 'override') {
            $environment['DATABASE_URL'] = 'mysql://root:secret-value@192.0.2.11/live';
        }
        try {
            $process = proc_open(
                [PHP_BINARY, '-r', $script, $guardPath, $scenario, $root],
                [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
                $pipes,
                null,
                $environment,
            );
            if (!is_resource($process)) {
                throw new RuntimeException('Could not start the fake Cake runtime.');
            }
            fclose($pipes[0]);
            $output = stream_get_contents($pipes[1]);
            $error = stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            $status = proc_close($process);
        } finally {
            if (is_link($escape) && !unlink($escape)) {
                throw new RuntimeException('Could not remove the Cake runtime symlink fixture.');
            }
            foreach (array_reverse($directories) as $directory) {
                if (!rmdir($directory)) {
                    throw new RuntimeException('Could not remove the Cake runtime fixture.');
                }
            }
        }
        if ($output === false || $error === false) {
            throw new RuntimeException('Could not read the fake Cake runtime result.');
        }
        $this->assertSame(0, $status, $error);
        $result = json_decode($output, true, flags: JSON_THROW_ON_ERROR);
        $this->assertIsArray($result);
        $this->assertSame($expected, $result['result']);
        $this->assertCount($queryCount, $result['queries']);
        if ($queryCount === 2) {
            $this->assertSame(['default', 'test'], $result['names']);
            foreach ($result['queries'] as $query) {
                $this->assertSame(
                    'SELECT DATABASE() AS database_name, CURRENT_USER() AS account_name, ' .
                    '@@server_uuid AS server_uuid, @@port AS server_port',
                    $query,
                );
            }
        }
        $this->assertStringNotContainsString('secret-value', $output);
    }

    public function testStandaloneGuardFailsClosedWithoutContext(): void
    {
        $guardPath = dirname(__DIR__, 3) . '/scripts/test-db/verify-isolated-context.php';
        $process = proc_open(
            [PHP_BINARY, $guardPath],
            [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
            null,
            ['PATH' => '', 'HOME' => sys_get_temp_dir(), 'TMPDIR' => sys_get_temp_dir()],
        );
        if (!is_resource($process)) {
            throw new RuntimeException('Could not start the isolated context guard.');
        }
        fclose($pipes[0]);
        $output = stream_get_contents($pipes[1]);
        $error = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $status = proc_close($process);
        if ($output === false || $error === false) {
            throw new RuntimeException('Could not read the isolated context guard result.');
        }

        $this->assertSame(2, $status);
        $this->assertStringContainsString('Isolated context must be checked by the guarded runner.', $error);
    }

    /**
     * @param string $scenario Context change to exercise.
     * @return array{bool, string, list<string>}
     */
    private function simulateMigration(string $scenario): array
    {
        $run = 'a1b2c3d4';
        $approved = [
            'run' => $run,
            'host' => '192.0.2.10',
            'port' => 3306,
            'serverUuid' => '11111111-2222-3333-4444-555555555555',
            'serverPort' => 3306,
            'username' => 'ld_test_' . $run,
            'currentUser' => 'ld_test_' . $run . '@192.0.2.20',
            'unit' => 'ld_ssec_unit_' . $run,
            'seed' => 'ld_ssec_seed_' . $run,
            'browser' => 'ld_browser_' . $run,
            'target' => 'unit',
        ];
        $config = [
            'className' => 'Cake\Database\Connection',
            'driver' => 'Cake\Database\Driver\Mysql',
            'host' => $approved['host'],
            'port' => $approved['port'],
            'username' => $approved['username'],
            'password' => 'secret-value',
            'database' => $approved['unit'],
            'flags' => [],
            'persistent' => false,
        ];
        $configs = ['default' => $config, 'test' => $config];
        $aliases = ['default' => 'test'];
        $afterAliases = true;
        $environment = [];
        $identity = [
            'database' => $approved['unit'],
            'currentUser' => $approved['currentUser'],
            'serverUuid' => $approved['serverUuid'],
            'serverPort' => $approved['serverPort'],
        ];
        if ($scenario === 'before aliases') {
            $aliases = [];
            $afterAliases = false;
        }
        if ($scenario === 'valid browser') {
            $approved['target'] = 'browser';
            $configs['default']['database'] = $approved['browser'];
            $configs['test']['database'] = $approved['browser'];
            $identity['database'] = $approved['browser'];
        }
        if ($scenario === 'valid seed') {
            $approved['target'] = 'seed';
            $approved['username'] = 'ld_seed_' . $run;
            $approved['currentUser'] = $approved['username'] . '@192.0.2.20';
            foreach (['default', 'test'] as $name) {
                $configs[$name]['database'] = $approved['seed'];
                $configs[$name]['username'] = $approved['username'];
            }
            $identity['database'] = $approved['seed'];
            $identity['currentUser'] = $approved['currentUser'];
        }

        switch ($scenario) {
            case 'default database':
                $configs['default']['database'] = 'cakephp_app';
                break;
            case 'test database':
                $configs['test']['database'] = 'cakephp_test';
                break;
            case 'default host':
                $configs['default']['host'] = '192.0.2.11';
                break;
            case 'test user':
                $configs['test']['username'] = 'root';
                break;
            case 'run':
                $approved['run'] = 'invalid-run';
                break;
            case 'missing host':
                $approved['host'] = '';
                break;
            case 'shared target':
                $approved['unit'] = 'cakephp_test';
                break;
            case 'root account':
                $approved['username'] = 'root';
                break;
            case 'socket':
                $configs['test']['unix_socket'] = '/tmp/mysql.sock';
                break;
            case 'init command':
                $configs['default']['init'] = ['SELECT 1'];
                break;
            case 'flags':
                $configs['default']['flags'] = [1002 => 'SELECT 1'];
                break;
            case 'read connection':
                $configs['test']['read'] = ['host' => '192.0.2.11'];
                break;
            case 'config url':
                $configs['default']['url'] = 'mysql://root:secret-value@192.0.2.11/live';
                break;
            case 'false-like url':
                $configs['default']['url'] = '0';
                break;
            case 'missing password':
                unset($configs['test']['password']);
                break;
            case 'extra connection':
                $configs['other'] = $config;
                break;
            case 'extra alias':
                $aliases['other'] = 'test';
                break;
            case 'wrong alias':
                $aliases['default'] = 'other';
                break;
            case 'url':
                $environment['DATABASE_TEST_URL'] = 'mysql://root:secret-value@192.0.2.11/live';
                break;
            case 'root environment':
                $environment['DB_ROOT_PASSWORD'] = 'secret-value';
                break;
            case 'server':
                $identity['serverUuid'] = 'aaaaaaaa-bbbb-cccc-dddd-eeeeeeeeeeee';
                break;
            case 'account':
                $identity['currentUser'] = 'root@localhost';
                break;
            case 'selected database':
                $identity['database'] = 'cakephp_test';
                break;
            case 'server port':
                $identity['serverPort'] = 3307;
                break;
        }

        $guardPath = dirname(__DIR__, 3) . '/scripts/test-db/verify-isolated-context.php';
        $guard = is_file($guardPath) ? require $guardPath : null;
        $migrated = false;
        $error = '';
        $probes = [];
        try {
            if ($guard !== null) {
                if (!is_callable($guard)) {
                    throw new RuntimeException('The isolated context guard is not callable.');
                }
                $guard(
                    $approved,
                    $configs,
                    $aliases,
                    $environment,
                    static function (string $name) use ($scenario, $identity, &$probes): array {
                        $probes[] = $name;
                        if ($scenario === 'connection failure') {
                            throw new RuntimeException('connection failed: secret-value');
                        }
                        if ($scenario === 'second connection' && $name === 'test') {
                            $identity['serverUuid'] = 'aaaaaaaa-bbbb-cccc-dddd-eeeeeeeeeeee';
                        }

                        return $identity;
                    },
                    $afterAliases,
                );
            }

            // Model the existing bootstrap's unguarded call to Migrator::run().
            $migrated = true;
        } catch (RuntimeException $exception) {
            $error = $exception->getMessage();
        }

        return [$migrated, $error, $probes];
    }
}
