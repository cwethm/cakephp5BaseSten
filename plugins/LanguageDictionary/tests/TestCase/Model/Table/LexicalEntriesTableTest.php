<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Model\Table;

use Cake\ORM\Association\BelongsTo;
use Cake\ORM\Association\HasMany;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Model\Table\LexicalEntriesTable;
use PHPUnit\Framework\Attributes\DataProvider;

class LexicalEntriesTableTest extends TestCase
{
    protected LexicalEntriesTable $LexicalEntries;

    /**
     * @var list<string>
     */
    protected array $fixtures = [
        'plugin.LanguageDictionary.LexicalEntries',
        'plugin.LanguageDictionary.Languages',
        'plugin.LanguageDictionary.EntryTypes',
        'plugin.LanguageDictionary.PartsOfSpeech',
        'plugin.LanguageDictionary.WorkflowStatuses',
        'plugin.LanguageDictionary.VisibilityStatuses',
        'plugin.LanguageDictionary.Forms',
        'plugin.LanguageDictionary.FormRepresentations',
        'plugin.LanguageDictionary.Senses',
        'plugin.LanguageDictionary.SenseDefinitions',
    ];

    private int $uriSequence = 100;

    public function setUp(): void
    {
        parent::setUp();

        $config = TableRegistry::getTableLocator()->exists('LanguageDictionary.LexicalEntries')
            ? []
            : ['className' => LexicalEntriesTable::class];

        /** @var \LanguageDictionary\Model\Table\LexicalEntriesTable $table */
        $table = TableRegistry::getTableLocator()->get('LanguageDictionary.LexicalEntries', $config);
        $this->LexicalEntries = $table;
    }

    public function tearDown(): void
    {
        unset($this->LexicalEntries);

        parent::tearDown();
    }

    public function testTableCanBeLoaded(): void
    {
        $this->assertInstanceOf(LexicalEntriesTable::class, $this->LexicalEntries);
    }

    public function testInitializeConfiguresCoreAssociations(): void
    {
        $associations = $this->LexicalEntries->associations();

        $languages = $associations->get('Languages');
        $this->assertInstanceOf(BelongsTo::class, $languages);
        $this->assertSame('LanguageDictionary.Languages', $languages->getClassName());
        $this->assertSame('language_id', $languages->getForeignKey());
        $this->assertSame('INNER', $languages->getJoinType());

        $entryTypes = $associations->get('EntryTypes');
        $this->assertInstanceOf(BelongsTo::class, $entryTypes);
        $this->assertSame('LanguageDictionary.EntryTypes', $entryTypes->getClassName());
        $this->assertSame('entry_type_id', $entryTypes->getForeignKey());
        $this->assertSame('INNER', $entryTypes->getJoinType());

        $partsOfSpeech = $associations->get('PartsOfSpeech');
        $this->assertInstanceOf(BelongsTo::class, $partsOfSpeech);
        $this->assertSame('LanguageDictionary.PartsOfSpeech', $partsOfSpeech->getClassName());
        $this->assertSame('part_of_speech_id', $partsOfSpeech->getForeignKey());
        $this->assertSame('LEFT', $partsOfSpeech->getJoinType());

        $workflowStatuses = $associations->get('WorkflowStatuses');
        $this->assertInstanceOf(BelongsTo::class, $workflowStatuses);
        $this->assertSame('LanguageDictionary.WorkflowStatuses', $workflowStatuses->getClassName());
        $this->assertSame('workflow_status_id', $workflowStatuses->getForeignKey());
        $this->assertSame('INNER', $workflowStatuses->getJoinType());

        $visibilityStatuses = $associations->get('VisibilityStatuses');
        $this->assertInstanceOf(BelongsTo::class, $visibilityStatuses);
        $this->assertSame('LanguageDictionary.VisibilityStatuses', $visibilityStatuses->getClassName());
        $this->assertSame('visibility_status_id', $visibilityStatuses->getForeignKey());
        $this->assertSame('INNER', $visibilityStatuses->getJoinType());

        $forms = $associations->get('Forms');
        $this->assertInstanceOf(HasMany::class, $forms);
        $this->assertSame('LanguageDictionary.Forms', $forms->getClassName());
        $this->assertSame('lexical_entry_id', $forms->getForeignKey());

        $senses = $associations->get('Senses');
        $this->assertInstanceOf(HasMany::class, $senses);
        $this->assertSame('LanguageDictionary.Senses', $senses->getClassName());
        $this->assertSame('lexical_entry_id', $senses->getForeignKey());
    }

