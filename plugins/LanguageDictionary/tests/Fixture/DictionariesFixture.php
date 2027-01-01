<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class DictionariesFixture extends TestFixture
{
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'name' => 'Main Dictionary',
            ],
            [
                'id' => 2,
                'name' => 'Secondary Dictionary',
            ],
        ];

        parent::init();
    }
}
