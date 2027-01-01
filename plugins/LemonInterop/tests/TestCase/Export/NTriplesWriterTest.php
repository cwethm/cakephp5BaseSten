<?php
declare(strict_types=1);

namespace LemonInterop\Test\TestCase\Export;

use InvalidArgumentException;
use LemonInterop\Export\Term\Iri;
use LemonInterop\Export\Term\Literal;
use LemonInterop\Export\Term\Triple;
use LemonInterop\Export\Writer\NTriplesWriter;
use PHPUnit\Framework\TestCase;

class NTriplesWriterTest extends TestCase
{
    public function testEscapesLiteralsAndKeepsUnicode(): void
    {
        $stream = fopen('php://memory', 'w+');
        self::assertIsResource($stream);
        $count = (new NTriplesWriter())->write([
            new Triple(new Iri('https://x.test/s'), new Iri('https://x.test/p'), new Literal("say \"hi\"\n\\ sq̓wext", 'shs')),
            new Triple(new Iri('https://x.test/s'), new Iri('https://x.test/n'), new Literal('2', null, 'http://www.w3.org/2001/XMLSchema#integer')),
        ], $stream);
        rewind($stream);

        self::assertSame(2, $count);
        self::assertSame(
            "<https://x.test/s> <https://x.test/p> \"say \\\"hi\\\"\\n\\\\ sq̓wext\"@shs .\n"
            . "<https://x.test/s> <https://x.test/n> \"2\"^^<http://www.w3.org/2001/XMLSchema#integer> .\n",
            stream_get_contents($stream),
        );
    }

    public function testRejectsInvalidIris(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Iri('https://x.test/a b');
    }
}
