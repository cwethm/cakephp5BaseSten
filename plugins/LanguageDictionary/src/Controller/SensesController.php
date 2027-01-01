<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;

/**
 * Senses Controller
 *
 * @property \LanguageDictionary\Model\Table\SensesTable $Senses
 */
class SensesController extends AppController
{
    public function index(): void
    {
        $query = $this->Senses->find()->contain(['LexicalEntries']);
        $senses = $this->paginate($query);

        $this->set(compact('senses'));
    }

    public function view(int $id): void
    {
        $sense = $this->Senses->get($id, contain: ['LexicalEntries', 'Attachments.Assets']);

        $this->set(compact('sense'));
    }

    public function add(): ?Response
    {
        $sense = $this->Senses->newEmptyEntity();

        if ($this->request->is('post')) {
            $sense = $this->Senses->patchEntity($sense, $this->request->getData());
            if ($this->Senses->save($sense)) {
                $this->Flash->success(__('The sense has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The sense could not be saved. Please, try again.'));
        }

        $lexicalEntries = $this->Senses->LexicalEntries->find('list')->all();
        $this->set(compact('sense', 'lexicalEntries'));
        return null;
    }

    public function edit(int $id): ?Response
    {
        $sense = $this->Senses->get($id);

        if ($this->request->is(['post', 'put'])) {
            $sense = $this->Senses->patchEntity($sense, $this->request->getData());
            if ($this->Senses->save($sense)) {
                $this->Flash->success(__('The sense has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The sense could not be saved. Please, try again.'));
        }

        $lexicalEntries = $this->Senses->LexicalEntries->find('list')->all();
        $this->set(compact('sense', 'lexicalEntries'));
        return null;
    }

    public function delete(int $id): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $sense = $this->Senses->get($id);

        if ($this->Senses->delete($sense)) {
            $this->Flash->success(__('The sense has been deleted.'));
        } else {
            $this->Flash->error(__('The sense could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
