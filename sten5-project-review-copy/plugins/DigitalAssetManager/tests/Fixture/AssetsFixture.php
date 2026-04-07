<?php
declare(strict_types=1);

namespace DigitalAssetManager\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * AssetsFixture
 */
class AssetsFixture extends TestFixture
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
                'parent_id' => 1,
                'asset_type_id' => 1,
                'lft' => 1,
                'rght' => 1,
                'slug' => 'Lorem ipsum dolor sit amet',
                'tag_count' => 1,
                'sortorder' => 1,
                'name' => 'Lorem ipsum dolor sit amet',
                'description' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'user_id' => 1,
                'privacylevel' => 'Lorem ipsum dolor sit amet',
                'publicklink' => 1,
                'checksum' => '',
                'created' => '2025-04-25 18:41:37',
                'modified' => '2025-04-25 18:41:37',
            ],
        ];
        parent::init();
    }
}
