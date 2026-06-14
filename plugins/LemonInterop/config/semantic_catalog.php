<?php
declare(strict_types=1);

use LemonInterop\Vocabulary\LexInfo;
use LemonInterop\Vocabulary\Ontolex;

return [
    'properties' => [
        [
            'uri' => LexInfo::NUMBER,
            'label' => 'Grammatical number',
            'description' => 'The grammatical number represented by the form.',
            'kind' => 'object_property',
            'value_kind' => 'ontology_term',
            'domains' => [
                Ontolex::FORM,
            ],
            'options' => [
                [
                    'uri' => LexInfo::SINGULAR,
                    'label' => 'Singular',
                    'description' => null,
                    'deprecated' => false,
                ],
                [
                    'uri' => LexInfo::PLURAL,
                    'label' => 'Plural',
                    'description' => null,
                    'deprecated' => false,
                ],
                [
                    'uri' => LexInfo::DUAL,
                    'label' => 'Dual',
                    'description' => null,
                    'deprecated' => false,
                ],
            ],
            'required' => false,
            'repeatable' => false,
            'deprecated' => false,
        ],
        [
            'uri' => LexInfo::PART_OF_SPEECH,
            'label' => 'Part of speech',
            'description' => 'The grammatical category assigned to the lexical entry.',
            'kind' => 'object_property',
            'value_kind' => 'ontology_term',
            'domains' => [
                Ontolex::LEXICAL_ENTRY,
            ],
            'options' => [
                [
                    'uri' => LexInfo::NOUN,
                    'label' => 'Noun',
                    'description' => null,
                    'deprecated' => false,
                ],
                [
                    'uri' => LexInfo::VERB,
                    'label' => 'Verb',
                    'description' => null,
                    'deprecated' => false,
                ],
                [
                    'uri' => LexInfo::ADJECTIVE,
                    'label' => 'Adjective',
                    'description' => null,
                    'deprecated' => false,
                ],
                [
                    'uri' => LexInfo::ADVERB,
                    'label' => 'Adverb',
                    'description' => null,
                    'deprecated' => false,
                ],
            ],
            'required' => false,
            'repeatable' => false,
            'deprecated' => false,
        ],
    ],
];
