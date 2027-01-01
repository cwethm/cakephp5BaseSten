<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Model\Table;

use Cake\Cache\Cache;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Model\Table\LanguagesTable;

class LanguagesTableTest extends TestCase
{
    protected LanguagesTable $Languages;

    public function setUp(): void
    {
        parent::setUp();

        if (!Cache::getConfig('_cake_translations_')) {
            Cache::setConfig('_cake_translations_', ['className' => 'Array']);
        }

        $this->Languages = new LanguagesTable();
    }

    public function testValidationRequiresName(): void
    {
        $errors = $this->Languages->getValidator()->validate([
            'bcp47_tag' => 'shs',
            'iso_639_3' => 'shs',
            'direction' => LanguagesTable::DIRECTION_LTR,
            'is_active' => true,
        ]);

        $this->assertArrayHasKey('name', $errors);
    }

    public function testValidationAcceptsValidBcp47Tag(): void
    {
        $errors = $this->Languages->getValidator()->validate([
            'name' => 'Secwepemctsin',
            'bcp47_tag' => 'en-CA',
            'direction' => LanguagesTable::DIRECTION_LTR,
            'is_active' => true,
        ]);

        $this->assertArrayNotHasKey('bcp47_tag', $errors);
    }

    public function testValidationRejectsInvalidBcp47Tag(): void
    {
        $errors = $this->Languages->getValidator()->validate([
            'name' => 'Secwepemctsin',
            'bcp47_tag' => 'en_ca',
            'direction' => LanguagesTable::DIRECTION_LTR,
            'is_active' => true,
        ]);

        $this->assertArrayHasKey('bcp47_tag', $errors);
    }

    public function testValidationAcceptsValidIso6393Code(): void
    {
        $errors = $this->Languages->getValidator()->validate([
            'name' => 'Secwepemctsin',
            'iso_639_3' => 'shs',
            'direction' => LanguagesTable::DIRECTION_LTR,
            'is_active' => true,
        ]);

        $this->assertArrayNotHasKey('iso_639_3', $errors);
    }

    public function testValidationRejectsInvalidIso6393Code(): void
    {
        $errors = $this->Languages->getValidator()->validate([
            'name' => 'Secwepemctsin',
            'iso_639_3' => 'sh',
            'direction' => LanguagesTable::DIRECTION_LTR,
            'is_active' => true,
        ]);

        $this->assertArrayHasKey('iso_639_3', $errors);
    }

    public function testValidationAcceptsSupportedTextDirection(): void
    {
        $errors = $this->Languages->getValidator()->validate([
            'name' => 'Arabic',
            'direction' => LanguagesTable::DIRECTION_RTL,
            'is_active' => true,
        ]);

        $this->assertArrayNotHasKey('direction', $errors);
    }

    public function testValidationRejectsUnsupportedTextDirection(): void
    {
        $errors = $this->Languages->getValidator()->validate([
            'name' => 'Invalid Direction Lang',
            'direction' => 'down',
            'is_active' => true,
        ]);

        $this->assertArrayHasKey('direction', $errors);
    }

    public function testFindersAreDefined(): void
    {
        $this->assertTrue(method_exists($this->Languages, 'findActive'));
        $this->assertTrue(method_exists($this->Languages, 'findForDictionary'));
        $this->assertTrue(method_exists($this->Languages, 'findWithVarieties'));
    }
}
