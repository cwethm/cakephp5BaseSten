<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Controller;

use Cake\Datasource\ConnectionManager;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use DOMDocument;
use DOMXPath;

class FormPropertyAssignmentsControllerTest extends TestCase
{
    use IntegrationTestTrait;

    protected array $fixtures = [
        'plugin.LanguageDictionary.Languages',
        'plugin.LanguageDictionary.EntryTypes',
        'plugin.LanguageDictionary.PartsOfSpeech',
        'plugin.LanguageDictionary.WorkflowStatuses',
        'plugin.LanguageDictionary.VisibilityStatuses',
        'plugin.LanguageDictionary.LexicalEntries',
        'plugin.LanguageDictionary.Forms',
        'plugin.LanguageDictionary.FormPropertyAssignments',
    ];

    public function setUp(): void
    {
        parent::setUp();

        /** @var \Cake\Database\Connection $connection */
        $connection = ConnectionManager::get('test');

        if (!defined('LOGIN_COOKIE_NAME')) {
            define('LOGIN_COOKIE_NAME', 'ld_test_login_cookie');
        }
        if (!defined('CHECK_USER_PERMISSIONS')) {
            define('CHECK_USER_PERMISSIONS', false);
        }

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
    }

    public function testPropertyAddRendersScopedFormContract(): void
    {
        $this->get('/language-dictionary/forms/1/properties/add');

        $this->assertResponseOk();
        $xpath = $this->xpath();

        $forms = $xpath->query('//form[contains(@action, "/language-dictionary/forms/1/properties")]');
        $this->assertSame(1, $forms->length);
        $this->assertSame(1, $xpath->query('//form')->length);

        foreach (['property_uri', 'value_uri', 'literal_value', 'literal_language_tag', 'datatype_uri', 'source_id'] as $name) {
            $this->assertGreaterThan(0, $xpath->query('//*[@name="' . $name . '"]')->length, $name);
        }
    }

    public function testPropertyEditRejectsAssignmentOutsideRouteParent(): void
    {
        $this->get('/language-dictionary/forms/2/properties/1/edit');

        $this->assertResponseCode(404);
    }

    public function testPropertyAddReturnsValidationFragmentEnvelopeWhenRequested(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->post('/language-dictionary/forms/1/properties?response_mode=fragment', [
            'property_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#number',
            'value_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#plural',
        ]);

        $this->assertResponseCode(422);
        $this->assertContentType('application/json');

        $payload = json_decode((string)$this->_response->getBody(), true);
        $this->assertIsArray($payload);
        $this->assertFalse((bool)$payload['success']);
        $this->assertSame('validation', (string)$payload['kind']);
        $this->assertSame('Please correct the highlighted fields.', (string)$payload['message']);
        $this->assertSame('form-property-assignment', (string)($payload['resource']['type'] ?? ''));
        $this->assertSame(false, (bool)($payload['state']['closeModal'] ?? true));
        $this->assertSame('#form-property-uri', (string)($payload['state']['focusTarget'] ?? ''));
        $this->assertArrayHasKey('property_uri', (array)($payload['errors'] ?? []));

        $fragment = $payload['fragments'][0] ?? [];
        $this->assertSame('form-property-form', (string)($fragment['key'] ?? ''));
        $this->assertSame('#form-property-modal-body', (string)($fragment['target'] ?? ''));
        $this->assertSame('replace-inner', (string)($fragment['mode'] ?? ''));
        $this->assertStringContainsString('id="form-property-uri"', (string)($fragment['html'] ?? ''));
        $this->assertStringContainsString('data-sten-component="ajax-form"', (string)($fragment['html'] ?? ''));
    }

    public function testPropertyDeleteReturnsSuccessFragmentEnvelopeWhenRequested(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->post('/language-dictionary/forms/1/properties/1?response_mode=fragment');

        $this->assertResponseCode(200);
        $this->assertContentType('application/json');

        $payload = json_decode((string)$this->_response->getBody(), true);
        $this->assertIsArray($payload);
        $this->assertTrue((bool)$payload['success']);
        $this->assertSame('success', (string)$payload['kind']);
        $this->assertSame('The form property assignment has been deleted.', (string)$payload['message']);
        $this->assertSame('property-collection', (string)($payload['fragments'][0]['key'] ?? ''));
        $this->assertSame('#form-1-properties', (string)($payload['fragments'][0]['target'] ?? ''));
        $this->assertSame('replace', (string)($payload['fragments'][0]['mode'] ?? ''));
        $this->assertStringContainsString('id="form-1-properties"', (string)($payload['fragments'][0]['html'] ?? ''));
        $this->assertStringContainsString('data-sten-component="modal-trigger"', (string)($payload['fragments'][0]['html'] ?? ''));
        $this->assertStringContainsString(
            'data-sten-endpoint="/language-dictionary/forms/1/properties/add"',
            (string)($payload['fragments'][0]['html'] ?? ''),
        );
        $this->assertStringContainsString(
            'data-sten-modal-body-target="#form-property-modal-body"',
            (string)($payload['fragments'][0]['html'] ?? ''),
        );
        $this->assertSame(true, (bool)($payload['state']['closeModal'] ?? false));
        $this->assertSame('#property-assignment-1', (string)($payload['state']['focusTarget'] ?? ''));

        $assignments = TableRegistry::getTableLocator()->get('LanguageDictionary.FormPropertyAssignments');
        $this->assertNull($assignments->find()->where(['id' => 1])->first());
    }

    public function testPropertyEditConflictReturnsConflictEnvelopeWhenRequested(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->patch('/language-dictionary/forms/1/properties/1?response_mode=fragment', [
            'property_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#number',
            'value_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#plural',
            'lock_version' => 0,
        ]);

        $this->assertResponseCode(409);
        $payload = json_decode((string)$this->_response->getBody(), true);
        $this->assertIsArray($payload);
        $this->assertFalse((bool)$payload['success']);
        $this->assertSame('conflict', (string)$payload['kind']);
        $this->assertSame('This record was changed by another editor.', (string)$payload['message']);
        $this->assertSame(false, (bool)($payload['state']['closeModal'] ?? true));
        $this->assertSame('#form-property-conflict-summary', (string)($payload['state']['focusTarget'] ?? ''));
        $this->assertSame('conflict-form', (string)($payload['fragments'][0]['key'] ?? ''));
        $this->assertSame('#form-property-modal-body', (string)($payload['fragments'][0]['target'] ?? ''));
        $this->assertStringContainsString(
            'id="form-property-conflict-summary"',
            (string)($payload['fragments'][0]['html'] ?? ''),
        );
    }

    private function xpath(): DOMXPath
    {
        $html = (string)$this->_response->getBody();
        $document = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML($html);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return new DOMXPath($document);
    }
}
