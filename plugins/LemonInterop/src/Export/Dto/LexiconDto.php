<?php
declare(strict_types=1);

namespace LemonInterop\Export\Dto;

/**
 * One lime:Lexicon: a (dictionary, language) pair. Entries in no dictionary use the configured default lexicon.
 */
final readonly class LexiconDto
{
    /**
     * Describe a lexicon for a single language.
     */
    public function __construct(
        public string $key,
        public string $language,
        public ?string $iso6393 = null,
        public ?string $title = null,
        public ?int $dictionaryId = null,
    ) {
    }
}
