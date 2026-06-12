<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Table;

use Cake\ORM\Table;

/**
 * VideoAssetsTable - CakePHP5 Migration stub
 *
 * CakePHP5-TODO: Previously extended Burzum FileStorageTable (abandoned).
 * Video storage needs Flysystem + php-ffmpeg ^1.0.
 */
class VideoAssetsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('file_storage');
        $this->addBehavior('Timestamp');
    }

    public function uploadAsset(int $damid, $entity)
    {
        // CakePHP5-TODO: Implement video upload
        return false;
    }
}
