<?php
declare(strict_types=1);

namespace App\Test\TestCase\LemonTools\Service;

use Cake\TestSuite\TestCase;
use LemonTools\Service\TableConfigLoader;

class TableConfigLoaderTest extends TestCase
{
    public function testLoadMigratedLexicalEntriesConfigFromFile(): void
    {
        $loader = new TableConfigLoader();

        $config = $loader->load('LexicalEntriesTable');

        $this->assertSame('LexicalEntries', $config['model']);
        $this->assertArrayHasKey('columns', $config);
        $this->assertArrayHasKey('name', $config['columns']);
        $this->assertSame('badge', $config['columns']['entry_type']['formatter']);
        $this->assertSame('badge bg-secondary', $config['columns']['entry_type']['formatterOptions']['class']);
        $this->assertSame('lexical_entries', $config['dataTableName']);
    }

    public function testLoadCollectsDeprecatedWarnings(): void
    {
        $loader = new TableConfigLoader();

        $loader->load('LexicalEntriesTable', [
            'contains' => ['LegacyAssociation'],
            'tableId' => 'LegacyGrid',
        ]);

        $warnings = $loader->getWarnings();
        $this->assertNotEmpty($warnings);
        $this->assertTrue($this->containsWarning($warnings, 'contains is deprecated'));
        $this->assertTrue($this->containsWarning($warnings, 'tableId is deprecated'));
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
