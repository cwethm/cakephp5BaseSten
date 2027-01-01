<?php
declare(strict_types=1);

namespace App\Test\TestCase\LemonTools\Config;

use Cake\TestSuite\TestCase;
use LemonTools\Config\CompatibilityLayer;

class CompatibilityLayerTest extends TestCase
{
    public function testApplyMapsDeprecatedKeysAndCollectsWarnings(): void
    {
        $layer = new CompatibilityLayer();

        $normalized = $layer->apply([
            'model' => 'LexicalEntries',
            'context_model' => 'LexicalEntry',
            'context_domain' => 'http://lemon-model.net/lemon#',
            'contains' => ['Senses'],
            'tableId' => 'LegacyTable',
            'columns' => [
                'name' => [
                    'options' => ['class' => 'badge bg-secondary'],
                ],
            ],
        ]);

        $this->assertArrayNotHasKey('contains', $normalized);
        $this->assertArrayNotHasKey('tableId', $normalized);
        $this->assertArrayNotHasKey('context_model', $normalized);
        $this->assertArrayNotHasKey('context_domain', $normalized);
        $this->assertArrayNotHasKey('rdf', $normalized);
        $this->assertArrayNotHasKey('options', $normalized['columns']['name']);
        $this->assertSame('badge bg-secondary', $normalized['columns']['name']['formatterOptions']['class']);

        $warnings = $layer->getWarnings();
        $this->assertNotEmpty($warnings);
        $this->assertTrue($this->containsWarning($warnings, 'contains is deprecated'));
        $this->assertTrue($this->containsWarning($warnings, 'context_model is deprecated'));
        $this->assertTrue($this->containsWarning($warnings, 'context_domain is deprecated'));
        $this->assertTrue($this->containsWarning($warnings, 'columns.name.options is deprecated'));
    }

    /**
     * @param list<string> $warnings
     */
    private function containsWarning(array $warnings, string $fragment): bool
    {
        foreach ($warnings as $warning) {
            if (str_contains($warning, $fragment)) {
                return true;
            }
        }

        return false;
    }
}
