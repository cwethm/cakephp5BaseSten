<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Model\Entity;

use Cake\TestSuite\TestCase;
use LanguageDictionary\Model\Entity\LexicalEntry;

class LexicalEntryTest extends TestCase
{
    public function testProtectedFieldsAreNotMassAssignable(): void
    {
        $entity = new LexicalEntry([
            'id' => 99,
            'language_id' => 1,
            'entry_type_id' => 1,
            'workflow_status_id' => 1,
            'visibility_status_id' => 1,
            'display_headword' => 'Protected Display Headword',
            'sort_key' => 'protected-sort-key',
            'created' => '2026-01-01 00:00:00',
            'modified' => '2026-01-01 00:00:00',
            'uri' => 'https://example.test/entries/99',
            'lock_version' => 1,
        ], ['guard' => true]);

        $this->assertNull($entity->id);
        $this->assertNull($entity->display_headword);
        $this->assertNull($entity->sort_key);
        $this->assertNull($entity->created);
        $this->assertNull($entity->modified);

        $this->assertSame(1, $entity->language_id);
        $this->assertSame(1, $entity->entry_type_id);
        $this->assertSame(1, $entity->workflow_status_id);
        $this->assertSame(1, $entity->visibility_status_id);
        $this->assertSame('https://example.test/entries/99', $entity->uri);
        $this->assertSame(1, $entity->lock_version);
    }

    public function testHeadwordUsesLoadedPreferredCanonicalRepresentation(): void
    {
        $entity = new LexicalEntry([
            'display_headword' => 'Fallback Headword',
            'forms' => [
                [
                    'is_canonical' => true,
                    'form_representations' => [
                        [
                            'representation' => '/fallback/',
                            'representation_type' => 'phonetic',
                            'is_preferred' => true,
                        ],
                        [
                            'representation' => 'Canonical Preferred Written',
                            'representation_type' => 'written',
                            'is_preferred' => true,
                        ],
                    ],
                ],
            ],
        ]);

        $this->assertSame('Canonical Preferred Written', $entity->headword);
    }

    public function testHeadwordFallsBackToDisplayHeadword(): void
    {
        $entity = new LexicalEntry([
            'display_headword' => 'Fallback Display Headword',
            'forms' => [],
        ]);

        $this->assertSame('Fallback Display Headword', $entity->headword);
    }

    public function testDisplayLabelIncludesHomographNumber(): void
    {
        $entity = new LexicalEntry([
            'display_headword' => 'kukwstsetsemc',
            'homograph_number' => 2,
        ]);

        $this->assertSame('kukwstsetsemc (2)', $entity->display_label);
    }

    public function testDisplayLabelOmitsHomographSuffixWhenNumberIsNull(): void
    {
        $entity = new LexicalEntry([
            'display_headword' => 'kukwstsetsemc',
            'homograph_number' => null,
        ]);

        $this->assertSame('kukwstsetsemc', $entity->display_label);
    }

    public function testEntityContainsNoDatabaseLookup(): void
    {
        $source = file_get_contents(ROOT . '/plugins/LanguageDictionary/src/Model/Entity/LexicalEntry.php');

        $this->assertIsString($source);
        $this->assertStringNotContainsString('TableRegistry', $source);
        $this->assertStringNotContainsString('TableLocator', $source);
        $this->assertStringNotContainsString('getTableLocator', $source);
        $this->assertStringNotContainsString('LocatorAwareTrait', $source);
        $this->assertStringNotContainsString('LemonInterop', $source);
    }
}
