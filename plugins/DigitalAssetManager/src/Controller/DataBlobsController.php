<?php
namespace DigitalAssetManager\Controller;

use DigitalAssetManager\Controller\AppController;

/**
 * DataBlobs Controller
 *
 * @property \DigitalAssetManager\Model\Table\DataBlobsTable $DataBlobs
 */
class DataBlobsController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Assets']
        ];
        $dataBlobs = $this->paginate($this->DataBlobs);

        $this->set(compact('dataBlobs'));
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'dataBlobs' already set
    }

    /**
     * View method
     *
     * @param string|null $id Data Blob id.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $dataBlob = $this->DataBlobs->get($id, [
            'contain' => ['Assets']
        ]);

        $this->set('dataBlob', $dataBlob);
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'dataBlob' already set
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $dataBlob = $this->DataBlobs->newEntity();
        if ($this->request->is('post')) {
            $dataBlob = $this->DataBlobs->patchEntity($dataBlob, $this->request->getData());
            if ($this->DataBlobs->save($dataBlob, ['associated' => ['Assets']])) {
                $this->Flash->success(__('The data blob has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The data blob could not be saved. Please, try again.'));
        }
        $assets = $this->DataBlobs->Assets->find('list', ['limit' => 200]);
        $this->set(compact('dataBlob', 'assets'));
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'dataBlob' already set
    }

    /**
     * Edit method
     *
     * @param string|null $id Data Blob id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Http\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $dataBlob = $this->DataBlobs->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $dataBlob = $this->DataBlobs->patchEntity($dataBlob, $this->request->getData());
            if ($this->DataBlobs->save($dataBlob)) {
                $this->Flash->success(__('The data blob has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The data blob could not be saved. Please, try again.'));
        }
        $assets = $this->DataBlobs->Assets->find('list', ['limit' => 200]);
        $this->set(compact('dataBlob', 'assets'));
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'dataBlob' already set
    }

    /**
     * Delete method
     *
     * @param string|null $id Data Blob id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $dataBlob = $this->DataBlobs->get($id);
        if ($this->DataBlobs->delete($dataBlob)) {
            $this->Flash->success(__('The data blob has been deleted.'));
        } else {
            $this->Flash->error(__('The data blob could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
