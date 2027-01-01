<?php
declare(strict_types=1);

namespace LanguageDictionary\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class DictionariesLexicalEntriesFixture extends TestFixture
{
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'dictionary_id' => 1,
                'lexical_entry_id' => 1,
            ],
            [
                'id' => 2,
                'dictionary_id' => 1,
                'lexical_entry_id' => 2,
            ],
            [
                'id' => 3,
                'dictionary_id' => 2,
                'lexical_entry_id' => 2,
            ],
        ];

        parent::init();
    }
}
