<?php
declare(strict_types=1);

namespace App\Test\TestCase\LemonTools\Controller;

use Cake\Core\Configure;
use Cake\Datasource\ConnectionManager;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use Usermgmt\Model\Table\UserGroupsTable;

class CanaryControllerTest extends TestCase
{
    use IntegrationTestTrait;

    private mixed $previousDebug;

    public static bool $canaryPermitted = false;

    public function setUp(): void
    {
        parent::setUp();
        $this->previousDebug = Configure::read('debug');
        self::$canaryPermitted = false;

        $this->getTableLocator()->set('Usermgmt.UserGroups', new class (
            ['alias' => 'UserGroups', 'table' => 'user_groups', 'connection' => ConnectionManager::get('test')]
        ) extends UserGroupsTable {
            public function isGuestAccess($controller, $action, $plugin = null, $prefix = null)
            {
                return CanaryControllerTest::$canaryPermitted;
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

    public function testDynamicFormCanaryRendersPluginOwnedField(): void
    {
        Configure::write('debug', true);
        self::$canaryPermitted = true;
        $this->get('/lemon-tools/canary/dynamic-form');

        $this->assertResponseOk();
        $this->assertResponseContains('data-canary="dynamic-form"');
        $this->assertResponseContains('name="canary[name]"');
        $this->assertResponseContains('id="dynamic-form-canary-name"');
        $this->assertResponseContains('class="mb-3"');
        $this->assertResponseContains('name="canary[status]"');
        $this->assertResponseContains('id="dynamic-form-canary-status"');
        $this->assertResponseContains('class="form-select"');
        $this->assertResponseContains('<option value="active" selected>Active</option>');
    }

    public function testDynamicFormCanaryIsGuardedByUserAuth(): void
    {
        Configure::write('debug', true);
        $this->get('/lemon-tools/canary/dynamic-form');

        $this->assertResponseCode(302);
        $this->assertRedirectContains('/login');
    }

    public function testDynamicFormCanaryIsNotRoutedWithoutDebug(): void
    {
        Configure::write('debug', false);
        self::$canaryPermitted = true;
        $this->get('/lemon-tools/canary/dynamic-form');

        $this->assertResponseCode(404);
        $this->assertResponseNotContains('data-canary="dynamic-form"');
    }
}
