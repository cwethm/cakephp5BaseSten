<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Controller;

use Cake\ORM\Table;
use LanguageDictionary\Controller\LexicalEntriesController;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use ReflectionMethod;

class LexicalEntriesControllerTest extends TestCase
{
    public function testOptionalListReturnsEmptyArrayWhenLookupTableIsUnavailable(): void
    {
        $controller = new class extends LexicalEntriesController {
            public function __construct()
            {
            }

            public function fetchTable(?string $alias = null, array $options = []): Table
            {
                throw new RuntimeException('Lookup table missing: ' . $alias);
            }
        };

        $method = new ReflectionMethod($controller, 'optionalList');
        $method->setAccessible(true);
        $result = $method->invoke($controller, 'LanguageDictionary.EntryTypes');

        $this->assertSame([], $result);
    }
}
