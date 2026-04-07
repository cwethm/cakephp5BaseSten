<?php
namespace LanguageDictionary\Controller;

use LanguageDictionary\Controller\AppController;

/**
 * LegacyWords Controller
 *
 * @property \LanguageDictionary\Model\Table\LegacyWordsTable $LegacyWords
 *
 * @method \LanguageDictionary\Model\Entity\LegacyWord[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class LegacyWordsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['LexicalEntries', 'Users']
        ];
        $legacyWords = $this->paginate($this->LegacyWords);

        $this->set(compact('legacyWords'));
    }

    /**
     * View method
     *
     * @param string|null $id Legacy Word id.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $legacyWord = $this->LegacyWords->get($id, [
            'contain' => ['LexicalEntries', 'Users']
        ]);

        $this->set('legacyWord', $legacyWord);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $legacyWord = $this->LegacyWords->newEntity();
        if ($this->request->is('post')) {
            $legacyWord = $this->LegacyWords->patchEntity($legacyWord, $this->request->getData());
            if ($this->LegacyWords->save($legacyWord)) {
                $this->Flash->success(__('The legacy word has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The legacy word could not be saved. Please, try again.'));
        }
        $lexicalEntries = $this->LegacyWords->LexicalEntries->find('list', ['limit' => 200]);
        $users = $this->LegacyWords->Users->find('list', ['limit' => 200]);
        $this->set(compact('legacyWord', 'lexicalEntries', 'users'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Legacy Word id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $legacyWord = $this->LegacyWords->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $legacyWord = $this->LegacyWords->patchEntity($legacyWord, $this->request->getData());
            if ($this->LegacyWords->save($legacyWord)) {
                $this->Flash->success(__('The legacy word has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The legacy word could not be saved. Please, try again.'));
        }
        $lexicalEntries = $this->LegacyWords->LexicalEntries->find('list', ['limit' => 200]);
        $users = $this->LegacyWords->Users->find('list', ['limit' => 200]);
        $this->set(compact('legacyWord', 'lexicalEntries', 'users'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Legacy Word id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $legacyWord = $this->LegacyWords->get($id);
        if ($this->LegacyWords->delete($legacyWord)) {
            $this->Flash->success(__('The legacy word has been deleted.'));
        } else {
            $this->Flash->error(__('The legacy word could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
