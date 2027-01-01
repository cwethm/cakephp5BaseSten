<?php
declare(strict_types=1);

namespace LemonInterop\Vocabulary;

final class Lexicog
{
    public const NAMESPACE_URI = 'http://www.w3.org/ns/lemon/lexicog#';
    public const USAGE_EXAMPLE_CLASS = self::NAMESPACE_URI . 'UsageExample';
    public const USAGE_EXAMPLE = self::NAMESPACE_URI . 'usageExample';

    /**
     * This vocabulary is not instantiated.
     */
    private function __construct()
    {
    }
}
