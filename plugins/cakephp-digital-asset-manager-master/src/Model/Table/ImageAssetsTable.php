<?php

namespace DigitalAssetManager\Model\Table;

use Burzum\FileStorage\Model\Table\ImageStorageTable;

class ImageAssetsTable extends ImageStorageTable {

    public function uploadAsset($damid, $entity) {
        $entity = $this->patchEntity($entity, [
            'adapter' => 'Local',
            'model' => 'ImageAsset',
            'foreign_key' => $damid
        ]);
        return $this->save($entity);
    }

}

