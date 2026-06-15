<?php
declare(strict_types=1);

namespace LanguageDictionary\Presentation;

final class CollationProfiles
{
    public const UCA_ROOT = 'uca_root';
    public const EN_CA = 'en_ca';
    public const SHS_ALPHABETICAL = 'shs_alphabetical';

    /** @var list<string> */
    public const ALL = [
        self::UCA_ROOT,
        self::EN_CA,
        self::SHS_ALPHABETICAL,
    ];

    /**
     * __construct method.
     */
    private function __construct()
    {
    }
}
