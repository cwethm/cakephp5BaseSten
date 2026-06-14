<?php
declare(strict_types=1);

namespace LemonInterop\Vocabulary;

final class Skos
{
    public const NAMESPACE_URI = 'http://www.w3.org/2004/02/skos/core#';
    public const CONCEPT = self::NAMESPACE_URI . 'Concept';
    public const PREF_LABEL = self::NAMESPACE_URI . 'prefLabel';
    public const ALT_LABEL = self::NAMESPACE_URI . 'altLabel';
    public const DEFINITION = self::NAMESPACE_URI . 'definition';

    private function __construct()
    {
    }
}
