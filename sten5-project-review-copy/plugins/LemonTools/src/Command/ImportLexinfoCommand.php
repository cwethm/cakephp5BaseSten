<?php
declare(strict_types=1);

namespace LemonTools\Command;

use Cake\Console\Arguments;
use Cake\Command\Command;
use Cake\Console\ConsoleIo;
use Cake\Datasource\FactoryLocator;
use Cake\Console\ConsoleOptionParser;
use EasyRdf\Graph;
use EasyRdf\Parser\Turtle;
use EasyRdf\RdfNamespace;

class ImportLexinfoCommand extends Command
{
    protected Graph $graph;

    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser->setDescription('Import lexinfo morphosyntactic properties and enumerated values into lemon_attributes and lexinfo_values.');
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        // RDF Namespaces
        RdfNamespace::set('lexinfo', 'http://www.lexinfo.net/ontology/3.0/lexinfo#');
        RdfNamespace::set('rdfs', 'http://www.w3.org/2000/01/rdf-schema#');
        RdfNamespace::set('rdf', 'http://www.w3.org/1999/02/22-rdf-syntax-ns#');

        // Load RDF
        $this->graph = new Graph();
        $ttlPath = WWW_ROOT . 'rdf/lexinfo.ttl';
        if (!file_exists($ttlPath)) {
            $io->err("Missing file: $ttlPath");
            return Command::CODE_ERROR;
        }

        $parser = new Turtle();
        $parser->parse($this->graph, file_get_contents($ttlPath), 'turtle', $ttlPath);
        $io->out("Graph contains " . count($this->graph->resources()) . " resources.");

        $LemonAttributes = FactoryLocator::get('Table')->get('LanguageDictionary.LemonAttributes');
        $LexinfoValues = FactoryLocator::get('Table')->get('LanguageDictionary.LexinfoValues');

        $LemonAttributes->deleteAll([]);
        $LexinfoValues->deleteAll([]);

        $morphPropUri = 'http://www.lexinfo.net/ontology/3.0/lexinfo#morphosyntacticProperty';
        $props = $this->graph->resourcesMatching('rdfs:subPropertyOf', $this->graph->resource($morphPropUri));

        $io->out("Found " . count($props) . " properties to import");

        foreach ($props as $prop) {
            $uri = $prop->getUri();
            if (!$uri) {
                $io->err("🚨 Skipping property with no URI");
                continue;
            }

            $label = $prop->getLiteral('rdfs:label', 'en')?->getValue() ?? basename($uri);
            $desc = $prop->getLiteral('rdfs:comment', 'en')?->getValue();
            $range = $prop->getResource('rdfs:range')?->getUri();
            $parent = $prop->getResource('rdfs:subPropertyOf')?->getUri();

            $attr = $LemonAttributes->find()->where(['uri' => $uri])->first() ?? $LemonAttributes->newEmptyEntity();

            $data = [
                'uri' => $uri,
                'local_name' => $label,
                'description' => $desc,
                'rdf_datatype' => null,
                'range_class' => $range,
                'parent_class' => $parent,
                'model_class' => 'LexicalForm',
            ];

            if (empty($data['uri'])) {
                $io->err("🚨 Attribute missing URI before save: " . json_encode($data));
                continue;
            }

            $attr = $LemonAttributes->patchEntity($attr, $data);
            if ($attr->getErrors()) {
                $io->err("❌ Validation errors for $uri: " . json_encode($attr->getErrors()));
                continue;
            }

            $LemonAttributes->saveOrFail($attr);
            $io->out("✔ Imported: {$label}");

            // Handle enumerated values
            if ($range) {
                $rangeRes = $this->graph->resource($range);
                $enums = $this->graph->resourcesMatching('rdf:type', $rangeRes);
                foreach ($enums as $enum) {
                    $enumUri = $enum->getUri();
                    if (!$enumUri) {
                        continue;
                    }

                    $enumLabel = $enum->getLiteral('rdfs:label', 'en')?->getValue() ?? basename($enumUri);
                    $enumDesc = $enum->getLiteral('rdfs:comment', 'en')?->getValue();

                    if (!$LexinfoValues->exists(['uri' => $enumUri])) {
                        $LexinfoValues->save($LexinfoValues->newEntity([
                            'uri' => $enumUri,
                            'label' => $enumLabel,
                            'category' => $label,
                            'description' => $enumDesc,
                        ]));
                        $io->out("   ↳ Enum: $enumLabel");
                    }
                }
            }
        }

        $io->success('Lexinfo RDF import complete.');
        return Command::CODE_SUCCESS;
    }
}
