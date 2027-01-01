<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Controller;

use Cake\Datasource\ConnectionManager;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use DOMDocument;
use DOMElement;
use DOMXPath;
use LanguageDictionary\Service\FormRepresentationService;

/**
 * UX-S03 T15: the lexical entry collection supports GET search, one language filter and real pagination,
 * all restorable from the URL, with "no records" distinct from "no matches".
 */
class LexicalEntriesCollectionControllerTest extends TestCase
{
    use IntegrationTestTrait;

    private const INDEX = '/language-dictionary/lexical-entries';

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

        // The entry view page contains Dictionaries, which has no fixture.
        $connection->execute(
            'CREATE TABLE IF NOT EXISTS dictionaries (' .
            'id INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY, ' .
            'name VARCHAR(255) NULL' .
            ')',
        );
        $connection->execute(
            'CREATE TABLE IF NOT EXISTS dictionaries_lexical_entries (' .
            'id INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY, ' .
            'dictionary_id INTEGER NOT NULL, ' .
            'lexical_entry_id INTEGER NOT NULL' .
            ')',
        );
    }

    public function testIndexRendersPlainGetSearchFormWithLanguageFilter(): void
    {
        $this->get(self::INDEX);

        $this->assertResponseOk();
        $xpath = $this->xpath();
        $form = $this->single($xpath, '//form[@role="search"]');
        $this->assertSame('get', strtolower($form->getAttribute('method')));
        $this->assertSame(self::INDEX, $form->getAttribute('action'));
        $this->assertNotSame('', $form->getAttribute('aria-label'));
        $this->assertSame(0, $xpath->query('.//input[@type="hidden"]', $form)->length, 'GET search carries no tokens.');

        $search = $this->single($xpath, './/input[@name="q"]', $form);
        $this->assertSame('search', $search->getAttribute('type'));
        $this->assertSame('', $search->getAttribute('value'));
        $this->assertSame('Search headwords', $this->labelFor($xpath, $search));

        $language = $this->single($xpath, './/select[@name="language_id"]', $form);
        $this->assertSame('Language', $this->labelFor($xpath, $language));
        $options = [];
        foreach ($xpath->query('./option', $language) as $option) {
            $options[$option->getAttribute('value')] = trim($option->textContent);
        }
        $this->assertSame(['' => 'All languages', '3' => 'Arabic', '2' => 'English', '1' => 'Secwepemctsin'], $options);
        $this->assertSame(0, $xpath->query('./option[@selected]', $language)->length - $xpath->query('./option[@value=""][@selected]', $language)->length);
        $this->assertSame(1, $xpath->query('.//button[@type="submit"]', $form)->length);

        $this->assertSame(['Headword One Canonical', 'Headword Two'], $this->headwords($xpath));
        $this->assertSame(0, $xpath->query('//*[@data-sten-collection-token]')->length, 'No filter, no tokens.');
        $this->assertSame('2 entries.', $this->statusText($xpath));
    }

    public function testCanonicalRepresentationEditUpdatesListSearchAndSort(): void
    {
        $this->assertTrue((new FormRepresentationService())->update(1, 1, [
            'value' => 'Zèta canonical',
            'lock_version' => 1,
        ])->isSuccess());
        $this->assertTrue((new FormRepresentationService())->update(1, 2, [
            'value' => 'Alternate pronunciation',
            'lock_version' => 1,
        ])->isSuccess());

        $this->get(self::INDEX . '?sort=name&direction=asc');
        $this->assertResponseOk();
        $this->assertSame(['Headword Two', 'Zèta canonical'], $this->headwords($this->xpath()));

        $this->get(self::INDEX . '?q=' . rawurlencode('Zèta'));
        $this->assertResponseOk();
        $this->assertSame(['Zèta canonical'], $this->headwords($this->xpath()));

        $this->get(self::INDEX . '?q=pronunciation');
        $this->assertResponseOk();
        $this->assertSame([], $this->headwords($this->xpath()));
    }

    public function testEntryFormsShowEditedWrittenRepresentationOnViewAndEdit(): void
    {
        $this->assertTrue((new FormRepresentationService())->update(2, 3, [
            'value' => 'Updated inflected spelling',
            'lock_version' => 1,
        ])->isSuccess());

        $this->get(self::INDEX . '/2');
        $this->assertResponseOk();
        $form = $this->single($this->xpath(), '//div[contains(@class, "lexical-entries")]/ul/li');
        $this->assertStringContainsString('Updated inflected spelling', $form->textContent);
        $this->assertStringNotContainsString('Headword Two NonCanonical', $form->textContent);

        $this->get(self::INDEX . '/2/edit');
        $this->assertResponseOk();
        $form = $this->single($this->xpath(), '//*[@id="forms"]/following-sibling::table[1]/tbody/tr/td[1]');
        $this->assertSame('Updated inflected spelling', trim($form->textContent));
    }

    public function testSearchMatchesEitherHeadwordColumnAndRestoresFromUrl(): void
    {
        $this->insertEntries([['name' => 'Legacy Kettle', 'display_headword' => null, 'language_id' => 2]]);

        $this->get(self::INDEX . '?q=' . rawurlencode('  headword TWO '));
        $xpath = $this->xpath();
        $this->assertSame(['Headword Two'], $this->headwords($xpath));
        $this->assertSame('headword TWO', $this->single($xpath, '//input[@name="q"]')->getAttribute('value'));
        $this->assertSame('1 entry matches your search.', $this->statusText($xpath));

        $this->get(self::INDEX . '?q=kettle');
        $this->assertSame(['Legacy Kettle'], $this->headwords($this->xpath()));

        // Wildcards are literal: "%" must not match everything.
        $this->get(self::INDEX . '?q=' . rawurlencode('%'));
        $this->assertSame([], $this->headwords($this->xpath()));
        $this->get(self::INDEX . '?q=' . rawurlencode('Headword_One'));
        $this->assertSame([], $this->headwords($this->xpath()));
    }

    public function testLanguageFilterAndTokensRemoveOnlyTheirOwnValue(): void
    {
        $this->insertEntries([['display_headword' => 'Headword English', 'language_id' => 2]]);

        $this->get(self::INDEX . '?q=Headword&language_id=1');
        $xpath = $this->xpath();
        $this->assertSame(['Headword One Canonical', 'Headword Two'], $this->headwords($xpath));
        $selected = $xpath->query('//select[@name="language_id"]/option[@selected]');
        $this->assertSame(1, $selected->length);
        $this->assertSame('1', $selected->item(0)?->getAttribute('value'));

        $tokens = $this->tokens($xpath);
        $this->assertSame([
            'Remove search: Headword' => self::INDEX . '?language_id=1',
            'Remove language: Secwepemctsin' => self::INDEX . '?q=Headword',
        ], $tokens);
        $clear = $this->single($xpath, '//*[@data-sten-collection-results]//a[normalize-space()="Clear all"]');
        $this->assertSame(self::INDEX, $clear->getAttribute('href'));

        $this->get(self::INDEX . '?language_id=2');
        $this->assertSame(['Headword English'], $this->headwords($this->xpath()));
    }

    public function testUnknownOrInvalidLanguageIsIgnored(): void
    {
        foreach (['999', 'abc', '0', '-1'] as $value) {
            $this->get(self::INDEX . '?language_id=' . $value);
            $this->assertResponseOk();
            $xpath = $this->xpath();
            $this->assertSame(['Headword One Canonical', 'Headword Two'], $this->headwords($xpath), $value);
            $this->assertSame([], $this->tokens($xpath), $value);
        }
    }

    public function testPaginationLinksKeepSearchAndFilterAndPagesRestore(): void
    {
        $rows = [];
        for ($i = 1; $i <= 25; $i++) {
            $rows[] = ['display_headword' => sprintf('Pager %02d', $i), 'language_id' => 3];
        }
        $this->insertEntries($rows);

        $this->get(self::INDEX . '?q=Pager&language_id=3');
        $xpath = $this->xpath();
        $this->assertCount(20, $this->headwords($xpath));
        $this->assertSame('25 entries match your search.', $this->statusText($xpath));
        $next = $this->single($xpath, '//*[@data-sten-collection-results]//ul[contains(@class,"pagination")]//a[@rel="next"]');
        parse_str((string)parse_url($next->getAttribute('href'), PHP_URL_QUERY), $query);
        ksort($query);
        $this->assertSame(['language_id' => '3', 'page' => '2', 'q' => 'Pager'], $query);

        $this->get($next->getAttribute('href'));
        $xpath = $this->xpath();
        $this->assertCount(5, $this->headwords($xpath));
        $this->assertSame('Pager', $this->single($xpath, '//input[@name="q"]')->getAttribute('value'));
        $this->assertSame('3', $xpath->query('//select[@name="language_id"]/option[@selected]')->item(0)?->getAttribute('value'));
        foreach (array_values($this->tokens($xpath)) as $href) {
            $this->assertStringNotContainsString('page=', $href, 'Removing a filter restarts at page 1.');
        }
    }

    public function testEditCancelAndViewListLinkReturnToTheLastListedPage(): void
    {
        $this->get('/language-dictionary/lexical-entries/1/edit');
        $this->assertResponseOk();
        $this->assertSame(self::INDEX, $this->linkHref('Cancel'));
        $this->get('/language-dictionary/lexical-entries/view/1');
        $this->assertResponseOk();
        $this->assertSame(self::INDEX, $this->linkHref('List Entries'));

        $rows = [];
        for ($i = 1; $i <= 25; $i++) {
            $rows[] = ['display_headword' => sprintf('Pager %02d', $i), 'language_id' => 3];
        }
        $this->insertEntries($rows);

        $this->get(self::INDEX . '?q=Pager&language_id=3&page=2&sort=id&direction=desc&bogus=1');
        $this->assertResponseOk();
        // Reading the closed CLI test session object would reset it, so carry $_SESSION over directly.
        $this->assertSession('Pager', 'LanguageDictionary.LexicalEntries.listQuery.q');
        $this->session(['LanguageDictionary' => $_SESSION['LanguageDictionary']]);

        $this->get('/language-dictionary/lexical-entries/1/edit');
        $this->assertResponseOk();
        $href = $this->linkHref('Cancel');
        $this->assertSame(self::INDEX, parse_url($href, PHP_URL_PATH));
        parse_str((string)parse_url($href, PHP_URL_QUERY), $query);
        ksort($query);
        $this->assertSame(
            ['direction' => 'desc', 'language_id' => '3', 'page' => '2', 'q' => 'Pager', 'sort' => 'id'],
            $query,
        );

        $this->get('/language-dictionary/lexical-entries/view/1');
        $this->assertResponseOk();
        $this->assertSame($href, $this->linkHref('List Entries'));

        $this->get($href);
        $this->assertResponseOk();
        $this->assertCount(5, $this->headwords($this->xpath()));
    }

    public function testDeleteReturnsToTheListedPageOrItsLastRemainingPage(): void
    {
        $rows = [];
        for ($i = 1; $i <= 22; $i++) {
            $rows[] = ['display_headword' => sprintf('Pager %02d', $i), 'language_id' => 3];
        }
        $this->insertEntries($rows);
        $ids = ConnectionManager::get('test')
            ->execute("SELECT id FROM lexical_entries WHERE display_headword LIKE 'Pager %' ORDER BY id")
            ->fetchAll('assoc');

        $this->get(self::INDEX . '?q=Pager&language_id=3&page=2');
        $this->assertCount(2, $this->headwords($this->xpath()));
        $this->session(['LanguageDictionary' => $_SESSION['LanguageDictionary']]);
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->post('/language-dictionary/lexical-entries/delete/' . $ids[0]['id']);
        $this->assertRedirect(['plugin' => 'LanguageDictionary', 'controller' => 'LexicalEntries', 'action' => 'index',
            '?' => ['q' => 'Pager', 'language_id' => 3, 'page' => '2']]);

        $this->session(['LanguageDictionary' => $_SESSION['LanguageDictionary']]);
        $this->post('/language-dictionary/lexical-entries/delete/' . $ids[1]['id']);
        $this->assertRedirect(['plugin' => 'LanguageDictionary', 'controller' => 'LexicalEntries', 'action' => 'index',
            '?' => ['q' => 'Pager', 'language_id' => 3]]);
    }

    public function testEditAndViewListLinksClampAPageThatNoLongerExists(): void
    {
        $rows = [];
        for ($i = 1; $i <= 22; $i++) {
            $rows[] = ['display_headword' => sprintf('Pager %02d', $i), 'language_id' => 3];
        }
        $this->insertEntries($rows);

        $this->get(self::INDEX . '?q=Pager&language_id=3&page=2');
        $this->assertCount(2, $this->headwords($this->xpath()));
        $this->session(['LanguageDictionary' => $_SESSION['LanguageDictionary']]);

        // Another user removes the entries that made up page 2.
        ConnectionManager::get('test')->execute(
            "DELETE FROM lexical_entries WHERE display_headword IN ('Pager 21', 'Pager 22')",
        );

        $this->get('/language-dictionary/lexical-entries/1/edit');
        $this->assertResponseOk();
        $this->assertSame(self::INDEX . '?q=Pager&language_id=3', $this->linkHref('Cancel'));
        $this->get('/language-dictionary/lexical-entries/view/1');
        $this->assertResponseOk();
        $this->assertSame(self::INDEX . '?q=Pager&language_id=3', $this->linkHref('List Entries'));
    }

    public function testNoMatchesOffersClearingAndDiffersFromNoRecords(): void
    {
        $this->get(self::INDEX . '?q=zzz-none');
        $xpath = $this->xpath();
        $this->assertSame([], $this->headwords($xpath));
        $this->assertSame(0, $xpath->query('//*[@data-sten-collection-results]//table')->length);
        $this->assertSame('No entries match your search.', $this->statusText($xpath));
        $clear = $this->single($xpath, '//*[@data-sten-collection-results]//a[normalize-space()="Clear search and filters"]');
        $this->assertSame(self::INDEX, $clear->getAttribute('href'));
        $this->assertSame(0, $xpath->query('//*[@data-sten-collection-results]//a[normalize-space()="Create the first lexical entry"]')->length);

        /** @var \Cake\Database\Connection $connection */
        $connection = ConnectionManager::get('test');
        $connection->execute('SET FOREIGN_KEY_CHECKS=0');
        $connection->execute('DELETE FROM lexical_entries');
        $connection->execute('SET FOREIGN_KEY_CHECKS=1');

        $this->get(self::INDEX);
        $xpath = $this->xpath();
        $this->assertSame('No lexical entries yet.', $this->statusText($xpath));
        $this->assertSame(0, $xpath->query('//*[@data-sten-collection-results]//table')->length);
        $this->assertSame(0, $xpath->query('//a[normalize-space()="Clear search and filters"]')->length);
        $create = $this->single($xpath, '//*[@data-sten-collection-results]//a[normalize-space()="Create the first lexical entry"]');
        $this->assertSame(self::INDEX . '/add', $create->getAttribute('href'));
    }

    public function testStatusSitsOutsideTheReplaceableResultsRegion(): void
    {
        $this->get(self::INDEX);
        $xpath = $this->xpath();
        $component = $this->single($xpath, '//*[@data-sten-collection="lexical-entries"]');
        $status = $this->single($xpath, './/*[@data-sten-collection-status]', $component);
        $this->assertSame('status', $status->getAttribute('role'));
        $results = $this->single($xpath, './/*[@data-sten-collection-results]', $component);
        $this->assertSame(0, $xpath->query('.//*[@data-sten-collection-status]', $results)->length);
        $this->assertSame(1, $xpath->query('.//form[@data-sten-collection-form]', $component)->length);
        $this->assertSame(1, $xpath->query('.//ul[contains(@class,"pagination")]', $results)->length);
        $this->assertSame(0, $xpath->query('.//li[contains(@class,"disabled")]//a', $results)->length, 'Disabled prev/next are not links.');
        $this->assertSame(['< previous', 'next >'], array_map(
            static fn($node): string => trim($node->textContent),
            iterator_to_array($xpath->query('.//li[contains(@class,"disabled")]', $results)),
        ));
    }

    public function testOtherIndexesRenderDisabledPrevNextAsText(): void
    {
        $this->get('/language-dictionary/languages');
        $this->assertResponseOk();
        $xpath = $this->xpath();
        $this->assertSame(0, $xpath->query('//ul[contains(@class,"pagination")]//li[contains(@class,"disabled")]//a')->length);
        $this->assertSame(['< previous', 'next >'], array_map(
            static fn($node): string => trim($node->textContent),
            iterator_to_array($xpath->query('//ul[contains(@class,"pagination")]//li[contains(@class,"disabled")]')),
        ));
    }

    /**
     * @param list<array<string, mixed>> $rows
     */
    private function insertEntries(array $rows): void
    {
        /** @var \Cake\Database\Connection $connection */
        $connection = ConnectionManager::get('test');
        foreach ($rows as $row) {
            $connection->insert('lexical_entries', $row + [
                'entry_type_id' => 1,
                'workflow_status_id' => 1,
                'visibility_status_id' => 1,
                'lock_version' => 1,
                'created' => '2026-01-02 00:00:00',
                'modified' => '2026-01-02 00:00:00',
            ]);
        }
    }

    private function xpath(): DOMXPath
    {
        $document = new DOMDocument();
        libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8">' . (string)$this->_response->getBody());
        libxml_clear_errors();

        return new DOMXPath($document);
    }

    private function single(DOMXPath $xpath, string $expression, ?DOMElement $context = null): DOMElement
    {
        $nodes = $xpath->query($expression, $context);
        $this->assertSame(1, $nodes->length, $expression);
        $node = $nodes->item(0);
        $this->assertInstanceOf(DOMElement::class, $node);

        return $node;
    }

    private function labelFor(DOMXPath $xpath, DOMElement $control): string
    {
        $id = $control->getAttribute('id');
        $this->assertNotSame('', $id);

        return trim($this->single($xpath, sprintf('//label[@for="%s"]', $id))->textContent);
    }

    /**
     * @return list<string>
     */
    private function headwords(DOMXPath $xpath): array
    {
        $headwords = [];
        foreach ($xpath->query('//*[@data-sten-collection-results]//table/tbody/tr/td[2]') as $cell) {
            $headwords[] = trim($cell->textContent);
        }

        return $headwords;
    }

    /**
     * @return array<string, string> accessible name => href
     */
    private function tokens(DOMXPath $xpath): array
    {
        $tokens = [];
        foreach ($xpath->query('//*[@data-sten-collection-results]//a[@data-sten-collection-token]') as $token) {
            $this->assertInstanceOf(DOMElement::class, $token);
            $tokens[$token->getAttribute('aria-label')] = $token->getAttribute('href');
        }

        return $tokens;
    }

    private function linkHref(string $text): string
    {
        $link = $this->single($this->xpath(), sprintf('//a[normalize-space()="%s"]', $text));

        return html_entity_decode($link->getAttribute('href'));
    }

    private function statusText(DOMXPath $xpath): string
    {
        return trim((string)preg_replace('/\s+/', ' ', $this->single($xpath, '//*[@data-sten-collection-status]')->textContent));
    }
}
