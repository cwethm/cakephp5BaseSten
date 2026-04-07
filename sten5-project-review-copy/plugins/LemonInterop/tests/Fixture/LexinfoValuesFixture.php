<?php
declare(strict_types=1);

namespace LemonInterop\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class LexinfoValuesFixture extends TestFixture
{
    public $import = ['table' => 'lexinfo_values'];

    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'category' => 'number',
                'uri' => 'http://www.lexinfo.net/ontology#singular',
                'label' => 'Singular',
                'code' => 'singular',
                'description' => 'Used for single entities.'
            ],
            [
                'id' => 2,
                'category' => 'person',
                'uri' => 'http://www.lexinfo.net/ontology#first',
                'label' => 'First Person',
                'code' => 'first',
                'description' => 'Speaker point of view.'
            ],
        ];
        parent::init();
    }
}