    public function testInitializeConfiguresFormsAndSensesDependencyPolicy(): void
    {
        $forms = $this->LexicalEntries->associations()->get('Forms');
        $this->assertInstanceOf(HasMany::class, $forms);
        $this->assertFalse($forms->getDependent());
        $this->assertFalse($forms->getCascadeCallbacks());

        $senses = $this->LexicalEntries->associations()->get('Senses');
        $this->assertInstanceOf(HasMany::class, $senses);
        $this->assertFalse($senses->getDependent());
        $this->assertFalse($senses->getCascadeCallbacks());
    }

    public function testValidationAcceptsValidLexicalEntry(): void
    {
        $entity = $this->LexicalEntries->newEntity($this->validLexicalEntryData());

        $this->assertFalse($entity->hasErrors());
    }

    public function testValidationRequiresLanguageId(): void
    {
        $data = $this->validLexicalEntryData();
        unset($data['language_id']);

        $entity = $this->LexicalEntries->newEntity($data);

        $this->assertTrue($entity->hasErrors());
        $this->assertArrayHasKey('language_id', $entity->getErrors());
    }

    public function testValidationRequiresEntryTypeId(): void
    {
        $data = $this->validLexicalEntryData();
        unset($data['entry_type_id']);

        $entity = $this->LexicalEntries->newEntity($data);

        $this->assertTrue($entity->hasErrors());
        $this->assertArrayHasKey('entry_type_id', $entity->getErrors());
    }

    public function testValidationAllowsNullPartOfSpeech(): void
    {
        $entity = $this->LexicalEntries->newEntity(
            $this->validLexicalEntryData(['part_of_speech_id' => null]),
        );

        $this->assertArrayNotHasKey('part_of_speech_id', $entity->getErrors());
    }

    public function testValidationRejectsInvalidUri(): void
    {
        $entity = $this->LexicalEntries->newEntity(
            $this->validLexicalEntryData(['uri' => 'not-a-uri']),
        );

        $this->assertArrayHasKey('uri', $entity->getErrors());
    }

    public function testValidationAllowsNullUriForDraft(): void
    {
        $entity = $this->LexicalEntries->newEntity(
            $this->validLexicalEntryData(['uri' => null]),
        );

        $this->assertArrayNotHasKey('uri', $entity->getErrors());
    }

    public function testValidationRejectsZeroHomographNumber(): void
    {
        $entity = $this->LexicalEntries->newEntity(
            $this->validLexicalEntryData(['homograph_number' => 0]),
        );

        $this->assertArrayHasKey('homograph_number', $entity->getErrors());
    }

    public function testValidationRejectsNegativeHomographNumber(): void
    {
        $entity = $this->LexicalEntries->newEntity(
            $this->validLexicalEntryData(['homograph_number' => -3]),
        );

        $this->assertArrayHasKey('homograph_number', $entity->getErrors());
    }

    public function testValidationAcceptsNullHomographNumber(): void
    {
        $entity = $this->LexicalEntries->newEntity(
            $this->validLexicalEntryData(['homograph_number' => null]),
        );

        $this->assertArrayNotHasKey('homograph_number', $entity->getErrors());
    }

    public function testValidationAcceptsPositiveHomographNumber(): void
    {
        $entity = $this->LexicalEntries->newEntity(
            $this->validLexicalEntryData(['homograph_number' => 2]),
        );

        $this->assertArrayNotHasKey('homograph_number', $entity->getErrors());
    }

    #[DataProvider('invalidLockVersionProvider')]
    public function testValidationRejectsInvalidLockVersion(mixed $value): void
    {
        $entity = $this->LexicalEntries->newEntity(
            $this->validLexicalEntryData(['lock_version' => $value]),
        );

        $this->assertArrayHasKey('lock_version', $entity->getErrors());
    }

    /**
     * @return iterable<string, array{0:mixed}>
     */
    public static function invalidLockVersionProvider(): iterable
    {
        yield 'zero' => [0];
        yield 'negative' => [-1];
        yield 'non_integer' => ['abc'];
    }

