<?php
declare(strict_types=1);

namespace LemonInterop\Vocabulary;

final class Dct
{
    public const NAMESPACE_URI = 'http://purl.org/dc/terms/';
    public const LANGUAGE = self::NAMESPACE_URI . 'language';
    public const TITLE = self::NAMESPACE_URI . 'title';
    public const DESCRIPTION = self::NAMESPACE_URI . 'description';
    public const SUBJECT = self::NAMESPACE_URI . 'subject';
    public const SOURCE = self::NAMESPACE_URI . 'source';
    public const LICENSE = self::NAMESPACE_URI . 'license';
    public const IS_PART_OF = self::NAMESPACE_URI . 'isPartOf';
    public const MODIFIED = self::NAMESPACE_URI . 'modified';

    /**
     * This vocabulary is not instantiated.
     */
    private function __construct()
    {
    }
}
