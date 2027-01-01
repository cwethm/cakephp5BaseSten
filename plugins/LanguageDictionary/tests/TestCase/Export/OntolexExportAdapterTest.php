<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Export;

use Cake\ORM\Entity;
use LanguageDictionary\Export\OntolexExportAdapter;
use LemonInterop\Export\AlphabetValidator;
use LemonInterop\Export\AuditReport;
use LemonInterop\Export\ExportConfig;
use LemonInterop\Export\LanguageTagBuilder;
use LemonInterop\Vocabulary\LexInfo;
use LemonInterop\Vocabulary\Ontolex;
use PHPUnit\Framework\TestCase;

/**
 * Unit test on in-memory entities shaped like live cakephp_app rows (legacy text columns, no lookup rows).
 * Integration coverage with fixtures lives in ExportOntolexCommandTest.
 */
class OntolexExportAdapterTest extends TestCase
{
    private ExportConfig $config;
    private AuditReport $audit;

    protected function setUp(): void
    {
        $this->config = ExportConfig::fromFile(dirname(__DIR__, 5) . '/plugins/LemonInterop/config/ontolex_export.php');
        $this->audit = new AuditReport();
    }

    private function adapter(bool $strict = false): OntolexExportAdapter
    {
        return new OntolexExportAdapter($this->config, new LanguageTagBuilder($this->config), new AlphabetValidator(), $this->audit, $strict);
    }

    private static function e(array $data): Entity
    {
        return new Entity($data, ['markNew' => false, 'markClean' => true]);
    }

    private static function shs(): Entity
    {
        return self::e(['id' => 1, 'bcp47_tag' => 'shs', 'iso_639_3' => 'shs']);
    }

    private static function legacyEntry(array $overrides = []): Entity
    {
        return self::e($overrides + [
            'id' => 6618,
            'entry_type' => 'word',
            'part_of_speech' => 'NounPOS',
            'translated' => 'apple',
            'language' => self::shs(),
            'dictionaries' => [self::e(['id' => 1])],
            'forms' => [
                self::e(['id' => 13135, 'form_type' => 'canonical', 'is_canonical' => true, 'written_representation' => 'ápels']),
                self::e(['id' => 16499, 'form_type' => 'plural_form', 'is_canonical' => false, 'written_representation' => 'ep7ápels']),
                self::e(['id' => 13136, 'form_type' => 'translateable_as', 'is_canonical' => false, 'written_representation' => 'apple']),
            ],
            'senses' => [self::e(['id' => 6318, 'sense_order' => null])],
        ]);
    }

    public function testMapsALegacyEntry(): void
    {
        $dto = $this->adapter()->toEntryDto(self::legacyEntry());

        self::assertNotNull($dto);
        self::assertSame(['1-shs'], $dto->lexiconKeys);
        self::assertSame(Ontolex::WORD, $dto->entryClass);
        self::assertSame(LexInfo::NOUN, $dto->partOfSpeech);
        self::assertSame('ápels', $dto->canonicalForm->representations[0]->value);
        self::assertSame('shs', $dto->canonicalForm->representations[0]->languageTag);
        self::assertCount(1, $dto->otherForms, 'the translateable_as form is a gloss, not a form');
        self::assertSame([LexInfo::NUMBER => LexInfo::PLURAL], $dto->otherForms[0]->features);
        self::assertSame('apple', $dto->senses[0]->definitions[0]->text);
        self::assertSame('en', $dto->senses[0]->definitions[0]->languageTag);
        self::assertSame($this->config->vocabUri() . 'gloss', $dto->senses[0]->definitions[0]->typeProperty);
    }

    public function testLexicalSuffixGetsNoPartOfSpeech(): void
    {
        $dto = $this->adapter()->toEntryDto(self::legacyEntry(['id' => 7846, 'entry_type' => 'part', 'part_of_speech' => 'AdjectivePOS']));

        self::assertSame(Ontolex::AFFIX, $dto?->entryClass);
        self::assertNull($dto?->partOfSpeech);
        self::assertSame(LexInfo::NAMESPACE_URI . 'suffix', $dto?->features[LexInfo::NAMESPACE_URI . 'termElement']);
    }

    public function testFormerDeicticGetsItsPerEntryPartOfSpeechAndAHistoryNote(): void
    {
        $dto = $this->adapter()->toEntryDto(self::legacyEntry(['id' => 6276, 'part_of_speech' => 'DeicticPOS']));

        self::assertSame(LexInfo::NAMESPACE_URI . 'particle', $dto?->partOfSpeech);
        self::assertSame(["Previously labelled 'Deictic' in the STEN database."], $dto?->historyNotes);
    }

