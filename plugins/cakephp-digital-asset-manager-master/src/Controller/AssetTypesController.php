<?php
namespace DigitalAssetManager\Controller;

use DigitalAssetManager\Controller\AppController;

/**
 * AssetTypes Controller
 *
 * @property \DigitalAssetManager\Model\Table\AssetTypesTable $AssetTypes
 */
class AssetTypesController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null
     */
    public function index()
    {
        $assetTypes = $this->paginate($this->AssetTypes);

        $this->set(compact('assetTypes'));
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'assetTypes' already set
    }

    /**
     * View method
     *
     * @param string|null $id Asset Type id.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $assetType = $this->AssetTypes->get($id, [
            'contain' => ['Assets']
        ]);

        $this->set('assetType', $assetType);
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'assetType' already set
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $assetType = $this->AssetTypes->newEntity();
        if ($this->request->is('post')) {
            $assetType = $this->AssetTypes->patchEntity($assetType, $this->request->getData());
            if ($this->AssetTypes->save($assetType)) {
                $this->Flash->success(__('The asset type has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The asset type could not be saved. Please, try again.'));
        }
        $this->set(compact('assetType'));
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'assetType' already set
    }

    /**
     * Edit method
     *
     * @param string|null $id Asset Type id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Http\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $assetType = $this->AssetTypes->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $assetType = $this->AssetTypes->patchEntity($assetType, $this->request->getData());
            if ($this->AssetTypes->save($assetType)) {
                $this->Flash->success(__('The asset type has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The asset type could not be saved. Please, try again.'));
        }
        $this->set(compact('assetType'));
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'assetType' already set
    }

    /**
     * Delete method
     *
     * @param string|null $id Asset Type id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $assetType = $this->AssetTypes->get($id);
        if ($this->AssetTypes->delete($assetType)) {
            $this->Flash->success(__('The asset type has been deleted.'));
        } else {
            $this->Flash->error(__('The asset type could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
