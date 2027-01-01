<?php
declare(strict_types=1);

namespace LemonInterop\Vocabulary;

final class Lime
{
    public const NAMESPACE_URI = 'http://www.w3.org/ns/lemon/lime#';
    public const LEXICON = self::NAMESPACE_URI . 'Lexicon';
    public const ENTRY = self::NAMESPACE_URI . 'entry';
    public const LANGUAGE = self::NAMESPACE_URI . 'language';
    public const LEXICAL_ENTRIES = self::NAMESPACE_URI . 'lexicalEntries';

    /**
     * This vocabulary is not instantiated.
     */
    private function __construct()
    {
    }
}
