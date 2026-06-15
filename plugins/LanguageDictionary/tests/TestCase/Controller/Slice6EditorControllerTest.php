<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Controller;

use Cake\Datasource\ConnectionManager;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use DOMDocument;
use DOMXPath;

class Slice6EditorControllerTest extends TestCase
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
        'plugin.LanguageDictionary.Senses',
        'plugin.LanguageDictionary.UsageExamples',
        'plugin.LanguageDictionary.LexicalEntryRelations',
        'plugin.LanguageDictionary.FormRelations',
        'plugin.LanguageDictionary.SenseRelations',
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

        $connection->execute(
            'CREATE TABLE IF NOT EXISTS assets (' .
            'id INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY, ' .
            'asset_type_id INTEGER NOT NULL DEFAULT 1, ' .
            'name VARCHAR(255) NOT NULL, ' .
            'user_id INTEGER NOT NULL DEFAULT 1, ' .
            'created DATETIME NULL, ' .
            'modified DATETIME NULL' .
            ')',
        );
        $connection->execute(
            'CREATE TABLE IF NOT EXISTS attachments (' .
            'id INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY, ' .
            'asset_id INTEGER NOT NULL, ' .
            'model VARCHAR(255) NOT NULL, ' .
            'foreign_key INTEGER NOT NULL, ' .
            'type VARCHAR(100) NULL, ' .
            'active TINYINT(1) NULL DEFAULT 1, ' .
            'created DATETIME NULL, ' .
            'modified DATETIME NULL' .
            ')',
        );

        $imageColumn = $connection->execute("SHOW COLUMNS FROM lexical_entries LIKE 'primary_image_attachment_id'")->fetchAll('assoc');
        if ($imageColumn === []) {
            $connection->execute('ALTER TABLE lexical_entries ADD COLUMN primary_image_attachment_id INTEGER NULL');
        }
        $soundColumn = $connection->execute("SHOW COLUMNS FROM lexical_entries LIKE 'primary_sound_attachment_id'")->fetchAll('assoc');
        if ($soundColumn === []) {
            $connection->execute('ALTER TABLE lexical_entries ADD COLUMN primary_sound_attachment_id INTEGER NULL');
        }

        $connection->execute('DELETE FROM attachments');
        $connection->execute('DELETE FROM assets');

        $connection->execute(
            'INSERT INTO assets (id, asset_type_id, name, user_id, created, modified) VALUES ' .
            "(1, 1, 'Image Asset', 1, '2026-01-01 00:00:00', '2026-01-01 00:00:00')," .
            "(2, 2, 'Audio Asset', 1, '2026-01-01 00:00:00', '2026-01-01 00:00:00')",
        );
        $connection->execute(
            'INSERT INTO attachments (id, asset_id, model, foreign_key, type, active, created, modified) VALUES ' .
            "(1, 1, 'Words', 1, 'image', 1, '2026-01-01 00:00:00', '2026-01-01 00:00:00')," .
            "(2, 2, 'Words', 1, 'sound', 1, '2026-01-01 00:00:00', '2026-01-01 00:00:00')," .
            "(3, 2, 'EntrySense', 1, 'sound', 1, '2026-01-01 00:00:00', '2026-01-01 00:00:00')",
        );
    }

    public function testPrimaryMediaEditRendersContract(): void
    {
        $this->get('/language-dictionary/lexical-entries/1/media/edit');

        $this->assertResponseOk();
        $xpath = $this->xpath();
        $forms = $xpath->query('//form[contains(@action, "/language-dictionary/lexical-entries/1/media")]');
        $this->assertSame(1, $forms->length);
        $this->assertGreaterThan(0, $xpath->query('//*[@name="primary_image_attachment_id"]')->length);
        $this->assertGreaterThan(0, $xpath->query('//*[@name="primary_sound_attachment_id"]')->length);
    }

    public function testPrimaryMediaPatchRejectsAttachmentOutsideOwnership(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->patch('/language-dictionary/lexical-entries/2/media', [
            'primary_image_attachment_id' => 1,
            'lock_version' => 1,
        ]);

        $this->assertResponseOk();
        $entry = TableRegistry::getTableLocator()->get('LanguageDictionary.LexicalEntries')->get(2);
        $this->assertNull($entry->primary_image_attachment_id);
    }

    public function testEntryAttachmentAddRendersTypedFormAndNoModelField(): void
    {
        $this->get('/language-dictionary/lexical-entries/1/attachments/add');

        $this->assertResponseOk();
        $xpath = $this->xpath();
        $forms = $xpath->query('//form[contains(@action, "/language-dictionary/lexical-entries/1/attachments")]');
        $this->assertSame(1, $forms->length);
        $this->assertSame(0, $xpath->query('//*[@name="model"]')->length);
        $this->assertSame(0, $xpath->query('//*[@name="foreign_key"]')->length);
    }

    public function testEntryAttachmentPostUsesTypedRouteOwnership(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->post('/language-dictionary/lexical-entries/1/attachments', [
            'asset_id' => 1,
            'model' => 'EntrySense',
            'foreign_key' => 999,
            'type' => 'image',
            'active' => '1',
        ]);

        $this->assertRedirectContains('/language-dictionary/lexical-entries/1/edit#media');

        $saved = TableRegistry::getTableLocator()->get('DigitalAssetManager.Attachments')->find()
            ->where([
                'asset_id' => 1,
                'model' => 'Words',
                'foreign_key' => 1,
                'type' => 'image',
            ])
            ->first();
        $this->assertNotNull($saved);
    }

    public function testSenseAttachmentAddRendersTypedFormAndNoModelField(): void
    {
        $this->get('/language-dictionary/senses/1/attachments/add');

        $this->assertResponseOk();
        $xpath = $this->xpath();
        $forms = $xpath->query('//form[contains(@action, "/language-dictionary/senses/1/attachments")]');
        $this->assertSame(1, $forms->length);
        $this->assertSame(0, $xpath->query('//*[@name="model"]')->length);
        $this->assertSame(0, $xpath->query('//*[@name="foreign_key"]')->length);
    }

    public function testSenseAttachmentPostUsesTypedRouteOwnership(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->post('/language-dictionary/senses/1/attachments', [
            'asset_id' => 2,
            'model' => 'Words',
            'foreign_key' => 999,
            'type' => 'sound',
            'active' => '1',
        ]);

        $this->assertRedirectContains('/language-dictionary/lexical-entries/1/senses/1/edit#media');

        $saved = TableRegistry::getTableLocator()->get('DigitalAssetManager.Attachments')->find()
            ->where([
                'asset_id' => 2,
                'model' => 'EntrySense',
                'foreign_key' => 1,
                'type' => 'sound',
            ])
            ->first();
        $this->assertNotNull($saved);
    }

    public function testFormAttachmentPostReturnsUnsupportedTargetWithoutSaving(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $attachments = TableRegistry::getTableLocator()->get('DigitalAssetManager.Attachments');
        $beforeCount = $attachments->find()->count();

        $this->post('/language-dictionary/forms/1/attachments', [
            'asset_id' => 1,
            'type' => 'image',
            'active' => '1',
        ]);

        $this->assertRedirectContains('/language-dictionary/lexical-entries/1/forms/1/edit#media');
        $this->assertSame($beforeCount, $attachments->find()->count());
    }

    public function testExampleAttachmentPostReturnsUnsupportedTargetWithoutSaving(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $attachments = TableRegistry::getTableLocator()->get('DigitalAssetManager.Attachments');
        $beforeCount = $attachments->find()->count();

        $this->post('/language-dictionary/examples/1/attachments', [
            'asset_id' => 1,
            'type' => 'image',
            'active' => '1',
        ]);

        $this->assertRedirectContains('/language-dictionary/lexical-entries/1/senses/1/edit#examples');
        $this->assertSame($beforeCount, $attachments->find()->count());
    }

    public function testEntryRelationAddRendersContract(): void
    {
        $this->get('/language-dictionary/lexical-entries/1/relations/add');

        $this->assertResponseOk();
        $xpath = $this->xpath();
        $forms = $xpath->query('//form[contains(@action, "/language-dictionary/lexical-entries/1/relations")]');
        $this->assertSame(1, $forms->length);
        $this->assertGreaterThan(0, $xpath->query('//*[@name="target_id"]')->length);
        $this->assertSame(0, $xpath->query('//*[@name="source_lexical_entry_id"]')->length);
    }

    public function testEntryRelationPostBindsSourceToRouteAndRejectsTampering(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->post('/language-dictionary/lexical-entries/1/relations', [
            'source_lexical_entry_id' => 2,
            'target_id' => 2,
            'relation_type_id' => 77,
        ]);

        $this->assertRedirectContains('/language-dictionary/lexical-entries/1/edit#relationships');

        $saved = TableRegistry::getTableLocator()->get('LanguageDictionary.LexicalEntryRelations')->find()
            ->where([
                'source_lexical_entry_id' => 1,
                'target_lexical_entry_id' => 2,
                'relation_type_id' => 77,
            ])
            ->first();
        $this->assertNotNull($saved);
    }

    public function testFormRelationAddRendersContract(): void
    {
        $this->get('/language-dictionary/forms/1/relations/add');

        $this->assertResponseOk();
        $xpath = $this->xpath();
        $forms = $xpath->query('//form[contains(@action, "/language-dictionary/forms/1/relations")]');
        $this->assertSame(1, $forms->length);
        $this->assertGreaterThan(0, $xpath->query('//*[@name="target_id"]')->length);
        $this->assertSame(0, $xpath->query('//*[@name="source_form_id"]')->length);
    }

    public function testFormRelationPostBindsSourceToRouteAndRejectsTampering(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->post('/language-dictionary/forms/1/relations', [
            'source_form_id' => 2,
            'target_id' => 2,
            'relation_type_id' => 77,
        ]);

        $this->assertRedirectContains('/language-dictionary/lexical-entries/1/forms/1/edit#relationships');

        $saved = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRelations')->find()
            ->where([
                'source_form_id' => 1,
                'target_form_id' => 2,
                'relation_type_id' => 77,
            ])
            ->first();
        $this->assertNotNull($saved);
    }

    public function testSenseRelationAddRendersContract(): void
    {
        $this->get('/language-dictionary/senses/1/relations/add');

        $this->assertResponseOk();
        $xpath = $this->xpath();
        $forms = $xpath->query('//form[contains(@action, "/language-dictionary/senses/1/relations")]');
        $this->assertSame(1, $forms->length);
        $this->assertGreaterThan(0, $xpath->query('//*[@name="target_id"]')->length);
        $this->assertSame(0, $xpath->query('//*[@name="source_sense_id"]')->length);
    }

    public function testSenseRelationPostBindsSourceToRouteAndRejectsTampering(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->post('/language-dictionary/senses/1/relations', [
            'source_sense_id' => 2,
            'target_id' => 2,
            'relation_type_id' => 77,
        ]);

        $this->assertRedirectContains('/language-dictionary/lexical-entries/1/senses/1/edit#relationships');

        $saved = TableRegistry::getTableLocator()->get('LanguageDictionary.SenseRelations')->find()
            ->where([
                'source_sense_id' => 1,
                'target_sense_id' => 2,
                'relation_type_id' => 77,
            ])
            ->first();
        $this->assertNotNull($saved);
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
