<?php
declare(strict_types=1);

namespace LanguageDictionary\Service;

interface OrthographyNormalizationServiceInterface
{
    /**
     * normalizeStoredValue method.
     */
    public function normalizeStoredValue(string $value, OrthographyContext $context): string;

    /**
     * createSearchValue method.
     */
    public function createSearchValue(string $value, OrthographyContext $context): string;

    /**
     * createSortValue method.
     */
    public function createSortValue(string $value, OrthographyContext $context): string;
}
