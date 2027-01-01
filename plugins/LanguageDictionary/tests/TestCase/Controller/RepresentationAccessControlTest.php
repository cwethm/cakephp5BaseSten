<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Controller;

use Cake\Datasource\ConnectionManager;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use Usermgmt\Model\Table\UserGroupsTable;
use Usermgmt\Model\Table\UsersTable;

/**
 * T05: authentication and authorization outcomes for the representation editor.
 *
 * Usermgmt asks the `Usermgmt.UserGroups` table whether a group may use an action. Its
 * permission switches are process-wide constants that controller tests disable, so these
 * tests register a UserGroups table whose answer they control; the rest of UserAuth runs as is.
 */
class RepresentationAccessControlTest extends TestCase
{
    use IntegrationTestTrait;

    private const EDIT_URL = '/language-dictionary/forms/1/representations/1/edit';
    private const WRITE_URL = '/language-dictionary/forms/1/representations/1';
    public const EDITOR_GROUP_ID = 2;

    protected array $fixtures = [
        'plugin.LanguageDictionary.Languages',
        'plugin.LanguageDictionary.EntryTypes',
        'plugin.LanguageDictionary.PartsOfSpeech',
        'plugin.LanguageDictionary.WorkflowStatuses',
        'plugin.LanguageDictionary.VisibilityStatuses',
        'plugin.LanguageDictionary.LexicalEntries',
        'plugin.LanguageDictionary.Forms',
        'plugin.LanguageDictionary.FormRepresentations',
    ];

    private bool $editorAllowed = false;

    public function setUp(): void
    {
        parent::setUp();

        if (!defined('LOGIN_COOKIE_NAME')) {
            define('LOGIN_COOKIE_NAME', 'ld_test_login_cookie');
        }
        if (!defined('CHECK_USER_PERMISSIONS')) {
            define('CHECK_USER_PERMISSIONS', false);
        }

        $connection = ConnectionManager::get('test');
        $connection->execute(
            'CREATE TABLE IF NOT EXISTS user_settings (' .
            'id INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY, ' .
            'setting_key VARCHAR(255) NOT NULL, ' .
            'setting_value VARCHAR(255) NULL, ' .
            'setting_type VARCHAR(32) NOT NULL DEFAULT \'input\', ' .
            'created DATETIME NULL, ' .
            'modified DATETIME NULL' .
            ')',
        );
        $connection->execute(
            'CREATE TABLE IF NOT EXISTS user_activities (' .
            'id INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY, ' .
            'user_id INTEGER NULL, ' .
            'useragent VARCHAR(255) NULL, ' .
            'user_browser TEXT NULL, ' .
            'last_action INTEGER NULL, ' .
            'last_url TEXT NULL, ' .
            'ip_address VARCHAR(45) NULL, ' .
            'is_logout TINYINT(1) NOT NULL DEFAULT 0, ' .
            'is_deleted TINYINT(1) NOT NULL DEFAULT 0, ' .
            'created DATETIME NULL, ' .
            'modified DATETIME NULL' .
            ')',
        );

        $connection->execute(
            'UPDATE form_representations SET value = ? WHERE id = 1',
            ['Stored representation text'],
        );

        $test = $this;
        $this->getTableLocator()->set('Usermgmt.UserGroups', new class (['alias' => 'UserGroups', 'table' => 'user_groups', 'connection' => $connection], $test) extends UserGroupsTable {
            public function __construct(array $config, private RepresentationAccessControlTest $test)
            {
                parent::__construct($config);
            }

            public function isUserGroupAccess($controller, $action, $plugin, $prefix, $userGroupId)
            {
                return $this->test->groupMayUse((string)$plugin, (string)$controller, (string)$action, (string)$userGroupId);
            }

            public function isGuestAccess($controller, $action, $plugin = null, $prefix = null)
            {
                return false;
            }
        });
        $this->getTableLocator()->set('Usermgmt.Users', new class (['alias' => 'Users', 'table' => 'users', 'connection' => $connection]) extends UsersTable {
            public function getUserById($userId)
            {
                return ['id' => (int)$userId, 'user_group_id' => (string)RepresentationAccessControlTest::EDITOR_GROUP_ID];
            }
        });
    }

    /**
     * Permission answer for the registered UserGroups table.
     */
    public function groupMayUse(string $plugin, string $controller, string $action, string $userGroupId): bool
    {
        return $this->editorAllowed
            && $userGroupId === (string)self::EDITOR_GROUP_ID
            && $plugin === 'LanguageDictionary'
            && $controller === 'FormRepresentations'
            && $action === 'editForForm';
    }

