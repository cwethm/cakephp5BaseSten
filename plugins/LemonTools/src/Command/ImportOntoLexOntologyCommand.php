<?php
declare(strict_types=1);

namespace LemonTools\Command;

use Cake\Console\Arguments;
use Cake\Command\Command;
use Cake\Console\ConsoleIo;
use Cake\Datasource\FactoryLocator;
use EasyRdf\Graph;
use EasyRdf\RdfNamespace;
use Cake\Console\ConsoleOptionParser;

class ImportOntoLexOntologyCommand extends Command
{
    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser->setDescription('Unified import of lemon.rdf and lexinfo.ttl into normalized lemon_* tables.');
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $domainUriMap = [
            'http://www.w3.org/ns/lemon/ontolex#LexicalEntry'      => 'LexicalEntries',
            'http://www.w3.org/ns/lemon/ontolex#LexicalSense'      => 'LexicalSenses',
            'http://www.w3.org/ns/lemon/ontolex#Form'              => 'Forms',
            'http://www.w3.org/ns/lemon/ontolex#LexicalConcept'    => 'LexicalConcepts',
            'http://www.w3.org/ns/lemon/ontolex#MultiWordExpression' => 'MultiWordExpressions',
            'http://www.lemon-model.net/lemon#Form'                => 'Forms',
            'http://www.lemon-model.net/lemon#LexicalEntry'        => 'LexicalEntries',
            'http://www.lemon-model.net/lemon#LexicalSense'        => 'LexicalSenses',
            'http://www.lemon-model.net/lemon#Frame'               => 'Frames',
            'http://www.lemon-model.net/lemon#Argument'            => 'Arguments',
            'http://www.lemon-model.net/lemon#LexicalConcept'      => 'LexicalConcepts',
            'http://www.lemon-model.net/lemon#SenseDefinition'     => 'SenseDefinitions',
            'http://www.lemon-model.net/lemon#UsageExample'        => 'UsageExamples',
            'http://www.lemon-model.net/lemon#ComponentList'       => 'ComponentLists',
            'http://www.lemon-model.net/lemon#NodeConstituent'     => 'NodeConstituents',
            'http://www.lemon-model.net/lemon#LexicalContext'      => 'LexicalContexts',
            'http://www.lemon-model.net/lemon#MorphPattern'        => 'MorphPatterns',
            'http://www.lemon-model.net/lemon#MorphTransform'      => 'MorphTransforms',
            'http://www.lemon-model.net/lemon#SynRoleMarker'       => 'SynRoleMarkers',
            'http://www.lemon-model.net/lemon#LexicalTopic'        => 'LexicalTopics',
            'http://www.lemon-model.net/lemon#PhraseElement'       => 'PhraseElements',
            'http://www.lemon-model.net/lemon#Node'                => 'PhraseNodes',
            'http://www.lemon-model.net/lemon#PropertyValue'       => 'PropertyValues',

            // LexInfo classes (treated as attributes or metadata enums)
            'http://www.lexinfo.net/ontology/3.0/lexinfo#PartOfSpeech' => 'LexinfoValues',
            'http://www.lexinfo.net/ontology/3.0/lexinfo#Animacy'       => 'LexinfoValues',
            'http://www.lexinfo.net/ontology/3.0/lexinfo#Aspect'        => 'LexinfoValues',
            'http://www.lexinfo.net/ontology/3.0/lexinfo#Case'          => 'LexinfoValues',
            'http://www.lexinfo.net/ontology/3.0/lexinfo#Gender'        => 'LexinfoValues',
            'http://www.lexinfo.net/ontology/3.0/lexinfo#Mood'          => 'LexinfoValues',
            'http://www.lexinfo.net/ontology/3.0/lexinfo#Number'        => 'LexinfoValues',
            'http://www.lexinfo.net/ontology/3.0/lexinfo#Person'        => 'LexinfoValues',
            'http://www.lexinfo.net/ontology/3.0/lexinfo#Tense'         => 'LexinfoValues',
            'http://www.lexinfo.net/ontology/3.0/lexinfo#Voice'         => 'LexinfoValues',
            'http://www.lexinfo.net/ontology/3.0/lexinfo#Degree'        => 'LexinfoValues',
            'http://www.lexinfo.net/ontology/3.0/lexinfo#Register'      => 'LexinfoValues',
            'http://www.lexinfo.net/ontology/3.0/lexinfo#Definiteness'  => 'LexinfoValues',
            'http://www.lexinfo.net/ontology/3.0/lexinfo#Cliticness'    => 'LexinfoValues',
            'http://www.lexinfo.net/ontology/3.0/lexinfo#Frequency'     => 'LexinfoValues',
            'http://www.lexinfo.net/ontology/3.0/lexinfo#NormativeAuthorization' => 'LexinfoValues',
            // etc.
        ];

