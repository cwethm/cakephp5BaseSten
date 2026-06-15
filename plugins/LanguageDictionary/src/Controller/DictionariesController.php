<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;

/**
 * Dictionaries Controller
 *
 * @property \LanguageDictionary\Model\Table\DictionariesTable $Dictionaries
 */
class DictionariesController extends AppController
{
    /**
     * index method.
     */
    public function index(): void
    {
        $query = $this->Dictionaries->find()->contain(['Languages']);
        $dictionaries = $this->paginate($query);

        $this->set(compact('dictionaries'));
    }

    /**
     * view method.
     */
    public function view(int $id): void
    {
        $dictionary = $this->Dictionaries->get($id, contain: ['Languages', 'LexicalEntries']);

        $this->set(compact('dictionary'));
    }

    /**
     * add method.
     */
    public function add(): ?Response
    {
        $dictionary = $this->Dictionaries->newEmptyEntity();

        if ($this->request->is('post')) {
            $dictionary = $this->Dictionaries->patchEntity($dictionary, $this->request->getData());
            if ($this->Dictionaries->save($dictionary)) {
                $this->Flash->success(__('The dictionary has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The dictionary could not be saved. Please, try again.'));
        }

        $languages = $this->Dictionaries->Languages->find('list')->all();
        $this->set(compact('dictionary', 'languages'));

        return null;
    }

    /**
     * edit method.
     */
    public function edit(int $id): ?Response
    {
        $dictionary = $this->Dictionaries->get($id, contain: ['Languages']);

        if ($this->request->is(['post', 'put'])) {
            $dictionary = $this->Dictionaries->patchEntity($dictionary, $this->request->getData());
            if ($this->Dictionaries->save($dictionary)) {
                $this->Flash->success(__('The dictionary has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The dictionary could not be saved. Please, try again.'));
        }

        $languages = $this->Dictionaries->Languages->find('list')->all();
        $this->set(compact('dictionary', 'languages'));

        return null;
    }

    /**
     * delete method.
     */
    public function delete(int $id): ?Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $dictionary = $this->Dictionaries->get($id);

        if ($this->Dictionaries->delete($dictionary)) {
            $this->Flash->success(__('The dictionary has been deleted.'));
        } else {
            $this->Flash->error(__('The dictionary could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
