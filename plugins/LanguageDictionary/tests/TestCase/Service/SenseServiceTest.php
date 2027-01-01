<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Service;

use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Service\SenseService;

class SenseServiceTest extends TestCase
{
    protected array $fixtures = [
        'plugin.LanguageDictionary.Languages',
        'plugin.LanguageDictionary.EntryTypes',
        'plugin.LanguageDictionary.PartsOfSpeech',
        'plugin.LanguageDictionary.WorkflowStatuses',
        'plugin.LanguageDictionary.VisibilityStatuses',
        'plugin.LanguageDictionary.LexicalEntries',
        'plugin.LanguageDictionary.Senses',
    ];

    public function testUpdateUsesRouteEntryAndIgnoresSubmittedParentAndChildren(): void
    {
        $service = new SenseService();
        $senses = TableRegistry::getTableLocator()->get('LanguageDictionary.Senses');

        $result = $service->update(2, 2, [
            'lexical_entry_id' => 1,
            'editorial_label' => 'Route-owned update',
            'definition' => 'Forbidden direct definition write',
            'sense_definitions' => [
                ['id' => 3, 'text' => 'Forbidden child write'],
            ],
        ]);

        $this->assertTrue($result->isSuccess());

        $sense = $senses->get(2);
        $this->assertSame(2, $sense->lexical_entry_id);
        $this->assertSame('Meaning two', $sense->definition);

        if ($senses->getSchema()->hasColumn('editorial_label')) {
            $this->assertSame('Route-owned update', $sense->editorial_label);
        }
    }

    public function testUpdateRejectsChildOutsideRouteParent(): void
    {
        $this->expectException(RecordNotFoundException::class);

        (new SenseService())->update(1, 2, [
            'editorial_label' => 'Wrong parent',
        ]);
    }
}
