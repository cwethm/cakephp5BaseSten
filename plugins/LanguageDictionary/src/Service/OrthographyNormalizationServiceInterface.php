<?php
declare(strict_types=1);

namespace LanguageDictionary\Service;

interface OrthographyNormalizationServiceInterface
{
    public function normalizeStoredValue(string $value, OrthographyContext $context): string;

    public function createSearchValue(string $value, OrthographyContext $context): string;

    public function createSortValue(string $value, OrthographyContext $context): string;
}
