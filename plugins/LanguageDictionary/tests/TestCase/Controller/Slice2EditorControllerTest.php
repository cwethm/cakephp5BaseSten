<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Controller;

use Cake\Core\Configure;
use Cake\Datasource\ConnectionManager;
use Cake\Http\Middleware\CsrfProtectionMiddleware;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use DOMDocument;
use DOMElement;
use DOMXPath;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;

class Slice2EditorControllerTest extends TestCase
{
    use IntegrationTestTrait;

    private const VALUE_HELP = 'Type the value exactly as written, including any special characters.';

    protected array $fixtures = [
        'plugin.LanguageDictionary.Languages',
        'plugin.LanguageDictionary.EntryTypes',
        'plugin.LanguageDictionary.PartsOfSpeech',
        'plugin.LanguageDictionary.WorkflowStatuses',
        'plugin.LanguageDictionary.VisibilityStatuses',
        'plugin.LanguageDictionary.LexicalEntries',
        'plugin.LanguageDictionary.Forms',
        'plugin.LanguageDictionary.FormRepresentations',
        'plugin.LanguageDictionary.FormRepresentationWrites',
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

    public function testAddLexicalEntrySavesHeadwordAndRequiredOptions(): void
    {
        $this->enableCsrfToken();
        $this->cookie('csrfToken', (new CsrfProtectionMiddleware())->createToken());
        $path = '/language-dictionary/lexical-entries/add';
        $this->get($path);
        $this->assertResponseOk();
        $fields = $this->formFields($this->xpath(), '//form[.//button[normalize-space()="Save Entry"]]');

        $this->post($path, [
            'display_headword' => 'New dictionary entry',
            'language_id' => '1',
            'entry_type_id' => '1',
            'workflow_status_id' => '1',
            'visibility_status_id' => '1',
        ] + $fields);

        $this->assertRedirectContains('/language-dictionary/lexical-entries');
        $row = TableRegistry::getTableLocator()->get('LanguageDictionary.LexicalEntries')
            ->find()->where(['display_headword' => 'New dictionary entry'])->firstOrFail();
        $this->assertSame('New dictionary entry', $row->headword);
        $this->assertSame(1, $row->workflow_status_id);

        $forms = TableRegistry::getTableLocator()->get('LanguageDictionary.Forms')
            ->find()->where(['lexical_entry_id' => $row->id])->contain(['FormRepresentations'])->all()->toList();
        $this->assertCount(1, $forms);
        $this->assertTrue($forms[0]->is_canonical);
        $this->assertSame('LexicalForm', $forms[0]->form_type);
        $this->assertSame('New dictionary entry', $forms[0]->written_representation);
        $this->assertCount(1, $forms[0]->form_representations);
        $representation = $forms[0]->form_representations[0];
        $this->assertSame('New dictionary entry', $representation->value);
        $this->assertSame('written', $representation->representation_type);
        $this->assertTrue($representation->is_preferred);
    }

    public function testAddLexicalEntryReportsSaveFailureWhenOrphanCleanupAlsoFails(): void
    {
        $this->enableCsrfToken();
        $this->cookie('csrfToken', (new CsrfProtectionMiddleware())->createToken());
        $path = '/language-dictionary/lexical-entries/add';
        $this->get($path);
        $fields = $this->formFields($this->xpath(), '//form[.//button[normalize-space()="Save Entry"]]');
        $entries = $this->getMockForModel('LanguageDictionary.LexicalEntries', ['deleteAll']);
        $entries->method('deleteAll')->willThrowException(new RuntimeException('Simulated cleanup failure'));
        TableRegistry::getTableLocator()->get('LanguageDictionary.Forms')->getEventManager()
            ->on('Model.beforeSave', function (): void {
                throw new RuntimeException('Simulated form save failure');
            });
        $this->disableErrorHandlerMiddleware();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Simulated form save failure');

        $this->post($path, [
            'display_headword' => 'Entry whose cleanup also fails',
            'language_id' => '1',
            'entry_type_id' => '1',
            'workflow_status_id' => '1',
            'visibility_status_id' => '1',
        ] + $fields);
    }

    public function testAddLexicalEntryRemovesMyIsamEntryWhenCanonicalFormSaveThrows(): void
    {
        $this->enableCsrfToken();
        $this->cookie('csrfToken', (new CsrfProtectionMiddleware())->createToken());
        $path = '/language-dictionary/lexical-entries/add';
        $this->get($path);
        $fields = $this->formFields($this->xpath(), '//form[.//button[normalize-space()="Save Entry"]]');
        $locator = TableRegistry::getTableLocator();
        $entries = $locator->get('LanguageDictionary.LexicalEntries');
        $forms = $locator->get('LanguageDictionary.Forms');
        $connection = $entries->getConnection();
        // Simulates a legacy MyISAM entry table not yet converted, where the rollback cannot remove the entry.
        $connection->execute('ALTER TABLE lexical_entries DROP INDEX uq_lexical_entries_uri, ENGINE=MyISAM');
        $forms->getEventManager()->on('Model.beforeSave', function (): void {
            throw new RuntimeException('Simulated form save failure');
        });

        try {
            $this->post($path, [
                'display_headword' => 'Entry whose form save throws',
                'language_id' => '1',
                'entry_type_id' => '1',
                'workflow_status_id' => '1',
                'visibility_status_id' => '1',
            ] + $fields);

            $this->assertResponseCode(500);
            $this->assertSame(0, $entries->find()->where(['display_headword' => 'Entry whose form save throws'])->count());
        } finally {
            $connection->execute(
                'ALTER TABLE lexical_entries ENGINE=InnoDB, ADD UNIQUE INDEX uq_lexical_entries_uri (uri)',
            );
        }
    }

    public function testAddLexicalEntryRequiresHeadwordAndCreatesNothing(): void
    {
        $this->enableCsrfToken();
        $this->cookie('csrfToken', (new CsrfProtectionMiddleware())->createToken());
        $path = '/language-dictionary/lexical-entries/add';
        $this->get($path);
        $fields = $this->formFields($this->xpath(), '//form[.//button[normalize-space()="Save Entry"]]');
        $locator = TableRegistry::getTableLocator();
        $entries = $locator->get('LanguageDictionary.LexicalEntries')->find()->count();
        $forms = $locator->get('LanguageDictionary.Forms')->find()->count();

        $this->post($path, [
            'display_headword' => "  \t ",
            'language_id' => '1',
            'entry_type_id' => '1',
            'workflow_status_id' => '1',
            'visibility_status_id' => '1',
        ] + $fields);

        $this->assertResponseCode(422);
        $this->assertResponseContains('Please provide a headword.');
        $this->assertSame($entries, $locator->get('LanguageDictionary.LexicalEntries')->find()->count());
        $this->assertSame($forms, $locator->get('LanguageDictionary.Forms')->find()->count());
    }

    public function testAddLexicalEntryExplainsMissingLookupOptions(): void
    {
        TableRegistry::getTableLocator()->get('LanguageDictionary.VisibilityStatuses')->deleteAll([]);

        $this->get('/language-dictionary/lexical-entries/add');

        $this->assertResponseOk();
        $this->assertResponseContains('an administrator must configure');
        $this->assertSame(1, $this->xpath()->query('//button[@disabled and normalize-space()="Save Entry"]')->length);
    }

    public function testAddRepresentationFromEmptyFormCreatesAnEditableRow(): void
    {
        $this->enableCsrfToken();
        $this->cookie('csrfToken', (new CsrfProtectionMiddleware())->createToken());
        $representations = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations');
        $representations->deleteAll(['form_id' => 2]);
        $parent = $this->rawRow('forms', 2);
        $sibling = $this->rawRow('form_representations', 1);
        $editPath = '/language-dictionary/lexical-entries/2/forms/2/edit';
        $addPath = '/language-dictionary/forms/2/representations/add';

        $this->get($editPath);
        $this->assertResponseOk();
        $this->assertResponseContains('No representations have been added yet.');
        $this->assertSame(1, $this->xpath()->query('//a[@href="' . $addPath . '"]')->length);

        $this->get($addPath);
        $this->assertResponseOk();
        $fields = $this->formFields($this->xpath(), '//form[@action="' . $addPath . '"]');
        $this->assertSame($parent['written_representation'], $fields['value']);
        $this->assertSame(0, $representations->find()->where(['form_id' => 2])->count());

        $this->post($addPath, ['value' => 'New & written'] + $fields);
        $this->assertRedirect($editPath . '#representations');
        $row = $representations->find()->where(['form_id' => 2])->firstOrFail();
        $this->assertSame('New & written', $row->get('value'));
        $this->assertSame('New & written', $row->get('representation'));
        $this->assertSame(1, (int)$row->get('lock_version'));
        $this->assertSame($parent, $this->rawRow('forms', 2));
        $this->assertSame($sibling, $this->rawRow('form_representations', 1));

        $this->get($editPath);
        $this->assertResponseOk();
        $this->assertResponseContains('New &amp; written');
        $this->assertResponseContains('/language-dictionary/forms/2/representations/' . $row->get('id') . '/edit');
    }

    public function testAddRepresentationRejectsWhitespaceAndKeepsDraft(): void
    {
        $this->enableCsrfToken();
        $this->cookie('csrfToken', (new CsrfProtectionMiddleware())->createToken());
        $addPath = '/language-dictionary/forms/2/representations/add';
        $representations = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations');
        $originalCount = $representations->find()->count();

        $this->get($addPath);
        $this->assertResponseOk();
        $selector = '//form[@action="' . $addPath . '"]';
        $fields = $this->formFields($this->xpath(), $selector);
        $draft = " \u{00A0} ";
        $this->post($addPath, ['value' => $draft] + $fields);

        $this->assertResponseCode(422);
        $this->assertResponseContains('Please provide a representation value.');
        $this->assertSame($draft, $this->formFields($this->xpath(), $selector)['value']);
        $this->assertSame($originalCount, $representations->find()->count());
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

        foreach (['representation_type_id', 'language_id', 'language_variety_id', 'orthography_id', 'value', 'is_preferred', 'lock_version'] as $name) {
            $this->assertGreaterThan(0, $xpath->query('//*[@name="' . $name . '"]')->length, $name);
        }

        $this->assertGreaterThan(0, $xpath->query('//*[@id="representation-language-id" and @data-sten-component="dependent-field"]')->length);
        $this->assertGreaterThan(0, $xpath->query('//*[@id="representation-language-id" and @data-sten-endpoint="/language-dictionary/options/language-varieties"]')->length);
        $this->assertGreaterThan(0, $xpath->query('//*[@id="representation-language-variety-id" and @data-sten-component="dependent-field"]')->length);
        $this->assertGreaterThan(0, $xpath->query('//*[@id="representation-language-variety-id" and @data-sten-endpoint="/language-dictionary/options/orthographies"]')->length);

        $this->assertSame(1, $xpath->query('//form//input[@name="_csrfToken"]')->length);
        $this->assertGreaterThan(0, $xpath->query('//form//input[starts-with(@name, "_Token[")]')->length);

        $this->assertSame(0, $xpath->query('//*[@name="form_id"]')->length);
        $this->assertNoDuplicateElementIds($xpath);
    }

    /**
     * UX-S01 T01: a modal GET returns only the contextual form, without layout chrome.
     *
     * @return array<string, array{0: string, 1: array<string, string>}>
     */
    public static function modalFragmentRequestProvider(): array
    {
        return [
            'header selector (ModalBinding)' => [
                '/language-dictionary/forms/1/representations/1/edit',
                ['X-Requested-With' => 'XMLHttpRequest', 'X-Sten-Response-Mode' => 'fragment'],
            ],
            'query selector' => [
                '/language-dictionary/forms/1/representations/1/edit?response_mode=fragment',
                [],
            ],
        ];
    }

    /**
     * @param array<string, string> $headers
     */
    #[DataProvider('modalFragmentRequestProvider')]
    public function testRepresentationModalGetReturnsContextOnlyForm(string $url, array $headers): void
    {
        $this->configRequest(['headers' => $headers]);
        $this->get($url);

        $this->assertResponseOk();
        $body = (string)$this->_response->getBody();
        $this->assertStringNotContainsStringIgnoringCase('<body', $body);
        $this->assertStringNotContainsStringIgnoringCase('<html', $body);

        $xpath = $this->xpath();
        $this->assertSame(1, $xpath->query('//form')->length);
        $this->assertSame(1, $xpath->query('//form[contains(@action, "/language-dictionary/forms/1/representations/1")]')->length);
        $this->assertSame(0, $xpath->query('//form//form')->length);
        $this->assertSame(1, $xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " form-representations ")]')->length);
        foreach (['landing-header', 'footer', 'dynamicModal'] as $chromeId) {
            $this->assertSame(0, $xpath->query('//*[@id="' . $chromeId . '"]')->length, $chromeId);
        }
        $this->assertSame(0, $xpath->query('//nav|//header|//footer|//script|//link|//title')->length);
        $this->assertSame(1, $xpath->query('//form//input[@name="_csrfToken"]')->length);
        $this->assertGreaterThan(0, $xpath->query('//form//input[starts-with(@name, "_Token[")]')->length);
        $this->assertSame(1, $xpath->query('//input[@name="lock_version"]')->length);
        $this->assertNoDuplicateElementIds($xpath);
    }

