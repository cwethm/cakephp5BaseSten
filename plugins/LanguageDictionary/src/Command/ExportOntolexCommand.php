<?php
declare(strict_types=1);

namespace LanguageDictionary\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\Core\Plugin;
use Generator;
use LanguageDictionary\Export\OntolexExportAdapter;
use LemonInterop\Export\AlphabetValidator;
use LemonInterop\Export\AuditReport;
use LemonInterop\Export\Dto\LexiconDto;
use LemonInterop\Export\ExportConfig;
use LemonInterop\Export\LanguageTagBuilder;
use LemonInterop\Export\OntolexMapper;
use LemonInterop\Export\Writer\NTriplesWriter;
use LemonInterop\Export\Writer\TurtleWriter;

/**
 * bin/cake language_dictionary export_ontolex --out exports/sten.ttl [--format nt] [--include-drafts] [--strict]
 *
 * Read-only. Streams entries in id order (keyset batches), writes Turtle or N-Triples plus an audit report.
 * Stage 1 = --include-drafts without --strict (diagnostic); stage 2 = --strict without --include-drafts (public).
 */
class ExportOntolexCommand extends Command
{
    public static function defaultName(): string
    {
        return 'language_dictionary export_ontolex';
    }

    public static function getDescription(): string
    {
        return 'Export lexical entries as OntoLex-Lemon RDF (Turtle or N-Triples) with an audit report.';
    }

    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription(static::getDescription())
            ->addOption('out', ['help' => 'Output file (.ttl or .nt)', 'required' => true])
            ->addOption('format', ['help' => 'ttl or nt', 'default' => 'ttl', 'choices' => ['ttl', 'nt']])
            ->addOption('report', ['help' => 'Audit report file (default: <out>.report.txt)'])
            ->addOption('dictionary', ['help' => 'Only entries of this dictionary id'])
            ->addOption('limit', ['help' => 'Stop after this many entries (0 = all)', 'default' => '0'])
            ->addOption('batch', ['help' => 'Entries per database batch', 'default' => '500'])
            ->addOption('include-drafts', ['help' => 'Stage 1: ignore workflow/visibility status', 'boolean' => true])
            ->addOption('strict', ['help' => 'Stage 2: refuse entries with alphabet or language-tag problems', 'boolean' => true]);
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $config = ExportConfig::fromFile(Plugin::path('LemonInterop') . 'config' . DS . 'ontolex_export.php');
        if (str_contains($config->baseUri(), 'example.org')) {
            $io->warning('Dummy base URI in use: the output is for review only and must not be published.');
        }

        $out = (string)$args->getOption('out');
        $reportPath = (string)($args->getOption('report') ?: $out . '.report.txt');
        $audit = new AuditReport();
        $tags = new LanguageTagBuilder($config);
        $adapter = new OntolexExportAdapter($config, $tags, new AlphabetValidator(), $audit, (bool)$args->getOption('strict'));
        $mapper = new OntolexMapper($config);
        $exported = 0;

        $triples = $this->triples($args, $config, $tags, $adapter, $mapper, $exported);
        $handle = fopen($out, 'wb');
        if ($handle === false) {
            $io->error('Cannot write ' . $out);

            return static::CODE_ERROR;
        }
        $writer = $args->getOption('format') === 'nt' ? new NTriplesWriter() : new TurtleWriter($this->prefixes($config));
        $count = $writer->write($triples, $handle);
        fclose($handle);
        file_put_contents($reportPath, $audit->toText());

        $io->out(sprintf('Exported %d entries (%d triples) to %s', $exported, $count, $out));
        foreach ($audit->countsByCode() as $code => $n) {
            $io->out(sprintf('  %-26s %6d', $code, $n));
        }
        $io->out('Audit report: ' . $reportPath);

