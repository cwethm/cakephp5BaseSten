<?php
declare(strict_types=1);

namespace App\Test\TestCase\LemonTools\View;

use Cake\Datasource\EntityInterface;
use Cake\ORM\Entity;
use Cake\TestSuite\TestCase;
use Cake\View\View;
use DateTimeImmutable;
use LemonTools\View\Helper\DataTableHelper;

class DataTableHelperContractTest extends TestCase
{
    private DataTableHelper $helper;

    /**
     * @var list<\Cake\ORM\Entity>
     */
    private array $rows;

    public function setUp(): void
    {
        parent::setUp();

        $this->helper = new class (new View()) extends DataTableHelper {
            public function customFormatter(EntityInterface $item): string
            {
                return 'custom:' . (string)$item->get('name');
            }
        };

        $this->rows = [
            new Entity(['id' => 1, 'name' => 'alpha', 'created' => new DateTimeImmutable('2026-01-02')]),
            new Entity(['id' => 2, 'name' => '<script>alert(1)</script>', 'created' => new DateTimeImmutable('2026-01-03')]),
        ];
    }

    public function testFormatterLookupSupportsBuiltinAndHelperMethodFormatters(): void
    {
        $html = $this->helper->create($this->rows, [
            'model' => 'LexicalEntries',
            'dataTableName' => 'lexical_entries',
            'columns' => [
                'created' => [
                    'label' => 'Created',
                    'formatter' => 'date',
                    'options' => ['format' => 'Y-m-d'],
                ],
                'name' => [
                    'label' => 'Custom',
                    'formatter' => 'customFormatter',
                ],
            ],
        ]);

        $this->assertStringContainsString('2026-01-02', $html);
        $this->assertStringContainsString('custom:alpha', $html);
    }

    public function testFormatterLookupSupportsRegisteredTruncateFormatter(): void
    {
        $html = $this->helper->create($this->rows, [
            'model' => 'LexicalEntries',
            'dataTableName' => 'lexical_entries',
            'columns' => [
                'name' => [
                    'label' => 'Name',
                    'formatter' => 'truncate',
                    'options' => ['length' => 3],
                ],
            ],
        ]);

        $this->assertStringContainsString('alp...', $html);
        $this->assertStringNotContainsString('alpha</td>', $html);
    }

    public function testUnknownFormatterFallsBackToEscapedRawValueWithoutBreakingTableRendering(): void
    {
        $html = $this->helper->create($this->rows, [
            'model' => 'LexicalEntries',
            'dataTableName' => 'lexical_entries',
            'columns' => [
                'name' => [
                    'label' => 'Name',
                    'formatter' => 'not_registered',
                ],
            ],
        ]);

        $this->assertStringContainsString('alpha', $html);
        $this->assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $html);
        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
    }

    public function testCallableFormatterExecutesAndHelperEscapesResult(): void
    {
        $html = $this->helper->create($this->rows, [
            'model' => 'LexicalEntries',
            'dataTableName' => 'lexical_entries',
            'columns' => [
                'name' => [
                    'label' => 'Callable',
                    'formatter' => static fn(EntityInterface $item): string => '<b>' . (string)$item->get('name') . '</b>',
                ],
            ],
        ]);

        $this->assertStringContainsString('&lt;b&gt;alpha&lt;/b&gt;', $html);
        $this->assertStringNotContainsString('<b>alpha</b>', $html);
    }

    public function testEscapingPreventsRawScriptInjection(): void
    {
        $html = $this->helper->create($this->rows, [
            'model' => 'LexicalEntries',
            'dataTableName' => 'lexical_entries',
            'columns' => [
                'name' => ['label' => 'Name'],
            ],
        ]);

        $this->assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $html);
        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
    }

    public function testRowRenderingIncludesStableRowContracts(): void
    {
        $html = $this->helper->create($this->rows, [
            'model' => 'LexicalEntries',
            'dataTableName' => 'lexical_entries',
            'bulkActions' => [
                'delete' => [
                    'url' => '/bulk/delete',
                ],
            ],
            'columns' => [
                'id' => ['label' => 'ID'],
                'name' => ['label' => 'Name'],
            ],
            'rowActions' => [
                'delete' => [
                    'url' => '/rows/delete',
                ],
            ],
        ]);

        $this->assertStringContainsString('data-row-id="1"', $html);
        $this->assertStringContainsString('class="row-selector"', $html);
        $this->assertStringContainsString('data-action="delete"', $html);
    }

    public function testCompatibilityBehaviorKeepsLegacyContextAliasesOnActionButtons(): void
    {
        $html = $this->helper->create($this->rows, [
            'model' => 'LexicalEntries',
            'controller' => 'LexicalEntries',
            'plugin' => 'LanguageDictionary',
            'dataTableName' => 'lexical_entries',
            'context_model' => 'LexicalEntry',
            'context_domain' => 'lemon:LexicalEntry',
            'columns' => [
                'name' => ['label' => 'Name'],
            ],
            'rowActions' => [
                'delete' => [
                    'label' => 'Delete',
                    'url' => '/compat/delete',
                    'data' => ['deps' => 'modalPresent'],
                ],
            ],
        ]);

        $this->assertStringContainsString('data-model="LexicalEntry"', $html);
        $this->assertStringContainsString('data-context="lemon:LexicalEntry"', $html);
        $this->assertStringContainsString('data-context_domain="lemon:LexicalEntry"', $html);
    }

    public function testCreateDoesNotMutateInputConfiguration(): void
    {
        $config = [
            'model' => 'LexicalEntries',
            'dataTableName' => 'lexical_entries',
            'columns' => [
                'name' => ['label' => 'Name'],
            ],
        ];
        $snapshot = $config;

        $this->helper->create($this->rows, $config);

        $this->assertSame($snapshot, $config);
    }
}