    public function testRepresentationFullPageGetRetainsLayoutChrome(): void
    {
        $this->get('/language-dictionary/forms/1/representations/1/edit');

        $this->assertResponseOk();
        $xpath = $this->xpath();
        $this->assertSame(1, $xpath->query('//*[@id="landing-header"]')->length);
        $this->assertSame(1, $xpath->query('//*[@id="footer"]')->length);
        $this->assertSame(1, $xpath->query('//*[@id="dynamicModal"]')->length);
        $this->assertSame(1, $xpath->query('//form[contains(@action, "/language-dictionary/forms/1/representations/1")]')->length);
        $this->assertSame(0, $xpath->query('//form//form')->length);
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
            'lock_version' => 1,
        ]);

        $this->assertRedirectContains('/language-dictionary/lexical-entries/1/forms/1/edit');

        $representation = $representations->get(1);
        $this->assertSame(1, $representation->form_id);
        $this->assertSame($submitted, $representation->representation);
        $this->assertSame($siblingBefore->representation, $representations->get(2)->representation);
    }

    public function testRepresentationPatchReturnsFragmentEnvelopeWhenRequested(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $submitted = 'Fragment envelope value';

        $this->patch('/language-dictionary/forms/1/representations/1?response_mode=fragment', [
            'value' => $submitted,
            'is_preferred' => true,
            'lock_version' => 1,
        ]);

        $this->assertResponseCode(200);
        $this->assertContentType('application/json');

        $payload = json_decode((string)$this->_response->getBody(), true);
        $this->assertIsArray($payload);
        $this->assertFragmentEnvelopeHasRequiredFields($payload);
        $this->assertTrue((bool)$payload['success']);
        $this->assertSame('success', (string)$payload['kind']);
        $this->assertSame('The representation has been saved.', (string)$payload['message']);
        $this->assertSame('form-representation', (string)($payload['resource']['type'] ?? ''));
        $this->assertSame(1, (int)($payload['resource']['id'] ?? 0));
        $this->assertSame(2, (int)($payload['resource']['lockVersion'] ?? 0));
        $this->assertSame(true, (bool)($payload['state']['closeModal'] ?? false));
        $this->assertSame('#representation-1', (string)($payload['state']['focusTarget'] ?? ''));
        $this->assertIsArray($payload['fragments'] ?? null);
        $this->assertCount(1, $payload['fragments']);
        $this->assertSame('representation-collection', (string)($payload['fragments'][0]['key'] ?? ''));
        $this->assertSame('#form-1-representations', (string)($payload['fragments'][0]['target'] ?? ''));
        $this->assertSame('replace', (string)($payload['fragments'][0]['mode'] ?? ''));
        $this->assertStringContainsString('id="form-1-representations"', (string)($payload['fragments'][0]['html'] ?? ''));
        $this->assertStringContainsString('data-sten-component="modal-trigger"', (string)($payload['fragments'][0]['html'] ?? ''));
        $this->assertStringContainsString(
            'data-sten-endpoint="/language-dictionary/forms/1/representations/1/edit"',
            (string)($payload['fragments'][0]['html'] ?? ''),
        );
        $this->assertStringContainsString(
            'data-sten-modal-body-target="#representation-modal-body"',
            (string)($payload['fragments'][0]['html'] ?? ''),
        );
        $this->assertSame([], $payload['errors'] ?? []);
        $this->assertSame([], $payload['warnings'] ?? []);

        $fragmentXPath = $this->xpathForHtml((string)($payload['fragments'][0]['html'] ?? ''));
        $this->assertSame(0, $fragmentXPath->query('//form')->length);

        $representation = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations')->get(1);
        $this->assertSame($submitted, $representation->representation);
    }

    public function testRepresentationFragmentSavePersistsExactlyAndTouchesOnlyTheTarget(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $representations = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations');
        $siblingBefore = $this->rawRow('form_representations', 2);
        $otherFormBefore = $this->rawRow('form_representations', 3);
        $parentBefore = $this->rawRow('forms', 1);
        $submitted = "k\u{0313}w\u{00E9}  <b>t7</b> & \u{0101}\u{0331}";

        $this->patch('/language-dictionary/forms/1/representations/1?response_mode=fragment', [
            'value' => $submitted,
            'lock_version' => 1,
        ]);

        $this->assertResponseCode(200);
        $payload = json_decode((string)$this->_response->getBody(), true);
        $this->assertIsArray($payload);
        $this->assertTrue((bool)$payload['success']);
        $this->assertSame('form-representation', (string)($payload['resource']['type'] ?? ''));
        $this->assertSame(1, (int)($payload['resource']['id'] ?? 0));
        $this->assertSame(2, (int)($payload['resource']['lockVersion'] ?? 0));
        $this->assertCount(1, $payload['fragments']);

        $stored = $representations->get(1);
        $this->assertSame($submitted, $stored->representation);
        $this->assertSame(1, (int)$stored->form_id);
        $this->assertSame(2, (int)$stored->lock_version);
        $this->assertSame($siblingBefore, $this->rawRow('form_representations', 2));
        $this->assertSame($otherFormBefore, $this->rawRow('form_representations', 3));
        $this->assertSame($parentBefore, $this->rawRow('forms', 1));

        $html = (string)($payload['fragments'][0]['html'] ?? '');
        $this->assertStringContainsString(h($submitted), $html);
        $fragment = $this->xpathForUtf8Html($html);
        $this->assertSame(1, $fragment->query('//*[@id="form-1-representations"]')->length);
        $this->assertSame(
            $submitted,
            (string)$fragment->evaluate('string(//tr[@id="representation-1"]/td[1])'),
        );
        $this->assertSame(0, $fragment->query('//tr[@id="representation-1"]//b')->length);
        $this->assertSame(
            (string)$siblingBefore['representation'],
            (string)$fragment->evaluate('string(//tr[@id="representation-2"]/td[1])'),
        );
        $this->assertSame(0, $fragment->query('//tr[@id="representation-3"]')->length);
        $this->assertSame(0, $fragment->query('//form')->length);
        $this->assertNoDuplicateElementIds($fragment);
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function invalidRepresentationValues(): array
    {
        return [
            'whitespace only' => ["  \u{00A0}\t ", 'value'],
            'too long' => [str_repeat("\u{0101}", 259), 'value'],
        ];
    }

    #[DataProvider('invalidRepresentationValues')]
    public function testRepresentationValidationRedisplaysSubmittedValuesWithLinkedErrors(string $submitted, string $field): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();
        $before = $this->rawRow('form_representations', 1);

        $this->patch('/language-dictionary/forms/1/representations/1?response_mode=fragment', [
            'value' => $submitted,
            'is_preferred' => '0',
            'lock_version' => 1,
        ]);

        $this->assertResponseCode(422);
        $payload = json_decode((string)$this->_response->getBody(), true);
        $this->assertIsArray($payload);
        $this->assertSame('validation', (string)$payload['kind']);
        $this->assertFalse((bool)($payload['state']['closeModal'] ?? true));
        $this->assertSame('#representation-value', (string)($payload['state']['focusTarget'] ?? ''));
        $this->assertArrayHasKey($field, $payload['errors']);
        $this->assertSame($before, $this->rawRow('form_representations', 1));

        $fragment = $this->xpathForUtf8Html((string)($payload['fragments'][0]['html'] ?? ''));
        $this->assertSame(1, $fragment->query('//form')->length);
        $this->assertSame(
            $submitted,
            (string)$fragment->evaluate('string(//*[@id="representation-value"]/@value)'),
        );
        $this->assertSame(
            0,
            $fragment->query('//input[@id="representation-is-preferred" and @checked]')->length,
            'The submitted unchecked state is redisplayed.',
        );
        $this->assertSame('1', (string)$fragment->evaluate('string(//input[@name="lock_version"]/@value)'));

        $this->assertSame('true', (string)$fragment->evaluate('string(//*[@id="representation-value"]/@aria-invalid)'));
        $describedBy = trim((string)$fragment->evaluate('string(//*[@id="representation-value"]/@aria-describedby)'));
        $this->assertNotSame('', $describedBy, 'The invalid control references its error message.');
        $messages = [];
        foreach (preg_split('/\s+/', $describedBy) ?: [] as $id) {
            $this->assertSame(1, $fragment->query('//*[@id="' . $id . '"]')->length);
            $messages[] = trim((string)$fragment->evaluate('string(//*[@id="' . $id . '"])'));
        }
        $errorText = (string)array_values((array)$payload['errors'][$field])[0];
        $this->assertContains($errorText, $messages);
        $this->assertSame(1, substr_count((string)$payload['fragments'][0]['html'], h($errorText)));
        $this->assertLessThanOrEqual(1, $fragment->query('//*[@role="alert" or @aria-live="assertive"]')->length);
        $this->assertNoDuplicateElementIds($fragment);
    }

    public function testRepresentationPatchValidationReturnsCompleteFormFragment(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->patch('/language-dictionary/forms/1/representations/1?response_mode=fragment', [
            'value' => '',
            'language_id' => '',
            'representation_type_id' => '',
            'lock_version' => 1,
        ]);

        $this->assertResponseCode(422);
        $payload = json_decode((string)$this->_response->getBody(), true);
        $this->assertIsArray($payload);
        $this->assertFragmentEnvelopeHasRequiredFields($payload);
        $this->assertFalse((bool)$payload['success']);
        $this->assertSame('validation', (string)$payload['kind']);
        $this->assertSame('Please correct the highlighted fields.', (string)$payload['message']);
        $this->assertSame(false, (bool)($payload['state']['closeModal'] ?? true));
        $this->assertSame('#representation-value', (string)($payload['state']['focusTarget'] ?? ''));
        $this->assertArrayHasKey('value', (array)($payload['errors'] ?? []));

        $fragment = $payload['fragments'][0] ?? [];
        $this->assertFragmentHasRequiredFields($fragment);
        $this->assertSame('representation-form', (string)($fragment['key'] ?? ''));
        $this->assertSame('#representation-modal-body', (string)($fragment['target'] ?? ''));
        $this->assertSame('replace-inner', (string)($fragment['mode'] ?? ''));

        $fragmentXPath = $this->xpathForHtml((string)($fragment['html'] ?? ''));
        $this->assertSame(1, $fragmentXPath->query('//form')->length);
        $this->assertSame(0, $fragmentXPath->query('//form//form')->length);
        $this->assertSame(1, $fragmentXPath->query('//*[@name="lock_version"]')->length);
        $this->assertSame(1, $fragmentXPath->query('//*[@id="representation-value"]')->length);
        $this->assertSame(1, $fragmentXPath->query('//*[@id="representation-language-id" and @data-sten-component="dependent-field"]')->length);
        $this->assertSame(1, $fragmentXPath->query('//*[@id="representation-language-variety-id" and @data-sten-component="dependent-field"]')->length);
        $this->assertSame(1, $fragmentXPath->query('//*[@data-sten-component="ajax-form"]')->length);
        $this->assertSame(1, $fragmentXPath->query('//form[@data-sten-response-mode="fragment"]')->length);
        $this->assertSame(1, $fragmentXPath->query('//form[@data-sten-refresh-target="#form-1-representations"]')->length);
        $this->assertSame(1, $fragmentXPath->query('//form//input[@name="_csrfToken"]')->length);
        $this->assertGreaterThan(0, $fragmentXPath->query('//form//input[starts-with(@name, "_Token[")]')->length);
        $this->assertSame(0, $fragmentXPath->query('//*[@name="form_id"]')->length);
        $this->assertNoDuplicateElementIds($fragmentXPath);
    }

    public function testRepresentationPatchConflictReturnsConflictEnvelopeAndFormFragment(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->patch('/language-dictionary/forms/1/representations/1?response_mode=fragment', [
            'value' => 'Conflict value',
            'lock_version' => 0,
        ]);

        $this->assertResponseCode(409);
        $payload = json_decode((string)$this->_response->getBody(), true);
        $this->assertIsArray($payload);
        $this->assertFragmentEnvelopeHasRequiredFields($payload);
        $this->assertFalse((bool)$payload['success']);
        $this->assertSame('conflict', (string)$payload['kind']);
        $this->assertSame('This record was changed by another editor.', (string)$payload['message']);
        $this->assertSame(false, (bool)($payload['state']['closeModal'] ?? true));
        $this->assertSame('#representation-conflict-summary', (string)($payload['state']['focusTarget'] ?? ''));

        $fragment = $payload['fragments'][0] ?? [];
        $this->assertFragmentHasRequiredFields($fragment);
        $this->assertSame('conflict-form', (string)($fragment['key'] ?? ''));
        $this->assertSame('#representation-modal-body', (string)($fragment['target'] ?? ''));
        $this->assertSame('replace-inner', (string)($fragment['mode'] ?? ''));

        $fragmentXPath = $this->xpathForHtml((string)($fragment['html'] ?? ''));
        $this->assertSame(1, $fragmentXPath->query('//*[@id="representation-conflict-summary"]')->length);
        $this->assertSame(1, $fragmentXPath->query('//form')->length);
    }

    public function testRepresentationPatchFallsBackToPlainResponseWhenFragmentModeNotRequested(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $submitted = 'Explicit plain response fallback';

        $this->patch('/language-dictionary/forms/1/representations/1?response_mode=plain', [
            'value' => $submitted,
            'is_preferred' => true,
            'lock_version' => 1,
        ]);

        $this->assertRedirectContains('/language-dictionary/lexical-entries/1/forms/1/edit');

        $representation = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations')->get(1);
        $this->assertSame($submitted, $representation->representation);
    }

    public function testSecondLegitimateSameVersionFormConflictsAndPreservesDraft(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->patch('/language-dictionary/forms/1/representations/1?response_mode=fragment', [
            'value' => 'First editor value',
            'lock_version' => 1,
        ]);
        $this->assertResponseCode(200);

        $this->patch('/language-dictionary/forms/1/representations/1?response_mode=fragment', [
            'value' => 'Second editor draft',
            'lock_version' => 1,
        ]);

        $this->assertResponseCode(409);
        $payload = json_decode((string)$this->_response->getBody(), true);
        $this->assertSame('conflict', (string)($payload['kind'] ?? ''));
        $fragmentXPath = $this->xpathForHtml((string)($payload['fragments'][0]['html'] ?? ''));
        $this->assertSame(
            'Second editor draft',
            (string)$fragmentXPath->evaluate('string(//*[@id="representation-value"]/@value)'),
        );
        $stored = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations')->get(1);
        $this->assertSame('First editor value', $stored->representation);
        $this->assertSame(2, (int)$stored->lock_version);
    }

    public function testIssuedSameVersionFormsConflictOnSecondSaveAndPreserveDraft(): void
    {
        $this->enableCsrfToken();
        $first = $this->issuedRepresentationForm();
        $second = $this->issuedRepresentationForm();

        $this->configRequest(['headers' => ['X-Sten-Response-Mode' => 'fragment']]);
        $this->post('/language-dictionary/forms/1/representations/1', ['value' => 'First editor value'] + $first);
        $this->assertResponseCode(200);
        $afterFirst = $this->rawRow('form_representations', 1);

        $this->configRequest(['headers' => ['X-Sten-Response-Mode' => 'fragment']]);
        $this->post('/language-dictionary/forms/1/representations/1', ['value' => "Second editor dra\u{0301}ft"] + $second);

        $this->assertResponseCode(409);
        $payload = json_decode((string)$this->_response->getBody(), true);
        $this->assertSame('conflict', (string)($payload['kind'] ?? ''));
        $this->assertFalse((bool)($payload['state']['closeModal'] ?? true));
        $fragment = $this->xpathForUtf8Html((string)($payload['fragments'][0]['html'] ?? ''));
        $this->assertSame(1, $fragment->query('//form')->length);
        $this->assertSame(1, $fragment->query('//*[@id="representation-conflict-summary"]')->length);
        $this->assertSame(
            "Second editor dra\u{0301}ft",
            (string)$fragment->evaluate('string(//*[@id="representation-value"]/@value)'),
        );
        $this->assertSame($afterFirst, $this->rawRow('form_representations', 1));
        $this->assertSame('First editor value', $afterFirst['representation']);
        $this->assertSame(2, (int)$afterFirst['lock_version']);
    }

    /**
     * UX-S01 T09: a legitimate conflict blocks the stale Save and offers labelled, deliberate recovery.
     */
    public function testConflictFragmentBlocksSaveAndOffersLabelledRecovery(): void
    {
        $this->enableCsrfToken();
        $first = $this->issuedRepresentationForm();
        $second = $this->issuedRepresentationForm();

        $this->configRequest(['headers' => ['X-Sten-Response-Mode' => 'fragment']]);
        $this->post('/language-dictionary/forms/1/representations/1', ['value' => 'First editor value'] + $first);
        $this->assertResponseCode(200);

        $this->configRequest(['headers' => ['X-Sten-Response-Mode' => 'fragment']]);
        $this->post('/language-dictionary/forms/1/representations/1', ['value' => 'Draft <b>kept</b>'] + $second);

        $this->assertResponseCode(409);
        $payload = json_decode((string)$this->_response->getBody(), true);
        $fragment = $this->xpathForUtf8Html((string)($payload['fragments'][0]['html'] ?? ''));

        $form = $fragment->query('//form[@data-sten-conflict="true"]');
        $this->assertSame(1, $form->length);
        $formNode = $form->item(0);
        assert($formNode instanceof DOMElement);
        $this->assertSame('/language-dictionary/forms/1/representations/1/edit', $formNode->getAttribute('data-sten-current-url'));
        $this->assertSame('1', $formNode->getAttribute('data-sten-draft-version'));
        $this->assertSame('1', (string)$fragment->evaluate('string(//input[@name="lock_version"]/@value)'));
        $this->assertSame('Draft <b>kept</b>', (string)$fragment->evaluate('string(//*[@id="representation-value"]/@value)'));
        $this->assertSame(0, $fragment->query('//b')->length);

        $save = $fragment->query('//form//button[@type="submit"]');
        $this->assertSame(1, $save->length);
        $saveNode = $save->item(0);
        assert($saveNode instanceof DOMElement);
        $this->assertTrue($saveNode->hasAttribute('disabled'));

        $summary = $fragment->query('//*[@id="representation-conflict-summary"][@role="alert"][@tabindex="-1"]');
        $this->assertSame(1, $summary->length);
        $this->assertStringContainsString(
            'Your draft was based on version 1. Nothing has been saved.',
            (string)$fragment->evaluate('string(//*[@id="representation-conflict-summary"])'),
        );

        $actions = [];
        foreach ($fragment->query('//*[@data-sten-conflict-recovery]//button[@data-sten-conflict-action]') as $button) {
            assert($button instanceof DOMElement);
            $this->assertSame('button', $button->getAttribute('type'));
            $actions[$button->getAttribute('data-sten-conflict-action')] = trim($button->textContent);
        }
        $this->assertSame([
            'compare' => 'Compare current version',
            'reapply' => 'Reapply draft to fresh form',
            'discard' => 'Discard my draft and use current',
        ], $actions);
        $this->assertNoDuplicateElementIds($fragment);
    }

    /**
     * UX-S01 T09: reapplying needs a freshly issued form; a second conflict keeps the latest draft and nothing retries.
     */
    public function testReapplyNeedsFreshIssuedFormAndSecondConflictKeepsLatestDraft(): void
    {
        $this->enableCsrfToken();
        $first = $this->issuedRepresentationForm();
        $second = $this->issuedRepresentationForm();
        $this->configRequest(['headers' => ['X-Sten-Response-Mode' => 'fragment']]);
        $this->post('/language-dictionary/forms/1/representations/1', ['value' => 'First editor value'] + $first);
        $this->configRequest(['headers' => ['X-Sten-Response-Mode' => 'fragment']]);
        $this->post('/language-dictionary/forms/1/representations/1', ['value' => 'My draft'] + $second);
        $this->assertResponseCode(409);

        $fresh = $this->issuedRepresentationForm();
        $this->assertSame('2', $fresh['lock_version']);
        $this->assertSame('First editor value', $fresh['value']);

        $other = $this->issuedRepresentationForm();
        $this->configRequest(['headers' => ['X-Sten-Response-Mode' => 'fragment']]);
        $this->post('/language-dictionary/forms/1/representations/1', ['value' => 'Third editor value'] + $other);
        $this->assertResponseCode(200);
        $afterThird = $this->rawRow('form_representations', 1);

        $this->configRequest(['headers' => ['X-Sten-Response-Mode' => 'fragment']]);
        $this->post('/language-dictionary/forms/1/representations/1', ['value' => 'My reapplied draft'] + $fresh);
        $this->assertResponseCode(409);
        $payload = json_decode((string)$this->_response->getBody(), true);
        $fragment = $this->xpathForUtf8Html((string)($payload['fragments'][0]['html'] ?? ''));
        $this->assertSame('My reapplied draft', (string)$fragment->evaluate('string(//*[@id="representation-value"]/@value)'));
        $this->assertSame('2', (string)$fragment->evaluate('string(//form/@data-sten-draft-version)'));
        $this->assertSame($afterThird, $this->rawRow('form_representations', 1));

        $fresh = $this->issuedRepresentationForm();
        $this->assertSame('3', $fresh['lock_version']);
        $this->configRequest(['headers' => ['X-Sten-Response-Mode' => 'fragment']]);
        $this->post('/language-dictionary/forms/1/representations/1', ['value' => 'My reapplied draft'] + $fresh);
        $this->assertResponseCode(200);
        $stored = $this->rawRow('form_representations', 1);
        $this->assertSame('My reapplied draft', $stored['representation']);
        $this->assertSame(4, (int)$stored['lock_version']);
    }

    /**
     * UX-S01 T12: plain conflict retains the draft and offers native current/draft/reapply/discard recovery.
     */
    public function testPlainConflictOffersNativeReapplyAndDiscardRecovery(): void
    {
        $this->enableCsrfToken();
        $first = $this->issuedRepresentationForm();
        $second = $this->issuedRepresentationForm();
        $this->post('/language-dictionary/forms/1/representations/1', [
            'value' => 'First editor value',
            'language_id' => '2',
            'is_preferred' => '0',
        ] + $first);
        $this->post('/language-dictionary/forms/1/representations/1', ['value' => 'Plain <b>draft</b>'] + $second);

        $this->assertResponseCode(409);
        $page = $this->xpath();
        $this->assertSame('Plain <b>draft</b>', (string)$page->evaluate('string(//*[@id="representation-value"]/@value)'));
        $this->assertSame(0, $page->query('//*[@data-sten-conflict-action]')->length);
        $this->assertSame(0, $page->query('//form[@data-sten-conflict]')->length);
        $this->assertSame(1, $page->query('//*[@data-sten-plain-conflict="true"]')->length);
        $this->assertSame('First editor value', (string)$page->evaluate('string(//*[@data-sten-current-value])'));
        $this->assertSame('written', (string)$page->evaluate('string(//*[@data-sten-current-type])'));
        $this->assertSame('English', (string)$page->evaluate('string(//*[@data-sten-current-language])'));
        $this->assertSame('-- none --', (string)$page->evaluate('string(//*[@data-sten-current-variety])'));
        $this->assertSame('-- none --', (string)$page->evaluate('string(//*[@data-sten-current-orthography])'));
        $this->assertSame('No', (string)$page->evaluate('string(//*[@data-sten-current-preferred])'));
        $this->assertSame('Plain <b>draft</b>', (string)$page->evaluate('string(//*[@data-sten-draft-value])'));
        $this->assertSame(0, $page->query('//*[@data-sten-draft-value]//b')->length);

        $reapply = $page->query('//form[@id="representation-reapply-form"]');
        $this->assertSame(1, $reapply->length);
        $reapplyNode = $reapply->item(0);
        assert($reapplyNode instanceof DOMElement);
        $this->assertSame('post', strtolower($reapplyNode->getAttribute('method')));
        $this->assertSame(
            'PATCH',
            (string)$page->evaluate('string(//form[@id="representation-reapply-form"]//input[@name="_method"]/@value)'),
        );
        $this->assertSame(
            '2',
            (string)$page->evaluate('string(//form[@id="representation-reapply-form"]//input[@name="lock_version"]/@value)'),
        );
        $this->assertSame(
            'Plain <b>draft</b>',
            (string)$page->evaluate('string(//form[@id="representation-reapply-form"]//*[@id="representation-reapply-value"]/@value)'),
        );
        $this->assertSame(
            1,
            $page->query('//form[@id="representation-reapply-form"]//button[@type="submit"][normalize-space()="Reapply my changes"]')->length,
        );
        $this->assertSame(
            1,
            $page->query('//a[@href="/language-dictionary/forms/1/representations/1/edit"][normalize-space()="Discard my changes and use current"]')->length,
        );
        $this->assertSame(
            1,
            $page->query('//a[@href="/language-dictionary/lexical-entries/1/forms/1/edit#representations"][normalize-space()="Back to Form"]')->length,
        );
        $this->assertSame(
            1,
            $page->query('//form[@id="representation-form-1"]//button[@type="submit"][@disabled]')->length,
        );
    }

    /**
     * UX-S01 T12/M9-b: a deliberate plain reapply uses the freshly issued version and can succeed once.
     */
    public function testPlainReapplyUsesFreshIssuedVersion(): void
    {
        $this->enableCsrfToken();
        $first = $this->issuedRepresentationForm();
        $second = $this->issuedRepresentationForm();

        $this->post('/language-dictionary/forms/1/representations/1', ['value' => 'First editor value'] + $first);
        $this->post('/language-dictionary/forms/1/representations/1', ['value' => 'Plain reapplied draft'] + $second);
        $this->assertResponseCode(409);

        $reapply = $this->formFields($this->xpath(), '//form[@id="representation-reapply-form"]');
        $this->assertSame('2', $reapply['lock_version']);
        $this->assertSame('Plain reapplied draft', $reapply['value']);
        $this->assertNotEmpty($reapply['_csrfToken']);
        $this->assertNotEmpty($reapply['_Token']['fields']);
        $parent = $this->rawRow('forms', 1);
        $sibling = $this->rawRow('form_representations', 2);

        $this->post('/language-dictionary/forms/1/representations/1', $reapply);
        $this->assertRedirectContains('/language-dictionary/lexical-entries/1/forms/1/edit');

        $stored = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations')->get(1);
        $this->assertSame('Plain reapplied draft', $stored->representation);
        $this->assertSame(3, (int)$stored->lock_version);
        $this->assertSame($parent, $this->rawRow('forms', 1));
        $this->assertSame($sibling, $this->rawRow('form_representations', 2));
    }

    /**
     * UX-S01 M9-c: a second conflict preserves the draft and never overwrites the later editor.
     */
    public function testPlainReapplyConflictsAgainAfterAnotherEdit(): void
    {
        $this->enableCsrfToken();
        $first = $this->issuedRepresentationForm();
        $second = $this->issuedRepresentationForm();
        $this->post('/language-dictionary/forms/1/representations/1', ['value' => 'First editor value'] + $first);
        $third = $this->issuedRepresentationForm();

        $this->post('/language-dictionary/forms/1/representations/1', ['value' => 'My draft'] + $second);
        $this->assertResponseCode(409);
        $reapply = $this->formFields($this->xpath(), '//form[@id="representation-reapply-form"]');
        $this->assertSame('2', $reapply['lock_version']);

        $this->post('/language-dictionary/forms/1/representations/1', ['value' => 'Later editor value'] + $third);
        $this->assertRedirectContains('/language-dictionary/lexical-entries/1/forms/1/edit');
        $afterLaterEdit = $this->rawRow('form_representations', 1);

        $this->post('/language-dictionary/forms/1/representations/1', $reapply);
        $this->assertResponseCode(409);
        $page = $this->xpath();
        $this->assertSame('Later editor value', (string)$page->evaluate('string(//*[@data-sten-current-value])'));
        $this->assertSame('My draft', (string)$page->evaluate('string(//*[@data-sten-draft-value])'));
        $this->assertSame(
            '3',
            (string)$page->evaluate('string(//form[@id="representation-reapply-form"]//input[@name="lock_version"]/@value)'),
        );
        $this->assertSame($afterLaterEdit, $this->rawRow('form_representations', 1));
    }

    public function testPlainMissingVersionDoesNotOfferConflictReapply(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();
        $before = $this->rawRow('form_representations', 1);

        $this->patch('/language-dictionary/forms/1/representations/1', ['value' => 'Versionless draft']);

        $this->assertResponseCode(422);
        $this->assertSame(0, $this->xpath()->query('//form[@id="representation-reapply-form"]')->length);
        $this->assertSame($before, $this->rawRow('form_representations', 1));
    }

    #[DataProvider('invalidRepresentationValues')]
    public function testPlainValidationKeepsDraftAndWarnsBeforeLeaving(string $submitted, string $field): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();
        $before = $this->rawRow('form_representations', 1);

        $this->patch('/language-dictionary/forms/1/representations/1', [
            'value' => $submitted,
            'lock_version' => 1,
        ]);

        $this->assertResponseCode(422);
        $page = $this->xpathForUtf8Html((string)$this->_response->getBody());
        $this->assertSame($submitted, (string)$page->evaluate('string(//*[@id="representation-value"]/@value)'));
        $this->assertSame('true', (string)$page->evaluate('string(//*[@name="' . $field . '"]/@aria-invalid)'));
        $this->assertSame(0, $page->query('//form[@id="representation-reapply-form"]')->length);
        $this->assertStringContainsString('Unsaved changes may be lost', (string)$page->evaluate('string(//body)'));
        $this->assertSame($before, $this->rawRow('form_representations', 1));
    }

    /**
     * UX-S01 T10: every editor names its read-only current-record URL, and reading it never mutates.
     */
    public function testEditorNamesReadOnlyCurrentRecordUrlAndCheckingNeverMutates(): void
    {
        $before = $this->rawRow('form_representations', 1);

        foreach ([1, 2] as $attempt) {
            $this->configRequest(['headers' => ['X-Sten-Response-Mode' => 'fragment']]);
            $this->get('/language-dictionary/forms/1/representations/1/edit');
            $this->assertResponseOk("read $attempt");
            $form = $this->xpath()->query('//form[@id="representation-form-1"]');
            $this->assertSame(1, $form->length);
            $formNode = $form->item(0);
            assert($formNode instanceof DOMElement);
            $this->assertSame('/language-dictionary/forms/1/representations/1/edit', $formNode->getAttribute('data-sten-current-url'));
            $this->assertFalse($formNode->hasAttribute('data-sten-conflict'));
        }

        $this->assertSame($before, $this->rawRow('form_representations', 1));
    }

    /**
     * UX-S01 T10b / M6-a: the write identifier is stored with the committed write, in the same transaction,
     * and is absent when the write lost (R05 conflict) or the identifier was malformed.
     */
    public function testWriteIdentifierIsStoredOnlyWithTheCommittedWrite(): void
    {
        $this->enableCsrfToken();
        $first = $this->issuedRepresentationForm();
        $second = $this->issuedRepresentationForm();
        $third = $this->issuedRepresentationForm();

        $this->configRequest(['headers' => ['X-Sten-Response-Mode' => 'fragment', 'X-Sten-Write-Id' => 'write-aaaaaaaaaaaaaaaa']]);
        $this->post('/language-dictionary/forms/1/representations/1', ['value' => 'Correlated value'] + $first);
        $this->assertResponseCode(200);

        $this->configRequest(['headers' => ['X-Sten-Response-Mode' => 'fragment', 'X-Sten-Write-Id' => 'write-bbbbbbbbbbbbbbbb']]);
        $this->post('/language-dictionary/forms/1/representations/1', ['value' => 'Losing value'] + $second);
        $this->assertResponseCode(409);

        $before = $this->rawRow('form_representations', 1);
        $this->configRequest(['headers' => ['X-Sten-Response-Mode' => 'fragment', 'X-Sten-Write-Id' => 'bad id; drop']]);
        $this->post('/language-dictionary/forms/1/representations/1', ['value' => 'Malformed id value'] + $third);
        $this->assertResponseCode(400);
        $payload = json_decode((string)$this->_response->getBody(), true);
        $this->assertSame('bad_request', (string)($payload['kind'] ?? ''));
        $this->assertSame($before, $this->rawRow('form_representations', 1));

        $writes = ConnectionManager::get('test')
            ->execute('SELECT form_representation_id, write_id, resulting_lock_version FROM form_representation_writes ORDER BY id')
            ->fetchAll('assoc');
        $this->assertSame([
            ['form_representation_id' => 1, 'write_id' => 'write-aaaaaaaaaaaaaaaa', 'resulting_lock_version' => 2],
        ], array_map(fn(array $row): array => [
            'form_representation_id' => (int)$row['form_representation_id'],
            'write_id' => (string)$row['write_id'],
            'resulting_lock_version' => (int)$row['resulting_lock_version'],
        ], $writes));
    }

    /**
     * UX-S01 T10b / M6-b: the outcome check rides on the authorized editor read; it is scoped to the
     * representation, distinguishes committed / not committed / pending, and never mutates.
     */
    public function testEditorReadReportsCorrelatedWriteOutcomeWithoutMutating(): void
    {
        $this->enableCsrfToken();
        $issued = $this->issuedRepresentationForm();
        $this->configRequest(['headers' => ['X-Sten-Response-Mode' => 'fragment', 'X-Sten-Write-Id' => 'write-cccccccccccccccc']]);
        $this->post('/language-dictionary/forms/1/representations/1', ['value' => 'Committed value'] + $issued);
        $this->assertResponseCode(200);

        $before = $this->rawRow('form_representations', 1);
        $writeCount = static fn(): int => (int)ConnectionManager::get('test')
            ->execute('SELECT COUNT(*) AS n FROM form_representation_writes')->fetch('assoc')['n'];
        $countBefore = $writeCount();

        $outcome = function (int $representationId, string $query): array {
            $this->configRequest(['headers' => ['X-Sten-Response-Mode' => 'fragment']]);
            $this->get("/language-dictionary/forms/1/representations/$representationId/edit?$query");
            $this->assertResponseOk($query);
            $form = $this->xpath()->query('//form[@data-sten-current-url]')->item(0);
            assert($form instanceof DOMElement);

            return [$form->getAttribute('data-sten-write-outcome'), $form->getAttribute('data-sten-write-resulting-version')];
        };

        $this->assertSame(['committed', '2'], $outcome(1, 'write_id=write-cccccccccccccccc&version=1'));
        $this->assertSame(['not_committed', ''], $outcome(1, 'write_id=write-dddddddddddddddd&version=1'));
        $this->assertSame(['pending', ''], $outcome(1, 'write_id=write-dddddddddddddddd&version=2'));
        $this->assertSame('committed', $outcome(1, 'write_id=write-cccccccccccccccc&version=7')[0]);
        $this->assertNotSame('committed', $outcome(2, 'write_id=write-cccccccccccccccc&version=1')[0]);
        $this->assertSame(['', ''], $outcome(1, 'write_id=bad%20id&version=1'));
        $this->assertSame(['', ''], $outcome(1, 'write_id=write-cccccccccccccccc&version=x'));
        $this->assertSame(['', ''], $outcome(1, ''));

        $this->configRequest(['headers' => ['X-Sten-Response-Mode' => 'fragment']]);
        $this->get('/language-dictionary/forms/1/representations/999/edit?write_id=write-cccccccccccccccc&version=1');
        $this->assertResponseCode(404);
        $this->assertStringNotContainsString('write-cccccccccccccccc', (string)$this->_response->getBody());

        $this->assertSame($before, $this->rawRow('form_representations', 1));
        $this->assertSame($countBefore, $writeCount());
    }

    /**
     * @return array<string, array{0: string, 1: bool, 2: bool}>
     */
    public static function protectedFieldTampering(): array
    {
        $cases = [];
        foreach (['changed lock_version' => 'lock', 'injected form_id' => 'inject', 'missing token' => 'token'] as $label => $tamper) {
            foreach (['fragment' => true, 'plain' => false] as $mode => $fragment) {
                foreach (['debug' => true, 'production' => false] as $debugLabel => $debug) {
                    $cases["$label, $mode, $debugLabel"] = [$tamper, $fragment, $debug];
                }
            }
        }

        return $cases;
    }

    #[DataProvider('protectedFieldTampering')]
    public function testProtectedFieldTamperingIsAnIntegrityFailureNotAConflict(string $tamper, bool $fragment, bool $debug): void
    {
        $this->enableCsrfToken();
        $issued = $this->issuedRepresentationForm();
        $before = $this->rawRow('form_representations', 1);
        $data = ['value' => 'Tampered draft value'] + $issued;
        if ($tamper === 'lock') {
            $data['lock_version'] = '7';
        } elseif ($tamper === 'inject') {
            $data['form_id'] = '2';
        } else {
            unset($data['_Token']);
        }

        Configure::write('debug', $debug);
        if ($fragment) {
            $this->configRequest(['headers' => ['X-Sten-Response-Mode' => 'fragment']]);
        }
        $this->post('/language-dictionary/forms/1/representations/1', $data);

        $this->assertResponseCode(400);
        $this->assertSame($before, $this->rawRow('form_representations', 1));
        $body = (string)$this->_response->getBody();
        $message = 'This form has expired or was changed. Reload it and try again.';
        if ($fragment) {
            $this->assertContentType('application/json');
            $this->assertSame([
                'success' => false,
                'kind' => 'integrity',
                'message' => $message,
                'errors' => [],
                'fragments' => [],
            ], json_decode($body, true));

            return;
        }

        $this->assertContentType('text/html');
        $page = $this->xpathForUtf8Html($body);
        $this->assertStringContainsString($message, $body);
        $this->assertSame(
            1,
            $page->query('//a[@href="/language-dictionary/forms/1/representations/1/edit" and normalize-space()="Reload form"]')->length,
        );
        $this->assertStringContainsString('Back', $body);
        $this->assertStringNotContainsString('Tampered draft value', $body);
    }

    public function testOverlappingSameVersionSaveReturnsConflictAndPreservesDraft(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();
        $representations = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations');
        $connection = $representations->getConnection();
        $fired = false;

        // Another editor commits after this request has read the row but before it writes.
        $listener = function ($event, $query) use (&$fired, $connection): void {
            $query->formatResults(function ($results) use (&$fired, $connection) {
                if (!$fired && !$results->isEmpty()) {
                    $fired = true;
                    $connection->execute(
                        'UPDATE form_representations SET representation = ?, lock_version = lock_version + 1 WHERE id = 1',
                        ['Other editor won'],
                    );
                }

                return $results;
            });
        };
        $representations->getEventManager()->on('Model.beforeFind', $listener);

        try {
            $this->patch('/language-dictionary/forms/1/representations/1?response_mode=fragment', [
                'value' => 'Overlapping draft',
                'lock_version' => 1,
            ]);
        } finally {
            $representations->getEventManager()->off('Model.beforeFind', $listener);
        }

        $this->assertTrue($fired, 'concurrent writer was not injected');
        $this->assertResponseCode(409);
        $payload = json_decode((string)$this->_response->getBody(), true);
        $this->assertSame('conflict', (string)($payload['kind'] ?? ''));
        $fragment = $this->xpathForUtf8Html((string)($payload['fragments'][0]['html'] ?? ''));
        $this->assertSame('Overlapping draft', (string)$fragment->evaluate('string(//*[@id="representation-value"]/@value)'));
        $stored = $this->rawRow('form_representations', 1);
        $this->assertSame('Other editor won', $stored['representation']);
        $this->assertSame(2, (int)$stored['lock_version']);
    }

    /**
     * @return array<string, array{bool}>
     */
    public static function responseModes(): array
    {
        return ['fragment' => [true], 'plain' => [false]];
    }

    #[DataProvider('responseModes')]
    public function testRepresentationFormKeepsSecurityPayloadAndParentIdsNoneditable(bool $fragment): void
    {
        $this->get('/language-dictionary/forms/1/representations/1/edit' . ($fragment ? '?response_mode=fragment' : ''));

        $this->assertResponseOk();
        $page = $this->xpathForUtf8Html((string)$this->_response->getBody());
        $forms = $page->query('//form[@action="/language-dictionary/forms/1/representations/1"]');
        $this->assertSame(1, $forms->length);
        $form = $forms->item(0);
        $this->assertInstanceOf(DOMElement::class, $form);
        $this->assertSame('post', strtolower($form->getAttribute('method')));

        $hidden = [];
        $editable = [];
        foreach ($page->query('.//input[@name] | .//select[@name] | .//textarea[@name]', $form) as $node) {
            assert($node instanceof DOMElement);
            if ($node->tagName === 'input' && strtolower($node->getAttribute('type')) === 'hidden') {
                $hidden[$node->getAttribute('name')][] = $node->getAttribute('value');
            } else {
                $editable[] = $node->getAttribute('name');
            }
        }

        $this->assertSame(['PATCH'], $hidden['_method'] ?? null);
        $this->assertNotEmpty($hidden['_csrfToken'][0] ?? '');
        $this->assertNotEmpty($hidden['_Token[fields]'][0] ?? '');
        $this->assertArrayHasKey('_Token[unlocked]', $hidden);
        $this->assertSame(['1'], $hidden['lock_version'] ?? null);
        $editable = array_values(array_unique($editable));
        sort($editable);
        $this->assertSame(
            ['is_preferred', 'language_id', 'language_variety_id', 'orthography_id', 'representation_type_id', 'value'],
            $editable,
        );
        foreach (['id', 'form_id', 'lexical_entry_id', 'form[id]', 'form[lexical_entry_id]'] as $parentField) {
            $this->assertArrayNotHasKey($parentField, $hidden, $parentField);
        }
    }

    /**
     * @return array<string, array{string, string, bool, bool}>
     */
    public static function concealedRepresentationRequests(): array
    {
        $cases = [];
        $targets = [
            'missing' => '/language-dictionary/forms/1/representations/999999',
            'wrong parent' => '/language-dictionary/forms/2/representations/1',
        ];
        foreach ($targets as $targetName => $url) {
            foreach (['GET', 'PATCH'] as $method) {
                foreach (['fragment' => true, 'plain' => false] as $modeName => $fragment) {
                    foreach (['debug' => true, 'production' => false] as $debugName => $debug) {
                        $cases[sprintf('%s %s, %s, %s', $targetName, $method, $modeName, $debugName)]
                            = [$method === 'GET' ? $url . '/edit' : $url, $method, $fragment, $debug];
                    }
                }
            }
        }

        return $cases;
    }

    #[DataProvider('concealedRepresentationRequests')]
    public function testMissingAndWrongParentRepresentationsAreConcealedAs404(
        string $url,
        string $method,
        bool $fragment,
        bool $debug,
    ): void {
        $connection = ConnectionManager::get('test');
        $connection->execute('UPDATE form_representations SET value = ? WHERE id = 1', ['Stored value one']);
        $connection->execute('UPDATE form_representations SET value = ? WHERE id = 3', ['Stored value three']);
        $before = [1 => $this->rawRow('form_representations', 1), 3 => $this->rawRow('form_representations', 3)];
        Configure::write('debug', $debug);
        if ($fragment) {
            $this->configRequest(['headers' => [
                'X-Sten-Response-Mode' => 'fragment',
                'X-Requested-With' => 'XMLHttpRequest',
            ]]);
        }

        if ($method === 'GET') {
            $this->get($url);
        } else {
            $this->enableCsrfToken();
            $this->enableSecurityToken();
            $this->patch($url, ['value' => 'Concealed draft value', 'lock_version' => 1]);
        }

        $this->assertResponseCode(404);
        $this->assertSame($before, [1 => $this->rawRow('form_representations', 1), 3 => $this->rawRow('form_representations', 3)]);
        $body = (string)$this->_response->getBody();
        if ($fragment) {
            $this->assertContentType('application/json');
            $this->assertSame([
                'success' => false,
                'kind' => 'not_found',
                'message' => 'This item is unavailable.',
                'errors' => [],
                'fragments' => [],
            ], json_decode($body, true));

            return;
        }

        $this->assertContentType('text/html');
        $this->assertStringContainsString('This item is unavailable.', $body);
        foreach (['form_representations', 'RecordNotFound', 'Concealed draft value', '<form action="/language-dictionary/forms/'] as $leak) {
            $this->assertStringNotContainsString($leak, $body, $leak);
        }
        foreach ([1, 3] as $id) {
            $this->assertStringNotContainsString((string)$before[$id]['value'], $body);
        }
    }

    #[DataProvider('responseModes')]
    public function testMissingCsrfTokenIsATerminal403WithoutMutation(bool $fragment): void
    {
        $this->enableSecurityToken();
        Configure::write('debug', false);
        $before = $this->rawRow('form_representations', 1);
        if ($fragment) {
            $this->configRequest(['headers' => [
                'X-Sten-Response-Mode' => 'fragment',
                'X-Requested-With' => 'XMLHttpRequest',
            ]]);
        }

        $this->patch('/language-dictionary/forms/1/representations/1', ['value' => 'No CSRF draft', 'lock_version' => 1]);

        $this->assertResponseCode(403);
        $this->assertSame($before, $this->rawRow('form_representations', 1));
        $this->assertStringNotContainsString('No CSRF draft', (string)$this->_response->getBody());
    }

    /**
     * @return array<string, array{0: string|null, 1: string|null, 2: string}>
     */
    public static function recognizedResponseModeSelectors(): array
    {
        return [
            'none' => [null, null, 'plain'],
            'query fragment' => ['fragment', null, 'fragment'],
            'header fragment' => [null, 'fragment', 'fragment'],
            'query plain' => ['plain', null, 'plain'],
            'header plain' => [null, 'plain', 'plain'],
            'matching fragment' => ['fragment', 'fragment', 'fragment'],
            'matching plain, mixed case' => ['plain', 'PLAIN', 'plain'],
            'query fragment, mixed case' => ['FRAGMENT', null, 'fragment'],
            'legacy alias in query' => ['fragment-json', null, 'fragment'],
            'legacy alias in header' => [null, 'fragment-json', 'fragment'],
            'legacy alias matching fragment' => ['fragment-json', 'Fragment', 'fragment'],
        ];
    }

    #[DataProvider('recognizedResponseModeSelectors')]
    public function testRecognizedResponseModeSelectorsChooseTheMode(?string $query, ?string $header, string $expected): void
    {
        $this->get($this->modeUrl('/language-dictionary/forms/1/representations/1/edit', $query, $header));

        $this->assertResponseOk();
        $body = (string)$this->_response->getBody();
        $this->assertStringContainsString('action="/language-dictionary/forms/1/representations/1"', $body);
        if ($expected === 'fragment') {
            $this->assertStringNotContainsString('<html', $body);
        } else {
            $this->assertStringContainsString('<html', $body);
        }
    }

    /**
     * @return array<string, array{0: string|null, 1: string|null, 2: string}>
     */
    public static function rejectedResponseModeSelectors(): array
    {
        $cases = [];
        foreach (
            [
                'conflicting fragment/plain' => ['fragment', 'plain'],
                'conflicting plain/fragment' => ['plain', 'fragment'],
                'conflicting alias/plain' => ['fragment-json', 'plain'],
                'unsupported query' => ['json', null],
                'unsupported header' => [null, 'html'],
                'unsupported matching' => ['xml', 'xml'],
            ] as $label => [$query, $header]
        ) {
            foreach (['GET missing record', 'PATCH'] as $request) {
                $cases["$label, $request"] = [$query, $header, $request];
            }
        }

        return $cases;
    }

    #[DataProvider('rejectedResponseModeSelectors')]
    public function testConflictingOrUnsupportedResponseModeIsRejectedBeforeLookupOrWrite(
        ?string $query,
        ?string $header,
        string $request,
    ): void {
        $before = $this->rawRow('form_representations', 1);

        if ($request === 'PATCH') {
            $this->enableCsrfToken();
            $this->enableSecurityToken();
            $this->patch(
                $this->modeUrl('/language-dictionary/forms/1/representations/1', $query, $header),
                ['value' => 'Rejected mode draft', 'lock_version' => 1],
            );
        } else {
            $this->get($this->modeUrl('/language-dictionary/forms/1/representations/999999/edit', $query, $header));
        }

        $this->assertResponseCode(400);
        $this->assertContentType('application/json');
        $this->assertSame(
            '{"success":false,"kind":"bad_request","message":"Unsupported or conflicting response mode.","errors":{},"fragments":[]}',
            (string)$this->_response->getBody(),
        );
        $this->assertSame($before, $this->rawRow('form_representations', 1));
    }

    public function testIntegrityFailureIsDecidedBeforeResponseModeResolution(): void
    {
        $before = $this->rawRow('form_representations', 1);
        $this->enableCsrfToken();

        $this->patch('/language-dictionary/forms/1/representations/1?response_mode=xml', [
            'value' => 'Unprotected draft',
            'lock_version' => 1,
        ]);

        $this->assertResponseCode(400);
        $body = (string)$this->_response->getBody();
        $this->assertStringContainsString('This form has expired or was changed. Reload it and try again.', $body);
        $this->assertStringNotContainsString('bad_request', $body);
        $this->assertStringNotContainsString('Unprotected draft', $body);
        $this->assertSame($before, $this->rawRow('form_representations', 1));
    }

    #[DataProvider('responseModes')]
    public function testRedisplayedDraftMarkupIsEscaped(bool $fragment): void
    {
        $draft = '<img src=x onerror="alert(1)"><script>alert(2)</script>&amp;';
        $before = $this->rawRow('form_representations', 1);
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->patch(
            '/language-dictionary/forms/1/representations/1' . ($fragment ? '?response_mode=fragment' : ''),
            ['value' => $draft, 'lock_version' => 0],
        );

        $this->assertResponseCode(409);
        $html = (string)$this->_response->getBody();
        if ($fragment) {
            $payload = json_decode($html, true);
            $this->assertIsArray($payload);
            $html = (string)($payload['fragments'][0]['html'] ?? '');
        }
        $this->assertStringNotContainsString('<img src=x', $html);
        $this->assertStringNotContainsString('<script>alert(2)', $html);
        $values = [];
        foreach ($this->xpathForUtf8Html($html)->query('//*[@name="value"]') ?: [] as $node) {
            $this->assertInstanceOf(DOMElement::class, $node);
            $values[] = $node->tagName === 'textarea' ? $node->textContent : $node->getAttribute('value');
        }
        $this->assertSame($fragment ? [$draft] : [$draft, $draft], $values);
        $this->assertSame($before, $this->rawRow('form_representations', 1));
    }

    /**
     * UX-S02 T14: the composed value field keeps the original control's attributes and links its label and help.
     */
    public function testValueFieldComposesLabelAndHelpWithOriginalControlAttributes(): void
    {
        $this->get('/language-dictionary/forms/1/representations/1/edit?response_mode=fragment');

        $this->assertResponseOk();
        $page = $this->xpathForUtf8Html((string)$this->_response->getBody());
        $input = $this->assertValueFieldRelationships($page, 'representation-value', null);
        $this->assertSame('text', $input->getAttribute('type'));
        $this->assertSame('value', $input->getAttribute('name'));
        $this->assertSame('258', $input->getAttribute('maxlength'));
        $this->assertFalse($input->hasAttribute('required'));
        $this->assertFalse($input->hasAttribute('aria-required'));
        $stored = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations')->get(1);
        $this->assertSame((string)$stored->display_value, $input->getAttribute('value'));
        $this->assertNoDuplicateElementIds($page);
    }

    /**
     * UX-S02 T14: after a 422 the value control is invalid and references both its error and its help.
     */
    public function testValueFieldInvalidStateReferencesErrorAndHelp(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->patch('/language-dictionary/forms/1/representations/1?response_mode=fragment', [
            'value' => " \u{00A0}",
            'is_preferred' => '0',
            'lock_version' => 1,
        ]);

        $this->assertResponseCode(422);
        $payload = json_decode((string)$this->_response->getBody(), true);
        $this->assertIsArray($payload);
        $errorText = (string)array_values((array)$payload['errors']['value'])[0];
        $fragment = $this->xpathForUtf8Html((string)($payload['fragments'][0]['html'] ?? ''));
        $input = $this->assertValueFieldRelationships($fragment, 'representation-value', $errorText);
        $this->assertSame(" \u{00A0}", $input->getAttribute('value'));
        $this->assertSame(0, $fragment->query('//*[@id="value-error"]')->length);
        $this->assertNoDuplicateElementIds($fragment);
    }

    /**
     * UX-S02 T14: an issued form registers the composed field exactly like FormHelper did, accepts Unicode edits
     * and still rejects a submission that drops the protected field.
     */
    public function testIssuedValueFieldKeepsFormProtectionRegistrationAndUnicode(): void
    {
        Configure::write('debug', true);
        $this->enableCsrfToken();
        $issued = $this->issuedRepresentationForm();

        $debug = json_decode(urldecode((string)$issued['_Token']['debug']), true);
        $this->assertIsArray($debug);
        [, $fields, $unlocked] = $debug;
        $secured = [];
        $valueUnlocked = [];
        foreach ((array)$fields as $key => $field) {
            $secured[] = is_int($key) ? (string)$field : (string)$key;
            if (is_int($key)) {
                $valueUnlocked[] = (string)$field;
            }
        }
        sort($secured);
        $this->assertSame([
            'is_preferred',
            'language_id',
            'language_variety_id',
            'lock_version',
            'orthography_id',
            'representation_type_id',
            'value',
        ], $secured);
        $this->assertContains('value', $valueUnlocked, 'The value is secured by name, not locked to its issued value.');
        $this->assertNotContains('value', (array)$unlocked);

        $submitted = "sx\u{02B7}\u{0259}\u{0294}e\u{0301}m\u{0313} \u{0101}";
        $this->configRequest(['headers' => ['X-Sten-Response-Mode' => 'fragment']]);
        $this->post('/language-dictionary/forms/1/representations/1', ['value' => $submitted] + $issued);
        $this->assertResponseCode(200);
        $this->assertSame($submitted, $this->rawRow('form_representations', 1)['representation']);

        $this->get('/language-dictionary/forms/1/representations/1/edit?response_mode=fragment');
        $this->assertResponseOk();
        $this->assertSame(
            $submitted,
            (string)$this->xpathForUtf8Html((string)$this->_response->getBody())
                ->evaluate('string(//*[@id="representation-value"]/@value)'),
        );

        $tampered = $this->issuedRepresentationForm();
        unset($tampered['value']);
        $before = $this->rawRow('form_representations', 1);
        $this->post('/language-dictionary/forms/1/representations/1', $tampered);
        $this->assertResponseCode(400);
        $this->assertSame($before, $this->rawRow('form_representations', 1));
    }

    /**
     * UX-S02 T14: two value instances on the plain conflict page keep their own label, help and IDs.
     */
    public function testPlainConflictValueInstancesKeepOwnRelationships(): void
    {
        $this->enableCsrfToken();
        $first = $this->issuedRepresentationForm();
        $second = $this->issuedRepresentationForm();
        $this->post('/language-dictionary/forms/1/representations/1', ['value' => 'First editor value'] + $first);
        $this->post('/language-dictionary/forms/1/representations/1', ['value' => "Draft \u{0294}a\u{0301}"] + $second);

        $this->assertResponseCode(409);
        $page = $this->xpathForUtf8Html((string)$this->_response->getBody());
        foreach (['representation-value', 'representation-reapply-value'] as $id) {
            $input = $this->assertValueFieldRelationships($page, $id, null);
            $this->assertSame('value', $input->getAttribute('name'));
            $this->assertSame("Draft \u{0294}a\u{0301}", $input->getAttribute('value'));
        }
        $this->assertNoDuplicateElementIds($page);
    }

    private function assertValueFieldRelationships(DOMXPath $page, string $id, ?string $error): DOMElement
    {
        $inputs = $page->query('//input[@id="' . $id . '"]');
        $this->assertSame(1, $inputs->length, $id);
        $input = $inputs->item(0);
        assert($input instanceof DOMElement);

        $labels = $page->query('//label[@for="' . $id . '"]');
        $this->assertSame(1, $labels->length, $id . ' label');
        $this->assertSame('Value', trim((string)$labels->item(0)?->textContent));

        $help = $page->query('//*[@id="' . $id . '-help"]');
        $this->assertSame(1, $help->length, $id . ' help');
        $helpNode = $help->item(0);
        assert($helpNode instanceof DOMElement);
        $this->assertContains('form-text', explode(' ', $helpNode->getAttribute('class')));
        $this->assertSame(self::VALUE_HELP, trim($helpNode->textContent));

        $classes = explode(' ', $input->getAttribute('class'));
        $this->assertContains('form-control', $classes);
        $describedBy = preg_split('/\s+/', trim($input->getAttribute('aria-describedby'))) ?: [];
        if ($error === null) {
            $this->assertSame([$id . '-help'], $describedBy);
            $this->assertFalse($input->hasAttribute('aria-invalid'));
            $this->assertNotContains('is-invalid', $classes);
            $this->assertSame(0, $page->query('//*[@id="' . $id . '-error"]')->length);

            return $input;
        }

        $this->assertSame([$id . '-error', $id . '-help'], $describedBy);
        $this->assertSame('true', $input->getAttribute('aria-invalid'));
        $this->assertContains('is-invalid', $classes);
        $errors = $page->query('//*[@id="' . $id . '-error"]');
        $this->assertSame(1, $errors->length, $id . ' error');
        $errorNode = $errors->item(0);
        assert($errorNode instanceof DOMElement);
        $this->assertContains('invalid-feedback', explode(' ', $errorNode->getAttribute('class')));
        $this->assertSame($error, trim($errorNode->textContent));
        $this->assertTrue($errorNode->parentNode?->isSameNode($input->parentNode) ?? false);

        return $input;
    }

    private function modeUrl(string $path, ?string $query, ?string $header): string
    {
        if ($header !== null) {
            $this->configRequest(['headers' => ['X-Sten-Response-Mode' => $header]]);
        }

        return $query === null ? $path : $path . '?response_mode=' . rawurlencode($query);
    }

    public function testResubmittingConflictRedisplayConflictsAgain(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();
        $representations = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations');
        $before = $representations->get(1);

        $this->patch('/language-dictionary/forms/1/representations/1?response_mode=fragment', [
            'value' => 'Stale overwrite attempt',
            'lock_version' => 0,
        ]);
        $this->assertResponseCode(409);
        $payload = json_decode((string)$this->_response->getBody(), true);
        $fragmentXPath = $this->xpathForHtml((string)($payload['fragments'][0]['html'] ?? ''));
        $redisplayedVersion = (string)$fragmentXPath->evaluate('string(//input[@name="lock_version"]/@value)');

        $this->patch('/language-dictionary/forms/1/representations/1?response_mode=fragment', [
            'value' => 'Stale overwrite attempt',
            'lock_version' => $redisplayedVersion,
        ]);

        $this->assertResponseCode(409);
        $stored = $representations->get(1);
        $this->assertSame($before->representation, $stored->representation);
        $this->assertSame((int)$before->lock_version, (int)$stored->lock_version);
    }

    public function testValidationRedisplayIgnoresNonEditablePayloadKeys(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->patch('/language-dictionary/forms/1/representations/1?response_mode=fragment', [
            'id' => 2,
            'form_id' => 2,
            'value' => '',
            'lock_version' => 1,
        ]);

        $this->assertResponseCode(422);
        $payload = json_decode((string)$this->_response->getBody(), true);
        $fragmentXPath = $this->xpathForHtml((string)($payload['fragments'][0]['html'] ?? ''));
        $action = (string)$fragmentXPath->evaluate('string(//form/@action)');
        $this->assertStringEndsWith('/language-dictionary/forms/1/representations/1', $action);
        $this->assertSame(1, $fragmentXPath->query('//form[@id="representation-form-1"]')->length);
        $this->assertSame('1', (string)$fragmentXPath->evaluate('string(//input[@name="lock_version"]/@value)'));
    }

    public function testRepresentationPatchWithoutLockVersionIsRejected(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();
        $representations = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations');
        $before = $representations->get(1);

        $this->patch('/language-dictionary/forms/1/representations/1?response_mode=fragment', [
            'value' => 'Versionless overwrite',
        ]);

        $this->assertResponseCode(422);
        $payload = json_decode((string)$this->_response->getBody(), true);
        $this->assertSame('validation', (string)($payload['kind'] ?? ''));
        $this->assertNotSame('This record was changed by another editor.', (string)($payload['message'] ?? ''));
        $this->assertSame(
            ['This form is missing its record version. Reload and try again.'],
            $payload['errors']['lock_version'] ?? null,
        );
        $stored = $representations->get(1);
        $this->assertSame($before->representation, $stored->representation);
        $this->assertSame((int)$before->lock_version, (int)$stored->lock_version);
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

    private function xpathForHtml(string $html): DOMXPath
    {
        $document = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML($html);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return new DOMXPath($document);
    }

    /**
     * Fields exactly as a browser would submit the issued contextual form.
     *
     * @return array<string, mixed>
     */
    private function issuedRepresentationForm(): array
    {
        // Like a browser, keep one CSRF cookie across the issuing GET and the later submit.
        if (!isset($this->_cookie['csrfToken'])) {
            $this->cookie('csrfToken', (new CsrfProtectionMiddleware())->createToken());
        }
        $this->get('/language-dictionary/forms/1/representations/1/edit?response_mode=fragment');
        $this->assertResponseOk();

        return $this->formFields($this->xpath(), '//form');
    }

    /**
     * @return array<string, mixed>
     */
    private function formFields(DOMXPath $form, string $selector): array
    {
        $pairs = [];
        $fields = $selector . '//input[@name] | ' . $selector . '//select[@name] | '
            . $selector . '//textarea[@name]';
        foreach ($form->query($fields) as $node) {
            assert($node instanceof DOMElement);
            $name = $node->getAttribute('name');
            $type = strtolower($node->getAttribute('type'));
            if ($node->tagName === 'select') {
                $selected = $form->query('.//option[@selected]', $node);
                $value = $selected->length > 0 && $selected->item(0) instanceof DOMElement
                    ? $selected->item(0)->getAttribute('value')
                    : '';
            } elseif ($node->tagName === 'textarea') {
                $value = $node->textContent;
            } elseif (in_array($type, ['checkbox', 'radio'], true) && !$node->hasAttribute('checked')) {
                continue;
            } else {
                $value = $node->getAttribute('value');
            }
            $pairs[] = rawurlencode($name) . '=' . rawurlencode($value);
        }
        parse_str(implode('&', $pairs), $data);
        $this->assertArrayHasKey('_Token', $data);
        $this->_request = [];

        return $data;
    }

    /**
     * Raw stored values; ORM reads shift datetimes after a request changes the default timezone.
     *
     * @return array<string, mixed>
     */
    private function rawRow(string $table, int $id): array
    {
        $row = ConnectionManager::get('test')
            ->execute('SELECT * FROM ' . $table . ' WHERE id = ?', [$id])
            ->fetch('assoc');
        $this->assertIsArray($row);

        return $row;
    }

    private function xpathForUtf8Html(string $html): DOMXPath
    {
        return $this->xpathForHtml('<?xml encoding="UTF-8">' . $html);
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function assertFragmentEnvelopeHasRequiredFields(array $payload): void
    {
        foreach (['success', 'kind', 'message', 'resource', 'fragments', 'state', 'errors', 'warnings'] as $field) {
            $this->assertArrayHasKey($field, $payload);
        }
    }

    /**
     * @param array<string, mixed> $fragment
     */
    private function assertFragmentHasRequiredFields(array $fragment): void
    {
        foreach (['key', 'target', 'mode', 'html'] as $field) {
            $this->assertArrayHasKey($field, $fragment);
        }
    }

    private function assertNoDuplicateElementIds(DOMXPath $xpath): void
    {
        $nodes = $xpath->query('//*[@id]');
        $this->assertNotFalse($nodes);

        $counts = [];
        foreach ($nodes as $node) {
            $id = (string)$node->attributes?->getNamedItem('id')?->nodeValue;
            if ($id === '') {
                continue;
            }
            $counts[$id] = ($counts[$id] ?? 0) + 1;
        }

        $duplicates = [];
        foreach ($counts as $id => $count) {
            if ($count > 1) {
                $duplicates[] = $id;
            }
        }

        $this->assertSame([], $duplicates, 'Duplicate IDs found: ' . implode(', ', $duplicates));
    }
}
