<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Model\Table;

use Cake\Cache\Cache;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Model\Table\LanguageVarietiesTable;

class LanguageVarietiesTableTest extends TestCase
{
    protected LanguageVarietiesTable $LanguageVarieties;

    public function setUp(): void
    {
        parent::setUp();

        if (!Cache::getConfig('_cake_translations_')) {
            Cache::setConfig('_cake_translations_', ['className' => 'Array']);
        }

        $this->LanguageVarieties = new LanguageVarietiesTable();
    }

    public function testInitializeConfiguresLanguageAssociation(): void
    {
        $this->assertTrue($this->LanguageVarieties->hasAssociation('Languages'));
    }

    public function testInitializeConfiguresParentAndChildrenAssociations(): void
    {
        $this->assertTrue($this->LanguageVarieties->hasAssociation('ParentVarieties'));
        $this->assertTrue($this->LanguageVarieties->hasAssociation('ChildVarieties'));
    }

    public function testValidationRequiresLanguageId(): void
    {
        $errors = $this->LanguageVarieties->getValidator()->validate([
            'name' => 'Eastern / General',
            'code' => 'eastern',
            'is_active' => true,
        ]);

        $this->assertArrayHasKey('language_id', $errors);
    }

    public function testValidationRequiresName(): void
    {
        $errors = $this->LanguageVarieties->getValidator()->validate([
            'language_id' => 1,
            'code' => 'eastern',
            'is_active' => true,
        ]);

        $this->assertArrayHasKey('name', $errors);
    }

    public function testValidationRequiresCode(): void
    {
        $errors = $this->LanguageVarieties->getValidator()->validate([
            'language_id' => 1,
            'name' => 'Eastern / General',
            'is_active' => true,
        ]);

        $this->assertArrayHasKey('code', $errors);
    }

    public function testValidationRejectsInvalidCode(): void
    {
        $errors = $this->LanguageVarieties->getValidator()->validate([
            'language_id' => 1,
            'name' => 'Eastern / General',
            'code' => 'Eastern General',
            'is_active' => true,
        ]);

        $this->assertArrayHasKey('code', $errors);
    }

    public function testFindersAreDefined(): void
    {
        $this->assertTrue(method_exists($this->LanguageVarieties, 'findForLanguage'));
        $this->assertTrue(method_exists($this->LanguageVarieties, 'findSelectable'));
        $this->assertTrue(method_exists($this->LanguageVarieties, 'findTree'));
    }
}
