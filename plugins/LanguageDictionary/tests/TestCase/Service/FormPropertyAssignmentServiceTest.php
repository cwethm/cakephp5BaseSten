<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Service;

use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Service\FormPropertyAssignmentService;
use LemonInterop\Vocabulary\LexInfo;

class FormPropertyAssignmentServiceTest extends TestCase
{
    protected array $fixtures = [
        'plugin.LanguageDictionary.Languages',
        'plugin.LanguageDictionary.EntryTypes',
        'plugin.LanguageDictionary.PartsOfSpeech',
        'plugin.LanguageDictionary.WorkflowStatuses',
        'plugin.LanguageDictionary.VisibilityStatuses',
        'plugin.LanguageDictionary.LexicalEntries',
        'plugin.LanguageDictionary.Forms',
        'plugin.LanguageDictionary.FormPropertyAssignments',
    ];

    public function testCreateRejectsDuplicateNonRepeatableFormProperty(): void
    {
        $service = new FormPropertyAssignmentService();

        $result = $service->create(1, [
            'property_uri' => LexInfo::NUMBER,
            'value_uri' => LexInfo::PLURAL,
        ]);

        self::assertFalse($result->isSuccess());
        self::assertSame('non_repeatable_property', array_key_first($result->getEntity()->getError('property_uri')));
    }

    public function testUpdateRejectsAssignmentOutsideRouteParent(): void
    {
        $this->expectException(RecordNotFoundException::class);

        (new FormPropertyAssignmentService())->update(2, 1, [
            'property_uri' => LexInfo::NUMBER,
            'value_uri' => LexInfo::PLURAL,
        ]);
    }
}
