<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Service;

use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Service\FormRepresentationService;

class FormRepresentationServiceTest extends TestCase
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

    public function testUpdateUsesRouteFormAndPreservesUnicodeValue(): void
    {
        $service = new FormRepresentationService();
        $representations = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations');
        $siblingBefore = $representations->get(2);
        $submitted = "k\u{0313}w\u{00E9}t7 re tmicw";

        $result = $service->update(1, 1, [
            'form_id' => 2,
            'value' => $submitted,
            'language_id' => '',
            'language_variety_id' => '',
            'orthography_id' => '',
            'is_preferred' => true,
        ]);

        $this->assertTrue($result->isSuccess());

        $representation = $representations->get(1);
        $this->assertSame(1, $representation->form_id);
        $this->assertSame($submitted, $representation->representation);
        $siblingAfter = $representations->get(2);
        $this->assertSame($siblingBefore->representation, $siblingAfter->representation);
        $this->assertSame($siblingBefore->form_id, $siblingAfter->form_id);
    }

    public function testUpdateRejectsChildOutsideRouteForm(): void
    {
        $this->expectException(RecordNotFoundException::class);

        (new FormRepresentationService())->update(2, 1, [
            'value' => 'Wrong parent',
        ]);
    }

    public function testUpdateRejectsSecondPreferredRepresentation(): void
    {
        $service = new FormRepresentationService();
        $representations = TableRegistry::getTableLocator()->get('LanguageDictionary.FormRepresentations');
        $duplicate = $representations->newEntity([
            'form_id' => 1,
            'representation' => 'Second written representation',
            'representation_type' => 'written',
            'is_preferred' => false,
        ]);
        $savedDuplicate = $representations->saveOrFail($duplicate);

        $result = $service->update(1, 2, [
            'is_preferred' => true,
        ]);

        $this->assertTrue($result->isSuccess());

        $result = $service->update(1, (int)$savedDuplicate->id, [
            'is_preferred' => true,
        ]);

        $this->assertFalse($result->isSuccess());
        $this->assertNotEmpty($result->getEntity()->getError('is_preferred'));
    }
}
