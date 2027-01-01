<?php
declare(strict_types=1);

use Cake\Database\Connection;
use Cake\Datasource\ConnectionManager;

$executedScript = $_SERVER['SCRIPT_FILENAME'] ?? null;
if (is_string($executedScript) && realpath($executedScript) === __FILE__) {
    fwrite(STDERR, "Isolated context must be checked by the guarded runner.\n");
    exit(2);
}
unset($executedScript);

/**
 * @param array<string, mixed> $approved
 * @param array<string, mixed> $configs
 * @param array<string, mixed> $aliases
 * @param array<string, mixed> $environment
 * @param callable(string): mixed|null $probe
 * @param array<string, mixed>|null $rawConfigs
 * @param array<string, mixed>|null $filesystem
 */
return static function (
    array $approved,
    array $configs,
    array $aliases,
    array $environment,
    ?callable $probe,
    bool $afterAliases,
    ?array $rawConfigs = null,
    ?array $filesystem = null,
): void {
    $reject = static function (string $message): never {
        throw new RuntimeException($message);
    };
    $validPort = static function (mixed $port): bool {
        return (is_int($port) || (is_string($port) && ctype_digit($port)))
            && (int)$port >= 1 && (int)$port <= 65535;
    };

    $runtimeMode = $probe === null;
    if ($runtimeMode && $approved === []) {
        $run = getenv('LD_ISOLATED_RUN');
        $target = getenv('LD_ISOLATED_TARGET');
        $username = ($target === 'seed' ? 'ld_seed_' : 'ld_test_') . $run;
        $approved = [
            'run' => $run,
            'target' => $target,
            'host' => getenv('LD_ISOLATED_HOST'),
            'port' => getenv('LD_ISOLATED_PORT'),
            'serverUuid' => getenv('LD_ISOLATED_UUID'),
            'serverPort' => getenv('LD_ISOLATED_SERVER_PORT'),
            'username' => $username,
            'currentUser' => $username . '@' . getenv('LD_ISOLATED_ACCOUNT_HOST'),
            'unit' => getenv('LD_ISOLATED_UNIT_DB'),
            'seed' => getenv('LD_ISOLATED_SEED_DB'),
            'browser' => getenv('LD_ISOLATED_BROWSER_DB'),
        ];
        $filesystem = [
            'taskRoot' => getenv('LD_ISOLATED_ROOT'),
            'checkout' => getenv('LD_ISOLATED_CHECKOUT'),
            'sessions' => getenv('LD_ISOLATED_SESSIONS'),
        ];
    }
    if ($runtimeMode) {
        if ($configs !== [] || $aliases !== [] || $environment !== []) {
            $reject('Unexpected overrides for the Cake runtime guard.');
        }
        foreach (ConnectionManager::configured() as $name) {
            $configs[$name] = ConnectionManager::getConfig($name);
        }
        $aliases = ConnectionManager::aliases();
        $environment = getenv();
        if (!is_array($environment)) {
            $reject('Unable to verify the database environment.');
        }
        $probe = static function (string $name): array {
            $connection = ConnectionManager::get($name);
            if (!$connection instanceof Connection) {
                throw new RuntimeException('Unexpected connection implementation.');
            }
            $result = $connection->execute(
                'SELECT DATABASE() AS database_name, CURRENT_USER() AS account_name, ' .
                '@@server_uuid AS server_uuid, @@port AS server_port',
            )->fetch('assoc');
            if (!is_array($result)) {
                throw new RuntimeException('Unable to read database identity.');
            }

            return [
                'database' => $result['database_name'] ?? null,
                'currentUser' => $result['account_name'] ?? null,
                'serverUuid' => $result['server_uuid'] ?? null,
                'serverPort' => $result['server_port'] ?? null,
            ];
        };
    }

    $run = $approved['run'] ?? null;
    $host = $approved['host'] ?? null;
    $uuid = $approved['serverUuid'] ?? null;
    $username = $approved['username'] ?? null;
    $currentUser = $approved['currentUser'] ?? null;
    $target = $approved['target'] ?? null;
    if (
        !is_string($run) || !preg_match('/\A[a-f0-9]{8,32}\z/', $run) ||
        !is_string($host) || filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) === false ||
        !is_string($uuid) ||
        !preg_match('/\A[a-f0-9]{8}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{12}\z/', $uuid) ||
        !$validPort($approved['port'] ?? null) || !$validPort($approved['serverPort'] ?? null) ||
        !is_string($target) || !in_array($target, ['unit', 'seed', 'browser'], true)
    ) {
        $reject('Invalid approved isolated target.');
    }

    $firstOctet = (int)strtok($host, '.');
    if ($firstOctet === 0 || $firstOctet === 127 || $firstOctet >= 224 || str_starts_with($host, '169.254.')) {
        $reject('Invalid approved isolated host.');
    }

    $names = [
        'unit' => 'ld_ssec_unit_' . $run,
        'seed' => 'ld_ssec_seed_' . $run,
        'browser' => 'ld_browser_' . $run,
    ];
    foreach ($names as $key => $name) {
        if (($approved[$key] ?? null) !== $name) {
            $reject('Invalid approved isolated database names.');
        }
    }

    $expectedUsername = ($target === 'seed' ? 'ld_seed_' : 'ld_test_') . $run;
    if (
        $username !== $expectedUsername || !is_string($currentUser) ||
        !str_starts_with($currentUser, $expectedUsername . '@') ||
        !preg_match('/\A[a-z0-9_]+@[a-zA-Z0-9.:-]+\z/', $currentUser)
    ) {
        $reject('Invalid approved isolated account.');
    }

    $environmentSources = [$environment];
    if ($runtimeMode) {
        $environmentSources[] = $_SERVER;
        $environmentSources[] = $_ENV;
    }
    foreach ($environmentSources as $source) {
        foreach ($source as $key => $_value) {
            if (
                !is_string($key) || in_array($key, ['DATABASE_URL', 'DATABASE_TEST_URL'], true) ||
                str_starts_with($key, 'DB_ROOT_') || str_starts_with($key, 'MYSQL_')
            ) {
                $reject('Unexpected database environment override.');
            }
        }
    }

    if ($runtimeMode) {
        if ($rawConfigs === null) {
            $reject('Unexpected raw database configuration.');
        }
        $rawNames = array_keys($rawConfigs);
        sort($rawNames);
        if ($rawNames !== ['default', 'test']) {
            $reject('Unexpected raw database configuration.');
        }
        foreach (['default', 'test'] as $name) {
            if (!is_array($rawConfigs[$name]) || isset($rawConfigs[$name]['url'])) {
                $reject('Unexpected raw database configuration.');
            }
        }

        $root = $filesystem['taskRoot'] ?? null;
        $checkout = $filesystem['checkout'] ?? null;
        $sessions = $filesystem['sessions'] ?? null;
        if (
            !is_string($root) || !is_string($checkout) || !is_string($sessions) ||
            !function_exists('posix_geteuid') || posix_geteuid() === 0 ||
            realpath($root) !== $root || !is_dir($root) || is_link($root)
        ) {
            $reject('Unexpected isolated filesystem context.');
        }
        $permissions = fileperms($root);
        $owner = fileowner($root);
        if ($permissions === false || ($permissions & 0077) !== 0 || $owner !== posix_geteuid()) {
            $reject('Unexpected isolated filesystem context.');
        }
        $inside = static function (mixed $path, string $parent): bool {
            if (!is_string($path) || !is_dir($path) || !is_writable($path)) {
                return false;
            }
            $resolved = realpath($path);

            return is_string($resolved) && str_starts_with($resolved, $parent . DIRECTORY_SEPARATOR);
        };
        $checkoutPath = realpath($checkout);
        $sessionPath = realpath($sessions);
        $actualSessionPath = session_save_path();
        if (
            !$inside($checkout, $root) || !is_string($checkoutPath) ||
            !$inside($sessions, $root) || !is_string($sessionPath) ||
            !is_string($actualSessionPath) || realpath($actualSessionPath) !== $sessionPath
        ) {
            $reject('Unexpected isolated filesystem context.');
        }
        foreach (['HOME', 'TMPDIR', 'XDG_CACHE_HOME', 'XDG_CONFIG_HOME'] as $name) {
            if (!$inside($environment[$name] ?? null, $root)) {
                $reject('Unexpected isolated filesystem context.');
            }
        }
        foreach (['ROOT' => '', 'TMP' => '/tmp', 'CACHE' => '/tmp/cache', 'LOGS' => '/logs'] as $name => $suffix) {
            $path = defined($name) ? constant($name) : null;
            if (
                !is_string($path) || realpath($path) !== realpath($checkoutPath . $suffix) ||
                ($suffix !== '' && !$inside($path, $checkoutPath))
            ) {
                $reject('Unexpected isolated filesystem context.');
            }
        }
    }

    $configNames = array_keys($configs);
    sort($configNames);
    if ($configNames !== ['default', 'test'] || $aliases !== ($afterAliases ? ['default' => 'test'] : [])) {
        $reject('Unexpected database connections or aliases.');
    }

    $database = $names[$target];
    foreach (['default', 'test'] as $name) {
        $config = $configs[$name];
        if (
            !is_array($config) ||
            ($config['className'] ?? null) !== 'Cake\Database\Connection' ||
            ($config['driver'] ?? null) !== 'Cake\Database\Driver\Mysql' ||
            ($config['host'] ?? null) !== $host ||
            !$validPort($config['port'] ?? null) || (int)$config['port'] !== (int)$approved['port'] ||
            ($config['username'] ?? null) !== $username || ($config['database'] ?? null) !== $database ||
            !is_string($config['password'] ?? null) || $config['password'] === '' ||
            isset($config['url']) || !empty($config['unix_socket']) ||
            (isset($config['init']) && $config['init'] !== []) ||
            (isset($config['read']) && $config['read'] !== []) ||
            (isset($config['write']) && $config['write'] !== []) ||
            (isset($config['flags']) && $config['flags'] !== []) ||
            ($config['persistent'] ?? false) !== false
        ) {
            $reject('Unexpected isolated database configuration.');
        }
    }

    foreach (['default', 'test'] as $name) {
        try {
            $identity = $probe($name);
        } catch (Throwable) {
            $reject('Unable to verify isolated database identity.');
        }
        if (
            !is_array($identity) || ($identity['database'] ?? null) !== $database ||
            ($identity['currentUser'] ?? null) !== $currentUser ||
            ($identity['serverUuid'] ?? null) !== $uuid ||
            !$validPort($identity['serverPort'] ?? null) ||
            (int)$identity['serverPort'] !== (int)$approved['serverPort']
        ) {
            $reject('Unexpected isolated database identity.');
        }
    }
};
