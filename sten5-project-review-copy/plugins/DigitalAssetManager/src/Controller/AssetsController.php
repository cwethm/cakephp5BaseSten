<?php
// src/Controller/AssetsController.php
namespace DigitalAssetManager\Controller;

use Cake\Http\Exception\NotFoundException;
use Cake\Http\Exception\BadRequestException;

class AssetsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('DigitalAssetManager.AttachManager'); // 🍋 New
        if ($this->request->accepts('json')) {
            $this->viewBuilder()->setOption('serialize', true);
        }
    }
    /**
     * Attach an asset to a given model entity
     */
    public function attach()
    {
        $this->request->allowMethod(['post']);
        $data = $this->request->getData();

        $this->loadComponent('DigitalAssetManager.AttachManager');

        try {
            $this->AttachManager->attach(
                $data['model'],
                (int)$data['foreign_key'],
                (int)$data['asset_id'],
                ['type' => $data['type'] ?? null]
            );

            return $this->response->withType('application/json')->withStringBody(json_encode([
                'status' => 'success',
                'message' => 'Asset attached successfully!',
                'refreshTarget' => '#attachments-list',
                'refreshUrl' => '/your/controller/attachmentList/' . $data['foreign_key'],
            ]));

        } catch (\Throwable $e) {
            return $this->response->withType('application/json')->withStringBody(json_encode([
                'status' => 'error',
                'message' => 'Attachment failed: ' . $e->getMessage(),
            ]));
        }
    }


    /**
     * Fetch assets attached to a given model entity
     */
    public function fetch(string $model, int $foreignKey)
    {
        $this->request->allowMethod(['get']);

        $entityTable = $this->fetchTable($model);
        $entity = $entityTable->get($foreignKey);

        if (!$entity) {
            throw new NotFoundException('Target entity not found.');
        }

        $assets = $this->AttachManager->getAttachedAssets($entity);

        $this->set(compact('assets', 'model', 'foreignKey'));
        $this->viewBuilder()->setLayout('ajax');
        $this->render('DigitalAssetManager.Assets/gallery'); // 🍋 Make a lightweight 'gallery.php'
    }
    /**
     * file browser for modal popups
     */
    // public function fileBrowser($model, $foreignKey = null)
    // {
    //     $this->viewBuilder()->setLayout('ajax'); // no layout
    //     $assets = $this->Assets->find()->all()->toArray(); // 💡 refine with filters

    //     $this->set(compact('assets', 'model', 'foreignKey'));
    // }
    // public function fileBrowser(string $model, int $foreignKey)
    // {
    //     $this->viewBuilder()->disableAutoLayout();
    //     $assets = $this->Assets->find()->where([...]);

    //     $this->set(compact('assets', 'model', 'foreignKey'));
    //     $this->render('file_browser'); // <– this just renders cards/buttons for reuse
    // }
    // In DigitalAssetManager\Controller\AssetsController.php

    public function fileBrowser(string $model, int $foreignKey)
    {
        $this->viewBuilder()->disableAutoLayout();

        $assets = $this->Assets->find()->contain(['MediaAsset']); // Simplified

        $this->paginate = [
            'limit' => 40,
            'maxLimit' => 100,
        ];

        $assets = $this->paginate($assets);
        $this->set(compact('assets', 'model', 'foreignKey'));
        $this->render('file_browser'); // Located in templates/Assets/file_browser.php
    }

// public function fileBrowser()
// {
//     $this->viewBuilder()->disableAutoLayout(); // Essential for modal

//     $query = $this->Assets->find()
//         ->contain(['MediaAsset'])
//         ->order(['Assets.modified' => 'DESC']);

//     // Optional filtering via query string
//     $assetType = $this->request->getQuery('asset_type');
//     if (!empty($assetType)) {
//         $query->where(['Assets.asset_type_id' => (int)$assetType]);
//     }

//     $userId = $this->request->getQuery('user_id');
//     if (!empty($userId)) {
//         $query->where(['Assets.user_id' => (int)$userId]);
//     }

//     $this->paginate = [
//         'limit' => 40,
//         'maxLimit' => 100,
//     ];

//     $assets = $this->paginate($query);

//     $model = $this->request->getQuery('model');
//     $foreignKey = (int)$this->request->getQuery('foreign_key');

//     $this->set(compact('assets', 'model', 'foreignKey'));
// }


}