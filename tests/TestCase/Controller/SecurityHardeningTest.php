<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Controller\SecuritySliceProbeController;
use Cake\Core\Configure;
use Cake\Datasource\ConnectionManager;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use Usermgmt\Model\Table\UserGroupsTable;

require_once __DIR__ . '/SecuritySliceProbeController.php';

class SecurityHardeningTest extends TestCase
{
    use IntegrationTestTrait;

    private mixed $previousDebug;

    public function setUp(): void
    {
        parent::setUp();
        $this->previousDebug = Configure::read('debug');
        SecuritySliceProbeController::$writes = 0;
        SecuritySliceProbeController::$guestAllowed = false;

        $connection = ConnectionManager::get('test');
        $this->getTableLocator()->set('Usermgmt.UserGroups', new class (
            ['alias' => 'UserGroups', 'table' => 'user_groups', 'connection' => $connection]
        ) extends UserGroupsTable {
            public function isGuestAccess($controller, $action, $plugin = null, $prefix = null)
            {
                return $action === 'title' || SecuritySliceProbeController::$guestAllowed;
            }

            public function isUserGroupAccess($controller, $action, $plugin, $prefix, $userGroupId)
            {
                return false;
            }
        });
    }

    public function tearDown(): void
    {
        Configure::write('debug', $this->previousDebug);
        parent::tearDown();
    }

    /**
     * @return array<string, array{bool, string}>
     */
    public static function deniedWrites(): array
    {
        return [
            'guest post' => [false, 'post'],
            'guest patch' => [false, 'patch'],
            'denied user post' => [true, 'post'],
            'denied user patch' => [true, 'patch'],
        ];
    }

    #[DataProvider('deniedWrites')]
    public function testDeniedWritesNeverExecuteTheAction(bool $signedIn, string $method): void
    {
        if ($signedIn) {
            $this->session(['Auth' => ['id' => 9001, 'user_group_id' => 2]]);
        }
        $this->enableCsrfToken();
        $this->enableSecurityToken();
        $this->{$method}('/security-slice-probe/write', ['value' => 'Unauthorized draft']);

        $this->assertSame(0, SecuritySliceProbeController::$writes, 'Denied action must not run.');
        $this->assertResponseCode(302);
        $this->assertRedirectContains($signedIn ? '/accessDenied' : '/login');
    }

    #[DataProvider('deniedWrites')]
    public function testDeniedWriteRedirectPrecedesFormProtection(bool $signedIn, string $method): void
    {
        if ($signedIn) {
            $this->session(['Auth' => ['id' => 9001, 'user_group_id' => 2]]);
        }
        $this->enableCsrfToken();
        $this->{$method}('/security-slice-probe/write', ['value' => 'Unauthorized draft']);

        $this->assertSame(0, SecuritySliceProbeController::$writes, 'Denied action must not run.');
        $this->assertResponseCode(302);
        $this->assertRedirectContains($signedIn ? '/accessDenied' : '/login');
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function titles(): array
    {
        return [
            'markup' => ['<img src=x onerror=1>', '&lt;img src=x onerror=1&gt;'],
            'ampersand' => ['A & B', 'A &amp; B'],
        ];
    }

    #[DataProvider('titles')]
    public function testLayoutEscapesTitleExactlyOnce(string $title, string $escaped): void
    {
        $this->get('/security-slice-probe/title?title=' . rawurlencode($title));

        $this->assertResponseOk();
        $body = (string)$this->_response->getBody();
        $this->assertSame(1, preg_match('/<title>(.*?)<\/title>/s', $body, $matches));
        $this->assertStringStartsWith($escaped . ' ', $matches[1]);
        $this->assertStringNotContainsString('&amp;amp;', $matches[1]);
    }

    #[DataProvider('debugModes')]
    public function testFormProtectionFailureIsSafeInBothDebugModes(bool $debug): void
    {
        SecuritySliceProbeController::$guestAllowed = true;
        Configure::write('debug', $debug);
        $this->enableCsrfToken();
        $this->post('/security-slice-probe/write', ['value' => 'SSEC_SUBMITTED_DRAFT']);

        $this->assertSame(0, SecuritySliceProbeController::$writes, 'Rejected action must not run.');
        $this->assertResponseCode(400);
        $this->assertResponseContains('This form has expired or was changed.');
        $this->assertFalse($this->_response->hasHeader('Location'));
        $this->assertResponseNotContains('SSEC_SUBMITTED_DRAFT');
        $this->assertResponseNotContains('Environment Variables');
        $this->assertResponseNotContains('stack-frames');
    }

    /**
     * @return array<string, array{bool}>
     */
    public static function debugModes(): array
    {
        return ['debug' => [true], 'production' => [false]];
    }
}
