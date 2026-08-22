<?php
declare(strict_types=1);

namespace App\Test\TestCase\LemonTools\Config;

use Cake\TestSuite\TestCase;
use InvalidArgumentException;
use LemonTools\Config\FormatterRegistry;

class FormatterRegistryTest extends TestCase
{
    public function testHasAndFormatDateFormatter(): void
    {
        $registry = new FormatterRegistry();

        $this->assertTrue($registry->has('date'));
        $this->assertSame('2026-06-12', $registry->format('date', '2026-06-12 10:11:12', ['format' => 'Y-m-d']));
    }

    public function testDefaultFormattersAssumeEscapedOutputByCaller(): void
    {
        $registry = new FormatterRegistry();

        foreach ($registry->list() as $name) {
            $this->assertFalse(
                $registry->isSafeHtml($name),
                sprintf('Formatter "%s" should default to non-safe output.', $name),
            );
        }
    }

    public function testFormatRejectsUnknownFormatterName(): void
    {
        $registry = new FormatterRegistry();

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Unknown formatter "not_registered".');

        $registry->format('not_registered', 'value');
    }
}
