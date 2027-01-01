<?php
declare(strict_types=1);

namespace LemonInterop\Export;

use Generator;
use LemonInterop\Export\Dto\FormDto;
use LemonInterop\Export\Dto\LexicalEntryDto;
use LemonInterop\Export\Dto\LexicalRelationDto;
use LemonInterop\Export\Dto\LexiconDto;
use LemonInterop\Export\Dto\RepresentationDto;
use LemonInterop\Export\Dto\SenseDto;
use LemonInterop\Export\Term\Iri;
use LemonInterop\Export\Term\Literal;
use LemonInterop\Export\Term\Triple;
use LemonInterop\Vocabulary\Dct;
use LemonInterop\Vocabulary\Lexicog;
use LemonInterop\Vocabulary\LexInfo;
use LemonInterop\Vocabulary\Lime;
use LemonInterop\Vocabulary\Ontolex;
use LemonInterop\Vocabulary\Rdf;
use LemonInterop\Vocabulary\Rdfs;
use LemonInterop\Vocabulary\Skos;
use LemonInterop\Vocabulary\Vartrans;

/**
 * Pure DTO -> triples mapping (mapping document §3-§4, revision v2). Same input, same triples, same order.
 * No database, no Cake classes: LemonInteropArchitectureTest must keep passing.
 */
final class OntolexMapper
{
    private const XSD_INTEGER = 'http://www.w3.org/2001/XMLSchema#integer';
    private const LEXVO = 'http://lexvo.org/id/iso639-3/';

    /**
     * @param \LemonInterop\Export\ExportConfig $config URI settings for exported resources.
     */
    public function __construct(private readonly ExportConfig $config)
    {
    }

    /**
     * @return \Generator<\LemonInterop\Export\Term\Triple>
     */
    public function mapLexicon(LexiconDto $lexicon): Generator
    {
        $iri = $this->lexiconIri($lexicon->key);
        yield $this->t($iri, Rdf::TYPE, $this->iri(Lime::LEXICON));
        yield $this->t($iri, Lime::LANGUAGE, new Literal($lexicon->language));
        if ($lexicon->iso6393 !== null) {
            yield $this->t($iri, Dct::LANGUAGE, $this->iri(self::LEXVO . $lexicon->iso6393));
        }
        if ($lexicon->title !== null) {
            yield $this->t($iri, Dct::TITLE, new Literal($lexicon->title, 'en'));
        }
        if ($lexicon->dictionaryId !== null) {
            yield $this->t(
                $iri,
                Dct::IS_PART_OF,
                $this->iri($this->config->baseUri() . 'dictionary/' . $lexicon->dictionaryId),
            );
        }
    }

    /**
     * @return \Generator<\LemonInterop\Export\Term\Triple>
     */
    public function mapEntry(LexicalEntryDto $entry): Generator
    {
        $iri = $this->entryIri($entry);
        foreach ($entry->lexiconKeys as $lexiconKey) {
            yield $this->t($this->lexiconIri($lexiconKey), Lime::ENTRY, $iri);
        }
        yield $this->t($iri, Rdf::TYPE, $this->iri(Ontolex::LEXICAL_ENTRY));
        if ($entry->entryClass !== null && $entry->entryClass !== Ontolex::LEXICAL_ENTRY) {
            yield $this->t($iri, Rdf::TYPE, $this->iri($entry->entryClass));
        }

        $label = $this->preferredWritten($entry->canonicalForm);
        if ($label !== null) {
            yield $this->t($iri, Rdfs::LABEL, new Literal($label->value, $label->languageTag));
        }
        if ($entry->iso6393 !== null) {
            yield $this->t($iri, Dct::LANGUAGE, $this->iri(self::LEXVO . $entry->iso6393));
        }
        if ($entry->partOfSpeech !== null) {
            yield $this->t($iri, LexInfo::PART_OF_SPEECH, $this->iri($entry->partOfSpeech));
        }
        yield from $this->features($iri, $entry->features);
        foreach ($entry->historyNotes as $note) {
            yield $this->t($iri, Skos::NAMESPACE_URI . 'historyNote', new Literal($note, 'en'));
        }

        yield $this->t($iri, Ontolex::CANONICAL_FORM, $this->formIri($entry->canonicalForm));
        foreach ($entry->otherForms as $form) {
            yield $this->t($iri, Ontolex::OTHER_FORM, $this->formIri($form));
        }
        foreach ($entry->senses as $sense) {
            yield $this->t($iri, Ontolex::SENSE, $this->senseIri($sense));
        }

        yield from $this->mapForm($entry->canonicalForm);
        foreach ($entry->otherForms as $form) {
            yield from $this->mapForm($form);
        }
        foreach ($entry->senses as $sense) {
            yield from $this->mapSense($sense, $iri);
        }
    }

    /**
     * @return \Generator<\LemonInterop\Export\Term\Triple>
     */
    public function mapRelation(LexicalRelationDto $relation): Generator
    {
        $iri = $this->iri($this->config->baseUri() . 'entry-relation/' . $relation->id);
        yield $this->t($iri, Rdf::TYPE, $this->iri(Vartrans::LEXICAL_RELATION));
        $entryBase = $this->config->baseUri() . 'entry/';
        yield $this->t($iri, Vartrans::SOURCE, $this->iri($entryBase . $relation->sourceEntryId));
        yield $this->t($iri, Vartrans::TARGET, $this->iri($entryBase . $relation->targetEntryId));
        if ($relation->category !== null) {
            yield $this->t($iri, Vartrans::CATEGORY, $this->iri($relation->category));
        }
        if ($relation->note !== null && $relation->note !== '') {
            yield $this->t($iri, Rdfs::COMMENT, new Literal($relation->note, 'en'));
        }
    }

