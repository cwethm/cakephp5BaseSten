<?php
declare(strict_types=1);

namespace LemonInterop\Export\Writer;

use LemonInterop\Export\Term\Iri;
use LemonInterop\Export\Term\Literal;

/**
 * Streaming N-Triples writer (W3C N-Triples). One triple per line, nothing buffered.
 */
final class NTriplesWriter
{
    /**
     * @param iterable<\LemonInterop\Export\Term\Triple> $triples
     * @param resource $stream
     * @return int number of triples written
     */
    public function write(iterable $triples, $stream): int
    {
        $count = 0;
        foreach ($triples as $triple) {
            fwrite(
                $stream,
                self::term($triple->subject) . ' ' . self::term($triple->predicate) . ' '
                . self::term($triple->object) . " .\n",
            );
            $count++;
        }

        return $count;
    }

    /**
     * Format an RDF term in N-Triples syntax.
     */
    public static function term(Iri|Literal $term): string
    {
        if ($term instanceof Iri) {
            return '<' . $term->value . '>';
        }
        $out = '"' . self::escape($term->value) . '"';
        if ($term->language !== null) {
            return $out . '@' . $term->language;
        }
        if ($term->datatype !== null) {
            return $out . '^^<' . $term->datatype . '>';
        }

        return $out;
    }

    /**
     * Escape the contents of a quoted RDF literal.
     */
    public static function escape(string $value): string
    {
        return strtr($value, ['\\' => '\\\\', '"' => '\\"', "\n" => '\\n', "\r" => '\\r', "\t" => '\\t']);
    }
}
