<?php
namespace DigitalAssetManager\Controller;

use DigitalAssetManager\Controller\AppController;

/**
 * Attributions Controller
 *
 * @property \DigitalAssetManager\Model\Table\AttributionsTable $Attributions
 *
 * @method \DigitalAssetManager\Model\Entity\Attribution[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class AttributionsController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Assets', 'Contributors']
        ];
        $attributions = $this->paginate($this->Attributions);

        $this->set(compact('attributions'));
    }

    /**
     * View method
     *
     * @param string|null $id Attribution id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $attribution = $this->Attributions->get($id, [
            'contain' => ['Assets', 'Contributors']
        ]);

        $this->set('attribution', $attribution);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $attribution = $this->Attributions->newEntity();
        if ($this->request->is('post', 'put')) {
            $attribution = $this->Attributions->patchEntity($attribution, $this->request->getData());
            if ($this->Attributions->save($attribution)) {
                $this->Flash->success(__('The attribution has been saved.'));

                return $this->redirect($this->referer());
            }
            $this->Flash->error(__('The attribution could not be saved. Please, try again.'));
        }
        $assets = $this->Attributions->Assets->find('list', ['limit' => 200]);
        $contributors = $this->Attributions->Contributors->find('list', ['limit' => 200]);
        $this->set(compact('attribution', 'assets', 'contributors'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Attribution id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $attribution = $this->Attributions->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $attribution = $this->Attributions->patchEntity($attribution, $this->request->getData());
            if ($this->Attributions->save($attribution)) {
                $this->Flash->success(__('The attribution has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The attribution could not be saved. Please, try again.'));
        }
        $assets = $this->Attributions->Assets->find('list', ['limit' => 200]);
        $contributors = $this->Attributions->Contributors->find('list', ['limit' => 200]);
        $this->set(compact('attribution', 'assets', 'contributors'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Attribution id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $attribution = $this->Attributions->get($id);
        if ($this->Attributions->delete($attribution)) {
            $this->Flash->success(__('The attribution has been deleted.'));
        } else {
            $this->Flash->error(__('The attribution could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
