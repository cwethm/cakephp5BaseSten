<?php
declare(strict_types=1);

namespace LemonInterop\Vocabulary;

final class Ontolex
{
    public const NAMESPACE_URI = 'http://www.w3.org/ns/lemon/ontolex#';
    public const LEXICAL_ENTRY = self::NAMESPACE_URI . 'LexicalEntry';
    public const FORM = self::NAMESPACE_URI . 'Form';
    public const LEXICAL_SENSE = self::NAMESPACE_URI . 'LexicalSense';
    public const CANONICAL_FORM = self::NAMESPACE_URI . 'canonicalForm';
    public const OTHER_FORM = self::NAMESPACE_URI . 'otherForm';
    public const WRITTEN_REP = self::NAMESPACE_URI . 'writtenRep';
    public const SENSE = self::NAMESPACE_URI . 'sense';

    private function __construct()
    {
    }
}
