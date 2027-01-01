<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Service;

use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Service\UsageExampleService;

class UsageExampleServiceTest extends TestCase
{
    protected array $fixtures = [
        'plugin.LanguageDictionary.Languages',
        'plugin.LanguageDictionary.EntryTypes',
        'plugin.LanguageDictionary.PartsOfSpeech',
        'plugin.LanguageDictionary.WorkflowStatuses',
        'plugin.LanguageDictionary.VisibilityStatuses',
        'plugin.LanguageDictionary.LexicalEntries',
        'plugin.LanguageDictionary.Senses',
        'plugin.LanguageDictionary.UsageExamples',
    ];

    public function testUpdateUsesRouteSenseAndPreservesUnicodeAndNewlines(): void
    {
        $service = new UsageExampleService();
        $examples = TableRegistry::getTableLocator()->get('LanguageDictionary.UsageExamples');
        $submitted = "k\u{0313}w\u{00E9}t7\nre tmicw";

        $result = $service->update(1, 1, [
            'sense_id' => 2,
            'text' => $submitted,
            'translation' => 'The earth is warm.',
            'translation_language_id' => 2,
        ]);

        $this->assertTrue($result->isSuccess());

        $example = $examples->get(1);
        $this->assertSame(1, $example->sense_id);
        $this->assertSame($submitted, $example->text);
    }

    public function testUpdateRequiresTranslationLanguageWhenTranslationProvided(): void
    {
        $service = new UsageExampleService();

        $result = $service->update(1, 1, [
            'translation' => 'Needs language',
            'translation_language_id' => '',
        ]);

        $this->assertFalse($result->isSuccess());
        $this->assertArrayHasKey('translation_language_id', $result->getEntity()->getErrors());
    }

    public function testUpdateRejectsChildOutsideRouteParent(): void
    {
        $this->expectException(RecordNotFoundException::class);

        (new UsageExampleService())->update(2, 1, [
            'text' => 'Wrong parent',
        ]);
    }
}
