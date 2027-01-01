<?php
declare(strict_types=1);

namespace LemonInterop\Vocabulary;

final class LexInfo
{
    public const NAMESPACE_URI = 'http://www.lexinfo.net/ontology/3.0/lexinfo#';
    public const PART_OF_SPEECH = self::NAMESPACE_URI . 'partOfSpeech';
    public const NUMBER = self::NAMESPACE_URI . 'number';
    public const NOUN = self::NAMESPACE_URI . 'noun';
    public const VERB = self::NAMESPACE_URI . 'verb';
    public const ADJECTIVE = self::NAMESPACE_URI . 'adjective';
    public const ADVERB = self::NAMESPACE_URI . 'adverb';
    public const SINGULAR = self::NAMESPACE_URI . 'singular';
    public const PLURAL = self::NAMESPACE_URI . 'plural';
    public const DUAL = self::NAMESPACE_URI . 'dual';

    private function __construct()
    {
    }
}
