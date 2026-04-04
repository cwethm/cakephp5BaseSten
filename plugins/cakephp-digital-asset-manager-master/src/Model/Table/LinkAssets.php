<?php

namespace DigitalAssetManager\Model\Table; 

class LinkAssetsTable {

    public function uploadAsset($damid, $entity) {
        $entity = $this->patchEntity($entity, [ 
            'model' => 'LinkAssets',
            'foreign_key' => $damid
        ]);
        return $this->save($entity);
    }

}

