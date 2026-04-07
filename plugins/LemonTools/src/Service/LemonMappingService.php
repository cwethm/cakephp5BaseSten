<?php
declare(strict_types=1);

namespace LemonTools\Service;

class LemonMappingService
{
    /**
     * Maps CakePHP Entity Classes to Ontolex-Lemon Class URIs
     */
    protected static array $entityMappings = [
        'LanguageDictionary\Model\Entity\LexicalEntry' => 'ontolex:LexicalEntry',
        'LanguageDictionary\Model\Entity\Form' => 'ontolex:Form',
        'LanguageDictionary\Model\Entity\Sense' => 'ontolex:LexicalSense',
        // Extendable later
    ];

    /**
     * Maps CakePHP Association Names to Ontolex-Lemon Property URIs
     */
    protected static array $associationMappings = [
        'Forms' => 'ontolex:form',
        'Senses' => 'ontolex:sense',
        'CanonicalForm' => 'ontolex:canonicalForm', // virtual over Forms with type=CanonicalForm
        // Extendable
    ];

    /**
     * Maps specific database fields to RDF properties
     */
protected static array $fieldMappings = [
    'LanguageDictionary\Model\Entity\LexicalEntry' => [
        'name' => 'ontolex:canonicalForm',  // placeholder
        'translated' => 'skos:altLabel',
        'part_of_speech' => 'lexinfo:partOfSpeech',
        'language_id' => 'dct:language',
        'created' => 'dct:created',
        'modified' => 'dct:modified',
        'entry_type' => 'ontolex:entryType',  // Optional custom mapping
    ],
    'LanguageDictionary\Model\Entity\Form' => [
        'form_type' => 'ontolex:type',
        'written_representation' => 'ontolex:writtenRep',
        'language_id' => 'dct:language',
        'created' => 'dct:created',
        'modified' => 'dct:modified',
    ],
    'LanguageDictionary\Model\Entity\Sense' => [
        'definition' => 'skos:definition',
        'reference' => 'dct:references', // If intended
        'created' => 'dct:created',
        'modified' => 'dct:modified',
    ],
];

    /**
     * Get Ontolex class URI from an entity class name
     */
    public static function getOntologyClass(string $entityClass): ?string
    {
        return static::$entityMappings[$entityClass] ?? null;
    }

    /**
     * Get Ontolex property URI from an association name
     */
    public static function getOntologyProperty(string $associationName): ?string
    {
        return static::$associationMappings[$associationName] ?? null;
    }

    /**
     * Get Ontology property URI from a database field name
     *
     * @param string $entityClass
     * @param string $field
     * @return string|null
     */
    public static function getOntologyField(string $entityClass, string $field): ?string
    {
        return static::$fieldMappings[$entityClass][$field] ?? null;
    }
}
