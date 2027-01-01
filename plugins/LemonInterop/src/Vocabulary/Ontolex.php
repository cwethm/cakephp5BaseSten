<?php
declare(strict_types=1);

namespace LemonInterop\Vocabulary;

/**
 * OntoLex core terms. Replaces the existing class (keeps its constants, adds the export terms).
 */
final class Ontolex
{
    public const NAMESPACE_URI = 'http://www.w3.org/ns/lemon/ontolex#';
    public const LEXICAL_ENTRY = self::NAMESPACE_URI . 'LexicalEntry';
    public const WORD = self::NAMESPACE_URI . 'Word';
    public const MULTIWORD_EXPRESSION = self::NAMESPACE_URI . 'MultiwordExpression';
    public const AFFIX = self::NAMESPACE_URI . 'Affix';
    public const FORM = self::NAMESPACE_URI . 'Form';
    public const LEXICAL_SENSE = self::NAMESPACE_URI . 'LexicalSense';
    public const CANONICAL_FORM = self::NAMESPACE_URI . 'canonicalForm';
    public const OTHER_FORM = self::NAMESPACE_URI . 'otherForm';
    public const WRITTEN_REP = self::NAMESPACE_URI . 'writtenRep';
    public const PHONETIC_REP = self::NAMESPACE_URI . 'phoneticRep';
    public const SENSE = self::NAMESPACE_URI . 'sense';
    public const IS_SENSE_OF = self::NAMESPACE_URI . 'isSenseOf';

    /**
     * This vocabulary is not instantiated.
     */
    private function __construct()
    {
    }
}