    public function testSkipsUnspecifiedEntriesAndReportsThem(): void
    {
        self::assertNull($this->adapter()->toEntryDto(self::legacyEntry(['id' => 8664, 'entry_type' => '0'])));
        self::assertNull($this->adapter()->toEntryDto(self::legacyEntry(['id' => 8665, 'entry_type_ref' => self::e(['code' => 'unspecified'])])));
        self::assertSame(['entry_skipped' => 2], $this->audit->countsByCode());
    }

    public function testRefusesEntriesWithoutACanonicalForm(): void
    {
        $entry = self::legacyEntry(['forms' => [self::e(['id' => 1, 'form_type' => 'LexicalForm', 'is_canonical' => false, 'written_representation' => 'x'])]]);

        self::assertNull($this->adapter()->toEntryDto($entry));
        self::assertSame(['no_canonical_form' => 1], $this->audit->countsByCode());
    }

    public function testEnglishWithoutABcp47TagUsesTheConfiguredFallback(): void
    {
        $entry = self::legacyEntry(['senses' => [self::e(['id' => 1, 'sense_definitions' => [
            self::e(['definition' => 'apple', 'language' => self::e(['id' => 2, 'bcp47_tag' => null])]),
        ]])]]);

        self::assertSame('en', $this->adapter()->toEntryDto($entry)?->senses[0]->definitions[0]->languageTag);
    }

    public function testAlphabetProblemsAreReportedInStageOneAndRefusedInStrictMode(): void
    {
        $entry = self::legacyEntry(['id' => 997, 'forms' => [
            self::e(['id' => 9970, 'form_type' => 'canonical', 'is_canonical' => true, 'written_representation' => 'kukw  l.']),
        ]]);

        self::assertNotNull($this->adapter()->toEntryDto($entry));
        self::assertNull($this->adapter(true)->toEntryDto($entry));
        self::assertSame(['alphabet' => 2], $this->audit->countsByCode());
    }

    public function testEntriesInNoDictionaryGoToTheDefaultLexicon(): void
    {
        $dto = $this->adapter()->toEntryDto(self::legacyEntry(['dictionaries' => []]));

        self::assertSame(['unassigned-shs'], $dto?->lexiconKeys);
        self::assertSame(1, $this->audit->countsByCode()['no_dictionary']);
    }

    public function testReviewFlagsAreReportedOncePerFormTypeNotPerRow(): void
    {
        $adapter = $this->adapter();
        $adapter->toEntryDto(self::legacyEntry());
        $adapter->toEntryDto(self::legacyEntry(['id' => 6619]));

        self::assertSame(['form_type_review' => 1], $this->audit->countsByCode());
    }

    public function testNewSchemaRepresentationsWinOverTheLegacyColumn(): void
    {
        $entry = self::legacyEntry(['forms' => [self::e([
            'id' => 1, 'form_type' => 'canonical', 'is_canonical' => true, 'written_representation' => 'old',
            'form_representations' => [
                self::e(['value' => 'ápels', 'is_preferred' => true, 'language' => self::shs(), 'representation_type_ref' => self::e(['code' => 'written'])]),
                self::e(['value' => 'apels', 'is_preferred' => false, 'language' => self::shs(), 'language_variety' => self::e(['code' => 'eastern'])]),
                self::e(['value' => 'ʔápəls', 'is_preferred' => false, 'language' => self::shs(), 'representation_type_ref' => self::e(['code' => 'phonetic'])]),
            ],
        ])]]);

        $reps = $this->adapter()->toEntryDto($entry)?->canonicalForm->representations ?? [];

        self::assertSame(['ápels', 'apels', 'ʔápəls'], array_map(static fn ($r) => $r->value, $reps));
        self::assertSame(['shs', 'shs-x-eastern', 'shs-fonipa'], array_map(static fn ($r) => $r->languageTag, $reps));
    }

    public function testInvalidStoredUrisFallBackToTheIdBasedIri(): void
    {
        $dto = $this->adapter()->toEntryDto(self::legacyEntry(['uri' => 'ápels 6618']));

        self::assertNull($dto?->uri);
        self::assertSame(['invalid_uri' => 1], array_intersect_key($this->audit->countsByCode(), ['invalid_uri' => 0]));
    }

    public function testDefinitionTypeIsResolvedThroughTheConfig(): void
    {
        $definition = static fn (?string $type) => self::e(['definition' => 'apple', 'definition_type' => $type, 'language' => self::e(['id' => 2, 'bcp47_tag' => 'en'])]);
        $entry = self::legacyEntry(['senses' => [self::e(['id' => 1, 'sense_definitions' => [$definition('definition'), $definition('gloss'), $definition(null)]])]]);

        $types = array_map(static fn ($d) => $d->typeProperty, $this->adapter()->toEntryDto($entry)?->senses[0]->definitions ?? []);

        self::assertSame([
            'http://www.w3.org/2004/02/skos/core#definition',
            $this->config->vocabUri() . 'gloss',
            $this->config->vocabUri() . 'gloss',
        ], $types);
    }
}
