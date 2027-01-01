<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;

/**
 * LexicalEntries Controller
 *
 * @property \LanguageDictionary\Model\Table\LexicalEntriesTable $LexicalEntries
 */
class LexicalEntriesController extends AppController
{
    public function index(): void
    {
        $query = $this->LexicalEntries->find()->contain(['Languages']);
        $lexicalEntries = $this->paginate($query);

        $this->set(compact('lexicalEntries'));
    }

    public function view(int $id): void
    {
        $lexicalEntry = $this->LexicalEntries->get($id, contain: [
            'Languages',
            'Forms',
            'Senses',
            'Dictionaries',
            'Attachments.Assets',
        ]);

        $this->set(compact('lexicalEntry'));
    }

    public function add(): ?Response
    {
        $lexicalEntry = $this->LexicalEntries->newEmptyEntity();

        if ($this->request->is('post')) {
            $lexicalEntry = $this->LexicalEntries->patchEntity($lexicalEntry, $this->request->getData());
            if ($this->LexicalEntries->save($lexicalEntry)) {
                $this->Flash->success(__('The lexical entry has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The lexical entry could not be saved. Please, try again.'));
        }

        $languages = $this->LexicalEntries->Languages->find('list')->all();
        $this->set(compact('lexicalEntry', 'languages'));
        return null;
    }

    public function edit(int $id): ?Response
    {
        $lexicalEntry = $this->LexicalEntries->get($id, contain: ['Languages']);

        if ($this->request->is(['post', 'put'])) {
            $lexicalEntry = $this->LexicalEntries->patchEntity($lexicalEntry, $this->request->getData());
            if ($this->LexicalEntries->save($lexicalEntry)) {
                $this->Flash->success(__('The lexical entry has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The lexical entry could not be saved. Please, try again.'));
        }

        $languages = $this->LexicalEntries->Languages->find('list')->all();
        $this->set(compact('lexicalEntry', 'languages'));
        return null;
    }

    public function delete(int $id): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $lexicalEntry = $this->LexicalEntries->get($id);

        if ($this->LexicalEntries->delete($lexicalEntry)) {
            $this->Flash->success(__('The lexical entry has been deleted.'));
        } else {
            $this->Flash->error(__('The lexical entry could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
