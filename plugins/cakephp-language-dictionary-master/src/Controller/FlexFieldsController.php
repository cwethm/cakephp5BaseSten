<?php
namespace LanguageDictionary\Controller;

use LanguageDictionary\Controller\AppController;

/**
 * FlexFields Controller
 *
 * @property \LanguageDictionary\Model\Table\FlexFieldsTable $FlexFields
 *
 * @method \LanguageDictionary\Model\Entity\FlexField[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class FlexFieldsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Words', 'Users']
        ];
        $flexFields = $this->paginate($this->FlexFields);

        $this->set(compact('flexFields'));
    }

    /**
     * View method
     *
     * @param string|null $id Flex Field id.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $flexField = $this->FlexFields->get($id, [
            'contain' => ['Words', 'Users']
        ]);

        $this->set('flexField', $flexField);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $flexField = $this->FlexFields->newEntity();
        if ($this->request->is('post')) {
            $flexField = $this->FlexFields->patchEntity($flexField, $this->request->getData());
            if ($this->FlexFields->save($flexField)) {
                $this->Flash->success(__('The flex field has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The flex field could not be saved. Please, try again.'));
        }
        $words = $this->FlexFields->Words->find('list', ['limit' => 200]);
        $users = $this->FlexFields->Users->find('list', ['limit' => 200]);
        $this->set(compact('flexField', 'words', 'users'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Flex Field id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $flexField = $this->FlexFields->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $flexField = $this->FlexFields->patchEntity($flexField, $this->request->getData());
            if ($this->FlexFields->save($flexField)) {
                $this->Flash->success(__('The flex field has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The flex field could not be saved. Please, try again.'));
        }
        $words = $this->FlexFields->Words->find('list', ['limit' => 200]);
        $users = $this->FlexFields->Users->find('list', ['limit' => 200]);
        $this->set(compact('flexField', 'words', 'users'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Flex Field id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $flexField = $this->FlexFields->get($id);
        if ($this->FlexFields->delete($flexField)) {
            $this->Flash->success(__('The flex field has been deleted.'));
        } else {
            $this->Flash->error(__('The flex field could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
