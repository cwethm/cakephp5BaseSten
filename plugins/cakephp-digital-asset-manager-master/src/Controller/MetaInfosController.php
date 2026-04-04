<?php
namespace DigitalAssetManager\Controller;

use DigitalAssetManager\Controller\AppController;

/**
 * MetaInfos Controller
 *
 * @property \DigitalAssetManager\Model\Table\MetaInfosTable $MetaInfos
 */
class MetaInfosController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $metaInfos = $this->paginate($this->MetaInfos);

        $this->set(compact('metaInfos'));
        $this->set('_serialize', ['metaInfos']);
    }

    /**
     * View method
     *
     * @param string|null $id Meta Info id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $metaInfo = $this->MetaInfos->get($id, [
            'contain' => ['Assets']
        ]);

        $this->set('metaInfo', $metaInfo);
        $this->set('_serialize', ['metaInfo']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $metaInfo = $this->MetaInfos->newEntity();
        if ($this->request->is('post')) {
            $metaInfo = $this->MetaInfos->patchEntity($metaInfo, $this->request->data);
            if ($this->MetaInfos->save($metaInfo)) {
                $this->Flash->success(__('The meta info has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The meta info could not be saved. Please, try again.'));
        }
        $assets = $this->MetaInfos->Assets->find('list', ['limit' => 200]);
        $this->set(compact('metaInfo', 'assets'));
        $this->set('_serialize', ['metaInfo']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Meta Info id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $metaInfo = $this->MetaInfos->get($id, [
            'contain' => ['Assets']
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $metaInfo = $this->MetaInfos->patchEntity($metaInfo, $this->request->data);
            if ($this->MetaInfos->save($metaInfo)) {
                $this->Flash->success(__('The meta info has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The meta info could not be saved. Please, try again.'));
        }
        $assets = $this->MetaInfos->Assets->find('list', ['limit' => 200]);
        $this->set(compact('metaInfo', 'assets'));
        $this->set('_serialize', ['metaInfo']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Meta Info id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $metaInfo = $this->MetaInfos->get($id);
        if ($this->MetaInfos->delete($metaInfo)) {
            $this->Flash->success(__('The meta info has been deleted.'));
        } else {
            $this->Flash->error(__('The meta info could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
