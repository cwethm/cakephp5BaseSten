<?php
declare(strict_types=1);

namespace LemonInterop\Vocabulary;

final class Schema
{
    public const NAMESPACE_URI = 'https://schema.org/';
    public const AUDIO = self::NAMESPACE_URI . 'audio';

    /**
     * This vocabulary is not instantiated.
     */
    private function __construct()
    {
    }
}
