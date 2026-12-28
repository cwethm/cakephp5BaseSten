<?php
declare(strict_types=1);

use Cake\Database\Connection;
use Cake\Datasource\ConnectionManager;

if (PHP_SAPI !== 'cli' || getenv('CODESPACES') !== 'true' || getenv('T13_REVIEW') !== '1' || $argc !== 2) {
    throw new RuntimeException('Run the seed through the dedicated T13 review setup.');
}

require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/config/bootstrap.php';

$db = ConnectionManager::get('default');
if (
    !$db instanceof Connection ||
    ($db->config()['host'] ?? null) !== 't13-db' ||
    ($db->config()['database'] ?? null) !== 't13review'
) {
    throw new RuntimeException('Unexpected review seed connection configuration.');
}
$identity = $db->execute('SELECT DATABASE() AS db_name, CURRENT_USER() AS account')->fetch('assoc');
if ($identity !== ['db_name' => 't13review', 'account' => 'cake@%']) {
    throw new RuntimeException('Unexpected review seed database or account.');
}

$fixture = require dirname(__DIR__) . '/scripts/test-db/seed-isolated-browser.php';
$password = bin2hex(random_bytes(16));
$db->transactional(static function (Connection $db) use ($fixture, $password): void {
    foreach ($fixture() as $table => $row) {
        $db->insert($table, $row);
    }

    $db->insert('lexical_entries', [
        'id' => 900001,
        'language_id' => 1,
        'entry_type_id' => 1,
        'part_of_speech_id' => 1,
        'workflow_status_id' => 1,
        'visibility_status_id' => 1,
        'display_headword' => 'T13 Review Entry',
        'name' => 'T13 Review Entry',
        'entry_type' => 'word',
        'part_of_speech' => 'noun',
    ]);
    $db->insert('forms', [
        'id' => 900001,
        'lexical_entry_id' => 900001,
        'language_id' => 1,
        'written_representation' => 'T13 Review Form',
        'is_canonical' => true,
        'order_index' => 1,
        'lock_version' => 1,
    ]);
    $db->insert('form_representations', [
        'id' => 900001,
        'form_id' => 900001,
        'language_id' => 1,
        'representation_type_id' => 1,
        'representation' => 'Secwepemctsín',
        'value' => 'Secwepemctsín',
        'is_preferred' => true,
        'order_index' => 1,
        'lock_version' => 1,
    ]);
    $updated = $db->update('users', [
        'username' => 't13-review',
        'email' => 't13-review@example.invalid',
        'password' => password_hash($password, PASSWORD_DEFAULT),
    ], ['id' => 1, 'is_active' => 1]);
    if ($updated->rowCount() !== 1) {
        throw new RuntimeException('The local Usermgmt sample account was not available.');
    }
});

if (file_put_contents($argv[1], "Username: t13-review\nPassword: {$password}\n", LOCK_EX) === false) {
    throw new RuntimeException('Could not write the private review login file.');
}
