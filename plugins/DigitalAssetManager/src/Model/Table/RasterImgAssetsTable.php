<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * RasterImgAssetsTable - CakePHP5 Migration stub
 *
 * CakePHP5-TODO: This table previously extended Burzum\FileStorage\Model\Table\FileStorageTable
 * which is abandoned. File storage needs to be reimplemented using League\Flysystem or
 * josegonzalez/cakephp-upload. See UPGRADE_ROADMAP.md Phase 4 for details.
 */
class RasterImgAssetsTable extends Table
{
    /**
     * @param array $config Table configuration.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('file_storage');
        $this->addBehavior('Timestamp');
    }

    /**
     * Upload an asset file.
     * CakePHP5-TODO: Implement using League\Flysystem or josegonzalez/cakephp-upload
     *
     * @param int $damid The parent asset ID.
     * @param \Cake\Datasource\EntityInterface $entity The entity to save.
     * @return \Cake\Datasource\EntityInterface|false
     */
    public function uploadAsset(int $damid, $entity)
    {
        // CakePHP5-TODO: Implement file upload using Flysystem
        return false;
    }
}
