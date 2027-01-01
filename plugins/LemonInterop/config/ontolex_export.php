<?php
declare(strict_types=1);

/**
 * OntoLex-Lemon export configuration (draft v2, 2026-12-31). Read by LemonInterop\Export\ExportConfig.
 * Values come from the legacy dump (see sten-ontolex-lemon-mapping.md, Appendix A).
 * Entries marked 'review' => true need owner approval before publication.
 */

use LemonInterop\Vocabulary\LexInfo;
use LemonInterop\Vocabulary\Ontolex;
use LemonInterop\Vocabulary\Skos;

// Local variables, not top-level const: CakePHP and PHPUnit may load this file more than once.
$lexinfo = LexInfo::NAMESPACE_URI;
$ontolex = Ontolex::NAMESPACE_URI;
$sten = 'https://data.example.org/sten/ns#';

return [
    'base_uri' => 'https://data.example.org/sten/id/', // dummy base: never publish data exported with it
    'vocab_uri' => $sten,
    'export_creators' => false, // decision 5: later, with per-person consent
    'export_sense_references' => false, // decision 4: later
    'ordering' => 'sten:order', // decision 6 (proposed)

    // Stage 1: lexicon for entries that belong to no dictionary (102 on live).
    'default_lexicon' => [
        'key' => 'unassigned-shs',
        'language' => 'shs',
        'iso_639_3' => 'shs',
        'title' => 'STEN entries not yet in a dictionary',
    ],
    'include_drafts' => false, // stage 1 command passes --include-drafts; stage 2 requires published + public

    'entry_types' => [
        'word' => ['uri' => $ontolex . 'Word'],
        'phrase' => ['uri' => $ontolex . 'MultiwordExpression'],
        // The 6 'part' entries are lexical suffixes (-éke7, -ékst, ...); their legacy AdjectivePOS is ignored.
        'part' => [
            'uri' => $ontolex . 'Affix',
            'suppress_part_of_speech' => true,
            // Affix type comes from LexInfo term elements: affix, prefix, suffix, infix (no circumfix in LexInfo 3.0).
            'features' => [$lexinfo . 'termElement' => $lexinfo . 'suffix'],
        ],
        // Not exported (owner decision): duplicate saves such as tse7qwéqwes (ids 8664-8669).
        '0' => ['skip' => true],
        // Live lookup code for the same records (Devin review).
        'unspecified' => ['skip' => true],
    ],

    // Normalisation before lookup: strip trailing "POS", trim, lower-case, strip trailing ".".
    'parts_of_speech' => [
        'verb' => ['uri' => $lexinfo . 'verb'],
        'noun' => ['uri' => $lexinfo . 'noun'],
        'adjective' => ['uri' => $lexinfo . 'adjective'],
        'adverb' => ['uri' => $lexinfo . 'adverb'],
        'adv' => ['uri' => $lexinfo . 'adverb'],
        'pronouns' => ['uri' => $lexinfo . 'pronoun'],
        'pronoun' => ['uri' => $lexinfo . 'pronoun'],
        'determiner' => ['uri' => $lexinfo . 'determiner'],
        'conjunction' => ['uri' => $lexinfo . 'conjunction'],
        'interjection' => ['uri' => $lexinfo . 'interjection'],
        'preposition' => ['uri' => $lexinfo . 'preposition'],
        // Decided per entry (legacy label "Deictic" kept as skos:historyNote): 6273 yen, 6276 yenke.
        'deictic' => ['per_entry' => [
            6273 => $lexinfo . 'demonstrativePronoun',
            6276 => $lexinfo . 'particle',
        ], 'history_note' => "Previously labelled 'Deictic' in the STEN database."],
        // Clitic status is a LexInfo feature, not a part of speech (entry 997 "kukw l.").
        'clitic' => ['uri' => $lexinfo . 'particle', 'features' => [$lexinfo . 'cliticness' => $lexinfo . 'yes']],
        // Entry 8389 "kellés t̓e sq̓wext" is a measure phrase: fix its entry type to phrase; no part of speech.
        'measure word or classifier' => ['uri' => null, 'review' => true],
        // Legacy placeholders in dump-derived rows: export without ontolex partOfSpeech.
        'null' => ['uri' => null],
        '?' => ['uri' => null],
        '!' => ['uri' => null],
        'nat' => ['uri' => null],
        // '' still reported as no_part_of_speech for data cleanup.
    ],

    'form_types' => [
        'canonical' => ['role' => 'canonicalForm'],
        'lexicalform' => ['role' => 'otherForm'],
        'plural_form' => ['role' => 'otherForm', 'features' => [$lexinfo . 'number' => $lexinfo . 'plural']],
        'unknown' => ['role' => 'otherForm', 'review' => true],
        'other' => ['role' => 'otherForm', 'review' => true],
        // Decided: becomes a separate entry linked by a dialectal-variant relation (needs a data migration first).
        'language_variation' => ['role' => 'separateEntry', 'relation' => $sten . 'dialectalVariant'],
        'spelling_variant' => [
            'role' => 'representationOfCanonical',
            'property' => $ontolex . 'writtenRep',
            'review' => true,
        ],
        'phonetic_form' => [
            'role' => 'representationOfCanonical',
            'property' => $ontolex . 'phoneticRep',
            'tag_suffix' => '-fonipa',
        ],
        'translateable_as' => ['role' => 'gloss', 'property' => $sten . 'gloss', 'review' => true],
        'query_string_form' => ['role' => 'skip'],
    ],

    'representation_types' => [
        'written' => $ontolex . 'writtenRep',
        'phonetic' => $ontolex . 'phoneticRep',
        'ipa' => $ontolex . 'phoneticRep',
    ],

    // English has bcp47_tag = NULL on live: fallback until the languages table is fixed (stage 2).
    'language_fallbacks' => [2 => 'en'],

    'definition_types' => [
        'gloss' => $sten . 'gloss',
        'definition' => Skos::DEFINITION,
    ],

    // Language tags: one Secwepemctsin orthography, so no orthography subtag (decision 3).
    'language_tags' => [
        'default' => 'shs',
        'varieties' => ['eastern' => 'x-eastern', 'western' => 'x-western', 'northern' => 'x-northern'],
        'phonetic_suffix' => '-fonipa',
    ],

    // Secwepemctsin alphabet (owner, 2026-12-31). Compared in NFD; U+0313 glottalization, U+0301 stress.
    'alphabet' => [
        'shs' => [
            'letters' => ['a', 'e', 'i', 'o', 'u', 'h', 'k', 'l', 'm', 'n', 'p', 's', 't', 'w', 'y',
                'q', 'c', 'x', 'g', 'r', '7'],
            'combining_marks' => ["\u{0313}", "\u{0301}"],
            'allowed_punctuation' => [' ', '-'],
        ],
    ],

    // Archived and excluded everywhere (owner decision): 19 unplaceable linguistic_descriptions rows.
    'excluded_linguistic_descriptions' => array_merge(range(2708, 2723), [2727, 2728, 2729]),
];
