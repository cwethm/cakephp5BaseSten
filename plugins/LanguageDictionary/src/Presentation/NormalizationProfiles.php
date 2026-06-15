<?php
declare(strict_types=1);

namespace LanguageDictionary\Presentation;

final class NormalizationProfiles
{
    public const NFC = 'nfc';
    public const NFD = 'nfd';
    public const NFKC = 'nfkc';
    public const SHS_PRACTICAL = 'shs_practical';

    /** @var list<string> */
    public const ALL = [
        self::NFC,
        self::NFD,
        self::NFKC,
        self::SHS_PRACTICAL,
    ];

    /**
     * __construct method.
     */
    private function __construct()
    {
    }
}
