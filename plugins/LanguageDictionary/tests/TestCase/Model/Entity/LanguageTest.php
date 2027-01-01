<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\TestCase\Model\Entity;

use Cake\TestSuite\TestCase;
use LanguageDictionary\Model\Entity\Language;

class LanguageTest extends TestCase
{
    public function testDisplayLabelUsesNativeNameWhenDistinct(): void
    {
        $entity = new Language([
            'name' => 'Secwepemctsin',
            'native_name' => 'Secwepemctsín',
        ]);

        $this->assertSame('Secwepemctsin (Secwepemctsín)', $entity->display_label);
    }

    public function testDisplayLabelFallsBackToName(): void
    {
        $entity = new Language([
            'name' => 'English',
            'native_name' => 'English',
        ]);

        $this->assertSame('English', $entity->display_label);
    }
}
