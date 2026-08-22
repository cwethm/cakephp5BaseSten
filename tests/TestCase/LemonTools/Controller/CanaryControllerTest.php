<?php
declare(strict_types=1);

namespace App\Test\TestCase\LemonTools\Controller;

use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

class CanaryControllerTest extends TestCase
{
    use IntegrationTestTrait;

    public function testDynamicFormCanaryRendersPluginOwnedField(): void
    {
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
}
