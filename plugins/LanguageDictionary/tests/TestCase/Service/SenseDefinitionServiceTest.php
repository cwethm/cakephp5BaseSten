<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Service;

use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Service\SenseDefinitionService;

class SenseDefinitionServiceTest extends TestCase
{
    protected array $fixtures = [
        'plugin.LanguageDictionary.Languages',
        'plugin.LanguageDictionary.EntryTypes',
        'plugin.LanguageDictionary.PartsOfSpeech',
        'plugin.LanguageDictionary.WorkflowStatuses',
        'plugin.LanguageDictionary.VisibilityStatuses',
        'plugin.LanguageDictionary.LexicalEntries',
        'plugin.LanguageDictionary.Senses',
        'plugin.LanguageDictionary.DefinitionTypes',
        'plugin.LanguageDictionary.SenseDefinitions',
    ];

    public function testUpdateUsesRouteSenseAndPreservesLegacyDefinitionMirror(): void
    {
        $service = new SenseDefinitionService();
        $definitions = TableRegistry::getTableLocator()->get('LanguageDictionary.SenseDefinitions');

        $result = $service->update(1, 1, [
            'sense_id' => 2,
            'text' => 'Updated definition text',
        ]);

        $this->assertTrue($result->isSuccess());

        $definition = $definitions->get(1);
        $this->assertSame(1, $definition->sense_id);
        $this->assertSame('Updated definition text', $definition->definition);

        if ($definitions->getSchema()->hasColumn('text')) {
            $this->assertSame('Updated definition text', $definition->text);
        }
    }

    public function testUpdateRejectsChildOutsideRouteParent(): void
    {
        $this->expectException(RecordNotFoundException::class);

        (new SenseDefinitionService())->update(2, 1, [
            'text' => 'Wrong parent',
        ]);
    }
}
