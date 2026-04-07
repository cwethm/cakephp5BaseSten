<?php
declare(strict_types=1);

namespace LemonTools\Service;

use Cake\ORM\Locator\LocatorAwareTrait;
use LemonTools\Service\LemonComplianceService;
use LemonTools\Service\LemonMappingService;

class LemonExporterService
{
    use LocatorAwareTrait;

    protected string $baseUri;

    protected array $triples = [];

    public function __construct(string $baseUri)
    {
        $this->baseUri = rtrim($baseUri, '/'); // e.g., https://dictionary.example.org/lexical/
    }

    /**
     * Export validated LexicalEntries to simple Turtle format
     *
     * @return string Turtle syntax RDF
     */
    public function export(): string
    {
        $LexicalEntries = $this->fetchTable('LanguageDictionary.LexicalEntries');

        $entries = $LexicalEntries->find()
            ->contain(['Forms', 'Senses']);

        foreach ($entries as $entry) {
            $complianceService = new LemonComplianceService($entry);
            $issues = $complianceService->validate();

            // Only export fully compliant entries (no errors)
            if (!array_filter($issues, fn($i) => $i['type'] === 'error')) {
                $this->buildEntryTriples($entry);
            }
        }

        return $this->serializeTriplesAsTurtle();
    }

    protected function buildEntryTriples($entry): void
    {
        $entryUri = $this->baseUri . '/entry/' . $entry->id;

        $this->addTriple("<$entryUri>", "a", "ontolex:LexicalEntry");

        // Lexical category if available
        if (!empty($entry->lexical_category)) {
            $this->addTriple("<$entryUri>", "lexinfo:partOfSpeech", "lexinfo:{$entry->lexical_category}");
        }

        // CanonicalForm
        foreach ($entry->forms as $form) {
            if ($form->type === 'CanonicalForm') {
                $formUri = $this->baseUri . '/form/' . $form->id;

                $this->addTriple("<$entryUri>", "ontolex:canonicalForm", "<$formUri>");
                $this->addTriple("<$formUri>", "a", "ontolex:Form");
                $this->addTriple("<$formUri>", "ontolex:writtenRep", "\"{$form->written_rep}\"@{$form->language}");
            }
        }

        // Senses
        foreach ($entry->senses as $sense) {
            $senseUri = $this->baseUri . '/sense/' . $sense->id;

            $this->addTriple("<$entryUri>", "ontolex:sense", "<$senseUri>");
            $this->addTriple("<$senseUri>", "a", "ontolex:LexicalSense");

            if (!empty($sense->definition)) {
                $this->addTriple("<$senseUri>", "skos:definition", "\"{$sense->definition}\"");
            }
        }
    }

    protected function addTriple(string $subject, string $predicate, string $object): void
    {
        $this->triples[] = "$subject $predicate $object .";
    }

    protected function serializeTriplesAsTurtle(): string
    {
        $prefixes = <<<TTL
@prefix ontolex: <http://www.w3.org/ns/lemon/ontolex#> .
@prefix lexinfo: <http://www.lexinfo.net/ontology/3.0/lexinfo#> .
@prefix skos: <http://www.w3.org/2004/02/skos/core#> .

TTL;

        $triples = implode("\n", $this->triples);

        return $prefixes . "\n" . $triples;
    }
}
