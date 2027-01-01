<?php
declare(strict_types=1);

namespace LemonInterop\Export\Term;

use InvalidArgumentException;

/**
 * An absolute IRI. Rejects characters that are illegal in N-Triples/Turtle IRIs.
 */
final readonly class Iri
{
    /**
     * @throws \InvalidArgumentException If the value is not a valid absolute IRI.
     */
    public function __construct(public string $value)
    {
        if (
            $value === ''
            || !preg_match('#^[a-zA-Z][a-zA-Z0-9+.-]*:#', $value)
            || preg_match('/[\x00-\x20<>"{}|^`\\\\]/', $value)
        ) {
            throw new InvalidArgumentException('Invalid IRI: ' . $value);
        }
    }
}
