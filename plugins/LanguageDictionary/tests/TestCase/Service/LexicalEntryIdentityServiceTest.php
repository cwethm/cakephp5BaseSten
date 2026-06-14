<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Service;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Service\LexicalEntryIdentityService;

class LexicalEntryIdentityServiceTest extends TestCase
{
    protected array $fixtures = [
        'plugin.LanguageDictionary.Languages',
        'plugin.LanguageDictionary.EntryTypes',
        'plugin.LanguageDictionary.PartsOfSpeech',
        'plugin.LanguageDictionary.WorkflowStatuses',
        'plugin.LanguageDictionary.VisibilityStatuses',
        'plugin.LanguageDictionary.LexicalEntries',
        'plugin.LanguageDictionary.Forms',
        'plugin.LanguageDictionary.FormRepresentations',
        'plugin.LanguageDictionary.Senses',
        'plugin.LanguageDictionary.SenseDefinitions',
    ];

    public function testUpdateChangesOnlyAllowlistedIdentityFields(): void
    {
        $service = new LexicalEntryIdentityService();
        $lexicalEntries = TableRegistry::getTableLocator()->get('LanguageDictionary.LexicalEntries');
        $forms = TableRegistry::getTableLocator()->get('LanguageDictionary.Forms');
        $senses = TableRegistry::getTableLocator()->get('LanguageDictionary.Senses');

        $formBefore = $forms->get(1);
        $senseBefore = $senses->get(1);

        $result = $service->update(1, [
            'language_id' => 1,
            'entry_type_id' => 1,
            'part_of_speech_id' => '',
            'workflow_status_id' => 2,
            'visibility_status_id' => 2,
            'homograph_number' => 3,
            'lock_version' => 1,
            'uri' => 'https://example.test/forbidden-uri-change',
            'forms' => [
                ['id' => 1, 'written_representation' => 'Forbidden Form Change'],
            ],
            'senses' => [
                ['id' => 1, 'definition' => 'Forbidden Sense Change'],
            ],
        ]);

        $this->assertTrue($result->isSuccess());

        $entry = $lexicalEntries->get(1);
        $this->assertNull($entry->part_of_speech_id);
        $this->assertSame(2, $entry->workflow_status_id);
        $this->assertSame(2, $entry->visibility_status_id);
        $this->assertSame(3, $entry->homograph_number);
        $this->assertSame('https://example.test/entries/1', $entry->uri);

        $formAfter = $forms->get(1);
        $senseAfter = $senses->get(1);
        $this->assertSame($formBefore->written_representation, $formAfter->written_representation);
        $this->assertSame($formBefore->lexical_entry_id, $formAfter->lexical_entry_id);
        $this->assertSame($senseBefore->definition, $senseAfter->definition);
        $this->assertSame($senseBefore->lexical_entry_id, $senseAfter->lexical_entry_id);
    }

    public function testStaleLockVersionFailsWithoutChangingEntry(): void
    {
        $service = new LexicalEntryIdentityService();
        $lexicalEntries = TableRegistry::getTableLocator()->get('LanguageDictionary.LexicalEntries');
        $before = $lexicalEntries->get(1)->toArray();

        $fresh = $lexicalEntries->get(1);
        $fresh->set('visibility_status_id', 2);
        $fresh->set('lock_version', 1);
        $lexicalEntries->saveOrFail($fresh);

        $result = $service->update(1, [
            'language_id' => 1,
            'entry_type_id' => 1,
            'workflow_status_id' => 1,
            'visibility_status_id' => 1,
            'lock_version' => 1,
        ]);

        $this->assertFalse($result->isSuccess());
        $this->assertNotEmpty($result->getEntity()->getError('lock_version'));

        $after = $lexicalEntries->get(1)->toArray();
        $this->assertSame(2, $after['visibility_status_id']);
        $this->assertSame(2, $after['lock_version']);
        $this->assertNotSame($before['lock_version'], $after['lock_version']);
    }
}
