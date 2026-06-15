<?php
declare(strict_types=1);

namespace DigitalAssetManager\Controller;

class AssetsController extends AppController
{
    public function index(): void
    {
        $query = $this->fetchTable('DigitalAssetManager.Assets')->find()->contain(['AssetTypes']);
        $assets = $this->paginate($query);

        $this->set(compact('assets'));
    }

    public function view(int $id): void
    {
        $asset = $this->fetchTable('DigitalAssetManager.Assets')->get($id, contain: [
            'AssetTypes',
            'Attachments',
        ]);

        $this->set(compact('asset'));
    }
}
