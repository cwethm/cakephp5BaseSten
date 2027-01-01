<?php
declare(strict_types=1);

namespace LemonInterop\Export\Writer;

use LemonInterop\Export\Term\Iri;
use LemonInterop\Export\Term\Literal;

/**
 * Streaming Turtle writer. Consecutive triples with the same subject are grouped with ";".
 * Output order is the input order, so a deterministic mapper gives byte-identical files.
 */
final class TurtleWriter
{
    /**
     * @param array<string, string> $prefixes prefix => namespace IRI
     */
    public function __construct(private readonly array $prefixes)
    {
    }

    /**
     * @param iterable<\LemonInterop\Export\Term\Triple> $triples
     * @param resource $stream
     * @return int number of triples written
     */
    public function write(iterable $triples, $stream): int
    {
        foreach ($this->prefixes as $prefix => $namespace) {
            fwrite($stream, '@prefix ' . $prefix . ': <' . $namespace . "> .\n");
        }
        fwrite($stream, "\n");

        $count = 0;
        $subject = null;
        foreach ($triples as $triple) {
            $object = $triple->object instanceof Iri ? $this->iri($triple->object) : $this->literal($triple->object);
            $predicate = $triple->predicate->value === 'http://www.w3.org/1999/02/22-rdf-syntax-ns#type'
                ? 'a'
                : $this->iri($triple->predicate);
            if ($subject === $triple->subject->value) {
                fwrite($stream, " ;\n    " . $predicate . ' ' . $object);
            } else {
                if ($subject !== null) {
                    fwrite($stream, " .\n\n");
                }
                $subject = $triple->subject->value;
                fwrite($stream, $this->iri($triple->subject) . "\n    " . $predicate . ' ' . $object);
            }
            $count++;
        }
        if ($subject !== null) {
            fwrite($stream, " .\n");
        }

        return $count;
    }

    /**
     * Use a prefixed name when the local part is safe to abbreviate.
     */
    private function iri(Iri $iri): string
    {
        foreach ($this->prefixes as $prefix => $namespace) {
            if (str_starts_with($iri->value, $namespace)) {
                $local = substr($iri->value, strlen($namespace));
                if (preg_match('/^[A-Za-z_][A-Za-z0-9_-]*$/', $local)) {
                    return $prefix . ':' . $local;
                }
            }
        }

        return '<' . $iri->value . '>';
    }

    /**
     * Format a Turtle literal with an optional language or datatype.
     */
    private function literal(Literal $literal): string
    {
        $out = '"' . NTriplesWriter::escape($literal->value) . '"';
        if ($literal->language !== null) {
            return $out . '@' . $literal->language;
        }
        if ($literal->datatype !== null) {
            return $out . '^^' . $this->iri(new Iri($literal->datatype));
        }

        return $out;
    }
}
