<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Model\Table;

use Cake\Cache\Cache;
use Cake\TestSuite\TestCase;
use LanguageDictionary\Model\Table\OrthographiesTable;

class OrthographiesTableTest extends TestCase
{
    protected OrthographiesTable $Orthographies;

    public function setUp(): void
    {
        parent::setUp();

        if (!Cache::getConfig('_cake_translations_')) {
            Cache::setConfig('_cake_translations_', ['className' => 'Array']);
        }

        $this->Orthographies = new OrthographiesTable();
    }

    public function testValidationRequiresLanguageId(): void
    {
        $errors = $this->Orthographies->getValidator()->validate([
            'name' => 'Practical Orthography',
            'code' => 'practical',
            'is_default' => true,
            'is_active' => true,
        ]);

        $this->assertArrayHasKey('language_id', $errors);
    }

    public function testValidationRequiresName(): void
    {
        $errors = $this->Orthographies->getValidator()->validate([
            'language_id' => 1,
            'code' => 'practical',
            'is_default' => true,
            'is_active' => true,
        ]);

        $this->assertArrayHasKey('name', $errors);
    }

    public function testValidationRequiresCode(): void
    {
        $errors = $this->Orthographies->getValidator()->validate([
            'language_id' => 1,
            'name' => 'Practical Orthography',
            'is_default' => true,
            'is_active' => true,
        ]);

        $this->assertArrayHasKey('code', $errors);
    }

    public function testRulesRejectUnknownNormalizationProfile(): void
    {
        $errors = $this->Orthographies->getValidator()->validate([
            'language_id' => 1,
            'name' => 'Practical Orthography',
            'code' => 'practical',
            'normalization_profile' => 'unknown_profile',
            'is_default' => true,
            'is_active' => true,
        ]);

        $this->assertArrayHasKey('normalization_profile', $errors);
    }

    public function testRulesRejectUnknownCollationProfile(): void
    {
        $errors = $this->Orthographies->getValidator()->validate([
            'language_id' => 1,
            'name' => 'Practical Orthography',
            'code' => 'practical',
            'collation_profile' => 'unknown_profile',
            'is_default' => true,
            'is_active' => true,
        ]);

        $this->assertArrayHasKey('collation_profile', $errors);
    }

    public function testFindersAreDefined(): void
    {
        $this->assertTrue(method_exists($this->Orthographies, 'findActive'));
        $this->assertTrue(method_exists($this->Orthographies, 'findForLanguageVariety'));
        $this->assertTrue(method_exists($this->Orthographies, 'findDefault'));
    }
}
