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
     * @return \Cake\Http\Response|null
     */
    public function index()
    {
        $metaInfos = $this->paginate($this->MetaInfos);

        $this->set(compact('metaInfos'));
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'metaInfos' already set
    }

    /**
     * View method
     *
     * @param string|null $id Meta Info id.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $metaInfo = $this->MetaInfos->get($id, [
            'contain' => ['Assets']
        ]);

        $this->set('metaInfo', $metaInfo);
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'metaInfo' already set
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $metaInfo = $this->MetaInfos->newEntity();
        if ($this->request->is('post')) {
            $metaInfo = $this->MetaInfos->patchEntity($metaInfo, $this->request->getData());
            if ($this->MetaInfos->save($metaInfo)) {
                $this->Flash->success(__('The meta info has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The meta info could not be saved. Please, try again.'));
        }
        $assets = $this->MetaInfos->Assets->find('list', ['limit' => 200]);
        $this->set(compact('metaInfo', 'assets'));
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'metaInfo' already set
    }

    /**
     * Edit method
     *
     * @param string|null $id Meta Info id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Http\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $metaInfo = $this->MetaInfos->get($id, [
            'contain' => ['Assets']
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $metaInfo = $this->MetaInfos->patchEntity($metaInfo, $this->request->getData());
            if ($this->MetaInfos->save($metaInfo)) {
                $this->Flash->success(__('The meta info has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The meta info could not be saved. Please, try again.'));
        }
        $assets = $this->MetaInfos->Assets->find('list', ['limit' => 200]);
        $this->set(compact('metaInfo', 'assets'));
        // CakePHP5: JSON serialization via RequestHandlerComponent or JsonView - variable 'metaInfo' already set
    }

    /**
     * Delete method
     *
     * @param string|null $id Meta Info id.
     * @return \Cake\Http\Response|null Redirects to index.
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
