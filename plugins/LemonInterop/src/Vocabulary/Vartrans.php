<?php
declare(strict_types=1);

namespace LemonInterop\Vocabulary;

final class Vartrans
{
    public const NAMESPACE_URI = 'http://www.w3.org/ns/lemon/vartrans#';
    public const LEXICAL_RELATION = self::NAMESPACE_URI . 'LexicalRelation';
    public const SENSE_RELATION = self::NAMESPACE_URI . 'SenseRelation';
    public const TRANSLATION = self::NAMESPACE_URI . 'Translation';
    public const SOURCE = self::NAMESPACE_URI . 'source';
    public const TARGET = self::NAMESPACE_URI . 'target';
    public const CATEGORY = self::NAMESPACE_URI . 'category';

    /**
     * This vocabulary is not instantiated.
     */
    private function __construct()
    {
    }
}
