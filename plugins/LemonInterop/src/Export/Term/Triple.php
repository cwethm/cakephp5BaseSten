<?php
declare(strict_types=1);

namespace LemonInterop\Export\Term;

final readonly class Triple
{
    /**
     * Create an RDF statement with an IRI or literal object.
     */
    public function __construct(
        public Iri $subject,
        public Iri $predicate,
        public Iri|Literal $object,
    ) {
    }
}