    public function testPermittedEditorReceivesTheForm(): void
    {
        $this->allowEditorGroup();
        $this->signInAsEditor();
        $this->asFragmentRequest();

        $this->get(self::EDIT_URL);

        $this->assertResponseOk();
        $this->assertResponseContains('action="' . self::WRITE_URL . '"');
    }

    /**
     * @return array<string, array{string, bool}>
     */
    public static function writeAndReadInModes(): array
    {
        $cases = [];
        foreach (['GET', 'PATCH'] as $method) {
            foreach (['fragment' => true, 'plain' => false] as $modeName => $fragment) {
                $cases[$method . ', ' . $modeName] = [$method, $fragment];
            }
        }

        return $cases;
    }

    #[DataProvider('writeAndReadInModes')]
    public function testSignedInEditorWithoutPermissionGets403WithoutDisclosureOrMutation(string $method, bool $fragment): void
    {
        $this->signInAsEditor();
        if ($fragment) {
            $this->asFragmentRequest();
        }
        $before = $this->representationRow();

        $this->send($method);

        $this->assertResponseCode(403);
        $this->assertSame($before, $this->representationRow());
        $body = (string)$this->_response->getBody();
        $this->assertNoDisclosure($body, $before);
        $message = 'You do not have permission to do this.';
        if ($fragment) {
            $this->assertContentType('application/json');
            $this->assertSame($this->envelope('forbidden', $message), json_decode($body, true));

            return;
        }

        $this->assertContentType('text/html');
        $this->assertStringContainsString($message, $body);
    }

    #[DataProvider('writeAndReadInModes')]
    public function testSignedOutRequestIsASessionFailureNotAFragment(string $method, bool $fragment): void
    {
        if ($fragment) {
            $this->asFragmentRequest();
        }
        $before = $this->representationRow();

        $this->send($method);

        $this->assertSame($before, $this->representationRow());
        $body = (string)$this->_response->getBody();
        $this->assertNoDisclosure($body, $before);
        if ($fragment) {
            $this->assertResponseCode(401);
            $this->assertContentType('application/json');
            $this->assertSame(
                $this->envelope('session', 'Your session has ended. Sign in again, then reload the form.'),
                json_decode($body, true),
            );

            return;
        }

        // Inventory: plain requests keep Usermgmt's redirect to the login page.
        $this->assertResponseCode(302);
        $this->assertSame(
            '/login?redirect=' . urlencode(urlencode($method === 'GET' ? self::EDIT_URL : self::WRITE_URL)),
            parse_url((string)$this->_response->getHeaderLine('Location'), PHP_URL_PATH)
                . '?' . parse_url((string)$this->_response->getHeaderLine('Location'), PHP_URL_QUERY),
        );
    }

    private function send(string $method): void
    {
        if ($method === 'GET') {
            $this->get(self::EDIT_URL);

            return;
        }

        $this->enableCsrfToken();
        $this->enableSecurityToken();
        $this->patch(self::WRITE_URL, ['value' => 'Unauthorized draft value', 'lock_version' => 1]);
    }

    private function signInAsEditor(): void
    {
        $this->session(['Auth' => ['id' => 9001, 'user_group_id' => (string)self::EDITOR_GROUP_ID]]);
    }

    private function asFragmentRequest(): void
    {
        $this->configRequest(['headers' => [
            'X-Sten-Response-Mode' => 'fragment',
            'X-Requested-With' => 'XMLHttpRequest',
        ]]);
    }

    private function allowEditorGroup(): void
    {
        $this->editorAllowed = true;
    }

    /**
     * @return array<string, mixed>
     */
    private function representationRow(): array
    {
        $row = ConnectionManager::get('test')
            ->execute('SELECT * FROM form_representations WHERE id = 1')
            ->fetch('assoc');
        $this->assertIsArray($row);

        return $row;
    }

    /**
     * @param array<string, mixed> $stored
     */
    private function assertNoDisclosure(string $body, array $stored): void
    {
        $this->assertStringNotContainsString('Unauthorized draft value', $body);
        $this->assertStringNotContainsString((string)$stored['value'], $body);
        $this->assertStringNotContainsString('action="' . self::WRITE_URL . '"', $body);
    }

    /**
     * @return array<string, mixed>
     */
    private function envelope(string $kind, string $message): array
    {
        return ['success' => false, 'kind' => $kind, 'message' => $message, 'errors' => [], 'fragments' => []];
    }
}