        RdfNamespace::set('lemon', 'http://www.lemon-model.net/lemon#');
        RdfNamespace::set('ontolex', 'http://www.w3.org/ns/lemon/ontolex#');
        RdfNamespace::set('lexinfo', 'http://www.lexinfo.net/ontology/3.0/lexinfo#');
        RdfNamespace::set('rdfs', 'http://www.w3.org/2000/01/rdf-schema#');
        RdfNamespace::set('rdf', 'http://www.w3.org/1999/02/22-rdf-syntax-ns#');
        RdfNamespace::set('owl', 'http://www.w3.org/2002/07/owl#');

        $graph = new Graph();
        $graph->parseFile(WWW_ROOT . 'rdf/lemon.rdf');
        $graph->parseFile(WWW_ROOT . 'rdf/lexinfo.ttl');

        $LemonAttributes = FactoryLocator::get('Table')->get('LanguageDictionary.LemonAttributes');
        $Labels = FactoryLocator::get('Table')->get('LanguageDictionary.LemonAttributeLabels');
        $Comments = FactoryLocator::get('Table')->get('LanguageDictionary.LemonAttributeComments');
        $Domains = FactoryLocator::get('Table')->get('LanguageDictionary.LemonAttributeDomains');
        $Ranges = FactoryLocator::get('Table')->get('LanguageDictionary.LemonAttributeRanges');
        $Relations = FactoryLocator::get('Table')->get('LanguageDictionary.LemonAttributeRelations');

        $props = array_merge(
            $graph->resourcesMatching('rdf:type', $graph->resource('owl:ObjectProperty')),
            $graph->resourcesMatching('rdf:type', $graph->resource('owl:DatatypeProperty'))
        );

        $io->out("Found " . count($props) . " RDF properties");

        foreach ($props as $prop) {
            $uri = $prop->getUri();
            if (!$uri) {
                $io->err("⚠️ Skipping blank node");
                continue;
            }
            $existing = $LemonAttributes->find()->where(['uri' => $uri])->first() ?? $LemonAttributes->newEmptyEntity();
            $existing->uri = $uri;
            $existing->local_name = basename($uri);
            $domains = $prop->allResources('rdfs:domain');
            foreach ($domains as $domain) {
                    if (isset($domainUriMap[$domainUri])) {
                        $existing->model_class = $domainUriMap[$domainUri];
                    }
            }   
            $existing->model_class = $existing->model_class ?: basename($uri) ;
            $LemonAttributes->saveOrFail($existing);

            foreach ($prop->allLiterals('rdfs:label') as $label) {
                $Labels->saveOrFail($Labels->newEntity([
                    'lemon_attribute_id' => $existing->id,
                    'language' => $label->getLang(),
                    'label' => $label->getValue()
                ]));
            }

            foreach ($prop->allLiterals('rdfs:comment') as $comment) {
                $Comments->saveOrFail($Comments->newEntity([
                    'lemon_attribute_id' => $existing->id,
                    'language' => $comment->getLang(),
                    'comment' => $comment->getValue()
                ]));
            }

            foreach ($prop->allResources('rdfs:domain') as $domain) {
                $domainUri = $domain->getUri();
                if ($domainUri) {
                    $Domains->saveOrFail($Domains->newEntity([
                        'lemon_attribute_id' => $existing->id,
                        'class_uri' => $domainUri
                    ]));

                    if (isset($domainUriMap[$domainUri])) {
                        $existing->model_class = $domainUriMap[$domainUri];
                    }
                }
            }


            foreach ((array) $prop->allResources('rdfs:range') as $range) {
                $uri = $range->getUri();
                if ($uri) {
                    $Ranges->saveOrFail($Ranges->newEntity([
                        'lemon_attribute_id' => $existing->id,
                        'range_class_uri' => $uri
                    ]));
                }
            }

            foreach (['rdfs:subPropertyOf', 'owl:inverseOf', 'owl:equivalentProperty'] as $rel) {
                foreach ((array) $prop->allResources($rel) as $target) {
                    $uri = $target->getUri();
                    if ($uri) {
                        $Relations->saveOrFail($Relations->newEntity([
                            'lemon_attribute_id' => $existing->id,
                            'related_uri' => $uri,
                            'relation_type' => $rel
                        ]));
                    }
                }
            }

            $io->out("✔ Imported: " . ($prop->getLiteral('rdfs:label', 'en')?->getValue() ?? basename($prop->getUri())));
        }

        $io->success('OntoLex & Lexinfo ontology import complete.');
        return Command::CODE_SUCCESS;
    }
}
