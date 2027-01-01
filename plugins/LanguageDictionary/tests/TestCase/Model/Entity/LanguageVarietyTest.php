<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Model\Entity;

use Cake\TestSuite\TestCase;
use LanguageDictionary\Model\Entity\LanguageVariety;

class LanguageVarietyTest extends TestCase
{
    public function testDisplayLabelFallsBackToName(): void
    {
        $entity = new LanguageVariety(['name' => 'Northern']);
        $this->assertSame('Northern', $entity->display_label);
    }
}
