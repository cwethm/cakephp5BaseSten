<?php
declare(strict_types=1);

namespace LemonInterop\Test\TestCase\Export;

use LemonInterop\Export\Dto\DefinitionDto;
use LemonInterop\Export\Dto\FormDto;
use LemonInterop\Export\Dto\LexicalEntryDto;
use LemonInterop\Export\Dto\LexiconDto;
use LemonInterop\Export\Dto\RepresentationDto;
use LemonInterop\Export\Dto\SenseDto;
use LemonInterop\Export\Dto\UsageExampleDto;
use LemonInterop\Export\ExportConfig;
use LemonInterop\Export\OntolexMapper;
use LemonInterop\Export\Term\Literal;
use LemonInterop\Export\Writer\TurtleWriter;
use LemonInterop\Vocabulary\LexInfo;
use LemonInterop\Vocabulary\Ontolex;
use PHPUnit\Framework\TestCase;

/**
 * Golden-file test on real STEN entries (legacy dump): ápels + plural, the lexical suffix -ékst, yen (formerly
 * "Deictic"), and ckcépem with a usage example. Update the golden file only after reviewing the diff.
 */
class OntolexMapperTest extends TestCase
{
    private const GOLDEN = __DIR__ . '/../../comparisons/ontolex_entries.ttl';

    private ExportConfig $config;

    protected function setUp(): void
    {
        $this->config = ExportConfig::fromFile(__DIR__ . '/../../../config/ontolex_export.php');
    }

    public function testMatchesGoldenTurtle(): void
    {
        self::assertSame((string)file_get_contents(self::GOLDEN), $this->render());
    }

    public function testOutputIsDeterministic(): void
    {
        self::assertSame($this->render(), $this->render());
    }

    public function testGlossesAreAlsoSkosDefinitions(): void
    {
        $turtle = $this->render();

        self::assertStringContainsString('skos:definition "apple"@en', $turtle);
        self::assertStringContainsString('sten:gloss "apple"@en', $turtle);
    }

    public function testSuffixHasNoPartOfSpeechAndDeicticKeepsAHistoryNote(): void
    {
        $turtle = $this->render();

        self::assertStringContainsString("a ontolex:Affix ;\n    rdfs:label \"-ékst\"@shs", $turtle);
        self::assertStringContainsString('lexinfo:termElement lexinfo:suffix', $turtle);
        self::assertStringContainsString("skos:historyNote \"Previously labelled 'Deictic' in the STEN database.\"@en", $turtle);
    }

    private function render(): string
    {
        $mapper = new OntolexMapper($this->config);
        $gloss = $this->config->vocabUri() . 'gloss';
        $triples = (function () use ($mapper, $gloss) {
            yield from $mapper->mapLexicon(new LexiconDto('1-shs', 'shs', 'shs', 'STEN Secwepemctsín dictionary', 1));
            yield from $mapper->mapEntry(new LexicalEntryDto(
                6618,
                ['1-shs'],
                new FormDto(13135, [new RepresentationDto(RepresentationDto::WRITTEN, 'ápels', 'shs', true)]),
                entryClass: Ontolex::WORD,
                partOfSpeech: LexInfo::NOUN,
                otherForms: [new FormDto(16499, [new RepresentationDto(RepresentationDto::WRITTEN, 'ep7ápels', 'shs')], [LexInfo::NUMBER => LexInfo::PLURAL])],
                senses: [new SenseDto(6318, [new DefinitionDto('apple', 'en', $gloss)])],
                iso6393: 'shs',
            ));
            yield from $mapper->mapEntry(new LexicalEntryDto(
                7846,
                ['1-shs'],
                new FormDto(78460, [new RepresentationDto(RepresentationDto::WRITTEN, '-ékst', 'shs', true)]),
                entryClass: Ontolex::AFFIX,
                features: [LexInfo::NAMESPACE_URI . 'termElement' => LexInfo::NAMESPACE_URI . 'suffix'],
                senses: [new SenseDto(78460, [new DefinitionDto('lexical suffix indicating arm, hand; direction', 'en', $gloss)])],
                iso6393: 'shs',
            ));
            yield from $mapper->mapEntry(new LexicalEntryDto(
                6273,
                ['1-shs'],
                new FormDto(62730, [new RepresentationDto(RepresentationDto::WRITTEN, 'yen', 'shs', true)]),
                entryClass: Ontolex::WORD,
                partOfSpeech: LexInfo::NAMESPACE_URI . 'demonstrativePronoun',
                senses: [new SenseDto(62730, [new DefinitionDto('is it (that one)?', 'en', $gloss)])],
                historyNotes: ["Previously labelled 'Deictic' in the STEN database."],
                iso6393: 'shs',
            ));
            yield from $mapper->mapEntry(new LexicalEntryDto(
                9,
                ['1-shs'],
                new FormDto(90, [new RepresentationDto(RepresentationDto::WRITTEN, 'ckcépem', 'shs', true)]),
                entryClass: Ontolex::WORD,
                partOfSpeech: LexInfo::VERB,
                senses: [new SenseDto(8, [new DefinitionDto('to chase away', 'en', $gloss)], [new UsageExampleDto(5, [new Literal('Ckecécpes r sqexqéxe.', 'shs')])])],
                iso6393: 'shs',
            ));
        })();

        $stream = fopen('php://memory', 'w+');
        self::assertIsResource($stream);
        (new TurtleWriter([
            'ontolex' => Ontolex::NAMESPACE_URI,
            'lime' => 'http://www.w3.org/ns/lemon/lime#',
            'lexicog' => 'http://www.w3.org/ns/lemon/lexicog#',
            'lexinfo' => LexInfo::NAMESPACE_URI,
            'skos' => 'http://www.w3.org/2004/02/skos/core#',
            'dct' => 'http://purl.org/dc/terms/',
            'rdf' => 'http://www.w3.org/1999/02/22-rdf-syntax-ns#',
            'rdfs' => 'http://www.w3.org/2000/01/rdf-schema#',
            'sten' => $this->config->vocabUri(),
        ]))->write($triples, $stream);
        rewind($stream);

        return (string)stream_get_contents($stream);
    }
}
