<?php
declare(strict_types=1);

namespace LemonInterop\Vocabulary;

final class Rdf
{
    public const NAMESPACE_URI = 'http://www.w3.org/1999/02/22-rdf-syntax-ns#';
    public const TYPE = self::NAMESPACE_URI . 'type';
    public const PROPERTY = self::NAMESPACE_URI . 'Property';

    private function __construct()
    {
    }
}
