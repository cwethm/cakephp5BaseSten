<?php
declare(strict_types=1);

namespace LemonInterop\Test\TestCase\Export;

use LemonInterop\Export\AlphabetValidator;
use LemonInterop\Export\ExportConfig;
use PHPUnit\Framework\TestCase;

class AlphabetValidatorTest extends TestCase
{
    /**
     * @var array{letters: list<string>, combining_marks: list<string>, allowed_punctuation: list<string>}
     */
    private array $alphabet;

    protected function setUp(): void
    {
        $alphabet = ExportConfig::fromFile(__DIR__ . '/../../../config/ontolex_export.php')->alphabet('shs');
        self::assertNotNull($alphabet);
        $this->alphabet = $alphabet;
    }

    public function testAcceptsWordsWithGlottalisationStressAndHyphens(): void
    {
        $validator = new AlphabetValidator();

        foreach (['ápels', 'ep7ápels', 'sq̓wext', 'Secwépemc', '-ékst', 'kellés t̓e sq̓wext'] as $word) {
            self::assertSame([], $validator->invalidCharacters($word, $this->alphabet), $word);
        }
    }

    public function testReportsCharactersOutsideTheAlphabet(): void
    {
        $validator = new AlphabetValidator();

        self::assertSame(['.'], $validator->invalidCharacters('kukw  l.', $this->alphabet));
        self::assertSame([';'], $validator->invalidCharacters('péwel; péwrel', $this->alphabet));
        self::assertSame(['(', 'D', 'd', ')'], $validator->invalidCharacters('sq̓wyitsk (D d)', $this->alphabet));
        self::assertSame(["\u{0081}"], $validator->invalidCharacters("Su\u{0081}ícwe", $this->alphabet));
    }
}
