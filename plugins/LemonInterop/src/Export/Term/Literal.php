<?php
declare(strict_types=1);

namespace LemonInterop\Export\Term;

use InvalidArgumentException;

/**
 * An RDF literal: language-tagged, typed, or plain (xsd:string). Language and datatype are exclusive.
 */
final readonly class Literal
{
    /**
     * @throws \InvalidArgumentException For invalid UTF-8 or conflicting language and datatype.
     */
    public function __construct(
        public string $value,
        public ?string $language = null,
        public ?string $datatype = null,
    ) {
        if ($language !== null && $datatype !== null) {
            throw new InvalidArgumentException('A literal cannot have both a language tag and a datatype.');
        }
        if (!mb_check_encoding($value, 'UTF-8')) {
            throw new InvalidArgumentException('Literal is not valid UTF-8.');
        }
    }
}
