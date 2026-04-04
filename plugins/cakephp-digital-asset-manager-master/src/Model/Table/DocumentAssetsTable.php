<?php

namespace DigitalAssetManager\Model\Table;

use Burzum\FileStorage\Model\Table\FileStorageTable;

use Cake\Datasource\EntityInterface;
use Cake\Event\Event;
use ArrayObject;

class DocumentAssetsTable extends FileStorageTable {

    public function uploadAsset($damid, $entity) {
        $entity = $this->patchEntity($entity, [
            'adapter' => 'Local',
            'model' => 'DocumentAsset',
            'foreign_key' => $damid
        ]);
        return $this->save($entity);
    }
    
	/**
	 * afterSave callback
	 *
	 * @param \Cake\Event\Event $event
	 * @param \Cake\Datasource\EntityInterface $entity
	 * @param array $options
	 * @return boolean
	 */
	public function afterSave(Event $event, EntityInterface $entity, $options) {
		$this->dispatchEvent('DocumentAsset.afterSave', [
			'record' => $entity,
			'created' => $event->data['entity']->isNew(),
			'storage' => $this->storageAdapter($entity['adapter'])
		]);
		$this->deleteOldFileOnSave($entity);
		return true;
	}

}

