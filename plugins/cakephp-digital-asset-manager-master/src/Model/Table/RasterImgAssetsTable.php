<?php

namespace DigitalAssetManager\Model\Table;

use Burzum\FileStorage\Model\Table\FileStorageTable;

class RasterImgAssetsTable extends FileStorageTable {

    public function uploadAsset($damid, $entity) {
        $entity = $this->patchEntity($entity, [
            'adapter' => 'Local',
            'model' => 'AudioAsset',
            'foreign_key' => $damid
        ]);
        return $this->save($entity);
    }

}

