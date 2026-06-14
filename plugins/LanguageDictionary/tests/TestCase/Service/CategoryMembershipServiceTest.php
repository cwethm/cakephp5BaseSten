<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Service;

use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Service\CategoryMembershipService;

class CategoryMembershipServiceTest extends TestCase
{
    protected array $fixtures = [
        'plugin.LanguageDictionary.Languages',
        'plugin.LanguageDictionary.EntryTypes',
        'plugin.LanguageDictionary.PartsOfSpeech',
        'plugin.LanguageDictionary.WorkflowStatuses',
        'plugin.LanguageDictionary.VisibilityStatuses',
        'plugin.LanguageDictionary.LexicalEntries',
        'plugin.LanguageDictionary.Senses',
        'plugin.LanguageDictionary.ClassificationCategories',
        'plugin.LanguageDictionary.ClassificationCategoriesSenses',
    ];

    public function testUpdateReplacesMembershipsAndIgnoresSubmittedSenseFields(): void
    {
        $service = new CategoryMembershipService();
        $senses = TableRegistry::getTableLocator()->get('LanguageDictionary.Senses');

        $originalSense = $senses->get(1);

        $result = $service->update(1, [
            'classification_categories' => ['_ids' => [1]],
            'editorial_label' => 'Forbidden direct sense edit',
        ]);

        $this->assertTrue($result->isSuccess());

        $sense = $senses->get(1, contain: ['ClassificationCategories']);
        $this->assertSame($originalSense->editorial_label, $sense->editorial_label);

        $categoryIds = array_map(
            static fn (object $category): int => (int)$category->id,
            $sense->classification_categories,
        );
        sort($categoryIds);
        $this->assertSame([1], $categoryIds);
    }

    public function testUpdateWithoutMembershipPayloadLeavesMembershipsUnchanged(): void
    {
        $service = new CategoryMembershipService();
        $senses = TableRegistry::getTableLocator()->get('LanguageDictionary.Senses');

        $before = $senses->get(1, contain: ['ClassificationCategories']);
        $beforeIds = array_map(
            static fn (object $category): int => (int)$category->id,
            $before->classification_categories,
        );
        sort($beforeIds);

        $result = $service->update(1, [
            'lock_version' => 1,
        ]);

        $this->assertTrue($result->isSuccess());

        $after = $senses->get(1, contain: ['ClassificationCategories']);
        $afterIds = array_map(
            static fn (object $category): int => (int)$category->id,
            $after->classification_categories,
        );
        sort($afterIds);

        $this->assertSame($beforeIds, $afterIds);
    }

    public function testUpdateRejectsUnknownSense(): void
    {
        $this->expectException(RecordNotFoundException::class);

        (new CategoryMembershipService())->update(999, [
            'classification_categories' => ['_ids' => [1]],
        ]);
    }
}
