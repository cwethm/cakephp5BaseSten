<?php
declare(strict_types=1);

namespace LemonInterop\Vocabulary;

final class Rdfs
{
    public const NAMESPACE_URI = 'http://www.w3.org/2000/01/rdf-schema#';
    public const CLASS_ = self::NAMESPACE_URI . 'Class';
    public const LABEL = self::NAMESPACE_URI . 'label';
    public const COMMENT = self::NAMESPACE_URI . 'comment';
    public const DOMAIN = self::NAMESPACE_URI . 'domain';
    public const RANGE = self::NAMESPACE_URI . 'range';
    public const SUB_CLASS_OF = self::NAMESPACE_URI . 'subClassOf';

    private function __construct()
    {
    }
}
