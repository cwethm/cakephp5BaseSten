<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Controller;

use Cake\Datasource\ConnectionManager;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use DOMDocument;
use DOMXPath;
use PHPUnit\Framework\Attributes\DataProvider;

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
