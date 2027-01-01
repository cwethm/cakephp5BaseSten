<?php
declare(strict_types=1);

namespace LemonInterop\Export;

use Normalizer;

/**
 * Checks a written representation against a language's alphabet (compared in NFD).
 * Letters are matched character by character; digraphs (ts, qw, ...) consist of allowed letters.
 */
final class AlphabetValidator
{
    /**
     * Fallback decomposition when ext-intl is missing (CakePHP itself requires intl; this is for CLI tooling).
     */
    private const FALLBACK_NFD = [
        'á' => "a\u{0301}", 'é' => "e\u{0301}", 'í' => "i\u{0301}", 'ó' => "o\u{0301}", 'ú' => "u\u{0301}",
        'Á' => "A\u{0301}", 'É' => "E\u{0301}", 'Í' => "I\u{0301}", 'Ó' => "O\u{0301}", 'Ú' => "U\u{0301}",
    ];

    /**
     * @param array{letters: list<string>, combining_marks: list<string>, allowed_punctuation: list<string>} $alphabet
     * @return list<string> the offending characters, each once, in order of first appearance (empty = valid)
     */
    public function invalidCharacters(string $value, array $alphabet): array
    {
        $allowed = array_flip(array_merge(
            $alphabet['letters'],
            array_map('mb_strtoupper', $alphabet['letters']),
            $alphabet['combining_marks'],
            $alphabet['allowed_punctuation'],
        ));
        $invalid = [];
        foreach (mb_str_split(self::nfd($value)) as $char) {
            if (!isset($allowed[$char]) && !in_array($char, $invalid, true)) {
                $invalid[] = $char;
            }
        }

        return $invalid;
    }

    /**
     * Decompose accented characters for alphabet comparison.
     */
    public static function nfd(string $value): string
    {
        if (class_exists(Normalizer::class)) {
            return (string)Normalizer::normalize($value, Normalizer::FORM_D);
        }

        return strtr($value, self::FALLBACK_NFD);
    }
}
