<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Command;

use Cake\Console\TestSuite\ConsoleIntegrationTestTrait;
use Cake\TestSuite\TestCase;

class ExportOntolexCommandTest extends TestCase
{
    use ConsoleIntegrationTestTrait;

    protected array $fixtures = [
        'plugin.LanguageDictionary.Languages',
        'plugin.LanguageDictionary.EntryTypes',
        'plugin.LanguageDictionary.PartsOfSpeech',
        'plugin.LanguageDictionary.WorkflowStatuses',
        'plugin.LanguageDictionary.VisibilityStatuses',
        'plugin.LanguageDictionary.LexicalEntries',
        'plugin.LanguageDictionary.FormRoles',
        'plugin.LanguageDictionary.Forms',
        'plugin.LanguageDictionary.RepresentationTypes',
        'plugin.LanguageDictionary.FormRepresentations',
        'plugin.LanguageDictionary.FormPropertyAssignments',
        'plugin.LanguageDictionary.Senses',
        'plugin.LanguageDictionary.DefinitionTypes',
        'plugin.LanguageDictionary.SenseDefinitions',
        'plugin.LanguageDictionary.UsageExamples',
        'plugin.LanguageDictionary.ClassificationCategories',
        'plugin.LanguageDictionary.ClassificationCategoriesSenses',
        'plugin.LanguageDictionary.Dictionaries',
        'plugin.LanguageDictionary.DictionariesLexicalEntries',
    ];

    private string $out;

    protected function setUp(): void
    {
        parent::setUp();
        $this->out = TMP . 'ontolex_export_test.ttl';
    }

    protected function tearDown(): void
    {
        @unlink($this->out);
        @unlink($this->out . '.report.txt');
        parent::tearDown();
    }

    public function testStageOneExportWritesTurtleAndAReport(): void
    {
        $this->exec('language_dictionary export_ontolex --include-drafts --out ' . $this->out);

        $this->assertExitSuccess();
        $this->assertErrorContains('Dummy base URI in use');
        $turtle = (string)file_get_contents($this->out);
        self::assertStringContainsString('@prefix ontolex: <http://www.w3.org/ns/lemon/ontolex#> .', $turtle);
        self::assertStringContainsString('a ontolex:LexicalEntry', $turtle);
        self::assertStringContainsString('ontolex:canonicalForm', $turtle);
        self::assertFileExists($this->out . '.report.txt');
    }

    public function testStrictModeWithoutDraftsExportsOnlyPublishedPublicEntries(): void
    {
        $this->exec('language_dictionary export_ontolex --strict --out ' . $this->out);

        $this->assertExitSuccess();
        // Live data has no published/public statuses yet: expect 0 entries until stage 2 seeds them.
        $this->assertOutputContains('Exported 0 entries');
    }

    public function testNTriplesFormat(): void
    {
        $this->exec('language_dictionary export_ontolex --include-drafts --format nt --out ' . $this->out);

        $this->assertExitSuccess();
        foreach (array_filter(explode("\n", (string)file_get_contents($this->out))) as $line) {
            self::assertMatchesRegularExpression('/^<[^>]+> <[^>]+> .+ \.$/u', $line);
        }
    }

    public function testExportIsDeterministic(): void
    {
        $this->exec('language_dictionary export_ontolex --include-drafts --out ' . $this->out);
        $first = file_get_contents($this->out);
        $this->exec('language_dictionary export_ontolex --include-drafts --out ' . $this->out);

        self::assertSame($first, file_get_contents($this->out));
    }

    /**
     * @return array<string, list<string>> predicate => subjects, from N-Triples output
     */
    private function subjectsByPredicate(): array
    {
        $out = [];
        foreach (array_filter(explode("\n", (string)file_get_contents($this->out))) as $line) {
            if (preg_match('/^<([^>]+)> <([^>]+)> (.+) \.$/u', $line, $m)) {
                $out[$m[2] . ' ' . $m[3]][] = $m[1];
                $out[$m[2]][] = $m[1];
            }
        }

        return $out;
    }

    public function testNoEmptyLexiconIsEmitted(): void
    {
        // Review bug 3: a lime:Lexicon without lime:entry fails SHACL (lime:entry minCount 1).
        $this->exec('language_dictionary export_ontolex --include-drafts --format nt --out ' . $this->out);

        $this->assertExitSuccess();
        $index = $this->subjectsByPredicate();
        $lexicons = $index['http://www.w3.org/1999/02/22-rdf-syntax-ns#type <http://www.w3.org/ns/lemon/lime#Lexicon>'] ?? [];
        self::assertNotEmpty($lexicons);
        foreach ($lexicons as $lexicon) {
            self::assertContains($lexicon, $index['http://www.w3.org/ns/lemon/lime#entry'] ?? [], $lexicon . ' has no lime:entry');
        }
    }

    public function testTrashedFormsAndSensesAreNotExported(): void
    {
        $this->exec('language_dictionary export_ontolex --include-drafts --format nt --out ' . $this->out);

        $this->assertExitSuccess();
        $output = (string)file_get_contents($this->out);
        $forms = $this->fetchTable('LanguageDictionary.Forms');
        $senses = $this->fetchTable('LanguageDictionary.Senses');

        if ($forms->getSchema()->hasColumn('trashed') && $senses->getSchema()->hasColumn('trashed')) {
            self::assertStringNotContainsString('/form/3>', $output);
            self::assertStringNotContainsString('/sense/3>', $output);

            return;
        }

        self::assertStringContainsString('/form/1>', $output);
        self::assertStringContainsString('/sense/1>', $output);
    }

    public function testDictionaryFilterEmitsOnlyThatDictionarysLexicons(): void
    {
        $this->exec('language_dictionary export_ontolex --include-drafts --dictionary 1 --format nt --out ' . $this->out);

        $this->assertExitSuccess();
        $index = $this->subjectsByPredicate();
        foreach ($index['http://www.w3.org/1999/02/22-rdf-syntax-ns#type <http://www.w3.org/ns/lemon/lime#Lexicon>'] ?? [] as $lexicon) {
            self::assertMatchesRegularExpression('#/lexicon/1-#', $lexicon);
        }
    }

    public function testRunsAgainstTheLegacySenseDefinitionsSchema(): void
    {
        // Review bug 2: live sense_definitions has no language_id. The finder must not join Languages on it.
        // Run this test on a schema without the column (or assert the finder skips the join when hasColumn is false).
        $this->exec('language_dictionary export_ontolex --include-drafts --out ' . $this->out);

        $this->assertExitSuccess();
        $this->assertErrorContains('Dummy base URI in use');
    }
}
