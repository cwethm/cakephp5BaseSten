<?php
namespace LemonTools\Service;

use EasyRdf\Graph;
use EasyRdf\RdfNamespace;
use EasyRdf\Resource;
use LemonTools\Patch\RdfXml;
use EasyRdf\Parser\Turtle;

class RdfGraphService
{
    protected Graph $graph;

    // public function __construct(string $rdfPath)
    // {
    //     RdfNamespace::set('lemon', 'http://www.lemon-model.net/lemon#');
    //     RdfNamespace::set('ontolex', 'http://www.w3.org/ns/lemon/ontolex#');
    //     RdfNamespace::set('lexinfo', 'http://www.lexinfo.net/ontology/2.0/lexinfo#');
    //     RdfNamespace::set('rdfs', 'http://www.w3.org/2000/01/rdf-schema#');
    //     RdfNamespace::set('rdf', 'http://www.w3.org/1999/02/22-rdf-syntax-ns#');

    //     $this->graph = new Graph();
    //     $this->graph->parseFile($rdfPath);
    // }
    public function __construct(string $lemonPath, string $lexinfoPath = null)
    {
        RdfNamespace::set('lemon', 'http://www.lemon-model.net/lemon#');
        RdfNamespace::set('ontolex', 'http://www.w3.org/ns/lemon/ontolex#');
        RdfNamespace::set('lexinfo', 'http://www.lexinfo.net/ontology/2.0/lexinfo#');
        RdfNamespace::set('rdfs', 'http://www.w3.org/2000/01/rdf-schema#');
        RdfNamespace::set('rdf', 'http://www.w3.org/1999/02/22-rdf-syntax-ns#');

        $this->graph = new Graph();

        $xmlParser = new RdfXml();
        $xmlParser->parse($this->graph, file_get_contents($lemonPath), 'rdfxml', $lemonPath);

        if ($lexinfoPath && file_exists($lexinfoPath)) {
            $ttlParser = new Turtle();
            $ttlParser->parse($this->graph, file_get_contents($lexinfoPath), 'turtle', $lexinfoPath);
        }

        // $this->graph = new Graph();
        // $this->graph->parseFile($lemonPath);
        // if ($lexinfoPath && file_exists($lexinfoPath)) {
        //     $this->graph->parseFile($lexinfoPath);
        // }
    }

    // public function getPropertiesForClass(string $classUri): array
    // {
    //     $classUris = $this->getAllSuperClasses($classUri);
    //     $classUris[] = $classUri; // include self

    //     $results = [];

    //     foreach ($classUris as $uri) {
    //         $props = $this->graph->resourcesMatching('rdfs:domain', $uri);
    //         foreach ($props as $property) {
    //             $label = $property->label() ?? $this->shorten($property->getUri());
    //             $results[$property->getUri()] = [
    //                 'uri' => $property->getUri(),
    //                 'label' => $label
    //             ];
    //         }
    //     }

    //     return array_values($results);
    // }
// public function getPropertiesForClass(string $classUri): array
// {
//     $properties = [];
//     $results = [];
//     // Include not just direct domain matches, but also domains of superclasses
//     $domains = [$classUri];

//     foreach ($graph->resourcesMatching('rdfs:subClassOf') as $subclass) {
//         if ($subclass->get('rdfs:subClassOf')?->getUri() === $classUri) {
//             $domains[] = $subclass->getUri();
//         }
//     }
//     foreach($domains as $domain)
//     {
//         // Find all properties where the domain is the given class
//         $query = "
//             SELECT ?prop ?label ?comment
//             WHERE {
//                 ?prop a rdf:Property .
//                 ?prop rdfs:domain <$domain> .

//                 OPTIONAL { ?prop rdfs:label ?label . }
//                 OPTIONAL { ?prop rdfs:comment ?comment . }
//             }
//         ";
//         $result = $this->graph->sparqlQuery($query); 
//         foreach ($result as $row) {
//             $properties[] = [
//                 'uri' => (string) $row->prop,
//                 'label' => isset($row->label) ? (string) $row->label : basename((string) $row->prop),
//                 'description' => isset($row->comment) ? (string) $row->comment : null,
//             ];
//         }
//     }

//     return $properties;
// }
public function getInstancesOfType(string $typeUri, string $lang = 'en'): array
{
    $resources = $this->graph->resourcesMatching('rdf:type', $this->graph->resource($typeUri));

    $results = [];
    foreach ($resources as $res) {
        $label = $res->getLiteral('rdfs:label', $lang)?->getValue() ?? basename($res->getUri());
        $results[$res->getUri()] = $label;
    }

    return $results;
}

    public function getPropertiesForClass(string $classUri): array
    {
        $properties = [];

        $graph = $this->graph;
        $classResource = $graph->resource($classUri);

        // Start with the original class URI
        $domainUris = [$classUri];

        // Include subclasses of this class
        foreach ($graph->resourcesMatching('rdfs:subClassOf') as $candidate) {
            $superClass = $candidate->get('rdfs:subClassOf');
            if ($superClass && $superClass->getUri() === $classUri) {
                $domainUris[] = $candidate->getUri();
            }
        }

        // Loop through all properties in the graph
        foreach ($graph->allOfType('rdf:Property') as $property) {
            $domain = $property->get('rdfs:domain');

            if ($domain && in_array($domain->getUri(), $domainUris, true)) {
                $uri = $property->getUri();
                $label = $property->get('rdfs:label') ?? basename($uri);
                $comment = $property->get('rdfs:comment') ?? null;
                $range = $property->get('rdfs:range')?->getUri();

                $properties[] = [
                    'uri' => $uri,
                    'label' => (string)$label,
                    'comment' => $comment,
                    'range' => $range,
                ];
            }
        }

        return $properties;
    }


    protected function getAllSuperClasses(string $uri, array $visited = []): array
    {
        if (in_array($uri, $visited, true)) {
            return [];
        }

        $visited[] = $uri;
        $resource = $this->graph->resource($uri);

        $parents = [];
        foreach ((array) $resource->all('rdfs:subClassOf') as $super) {
            $superUri = $super instanceof Resource ? $super->getUri() : (string)$super;
            $parents[] = $superUri;
            $parents = array_merge($parents, $this->getAllSuperClasses($superUri, $visited));
        }

        return array_unique($parents);
    }

    protected function shorten(string $uri): string
    {
        foreach (RdfNamespace::namespaces() as $prefix => $ns) {
            if (str_starts_with($uri, $ns)) {
                return $prefix . ':' . substr($uri, strlen($ns));
            }
        }
        return $uri;
    }

    public function getSubPropertiesOf(string $parentUri): array
    {
        $properties = [];

        $graph = $this->graph;

        $matches = $graph->resourcesMatching('rdfs:subPropertyOf', $graph->resource($parentUri));

        foreach ($matches as $property) {
            $uri = $property->getUri();
            $label = $property->get('rdfs:label') ?? basename($uri);
            $comment = $property->get('rdfs:comment') ?? null;

            $properties[] = [
                'uri' => $uri,
                'label' => (string)$label,
                'comment' => $comment,
            ];
        }

        return $properties;
    }

}
