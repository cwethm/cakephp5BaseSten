<?php
declare(strict_types=1);

namespace LemonInterop\Semantic;

enum SemanticValueKind: string
{
    case ONTOLOGY_TERM = 'ontology_term';
    case LITERAL = 'literal';
    case LANGUAGE_TAGGED_LITERAL = 'language_tagged_literal';
    case IRI = 'iri';
}
