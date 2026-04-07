<?php
declare(strict_types=1);

namespace LemonInterop\Service;

class LemonSchemaAdapterService
{
    public function getSchemaMap(): array
    {
        return [
            'LexicalEntry' => [
                'properties' => [
                    'canonicalForm' => 'lemon:canonicalForm',
                    'sense' => 'lemon:sense',
                    'form' => 'lemon:form',
                    'entry_type' => [
                      'predicate' => 'lemon:entryType',
                      'values' => ['word', 'phrase', 'part'], // for now; later from RDF
                    ],
                    'partOfSpeech' => 'lexinfo:partOfSpeech',
                ],
            ],
            'LexicalForm' => [
                'properties' => [
                    'writtenRep' => 'lemon:writtenRep',
                    'language' => 'dct:language',
                ],
            ],
            'CanonicalForm' => [
                'properties' => [

                    // Required string input
                    'writtenRep' => [
                        'predicate' => 'lemon:writtenRep',
                        'type' => 'string',
                    ],

                    // Restored number field (single option constraint)
                    'number' => [
                        'predicate' => 'lexinfo:number',
                        'source' => [
                            'table' => 'LexinfoValues',
                            'category' => 'number',
                        ],
                        'constraints' => ['only' => ['singular']],
                    ],

                    // Person (unchanged, but for reference)
                    'person' => [
                        'predicate' => 'lexinfo:person',
                        'source' => [
                            'table' => 'LexinfoValues',
                            'category' => 'person',
                        ],
                        'constraints' => ['only' => ['first']],
                    ],

                    // Dialect: autocomplete badge selector using Languages
                    'dialect' => [
                        'predicate' => 'dct:language',
                        'type' => 'autocomplete',
                        'source' => [
                            'table' => 'Languages',
                            'labelField' => 'name',
                            'valueField' => 'id',
                            'searchField' => 'name',
                            'badgeField' => 'abbreviation',
                            'parentField' => 'parent_id',
                        ],
                        'display' => [
                            'type' => 'badge',
                            'compact' => [
                                'field' => 'abbreviation',
                                'tooltip' => 'name',
                            ],
                            'full' => [
                                'template' => '{parent} — {abbreviation}',
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    public function getPrefixes(): array
    {
        return [
            'lemon' => 'http://lemon-model.net/lemon#',
            'lexinfo' => 'http://www.lexinfo.net/ontology/3.0/lexinfo#',
            'ontolex' => 'http://www.w3.org/ns/lemon/ontolex#',
            'dct' => 'http://purl.org/dc/terms/',
        ];
    }

    public function resolve(string $rdfClassUri): ?array
    {
        $map = $this->getSchemaMap();

        foreach ($map as $localClass => $definition) {
            $classUri = $this->classUriFor($localClass);
            if ($classUri === $rdfClassUri) {
                return $definition;
            }
        }

        return null;
    }

    public function classUriFor(string $localModel): ?string
    {
    $map = [
        'LexicalEntry'    => 'ontolex:LexicalEntry',
        'LexicalForm'     => 'lemon:LexicalForm',
        'CanonicalForm'   => 'lemon:CanonicalForm',
        'Sense'           => 'ontolex:LexicalSense',
        'LexicalConcept'  => 'ontolex:LexicalConcept',
    ];

    return $map[$localModel] ?? null;
    }


}
