<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Model\Entity;

use Cake\TestSuite\TestCase;
use LanguageDictionary\Model\Entity\Orthography;

class OrthographyTest extends TestCase
{
    public function testIsLanguageWideTrueWhenVarietyNull(): void
    {
        $entity = new Orthography(['language_variety_id' => null]);
        $this->assertTrue($entity->isLanguageWide());
    }

    public function testDisplayLabelAppendsDefaultFlag(): void
    {
        $entity = new Orthography([
            'name' => 'Practical',
            'is_default' => true,
        ]);

        $this->assertSame('Practical (default)', $entity->display_label);
    }
}
