<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Service;

use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Service\FormService;

class FormServiceTest extends TestCase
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
    ];

    public function testUpdateUsesRouteEntryAndIgnoresSubmittedParentAndChildren(): void
    {
        $service = new FormService();
        $forms = TableRegistry::getTableLocator()->get('LanguageDictionary.Forms');
        $representations = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations');
        $representationBefore = $representations->get(3);

        $result = $service->update(2, 2, [
            'lexical_entry_id' => 1,
            'is_canonical' => false,
            'order_index' => '',
            'written_representation' => 'Forbidden Structural Rename',
            'form_representations' => [
                ['id' => 3, 'representation' => 'Forbidden Representation Change'],
            ],
        ]);

        $this->assertTrue($result->isSuccess());

        $form = $forms->get(2);
        $this->assertSame(2, $form->lexical_entry_id);
        $this->assertSame('Headword Two NonCanonical', $form->written_representation);
        $this->assertFalse($form->is_canonical);
        $representationAfter = $representations->get(3);
        $this->assertSame($representationBefore->representation, $representationAfter->representation);
        $this->assertSame($representationBefore->form_id, $representationAfter->form_id);
    }

    public function testUpdateRejectsChildOutsideRouteParent(): void
    {
        $this->expectException(RecordNotFoundException::class);

        (new FormService())->update(1, 2, [
            'is_canonical' => false,
        ]);
    }

    public function testUpdateRejectsSecondCanonicalForm(): void
    {
        $service = new FormService();

        $result = $service->update(1, 1, [
            'is_canonical' => true,
        ]);

        $this->assertTrue($result->isSuccess());

        $forms = TableRegistry::getTableLocator()->get('LanguageDictionary.Forms');
        $extra = $forms->newEntity([
            'lexical_entry_id' => 1,
            'language_id' => 1,
            'form_type' => 'LexicalForm',
            'written_representation' => 'Second Form',
            'is_canonical' => false,
        ]);
        $savedExtra = $forms->saveOrFail($extra);

        $result = $service->update(1, (int)$savedExtra->id, [
            'is_canonical' => true,
        ]);

        $this->assertFalse($result->isSuccess());
        $this->assertNotEmpty($result->getEntity()->getError('is_canonical'));
    }
}