        return static::CODE_SUCCESS;
    }

    /**
     * @return \Generator<\LemonInterop\Export\Term\Triple>
     */
    private function triples(
        Arguments $args,
        ExportConfig $config,
        LanguageTagBuilder $tags,
        OntolexExportAdapter $adapter,
        OntolexMapper $mapper,
        int &$exported,
    ): Generator {
        // Lexicons are emitted lazily, the first time an exported entry uses them: an empty lime:Lexicon would fail
        // the SHACL rule "lime:entry minCount 1" (e.g. English lexicons with no English entries, or --dictionary runs).
        $lexicons = $this->lexicons($config, $tags);
        $emitted = [];

        $table = $this->fetchTable('LanguageDictionary.LexicalEntries');
        $limit = (int)$args->getOption('limit');
        $afterId = 0;
        do {
            $batch = $table->find('forExport',
                afterId: $afterId,
                limit: (int)$args->getOption('batch'),
                includeDrafts: (bool)$args->getOption('include-drafts'),
                dictionaryId: $args->getOption('dictionary') !== null ? (int)$args->getOption('dictionary') : null,
            )->all()->toList();
            foreach ($batch as $entry) {
                $afterId = (int)$entry->get('id');
                $dto = $adapter->toEntryDto($entry);
                if ($dto === null) {
                    continue;
                }
                foreach ($dto->lexiconKeys as $key) {
                    // A dictionary whose dictionaries_languages lacks the entry language still gets a declared lexicon.
                    $lexicons[$key] ??= $this->lexiconFromKey($key);
                    if (!isset($emitted[$key])) {
                        $emitted[$key] = true;
                        yield from $mapper->mapLexicon($lexicons[$key]);
                    }
                }
                yield from $mapper->mapEntry($dto);
                if (++$exported === $limit) {
                    return;
                }
            }
        } while ($batch !== []);
    }

    /**
     * One lexicon per (dictionary, language), plus the default lexicon for entries in no dictionary.
     *
     * @return array<string, \LemonInterop\Export\Dto\LexiconDto> keyed by lexicon key
     */
    private function lexicons(ExportConfig $config, LanguageTagBuilder $tags): array
    {
        $lexicons = [];
        $dictionaries = $this->fetchTable('LanguageDictionary.Dictionaries')->find()->orderBy(['Dictionaries.id' => 'ASC']);
        if ($this->hasPhysicalTable('dictionaries_languages')) {
            $dictionaries->contain(['Languages']);
        }
        foreach ($dictionaries as $dictionary) {
            foreach ((array)$dictionary->get('languages') as $language) {
                $tag = $tags->build($language->get('bcp47_tag') ?? $config->languageFallback((int)$language->get('id')));
                if ($tag === null) {
                    continue;
                }
                $key = (int)$dictionary->get('id') . '-' . $tag;
                $lexicons[$key] = new LexiconDto(
                    $key,
                    $tag,
                    $language->get('iso_639_3') ?: null,
                    (string)$dictionary->get('name'),
                    (int)$dictionary->get('id'),
                );
            }
        }
        $default = $config->defaultLexicon();
        $lexicons[$default['key']] = new LexiconDto($default['key'], $default['language'], $default['iso6393'], $default['title']);

        return $lexicons;
    }

    private function hasPhysicalTable(string $tableName): bool
    {
        /** @var \Cake\ORM\Table $dictionariesTable */
        $dictionariesTable = $this->fetchTable('LanguageDictionary.Dictionaries');

        return in_array(
            $tableName,
            $dictionariesTable->getConnection()->getSchemaCollection()->listTables(),
            true,
        );
    }

    /**
     * Builds a lexicon for a key "<dictionaryId>-<languageTag>" that is not in dictionaries_languages.
     */
    private function lexiconFromKey(string $key): LexiconDto
    {
        [$dictionaryId, $tag] = explode('-', $key, 2) + [1 => 'und'];

        return new LexiconDto($key, $tag, null, null, ctype_digit($dictionaryId) ? (int)$dictionaryId : null);
    }

    /**
     * @return array<string, string>
     */
    private function prefixes(ExportConfig $config): array
    {
        return [
            'ontolex' => 'http://www.w3.org/ns/lemon/ontolex#',
            'lime' => 'http://www.w3.org/ns/lemon/lime#',
            'lexicog' => 'http://www.w3.org/ns/lemon/lexicog#',
            'vartrans' => 'http://www.w3.org/ns/lemon/vartrans#',
            'lexinfo' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#',
            'skos' => 'http://www.w3.org/2004/02/skos/core#',
            'dct' => 'http://purl.org/dc/terms/',
            'rdf' => 'http://www.w3.org/1999/02/22-rdf-syntax-ns#',
            'rdfs' => 'http://www.w3.org/2000/01/rdf-schema#',
            'xsd' => 'http://www.w3.org/2001/XMLSchema#',
            'sten' => $config->vocabUri(),
        ];
    }
}
