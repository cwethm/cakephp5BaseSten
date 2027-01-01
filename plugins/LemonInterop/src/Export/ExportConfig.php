<?php
declare(strict_types=1);

namespace LemonInterop\Export;

use InvalidArgumentException;

/**
 * Typed access to config/ontolex_export.php. Pure: no Configure, no database.
 */
final class ExportConfig
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(private readonly array $config)
    {
        foreach (['base_uri', 'vocab_uri', 'entry_types', 'parts_of_speech', 'form_types', 'language_tags'] as $key) {
            if (!array_key_exists($key, $config)) {
                throw new InvalidArgumentException('ontolex_export config is missing "' . $key . '".');
            }
        }
    }

    /**
     * Load the PHP configuration array.
     */
    public static function fromFile(string $path): self
    {
        /** @var array<string, mixed> $config */
        $config = require $path;

        return new self($config);
    }

    /**
     * Get the base URI for exported resources.
     */
    public function baseUri(): string
    {
        return (string)$this->config['base_uri'];
    }

    /**
     * Get the namespace for STEN-specific terms.
     */
    public function vocabUri(): string
    {
        return (string)$this->config['vocab_uri'];
    }

    /**
     * Read an optional boolean flag, which defaults to false.
     */
    public function bool(string $key): bool
    {
        return (bool)($this->config[$key] ?? false);
    }

    /**
     * Normalises a code from a lookup table or a legacy text column:
     * "VerbPOS" -> "verb", "adv." -> "adv", "measure_word_or_classifier" -> "measure word or classifier".
     */
    public static function normaliseCode(?string $code): string
    {
        $code = trim((string)$code);
        $code = (string)preg_replace('/POS$/', '', $code);
        $code = mb_strtolower(trim(str_replace('_', ' ', $code)));

        return rtrim($code, '.');
    }

    /**
     * @return array<string, mixed>|null
     */
    public function entryType(?string $code): ?array
    {
        return $this->lookup('entry_types', $code);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function partOfSpeech(?string $code): ?array
    {
        return $this->lookup('parts_of_speech', $code);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function formType(?string $code): ?array
    {
        return $this->lookup('form_types', $code);
    }

    /**
     * Property IRI for a sense_definitions.definition_type code (e.g. gloss => sten:gloss); null when unmapped.
     */
    public function definitionType(?string $code): ?string
    {
        $entry = $this->lookup('definition_types', $code);

        return isset($entry['uri']) ? (string)$entry['uri'] : null;
    }

    /**
     * @return array<string, mixed>
     */
    public function languageTags(): array
    {
        /** @var array<string, mixed> $tags */
        $tags = $this->config['language_tags'];

        return $tags;
    }

    /**
     * @return array{letters: list<string>, combining_marks: list<string>, allowed_punctuation: list<string>}|null
     */
    public function alphabet(string $language): ?array
    {
        /** @var array{letters: list<string>, combining_marks: list<string>, allowed_punctuation: list<string>}|null $alphabet */
        $alphabet = $this->config['alphabet'][$language] ?? null;

        return $alphabet;
    }

    /**
     * Lexicon for entries in no dictionary (stage 1).
     *
     * @return array{key: string, language: string, iso6393: string|null, title: string|null}
     */
    public function defaultLexicon(): array
    {
        $lexicon = (array)($this->config['default_lexicon'] ?? []);

        return [
            'key' => (string)($lexicon['key'] ?? 'unassigned'),
            'language' => (string)($lexicon['language'] ?? 'und'),
            'iso6393' => isset($lexicon['iso_639_3']) ? (string)$lexicon['iso_639_3'] : null,
            'title' => isset($lexicon['title']) ? (string)$lexicon['title'] : null,
        ];
    }

    /**
     * BCP 47 tag to use for a languages.id whose bcp47_tag is NULL (e.g. English on live), until the data is fixed.
     */
    public function languageFallback(int $languageId): ?string
    {
        $fallback = $this->config['language_fallbacks'][$languageId] ?? null;

        return is_string($fallback) ? $fallback : null;
    }

    /**
     * @return list<int>
     */
    public function excludedIds(string $key): array
    {
        return array_values(array_map('intval', (array)($this->config[$key] ?? [])));
    }

    /**
     * @return array<string, mixed>|null
     */
    private function lookup(string $section, ?string $code): ?array
    {
        $wanted = self::normaliseCode($code);
        foreach ((array)$this->config[$section] as $key => $value) {
            if (self::normaliseCode((string)$key) === $wanted) {
                return is_array($value) ? $value : ['uri' => $value];
            }
        }

        return null;
    }
}
