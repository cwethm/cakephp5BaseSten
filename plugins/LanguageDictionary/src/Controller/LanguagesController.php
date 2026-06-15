<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;

/**
 * Languages Controller
 *
 * @property \LanguageDictionary\Model\Table\LanguagesTable $Languages
 */
class LanguagesController extends AppController
{
    /**
     * index method.
     */
    public function index(): void
    {
        $query = $this->Languages->find();
        $languages = $this->paginate($query);

        $this->set(compact('languages'));
    }

    /**
     * view method.
     */
    public function view(int $id): void
    {
        $language = $this->Languages->get($id, contain: ['LexicalEntries', 'Dictionaries']);

        $this->set(compact('language'));
    }

    /**
     * add method.
     */
    public function add(): ?Response
    {
        $language = $this->Languages->newEmptyEntity();

        if ($this->request->is('post')) {
            $language = $this->Languages->patchEntity($language, $this->request->getData());
            if ($this->Languages->save($language)) {
                $this->Flash->success(__('The language has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The language could not be saved. Please, try again.'));
        }

        $this->set(compact('language'));

        return null;
    }

    /**
     * edit method.
     */
    public function edit(int $id): ?Response
    {
        $language = $this->Languages->get($id);

        if ($this->request->is(['post', 'put'])) {
            $language = $this->Languages->patchEntity($language, $this->request->getData());
            if ($this->Languages->save($language)) {
                $this->Flash->success(__('The language has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The language could not be saved. Please, try again.'));
        }

        $this->set(compact('language'));

        return null;
    }

    /**
     * delete method.
     */
    public function delete(int $id): ?Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $language = $this->Languages->get($id);

        if ($this->Languages->delete($language)) {
            $this->Flash->success(__('The language has been deleted.'));
        } else {
            $this->Flash->error(__('The language could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
