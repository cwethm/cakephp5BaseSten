<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Table;

use Cake\Datasource\EntityInterface;
use Cake\Event\EventInterface;
use Cake\ORM\Table;
use ArrayObject;

/**
 * DocumentAssetsTable - CakePHP5 Migration stub
 *
 * CakePHP5-TODO: Previously extended Burzum\FileStorage\Model\Table\FileStorageTable (abandoned).
 * Document storage needs to be reimplemented using League\Flysystem.
 */
class DocumentAssetsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('file_storage');
        $this->addBehavior('Timestamp');
    }

    /**
     * Upload a document file.
     * CakePHP5-TODO: Implement using Flysystem
     *
     * @param int $damid The parent asset ID.
     * @param \Cake\Datasource\EntityInterface $entity The entity.
     * @return \Cake\Datasource\EntityInterface|false
     */
    public function uploadAsset(int $damid, $entity)
    {
        // CakePHP5-TODO: Implement document upload
        return false;
    }

    /**
     * @param \Cake\Event\EventInterface $event
     * @param \Cake\Datasource\EntityInterface $entity
     * @param \ArrayObject $options
     * @return void
     */
    public function afterSave(EventInterface $event, EntityInterface $entity, ArrayObject $options): void
    {
        // CakePHP5-TODO: Implement document post-processing event dispatch using Flysystem
    }
}
