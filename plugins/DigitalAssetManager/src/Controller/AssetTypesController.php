<?php
declare(strict_types=1);

namespace DigitalAssetManager\Controller;

class AssetTypesController extends AppController
{
    public function index(): void
    {
        $query = $this->fetchTable('DigitalAssetManager.AssetTypes')->find();
        $assetTypes = $this->paginate($query);

        $this->set(compact('assetTypes'));
    }

    public function view(int $id): void
    {
        $assetType = $this->fetchTable('DigitalAssetManager.AssetTypes')->get($id, contain: ['Assets']);

        $this->set(compact('assetType'));
    }
}
