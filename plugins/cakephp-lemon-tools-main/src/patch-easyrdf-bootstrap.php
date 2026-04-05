<?php

declare(strict_types=1);

// Register patched RDF/XML parser to avoid dynamic property deprecation
if (class_exists('\EasyRdf\Parser\Registry')) {
    \EasyRdf\Parser\Registry::set('rdfxml', \LemonTools\Patch\RdfXml::class);
}
