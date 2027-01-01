<?php
declare(strict_types=1);

namespace LemonInterop\Export\Dto;

/**
 * Everything the mapper needs for one lexical entry. Built outside LemonInterop (LanguageDictionary adapter).
 */
final readonly class LexicalEntryDto
{
    /**
     * @param list<string> $lexiconKeys one lime:entry link per lexicon (an entry can be in several dictionaries)
     * @param list<\LemonInterop\Export\Dto\FormDto> $otherForms
     * @param list<\LemonInterop\Export\Dto\SenseDto> $senses
     * @param array<string, string> $features property IRI => value IRI on the entry (e.g. lexinfo:cliticness => lexinfo:yes)
     * @param list<string> $historyNotes English notes, emitted as skos:historyNote
     */
    public function __construct(
        public int $id,
        public array $lexiconKeys,
        public FormDto $canonicalForm,
        public ?string $uri = null,
        public ?string $entryClass = null,
        public ?string $partOfSpeech = null,
        public array $features = [],
        public array $otherForms = [],
        public array $senses = [],
        public array $historyNotes = [],
        public ?string $iso6393 = null,
    ) {
    }
}
