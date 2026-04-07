<?php
declare(strict_types=1);

namespace DigitalAssetManager\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * AttachmentsFixture
 */
class AttachmentsFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'asset_id' => 1,
                'model' => 'Lorem ipsum dolor sit amet',
                'foreign_key' => 1,
                'type' => 'Lorem ipsum dolor sit amet',
                'active' => 1,
                'trashed' => '2025-04-25 18:43:26',
                'created' => '2025-04-25 18:43:26',
                'modified' => '2025-04-25 18:43:26',
            ],
        ];
        parent::init();
    }
}
