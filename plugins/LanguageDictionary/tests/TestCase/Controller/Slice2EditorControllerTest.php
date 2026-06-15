<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Controller;

use Cake\Datasource\ConnectionManager;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use DOMDocument;
use DOMXPath;

class Slice2EditorControllerTest extends TestCase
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
        'plugin.LanguageDictionary.FormRepresentations',
        'plugin.LanguageDictionary.Senses',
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

    public function testLexicalEntryEditRendersIdentityFormContract(): void
    {
        $this->get('/language-dictionary/lexical-entries/1/edit');

        $this->assertResponseOk();
        $xpath = $this->xpath();
        $forms = $xpath->query('//form[contains(@action, "/language-dictionary/lexical-entries/1/identity")]');
        $this->assertSame(1, $forms->length);
        $this->assertSame(1, $xpath->query('//form')->length);

        foreach (
            [
            'language_id',
            'entry_type_id',
            'part_of_speech_id',
            'workflow_status_id',
            'visibility_status_id',
            'homograph_number',
            'lock_version',
            ] as $name
        ) {
            $this->assertGreaterThan(0, $xpath->query('//*[@name="' . $name . '"]')->length, $name);
        }

        foreach (['forms[', 'senses[', 'definitions[', 'representations[', 'usage_examples[', 'attachments[', 'relations['] as $forbidden) {
            $this->assertSame(0, $xpath->query('//*[starts-with(@name, "' . $forbidden . '")]')->length, $forbidden);
        }
    }

    public function testIdentityPatchUpdatesOnlyIdentityAndIgnoresNestedData(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $forms = TableRegistry::getTableLocator()->get('LanguageDictionary.Forms');
        $senses = TableRegistry::getTableLocator()->get('LanguageDictionary.Senses');
        $formBefore = $forms->get(1);
        $senseBefore = $senses->get(1);

        $this->patch('/language-dictionary/lexical-entries/1/identity', [
            'language_id' => 1,
            'entry_type_id' => 1,
            'part_of_speech_id' => '',
            'workflow_status_id' => 2,
            'visibility_status_id' => 2,
            'homograph_number' => 4,
            'lock_version' => 1,
            'uri' => 'https://example.test/forbidden-controller-uri',
            'forms' => [
                ['id' => 1, 'written_representation' => 'Forbidden form edit'],
            ],
            'senses' => [
                ['id' => 1, 'definition' => 'Forbidden sense edit'],
            ],
        ]);

        $this->assertRedirectContains('/language-dictionary/lexical-entries/1/edit');

        $entry = TableRegistry::getTableLocator()->get('LanguageDictionary.LexicalEntries')->get(1);
        $this->assertNull($entry->part_of_speech_id);
        $this->assertSame(2, $entry->workflow_status_id);
        $this->assertSame(2, $entry->visibility_status_id);
        $this->assertSame(4, $entry->homograph_number);
        $this->assertSame('https://example.test/entries/1', $entry->uri);

        $this->assertSame($formBefore->written_representation, $forms->get(1)->written_representation);
        $this->assertSame($senseBefore->definition, $senses->get(1)->definition);
    }

    public function testFormEditRendersScopedFormContract(): void
    {
        $this->get('/language-dictionary/lexical-entries/2/forms/2/edit');

        $this->assertResponseOk();
        $xpath = $this->xpath();
        $forms = $xpath->query('//form[contains(@action, "/language-dictionary/lexical-entries/2/forms/2")]');
        $this->assertSame(1, $forms->length);
        $this->assertSame(0, $xpath->query('//form//form')->length, 'No nested forms are allowed.');

        foreach (['form_role_id', 'is_canonical', 'order_index', 'lock_version'] as $name) {
            $this->assertGreaterThan(0, $xpath->query('//*[@name="' . $name . '"]')->length, $name);
        }

        foreach (['lexical_entry_id', 'written_representation', 'form_representations['] as $forbidden) {
            $this->assertSame(0, $xpath->query('//*[starts-with(@name, "' . $forbidden . '")]')->length, $forbidden);
        }
    }

    public function testFormPatchUsesRouteParentAndDoesNotEditRepresentations(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $representations = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations');
        $before = $representations->get(3);

        $this->patch('/language-dictionary/lexical-entries/2/forms/2', [
            'lexical_entry_id' => 1,
            'is_canonical' => false,
            'order_index' => '',
            'written_representation' => 'Forbidden controller rename',
            'form_representations' => [
                ['id' => 3, 'representation' => 'Forbidden representation edit'],
            ],
        ]);

        $this->assertRedirectContains('/language-dictionary/lexical-entries/2/edit');

        $form = TableRegistry::getTableLocator()->get('LanguageDictionary.Forms')->get(2);
        $this->assertSame(2, $form->lexical_entry_id);
        $this->assertSame('Headword Two NonCanonical', $form->written_representation);
        $this->assertSame($before->representation, $representations->get(3)->representation);
    }

    public function testFormEditRejectsChildOutsideRouteParent(): void
    {
        $this->get('/language-dictionary/lexical-entries/1/forms/2/edit');

        $this->assertResponseCode(404);
    }

    public function testRepresentationEditRendersScopedFormContract(): void
    {
        $this->get('/language-dictionary/forms/1/representations/1/edit');

        $this->assertResponseOk();
        $xpath = $this->xpath();
        $forms = $xpath->query('//form[contains(@action, "/language-dictionary/forms/1/representations/1")]');
        $this->assertSame(1, $forms->length);
        $this->assertSame(1, $xpath->query('//form')->length);

        foreach (['representation_type_id', 'language_id', 'value', 'is_preferred', 'lock_version'] as $name) {
            $this->assertGreaterThan(0, $xpath->query('//*[@name="' . $name . '"]')->length, $name);
        }

        $this->assertSame(0, $xpath->query('//*[@name="form_id"]')->length);
    }

    public function testRepresentationPatchUsesRouteFormAndPreservesUnicode(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $representations = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations');
        $siblingBefore = $representations->get(2);
        $submitted = "k\u{0313}w\u{00E9}t7\nre tmicw";

        $this->patch('/language-dictionary/forms/1/representations/1', [
            'form_id' => 2,
            'value' => $submitted,
            'language_id' => '',
            'is_preferred' => true,
        ]);

        $this->assertRedirectContains('/language-dictionary/lexical-entries/1/forms/1/edit');

        $representation = $representations->get(1);
        $this->assertSame(1, $representation->form_id);
        $this->assertSame($submitted, $representation->representation);
        $this->assertSame($siblingBefore->representation, $representations->get(2)->representation);
    }

    public function testRepresentationEditRejectsChildOutsideRouteForm(): void
    {
        $this->get('/language-dictionary/forms/2/representations/1/edit');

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
