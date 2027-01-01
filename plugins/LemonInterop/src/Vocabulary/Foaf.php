<?php
declare(strict_types=1);

namespace LemonInterop\Vocabulary;

final class Foaf
{
    public const NAMESPACE_URI = 'http://xmlns.com/foaf/0.1/';
    public const DEPICTION = self::NAMESPACE_URI . 'depiction';

    /**
     * This vocabulary is not instantiated.
     */
    private function __construct()
    {
    }
}
