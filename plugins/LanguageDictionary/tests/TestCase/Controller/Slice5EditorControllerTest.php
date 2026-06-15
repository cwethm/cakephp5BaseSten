<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Controller;

use Cake\Datasource\ConnectionManager;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use DOMDocument;
use DOMXPath;

class Slice5EditorControllerTest extends TestCase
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
        'plugin.LanguageDictionary.ClassificationCategories',
        'plugin.LanguageDictionary.ClassificationCategoriesSenses',
        'plugin.LanguageDictionary.UsageExamples',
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

    public function testCategoryEditRendersScopedFormContract(): void
    {
        $this->get('/language-dictionary/senses/1/categories/edit');

        $this->assertResponseOk();
        $xpath = $this->xpath();
        $forms = $xpath->query('//form[contains(@action, "/language-dictionary/senses/1/categories")]');
        $this->assertSame(1, $forms->length);

        $this->assertGreaterThan(0, $xpath->query('//*[@name="classification_categories[_ids][]"]')->length);
        $this->assertSame(0, $xpath->query('//*[@name="sense_id"]')->length);
    }

    public function testCategoryPatchReplacesMembershipsAndDoesNotEditSenseFields(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $senses = TableRegistry::getTableLocator()->get('LanguageDictionary.Senses');
        $before = $senses->get(1);

        $this->patch('/language-dictionary/senses/1/categories', [
            'classification_categories' => ['_ids' => [1]],
            'editorial_label' => 'Forbidden direct sense edit',
        ]);

        $this->assertRedirectContains('/language-dictionary/lexical-entries/1/senses/1/edit');

        $sense = $senses->get(1, contain: ['ClassificationCategories']);
        $this->assertSame($before->editorial_label, $sense->editorial_label);

        $categoryIds = array_map(
            static fn(object $category): int => (int)$category->id,
            $sense->classification_categories,
        );
        sort($categoryIds);
        $this->assertSame([1], $categoryIds);
    }

    public function testCategoryEditRejectsUnknownSense(): void
    {
        $this->get('/language-dictionary/senses/999/categories/edit');

        $this->assertResponseCode(404);
    }

    public function testUsageExampleEditRendersScopedFormContract(): void
    {
        $this->get('/language-dictionary/senses/1/examples/1/edit');

        $this->assertResponseOk();
        $xpath = $this->xpath();
        $forms = $xpath->query('//form[contains(@action, "/language-dictionary/senses/1/examples/1")]');
        $this->assertSame(1, $forms->length);

        foreach (['language_id', 'language_variety_id', 'orthography_id', 'text', 'translation', 'translation_language_id', 'visibility_status_id', 'order_index', 'lock_version'] as $name) {
            $this->assertGreaterThan(0, $xpath->query('//*[@name="' . $name . '"]')->length, $name);
        }

        $this->assertGreaterThan(0, $xpath->query('//*[@id="usage-example-language-id" and @data-sten-component="dependent-field"]')->length);
        $this->assertGreaterThan(0, $xpath->query('//*[@id="usage-example-language-id" and @data-sten-endpoint="/language-dictionary/options/language-varieties"]')->length);
        $this->assertGreaterThan(0, $xpath->query('//*[@id="usage-example-language-variety-id" and @data-sten-component="dependent-field"]')->length);
        $this->assertGreaterThan(0, $xpath->query('//*[@id="usage-example-language-variety-id" and @data-sten-endpoint="/language-dictionary/options/orthographies"]')->length);

        $this->assertSame(0, $xpath->query('//*[@name="sense_id"]')->length);
    }

    public function testLanguageVarietiesOptionsEndpointReturnsFilteredSelectPayload(): void
    {
        $this->get('/language-dictionary/options/language-varieties?language_id=1');

        $this->assertResponseCode(200);
        $this->assertContentType('application/json');

        $payload = json_decode((string)$this->_response->getBody(), true);
        $this->assertIsArray($payload);
        $this->assertSame('select', (string)($payload['type'] ?? ''));
        $this->assertSame('language_variety_id', (string)($payload['target'] ?? ''));
        $this->assertIsArray($payload['options'] ?? null);
    }

    public function testOrthographiesOptionsEndpointReturnsScopedSelectPayload(): void
    {
        $this->get('/language-dictionary/options/orthographies?language_id=1&language_variety_id=1');

        $this->assertResponseCode(200);
        $this->assertContentType('application/json');

        $payload = json_decode((string)$this->_response->getBody(), true);
        $this->assertIsArray($payload);
        $this->assertSame('select', (string)($payload['type'] ?? ''));
        $this->assertSame('orthography_id', (string)($payload['target'] ?? ''));
        $this->assertIsArray($payload['options'] ?? null);
    }

    public function testUsageExamplePatchUsesRouteSenseAndPreservesUnicodeAndNewlines(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $submitted = "k\u{0313}w\u{00E9}t7\nre tmicw";

        $this->patch('/language-dictionary/senses/1/examples/1', [
            'sense_id' => 2,
            'text' => $submitted,
            'translation' => 'The earth is warm.',
            'translation_language_id' => 2,
        ]);

        $this->assertRedirectContains('/language-dictionary/lexical-entries/1/senses/1/edit');

        $example = TableRegistry::getTableLocator()->get('LanguageDictionary.UsageExamples')->get(1);
        $this->assertSame(1, $example->sense_id);
        $this->assertSame($submitted, $example->text);
    }

    public function testUsageExampleEditRejectsChildOutsideRouteSense(): void
    {
        $this->get('/language-dictionary/senses/2/examples/1/edit');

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