    public function testValidationAcceptsPositiveLockVersion(): void
    {
        $entity = $this->LexicalEntries->newEntity(
            $this->validLexicalEntryData(['lock_version' => 1]),
        );

        $this->assertArrayNotHasKey('lock_version', $entity->getErrors());
    }

    public function testRulesRequireExistingLanguage(): void
    {
        $before = $this->LexicalEntries->find()->count();

        $entity = $this->LexicalEntries->newEntity(
            $this->validLexicalEntryData(['language_id' => 9999]),
        );

        $this->assertFalse((bool)$this->LexicalEntries->save($entity));
        $this->assertNotEmpty($entity->getError('language_id'));
        $this->assertSame($before, $this->LexicalEntries->find()->count());
    }

    public function testRulesRequireExistingEntryType(): void
    {
        $entity = $this->LexicalEntries->newEntity(
            $this->validLexicalEntryData(['entry_type_id' => 9999]),
        );

        $this->assertFalse((bool)$this->LexicalEntries->save($entity));
        $this->assertNotEmpty($entity->getError('entry_type_id'));
    }

    public function testRulesRequireExistingPartOfSpeechWhenProvided(): void
    {
        $entity = $this->LexicalEntries->newEntity(
            $this->validLexicalEntryData(['part_of_speech_id' => 9999]),
        );

        $this->assertFalse((bool)$this->LexicalEntries->save($entity));
        $this->assertNotEmpty($entity->getError('part_of_speech_id'));
    }

    public function testRulesAllowNullPartOfSpeech(): void
    {
        $entity = $this->LexicalEntries->newEntity(
            $this->validLexicalEntryData([
                'part_of_speech_id' => null,
                'uri' => $this->nextUri(),
            ]),
        );

        $saved = $this->LexicalEntries->save($entity);
        $this->assertNotFalse($saved);
        $this->assertNull($saved->part_of_speech_id);
    }

    public function testRulesRequireExistingWorkflowStatus(): void
    {
        $entity = $this->LexicalEntries->newEntity(
            $this->validLexicalEntryData(['workflow_status_id' => 9999]),
        );

        $this->assertFalse((bool)$this->LexicalEntries->save($entity));
        $this->assertNotEmpty($entity->getError('workflow_status_id'));
    }

    public function testRulesRequireExistingVisibilityStatus(): void
    {
        $entity = $this->LexicalEntries->newEntity(
            $this->validLexicalEntryData(['visibility_status_id' => 9999]),
        );

        $this->assertFalse((bool)$this->LexicalEntries->save($entity));
        $this->assertNotEmpty($entity->getError('visibility_status_id'));
    }

    public function testRulesRejectDuplicateUri(): void
    {
        $entity = $this->LexicalEntries->newEntity(
            $this->validLexicalEntryData(['uri' => 'https://example.test/entries/1']),
        );

        $this->assertFalse((bool)$this->LexicalEntries->save($entity));
        $this->assertNotEmpty($entity->getError('uri'));

        $count = $this->LexicalEntries
            ->find()
            ->where(['uri' => 'https://example.test/entries/1'])
            ->count();
        $this->assertSame(1, $count);
    }

    public function testRulesAllowMultipleNullUris(): void
    {
        $first = $this->LexicalEntries->newEntity(
            $this->validLexicalEntryData(['uri' => null]),
        );
        $second = $this->LexicalEntries->newEntity(
            $this->validLexicalEntryData(['uri' => null]),
        );

        $savedFirst = $this->LexicalEntries->save($first);
        $savedSecond = $this->LexicalEntries->save($second);

        $this->assertNotFalse($savedFirst);
        $this->assertNotFalse($savedSecond);
    }

    public function testSavePersistsValidLexicalEntry(): void
    {
        $entity = $this->LexicalEntries->newEntity($this->validLexicalEntryData([
            'uri' => $this->nextUri(),
            'lock_version' => null,
        ]));

        $saved = $this->LexicalEntries->saveOrFail($entity);

        $this->assertNotNull($saved->id);
        $this->assertSame(1, $saved->language_id);
        $this->assertSame(1, $saved->entry_type_id);
        $this->assertNotNull($saved->created);
        $this->assertNotNull($saved->modified);
        $this->assertSame(1, $saved->lock_version);
    }

