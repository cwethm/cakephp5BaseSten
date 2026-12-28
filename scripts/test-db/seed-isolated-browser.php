<?php
declare(strict_types=1);

use Cake\Database\Connection;
use Cake\Datasource\ConnectionManager;

/**
 * @return array<string, array<string, int|string|bool>>
 */
$seedInputs = static function (): array {
    return [
        'languages' => [
            'id' => 1,
            'name' => 'Secwepemctsin',
            'native_name' => 'Secwepemctsín',
            'bcp47_tag' => 'shs',
            'iso_639_3' => 'shs',
            'direction' => 'ltr',
            'is_active' => true,
            'created' => '2026-01-01 00:00:00',
            'modified' => '2026-01-01 00:00:00',
        ],
        'entry_types' => ['id' => 1, 'code' => 'word', 'label' => 'Word'],
        'parts_of_speech' => ['id' => 1, 'code' => 'noun', 'label' => 'Noun'],
        'workflow_statuses' => ['id' => 1, 'code' => 'draft', 'label' => 'Draft'],
        'visibility_statuses' => ['id' => 1, 'code' => 'internal', 'label' => 'Internal'],
        'representation_types' => ['id' => 1, 'code' => 'written', 'label' => 'Written'],
    ];
};

$executedScript = $_SERVER['SCRIPT_FILENAME'] ?? null;
if (is_string($executedScript) && realpath($executedScript) === __FILE__) {
    $checkout = dirname(__DIR__, 2);
    $login = getenv('UI_SMOKE_LOGIN_USER');
    $password = getenv('UI_SMOKE_LOGIN_PASSWORD');
    if (
        PHP_SAPI !== 'cli' || getenv('LD_ISOLATED_TARGET') !== 'seed' ||
        getenv('LD_ISOLATED_CHECKOUT') !== $checkout || !is_string($login) || $login === '' ||
        !is_string($password) || $password === ''
    ) {
        fwrite(STDERR, "Isolated seed provisioning requires a guarded seed context and fixture credentials.\n");
        exit(2);
    }

    require $checkout . '/vendor/autoload.php';
    require $checkout . '/config/bootstrap.php';
    if (!defined('LD_ISOLATED_DB_VERIFIED')) {
        throw new RuntimeException('Isolated seed bootstrap did not verify the database.');
    }
    $database = ConnectionManager::get('default');
    if (!$database instanceof Connection) {
        throw new RuntimeException('Unexpected isolated seed connection.');
    }

    $rows = $seedInputs();
    $tables = $database->getSchemaCollection()->listTables();
    $required = [
        ...array_keys($rows),
        'assets',
        'attachments',
        'form_property_assignments',
        'form_relations',
        'form_representation_writes',
        'form_representations',
        'form_roles',
        'forms',
        'language_dictionary_phinxlog',
        'lexical_entries',
        'login_tokens',
        'phinxlog',
        'user_activities',
        'user_details',
        'user_group_permissions',
        'user_groups',
        'user_settings',
        'users',
    ];
    if (array_diff($required, $tables)) {
        throw new RuntimeException('Required isolated seed tables are missing.');
    }
    $sample = $database->execute(
        'SELECT id FROM users WHERE id = 1 AND (username = ? OR email = ?) AND is_active = 1',
        [$login, $login],
    )->fetch('assoc');
    if (!$sample || $database->execute('SELECT id FROM lexical_entries LIMIT 1')->fetch('assoc')) {
        throw new RuntimeException('Expected synthetic login or empty editor records are missing.');
    }
    $database->transactional(static function (Connection $connection) use ($rows, $password): void {
        foreach ($rows as $table => $row) {
            $connection->insert($table, $row);
        }
        $connection->update('users', ['password' => password_hash($password, PASSWORD_DEFAULT)], ['id' => 1]);
    });
    echo "[isolated] Synthetic seed fixtures and login prepared.\n";
}
unset($executedScript);

return $seedInputs;
