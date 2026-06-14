<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Controller;

use Cake\Datasource\ConnectionManager;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use DOMDocument;
use DOMXPath;

class Slice4EditorControllerTest extends TestCase
{
    use IntegrationTestTrait;

    protected array $fixtures = [
        'plugin.LanguageDictionary.Languages',
        'plugin.LanguageDictionary.EntryTypes',
        'plugin.LanguageDictionary.PartsOfSpeech',
        'plugin.LanguageDictionary.WorkflowStatuses',
        'plugin.LanguageDictionary.VisibilityStatuses',
        'plugin.LanguageDictionary.LexicalEntries',
        'plugin.LanguageDictionary.Senses',
        'plugin.LanguageDictionary.DefinitionTypes',
        'plugin.LanguageDictionary.SenseDefinitions',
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

    public function testSenseEditRendersScopedFormContract(): void
    {
        $this->get('/language-dictionary/lexical-entries/1/senses/1/edit');

        $this->assertResponseOk();
        $xpath = $this->xpath();
        $forms = $xpath->query('//form[contains(@action, "/language-dictionary/lexical-entries/1/senses/1")]');
        $this->assertGreaterThanOrEqual(1, $forms->length);

        foreach (['sense_order', 'workflow_status_id', 'visibility_status_id', 'editorial_label', 'editorial_note', 'lock_version'] as $name) {
            $this->assertGreaterThan(0, $xpath->query('//*[@name="' . $name . '"]')->length, $name);
        }

        foreach (['lexical_entry_id', 'definition', 'sense_definitions['] as $forbidden) {
            $this->assertSame(0, $xpath->query('//*[starts-with(@name, "' . $forbidden . '")]')->length, $forbidden);
        }
    }

    public function testSensePatchUsesRouteParentAndDoesNotEditDefinitions(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $definitions = TableRegistry::getTableLocator()->get('LanguageDictionary.SenseDefinitions');
        $before = $definitions->get(1);

        $this->patch('/language-dictionary/lexical-entries/1/senses/1', [
            'lexical_entry_id' => 2,
            'editorial_label' => 'Slice4 Label',
            'definition' => 'Forbidden direct definition write',
            'sense_definitions' => [
                ['id' => 1, 'text' => 'Forbidden child write'],
            ],
        ]);

        $this->assertRedirectContains('/language-dictionary/lexical-entries/1/edit');

        $sense = TableRegistry::getTableLocator()->get('LanguageDictionary.Senses')->get(1);
        $this->assertSame(1, $sense->lexical_entry_id);
        $this->assertSame('Meaning one', $sense->definition);

        $senses = TableRegistry::getTableLocator()->get('LanguageDictionary.Senses');
        if ($senses->getSchema()->hasColumn('editorial_label')) {
            $this->assertSame('Slice4 Label', $sense->editorial_label);
        }

        $this->assertSame($before->text, $definitions->get(1)->text);
    }

    public function testSenseEditRejectsChildOutsideRouteParent(): void
    {
        $this->get('/language-dictionary/lexical-entries/2/senses/1/edit');

        $this->assertResponseCode(404);
    }

    public function testDefinitionEditRendersScopedFormContract(): void
    {
        $this->get('/language-dictionary/senses/1/definitions/1/edit');

        $this->assertResponseOk();
        $xpath = $this->xpath();
        $forms = $xpath->query('//form[contains(@action, "/language-dictionary/senses/1/definitions/1")]');
        $this->assertSame(1, $forms->length);

        foreach (['definition_type_id', 'language_id', 'text', 'is_preferred', 'order_index', 'workflow_status_id', 'visibility_status_id', 'lock_version'] as $name) {
            $this->assertGreaterThan(0, $xpath->query('//*[@name="' . $name . '"]')->length, $name);
        }

        $this->assertSame(0, $xpath->query('//*[@name="sense_id"]')->length);
    }

    public function testDefinitionEditRejectsChildOutsideRouteSense(): void
    {
        $this->get('/language-dictionary/senses/2/definitions/1/edit');

        $this->assertResponseCode(404);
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