    public function testDraftEntryCanSaveWithoutFormsOrSenses(): void
    {
        $entity = $this->LexicalEntries->newEntity($this->validLexicalEntryData([
            'uri' => null,
            'workflow_status_id' => 1,
        ]));

        $saved = $this->LexicalEntries->save($entity);
        $this->assertNotFalse($saved);

        $forms = TableRegistry::getTableLocator()->get('LanguageDictionary.Forms');
        $senses = TableRegistry::getTableLocator()->get('LanguageDictionary.Senses');

        $this->assertSame(0, $forms->find()->where(['lexical_entry_id' => $saved->id])->count());
        $this->assertSame(0, $senses->find()->where(['lexical_entry_id' => $saved->id])->count());
    }

    public function testFindForEditorLoadsCoreGraph(): void
    {
        $entry = $this->LexicalEntries
            ->find('forEditor')
            ->where(['LexicalEntries.id' => 1])
            ->firstOrFail();

        $this->assertNotEmpty($entry->forms);
        $this->assertNotEmpty($entry->forms[0]->form_representations);
        $this->assertNotEmpty($entry->senses);
        $this->assertNotEmpty($entry->senses[0]->sense_definitions);
    }

    public function testFindByCanonicalRepresentationReturnsOwningEntry(): void
    {
        $entry = $this->LexicalEntries
            ->find('byCanonicalRepresentation', representation: 'Headword One Canonical')
            ->first();

        $this->assertNotNull($entry);
        $this->assertSame(1, $entry->id);
    }

    public function testFindByCanonicalRepresentationIgnoresNonCanonicalForms(): void
    {
        $entry = $this->LexicalEntries
            ->find('byCanonicalRepresentation', representation: 'Non Canonical Entry Two')
            ->first();

        $this->assertNull($entry);
    }

    public function testSuccessfulUpdateIncrementsLockVersion(): void
    {
        $entity = $this->LexicalEntries->get(1);
        $entity->set('display_headword', 'Updated Headword One');
        $entity->set('lock_version', 1);

        $saved = $this->LexicalEntries->save($entity);

        $this->assertNotFalse($saved);
        $this->assertSame(2, $saved->lock_version);

        $fresh = $this->LexicalEntries->get(1);
        $this->assertSame('Updated Headword One', $fresh->display_headword);
        $this->assertSame(2, $fresh->lock_version);
    }

    public function testStaleLockVersionRejectsUpdate(): void
    {
        $stale = $this->LexicalEntries->get(1);

        $fresh = $this->LexicalEntries->get(1);
        $fresh->set('display_headword', 'Fresh Headword One');
        $fresh->set('lock_version', 1);
        $this->LexicalEntries->saveOrFail($fresh);

        $stale->set('display_headword', 'Stale Headword One');
        $stale->set('lock_version', 1);
        $saved = $this->LexicalEntries->save($stale);

        $this->assertFalse((bool)$saved);
        $this->assertNotEmpty($stale->getError('lock_version'));

        $current = $this->LexicalEntries->get(1);
        $this->assertSame('Fresh Headword One', $current->display_headword);
        $this->assertSame(2, $current->lock_version);
    }

    public function testFailedUpdateDoesNotIncrementLockVersion(): void
    {
        $entity = $this->LexicalEntries->get(1);
        $entity->set('language_id', null);
        $entity->set('lock_version', 1);

        $saved = $this->LexicalEntries->save($entity);
        $this->assertFalse((bool)$saved);

        $fresh = $this->LexicalEntries->get(1);
        $this->assertSame(1, $fresh->lock_version);
    }

    /**
     * @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    private function validLexicalEntryData(array $overrides = []): array
    {
        return array_replace([
            'language_id' => 1,
            'entry_type_id' => 1,
            'part_of_speech_id' => 1,
            'workflow_status_id' => 1,
            'visibility_status_id' => 1,
            'display_headword' => 'Draft Headword',
            'sort_key' => 'draft-headword',
            'uri' => $this->nextUri(),
            'homograph_number' => null,
            'lock_version' => 1,
        ], $overrides);
    }

    private function nextUri(): string
    {
        $this->uriSequence++;

        return 'https://example.test/entries/' . $this->uriSequence;
    }
}
