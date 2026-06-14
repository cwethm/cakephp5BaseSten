<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Model\Table;

use Cake\ORM\Association\BelongsTo;
use Cake\ORM\Association\BelongsToMany;
use Cake\ORM\Association\HasMany;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

class EditorGraphSlice1TableTest extends TestCase
{
    /**
     * @var list<string>
     */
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

    public function testLexicalEntryAssociationsExposeSlice1Graph(): void
    {
        $table = TableRegistry::getTableLocator()->get('LanguageDictionary.LexicalEntries');

        $this->assertInstanceOf(BelongsTo::class, $table->associations()->get('Languages'));
        $this->assertInstanceOf(BelongsToMany::class, $table->associations()->get('Dictionaries'));
        $this->assertInstanceOf(HasMany::class, $table->associations()->get('Forms'));
        $this->assertInstanceOf(HasMany::class, $table->associations()->get('Senses'));
        $this->assertInstanceOf(HasMany::class, $table->associations()->get('LexicalEntryRelations'));
        $this->assertInstanceOf(HasMany::class, $table->associations()->get('Attachments'));
    }

    public function testFormAssociationsExposeRepresentationsAndProperties(): void
    {
        $table = TableRegistry::getTableLocator()->get('LanguageDictionary.Forms');

        $this->assertInstanceOf(BelongsTo::class, $table->associations()->get('LexicalEntries'));
        $this->assertInstanceOf(BelongsTo::class, $table->associations()->get('Languages'));
        $this->assertInstanceOf(BelongsTo::class, $table->associations()->get('FormRoles'));
        $this->assertInstanceOf(HasMany::class, $table->associations()->get('FormRepresentations'));
        $this->assertInstanceOf(HasMany::class, $table->associations()->get('FormPropertyAssignments'));
        $this->assertInstanceOf(HasMany::class, $table->associations()->get('FormRelations'));
    }

    public function testSenseAssociationsExposeDefinitionExampleCategoryGraph(): void
    {
        $table = TableRegistry::getTableLocator()->get('LanguageDictionary.Senses');

        $this->assertInstanceOf(BelongsTo::class, $table->associations()->get('LexicalEntries'));
        $this->assertInstanceOf(BelongsTo::class, $table->associations()->get('WorkflowStatuses'));
        $this->assertInstanceOf(BelongsTo::class, $table->associations()->get('VisibilityStatuses'));
        $this->assertInstanceOf(HasMany::class, $table->associations()->get('SenseDefinitions'));
        $this->assertInstanceOf(HasMany::class, $table->associations()->get('UsageExamples'));
        $this->assertInstanceOf(BelongsToMany::class, $table->associations()->get('ClassificationCategories'));
        $this->assertInstanceOf(HasMany::class, $table->associations()->get('SenseRelations'));
        $this->assertInstanceOf(HasMany::class, $table->associations()->get('Attachments'));
    }

    public function testEditorGraphCanBeLoadedFromFixtures(): void
    {
        $table = TableRegistry::getTableLocator()->get('LanguageDictionary.LexicalEntries');

        $entry = $table
            ->find()
            ->where(['LexicalEntries.id' => 1])
            ->contain([
                'Forms' => ['FormRepresentations'],
                'Senses' => ['SenseDefinitions'],
            ])
            ->firstOrFail();

        $this->assertCount(1, $entry->forms);
        $this->assertCount(2, $entry->forms[0]->form_representations);

        $this->assertCount(1, $entry->senses);
        $this->assertCount(2, $entry->senses[0]->sense_definitions);
    }

    public function testCoreSlice1TablesPersistRows(): void
    {
        $lexicalEntries = TableRegistry::getTableLocator()->get('LanguageDictionary.LexicalEntries');
        $forms = TableRegistry::getTableLocator()->get('LanguageDictionary.Forms');
        $formRepresentations = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations');
        $senses = TableRegistry::getTableLocator()->get('LanguageDictionary.Senses');
        $senseDefinitions = TableRegistry::getTableLocator()->get('LanguageDictionary.SenseDefinitions');

        $entry = $lexicalEntries->newEntity([
            'language_id' => 1,
            'entry_type_id' => 1,
            'part_of_speech_id' => 1,
            'workflow_status_id' => 1,
            'visibility_status_id' => 1,
            'uri' => 'https://example.test/entries/slice1-persist',
            'lock_version' => 1,
        ]);
        $savedEntry = $lexicalEntries->saveOrFail($entry);

        $form = $forms->newEntity([
            'lexical_entry_id' => $savedEntry->id,
            'language_id' => 1,
            'form_type' => 'LexicalForm',
            'written_representation' => "k\u{0313}w\u{00E9}t7",
            'is_canonical' => true,
        ]);
        $savedForm = $forms->saveOrFail($form);

        $representation = $formRepresentations->newEntity([
            'form_id' => $savedForm->id,
            'representation' => "k\u{0313}w\u{00E9}t7",
            'representation_type' => 'written',
            'is_preferred' => true,
        ]);
        $formRepresentations->saveOrFail($representation);

        $sense = $senses->newEntity([
            'lexical_entry_id' => $savedEntry->id,
            'entry_name' => 'Persisted Sense',
        ]);
        $savedSense = $senses->saveOrFail($sense);

        $definition = $senseDefinitions->newEntity([
            'sense_id' => $savedSense->id,
            'definition' => 'Persisted definition',
            'definition_type' => 'gloss',
        ]);
        $senseDefinitions->saveOrFail($definition);

        $reloaded = $lexicalEntries->get((int)$savedEntry->id, contain: [
            'Forms' => ['FormRepresentations'],
            'Senses' => ['SenseDefinitions'],
        ]);

        $this->assertCount(1, $reloaded->forms);
        $this->assertCount(1, $reloaded->forms[0]->form_representations);
        $this->assertCount(1, $reloaded->senses);
        $this->assertCount(1, $reloaded->senses[0]->sense_definitions);
    }
}
