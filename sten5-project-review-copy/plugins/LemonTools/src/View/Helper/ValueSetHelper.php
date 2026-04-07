<?php
declare(strict_types=1);

namespace LemonTools\View\Helper;

use Cake\View\Helper;

class ValueSetHelper extends Helper
{
    /**
     * Core mapping of known fields to valuesets
     */
    protected array $valueSets = [
        'lexical_category' => [
            'noun' => 'Noun',
            'verb' => 'Verb',
            'adjective' => 'Adjective',
            'adverb' => 'Adverb',
            'pronoun' => 'Pronoun',
            'preposition' => 'Preposition',
            'conjunction' => 'Conjunction',
            'interjection' => 'Interjection',
            // Extend as needed
        ],
        'language' => [
            'en' => 'English',
            'fr' => 'French',
            'es' => 'Spanish',
            'und' => 'Undetermined',
            // ISO 639-1 codes (expand later)
        ],
        'sense_relation' => [
            'synonym' => 'Synonym',
            'antonym' => 'Antonym',
            'hypernym' => 'Hypernym',
            'hyponym' => 'Hyponym',
            'related' => 'Related Term',
        ],
    ];

    /**
     * Fetch allowed options for a field
     *
     * @param string $field
     * @return array|null
     */
    public function getOptions(string $field): ?array
    {
        $field = strtolower($field);

        return $this->valueSets[$field] ?? null;
    }
}
