<?php
namespace LanguageDictionary\Controller;

use LanguageDictionary\Controller\AppController;

/**
 * LinguisticLinks Controller
 *
 * @property \LanguageDictionary\Model\Table\LinguisticLinksTable $LinguisticLinks
 *
 * @method \LanguageDictionary\Model\Entity\LinguisticLink[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class LinguisticLinksController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['LexicalEntries', 'Fks', 'LemonAttributes']
        ];
        $linguisticLinks = $this->paginate($this->LinguisticLinks);

        $this->set(compact('linguisticLinks'));
    }

    /**
     * View method
     *
     * @param string|null $id Linguistic Link id.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $linguisticLink = $this->LinguisticLinks->get($id, [
            'contain' => ['LexicalEntries', 'Fks', 'LemonAttributes']
        ]);

        $this->set('linguisticLink', $linguisticLink);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $linguisticLink = $this->LinguisticLinks->newEntity();
        if ($this->request->is('post')) {
            $linguisticLink = $this->LinguisticLinks->patchEntity($linguisticLink, $this->request->getData());
            if ($this->LinguisticLinks->save($linguisticLink)) {
                $this->Flash->success(__('The linguistic link has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The linguistic link could not be saved. Please, try again.'));
        }
        $lexicalEntries = $this->LinguisticLinks->LexicalEntries->find('list', ['limit' => 200]);
        $fks = $this->LinguisticLinks->Fks->find('list', ['limit' => 200]);
        $lemonAttributes = $this->LinguisticLinks->LemonAttributes->find('list', ['limit' => 200]);
        $this->set(compact('linguisticLink', 'lexicalEntries', 'fks', 'lemonAttributes'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Linguistic Link id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $linguisticLink = $this->LinguisticLinks->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $linguisticLink = $this->LinguisticLinks->patchEntity($linguisticLink, $this->request->getData());
            if ($this->LinguisticLinks->save($linguisticLink)) {
                $this->Flash->success(__('The linguistic link has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The linguistic link could not be saved. Please, try again.'));
        }
        $lexicalEntries = $this->LinguisticLinks->LexicalEntries->find('list', ['limit' => 200]);
        $fks = $this->LinguisticLinks->Fks->find('list', ['limit' => 200]);
        $lemonAttributes = $this->LinguisticLinks->LemonAttributes->find('list', ['limit' => 200]);
        $this->set(compact('linguisticLink', 'lexicalEntries', 'fks', 'lemonAttributes'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Linguistic Link id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $linguisticLink = $this->LinguisticLinks->get($id);
        if ($this->LinguisticLinks->delete($linguisticLink)) {
            $this->Flash->success(__('The linguistic link has been deleted.'));
        } else {
            $this->Flash->error(__('The linguistic link could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
