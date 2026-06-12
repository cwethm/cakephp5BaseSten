<?php
namespace LanguageDictionary\Controller;

use LanguageDictionary\Controller\AppController;

/**
 * Synonyms Controller
 *
 * @property \LanguageDictionary\Model\Table\SynonymsTable $Synonyms
 *
 * @method \LanguageDictionary\Model\Entity\Synonym[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class SynonymsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Dictionaries', 'Languages', 'Words']
        ];
        $synonyms = $this->paginate($this->Synonyms);

        $this->set(compact('synonyms'));
    }

    /**
     * View method
     *
     * @param string|null $id Synonym id.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $synonym = $this->Synonyms->get($id, [
            'contain' => ['Dictionaries', 'Languages', 'Words']
        ]);

        $this->set('synonym', $synonym);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $synonym = $this->Synonyms->newEntity();
        if ($this->request->is('post')) {
            $synonym = $this->Synonyms->patchEntity($synonym, $this->request->getData());
            if ($this->Synonyms->save($synonym)) {
                $this->Flash->success(__('The synonym has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The synonym could not be saved. Please, try again.'));
        }
        $dictionaries = $this->Synonyms->Dictionaries->find('list', ['limit' => 200]);
        $languages = $this->Synonyms->Languages->find('list', ['limit' => 200]);
        $words = $this->Synonyms->Words->find('list', ['limit' => 200]);
        $this->set(compact('synonym', 'dictionaries', 'languages', 'words'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Synonym id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $synonym = $this->Synonyms->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $synonym = $this->Synonyms->patchEntity($synonym, $this->request->getData());
            if ($this->Synonyms->save($synonym)) {
                $this->Flash->success(__('The synonym has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The synonym could not be saved. Please, try again.'));
        }
        $dictionaries = $this->Synonyms->Dictionaries->find('list', ['limit' => 200]);
        $languages = $this->Synonyms->Languages->find('list', ['limit' => 200]);
        $words = $this->Synonyms->Words->find('list', ['limit' => 200]);
        $this->set(compact('synonym', 'dictionaries', 'languages', 'words'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Synonym id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $synonym = $this->Synonyms->get($id);
        if ($this->Synonyms->delete($synonym)) {
            $this->Flash->success(__('The synonym has been deleted.'));
        } else {
            $this->Flash->error(__('The synonym could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
