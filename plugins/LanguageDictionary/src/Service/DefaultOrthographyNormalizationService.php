<?php
declare(strict_types=1);

namespace LanguageDictionary\Service;

use Normalizer;

class DefaultOrthographyNormalizationService implements OrthographyNormalizationServiceInterface
{
    /**
     * normalizeStoredValue method.
     */
    public function normalizeStoredValue(string $value, OrthographyContext $context): string
    {
        $normalized = $this->normalizeNfc($value);

        if ($context->normalizationProfile === 'shs_practical') {
            // Normalize apostrophe/glottal variants for consistent storage while preserving intent.
            $normalized = str_replace(["\u{2019}", "\u{02BC}"], "'", $normalized);
        }

        return $normalized;
    }

    /**
     * createSearchValue method.
     */
    public function createSearchValue(string $value, OrthographyContext $context): string
    {
        $normalized = $this->normalizeStoredValue($value, $context);

        return mb_strtolower($normalized);
    }

    /**
     * createSortValue method.
     */
    public function createSortValue(string $value, OrthographyContext $context): string
    {
        return $this->createSearchValue($value, $context);
    }

    /**
     * normalizeNfc method.
     */
    private function normalizeNfc(string $value): string
    {
        if (class_exists(Normalizer::class)) {
            $result = Normalizer::normalize($value, Normalizer::FORM_C);
            if (is_string($result)) {
                return $result;
            }
        }

        return $value;
    }
}
