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

    public function testPropertyAddValidationDistinguishesMissingPropertyField(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->post('/language-dictionary/forms/2/properties?response_mode=fragment', [
            'value_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#singular',
        ]);

        $this->assertResponseCode(422);
        $payload = json_decode((string)$this->_response->getBody(), true);
        $this->assertIsArray($payload);
        $this->assertSame('validation', (string)($payload['kind'] ?? ''));
        $this->assertArrayHasKey('property_uri', (array)($payload['errors'] ?? []));
    }

    public function testPropertyAddValidationDistinguishesExplicitEmptyPropertyField(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->post('/language-dictionary/forms/2/properties?response_mode=fragment', [
            'property_uri' => '',
            'value_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#singular',
        ]);

        $this->assertResponseCode(422);
        $payload = json_decode((string)$this->_response->getBody(), true);
        $this->assertIsArray($payload);
        $this->assertSame('validation', (string)($payload['kind'] ?? ''));
        $this->assertArrayHasKey('property_uri', (array)($payload['errors'] ?? []));
    }

    public function testPropertyAddNormalizesEmptyStringNullableSourceIdToNull(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->post('/language-dictionary/forms/2/properties', [
            'property_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#number',
            'value_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#singular',
            'source_id' => '',
        ]);

        $this->assertRedirectContains('/language-dictionary/lexical-entries/2/forms/2/edit#properties');

        $saved = TableRegistry::getTableLocator()->get('LanguageDictionary.FormPropertyAssignments')->find()
            ->where([
                'form_id' => 2,
                'property_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#number',
                'value_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#singular',
            ])
            ->first();
        $this->assertNotNull($saved);
        $this->assertNull($saved->get('source_id'));
    }

    public function testPropertyAddAcceptsExplicitNullNullableSourceId(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->post('/language-dictionary/forms/2/properties', [
            'property_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#number',
            'value_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#singular',
            'source_id' => null,
        ]);

        $this->assertRedirectContains('/language-dictionary/lexical-entries/2/forms/2/edit#properties');

        $saved = TableRegistry::getTableLocator()->get('LanguageDictionary.FormPropertyAssignments')->find()
            ->where([
                'form_id' => 2,
                'property_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#number',
                'value_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#singular',
            ])
            ->first();
        $this->assertNotNull($saved);
        $this->assertNull($saved->get('source_id'));
    }

    public function testPropertyAddAcceptsStringAndIntegerZeroForSourceId(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->post('/language-dictionary/forms/2/properties', [
            'property_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#number',
            'value_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#singular',
            'source_id' => '0',
        ]);
        $this->assertRedirectContains('/language-dictionary/lexical-entries/2/forms/2/edit#properties');

        $saved = TableRegistry::getTableLocator()->get('LanguageDictionary.FormPropertyAssignments')->find()
            ->where([
                'form_id' => 2,
                'property_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#number',
                'value_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#singular',
            ])
            ->firstOrFail();
        $this->assertSame(0, (int)$saved->get('source_id'));

        TableRegistry::getTableLocator()->clear();
    }

    public function testPropertyAddRejectsEmptyArrayWhereScalarExpected(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->post('/language-dictionary/forms/2/properties?response_mode=fragment', [
            'property_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#number',
            'value_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#singular',
            'source_id' => [],
        ]);

        $this->assertResponseCode(422);
        $payload = json_decode((string)$this->_response->getBody(), true);
        $this->assertIsArray($payload);
        $this->assertSame('validation', (string)($payload['kind'] ?? ''));
        $this->assertArrayHasKey('source_id', (array)($payload['errors'] ?? []));
    }

    public function testPropertyAddIgnoresMalformedCollectionAndUnexpectedNestedPayload(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->post('/language-dictionary/forms/2/properties', [
            'property_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#number',
            'value_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#singular',
            'dictionaries' => '1,2',
            'forms' => [
                'id' => 1,
            ],
        ]);

        $this->assertRedirectContains('/language-dictionary/lexical-entries/2/forms/2/edit#properties');

        $saved = TableRegistry::getTableLocator()->get('LanguageDictionary.FormPropertyAssignments')->find()
            ->where([
                'form_id' => 2,
                'property_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#number',
                'value_uri' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#singular',
            ])
            ->first();
        $this->assertNotNull($saved);
        $this->assertSame(2, (int)$saved->get('form_id'));
    }

    public function testPropertyAddRejectsFormProtectionTamperingWithUnexpectedField(): void
    {
        $this->get('/language-dictionary/forms/1/properties/add');
        $this->assertResponseOk();

        $form = $this->extractFirstFormSubmission();
        $payload = $form['fields'];
        $payload['property_uri'] = 'http://www.lexinfo.net/ontology/3.0/lexinfo#number';
        $payload['value_uri'] = 'http://www.lexinfo.net/ontology/3.0/lexinfo#singular';
        $payload['tampered_extra_field'] = '1';

        $csrf = $payload['_csrfToken'] ?? null;
        if (is_string($csrf) && $csrf !== '') {
            $this->configRequest(['cookies' => ['csrfToken' => $csrf]]);
        }

        $this->post($form['action'], $payload);

        $this->assertResponseCode(403);
    }

    /**
     * @return array{action: string, fields: array<string, mixed>}
     */
    private function extractFirstFormSubmission(): array
    {
        $xpath = $this->xpath();
        $forms = $xpath->query('//form[1]');
        $this->assertNotFalse($forms);
        $this->assertGreaterThan(0, $forms->length);

        $form = $forms->item(0);
        $this->assertNotNull($form);

        $action = (string)$form->attributes?->getNamedItem('action')?->nodeValue;
        $fields = [];

        $inputs = $xpath->query('.//*[@name]', $form);
        $this->assertNotFalse($inputs);

        foreach ($inputs as $node) {
            $name = (string)$node->attributes?->getNamedItem('name')?->nodeValue;
            if ($name === '') {
                continue;
            }

            $nodeName = strtolower($node->nodeName);
            if ($nodeName === 'select') {
                $selected = $xpath->query('.//option[@selected]', $node);
                if ($selected !== false && $selected->length > 0) {
                    $value = (string)$selected->item(0)?->attributes?->getNamedItem('value')?->nodeValue;
                } else {
                    $firstOption = $xpath->query('.//option[1]', $node);
                    $value = $firstOption !== false && $firstOption->length > 0
                        ? (string)$firstOption->item(0)?->attributes?->getNamedItem('value')?->nodeValue
                        : '';
                }
                $fields[$name] = $value;

                continue;
            }

            if ($nodeName === 'textarea') {
                $fields[$name] = (string)$node->textContent;

                continue;
            }

            $type = strtolower((string)$node->attributes?->getNamedItem('type')?->nodeValue);
            if (in_array($type, ['checkbox', 'radio'], true)) {
                $checked = $node->attributes?->getNamedItem('checked');
                if ($checked === null) {
                    continue;
                }
            }

            $fields[$name] = (string)$node->attributes?->getNamedItem('value')?->nodeValue;
        }

        return [
            'action' => $action,
            'fields' => $fields,
        ];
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
