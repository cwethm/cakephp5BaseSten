<?php
declare(strict_types=1);

namespace LemonInterop\Export;

/**
 * Builds and validates BCP 47 tags: primary language, optional "fonipa" variant, optional private-use variety.
 * Example: ("shs", "eastern", phonetic) -> "shs-fonipa-x-eastern".
 */
final class LanguageTagBuilder
{
    private const BCP47 = '/^[a-z]{2,3}(-[a-z]{4})?(-([a-z]{2}|\d{3}))?'
        . '(-([a-z0-9]{5,8}|\d[a-z0-9]{3}))*(-x(-[a-z0-9]{1,8})+)?$/i';

    /**
     * @param \LemonInterop\Export\ExportConfig $config Source of suffix and variety mappings.
     */
    public function __construct(private readonly ExportConfig $config)
    {
    }

    /**
     * Returns null when no valid tag can be built (missing language tag, unknown variety); the caller reports it.
     */
    public function build(?string $primary, ?string $varietyCode = null, bool $phonetic = false): ?string
    {
        $primary = strtolower(trim((string)$primary));
        if ($primary === '') {
            return null;
        }

        $tags = $this->config->languageTags();
        $tag = $primary;
        if ($phonetic) {
            $tag .= (string)($tags['phonetic_suffix'] ?? '-fonipa');
        }
        if ($varietyCode !== null && $varietyCode !== '') {
            $suffix = $tags['varieties'][strtolower($varietyCode)] ?? null;
            if (!is_string($suffix)) {
                return null;
            }
            $tag .= '-' . $suffix;
        }

        return self::isValid($tag) ? $tag : null;
    }

    /**
     * Validate the supported subset of BCP 47 tags.
     */
    public static function isValid(string $tag): bool
    {
        return (bool)preg_match(self::BCP47, $tag);
    }
}