    /**
     * @return \Generator<\LemonInterop\Export\Term\Triple>
     */
    private function mapForm(FormDto $form): Generator
    {
        $iri = $this->formIri($form);
        yield $this->t($iri, Rdf::TYPE, $this->iri(Ontolex::FORM));
        foreach ($form->representations as $rep) {
            $property = $rep->kind === RepresentationDto::PHONETIC ? Ontolex::PHONETIC_REP : Ontolex::WRITTEN_REP;
            yield $this->t($iri, $property, new Literal($rep->value, $rep->languageTag));
        }
        $preferred = $this->preferredWritten($form);
        if ($preferred !== null && count($form->representations) > 1) {
            yield $this->t(
                $iri,
                $this->config->vocabUri() . 'preferredRep',
                new Literal($preferred->value, $preferred->languageTag),
            );
        }
        yield from $this->features($iri, $form->features);
        if ($form->order !== null) {
            yield $this->t(
                $iri,
                $this->config->vocabUri() . 'order',
                new Literal((string)$form->order, null, self::XSD_INTEGER),
            );
        }
    }

    /**
     * @return \Generator<\LemonInterop\Export\Term\Triple>
     */
    private function mapSense(SenseDto $sense, Iri $entryIri): Generator
    {
        $iri = $this->senseIri($sense);
        yield $this->t($iri, Rdf::TYPE, $this->iri(Ontolex::LEXICAL_SENSE));
        yield $this->t($iri, Ontolex::IS_SENSE_OF, $entryIri);
        foreach ($sense->definitions as $definition) {
            $literal = new Literal($definition->text, $definition->languageTag);
            yield $this->t($iri, Skos::DEFINITION, $literal);
            if ($definition->typeProperty !== null && $definition->typeProperty !== Skos::DEFINITION) {
                yield $this->t($iri, $definition->typeProperty, $literal);
            }
        }
        foreach ($sense->categoryIds as $categoryId) {
            yield $this->t($iri, Dct::SUBJECT, $this->iri($this->config->baseUri() . 'category/' . $categoryId));
        }
        if ($sense->order !== null) {
            yield $this->t(
                $iri,
                $this->config->vocabUri() . 'order',
                new Literal((string)$sense->order, null, self::XSD_INTEGER),
            );
        }
        foreach ($sense->examples as $example) {
            $exampleIri = $this->iri($this->config->baseUri() . 'example/' . $example->id);
            yield $this->t($iri, Lexicog::USAGE_EXAMPLE, $exampleIri);
            yield $this->t($exampleIri, Rdf::TYPE, $this->iri(Lexicog::USAGE_EXAMPLE_CLASS));
            foreach ($example->values as $value) {
                yield $this->t($exampleIri, Rdf::NAMESPACE_URI . 'value', $value);
            }
        }
    }

    /**
     * @param array<string, string> $features
     * @return \Generator<\LemonInterop\Export\Term\Triple>
     */
    private function features(Iri $subject, array $features): Generator
    {
        ksort($features);
        foreach ($features as $property => $value) {
            yield $this->t($subject, $property, $this->iri($value));
        }
    }

    /**
     * Prefer an explicitly preferred written representation, then the first written one.
     */
    private function preferredWritten(FormDto $form): ?RepresentationDto
    {
        $written = array_values(array_filter(
            $form->representations,
            static fn(RepresentationDto $r): bool => $r->kind === RepresentationDto::WRITTEN,
        ));
        foreach ($written as $rep) {
            if ($rep->preferred) {
                return $rep;
            }
        }

        return $written[0] ?? null;
    }

    /**
     * Use the stored entry URI when present, otherwise derive it from the ID.
     */
    public function entryIri(LexicalEntryDto $entry): Iri
    {
        $uri = $entry->uri !== null && $entry->uri !== ''
            ? $entry->uri
            : $this->config->baseUri() . 'entry/' . $entry->id;

        return $this->iri($uri);
    }

    /**
     * Build the IRI for a lexicon key.
     */
    private function lexiconIri(string $key): Iri
    {
        return $this->iri($this->config->baseUri() . 'lexicon/' . $key);
    }

    /**
     * Build the IRI for a form ID.
     */
    private function formIri(FormDto $form): Iri
    {
        return $this->iri($this->config->baseUri() . 'form/' . $form->id);
    }

    /**
     * Build the IRI for a sense ID.
     */
    private function senseIri(SenseDto $sense): Iri
    {
        return $this->iri($this->config->baseUri() . 'sense/' . $sense->id);
    }

    /**
     * Validate and wrap an absolute IRI.
     */
    private function iri(string $value): Iri
    {
        return new Iri($value);
    }

    /**
     * Build a triple with an absolute predicate IRI.
     */
    private function t(Iri $subject, string $predicate, Iri|Literal $object): Triple
    {
        return new Triple($subject, $this->iri($predicate), $object);
    }
}
