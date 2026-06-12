<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ImageAssetsTable - CakePHP5 Migration stub
 *
 * CakePHP5-TODO: Previously extended Burzum\FileStorage\Model\Table\ImageStorageTable (abandoned).
 * Image storage and thumbnail generation needs to be reimplemented using
 * League\Flysystem + Intervention/Image or Imagine library.
 */
class ImageAssetsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('file_storage');
        $this->addBehavior('Timestamp');
    }

    /**
     * Upload an image file.
     * CakePHP5-TODO: Implement using Flysystem + Intervention/Image
     *
     * @param int $damid The parent asset ID.
     * @param \Cake\Datasource\EntityInterface $entity The entity.
     * @return \Cake\Datasource\EntityInterface|false
     */
    public function uploadImage(int $damid, $entity)
    {
        // CakePHP5-TODO: Implement image upload and thumbnail generation
        return false;
    }
}
