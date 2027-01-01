<?php
declare(strict_types=1);

namespace LanguageDictionary\Service;

final class OrthographyContext
{
    /**
     * __construct method.
     */
    public function __construct(
        public readonly string $normalizationProfile,
        public readonly string $collationProfile,
        public readonly string $languageTag,
    ) {
    }
}
