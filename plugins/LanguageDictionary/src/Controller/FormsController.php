<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;

/**
 * Forms Controller
 *
 * @property \LanguageDictionary\Model\Table\FormsTable $Forms
 */
class FormsController extends AppController
{
    public function index(): void
    {
        $query = $this->Forms->find()->contain(['LexicalEntries', 'Languages']);
        $forms = $this->paginate($query);

        $this->set(compact('forms'));
    }

    public function view(int $id): void
    {
        $form = $this->Forms->get($id, contain: ['LexicalEntries', 'Languages', 'Attachments.Assets']);

        $this->set(compact('form'));
    }

    public function add(): ?Response
    {
        $form = $this->Forms->newEmptyEntity();

        if ($this->request->is('post')) {
            $form = $this->Forms->patchEntity($form, $this->request->getData());
            if ($this->Forms->save($form)) {
                $this->Flash->success(__('The form has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The form could not be saved. Please, try again.'));
        }

        $lexicalEntries = $this->Forms->LexicalEntries->find('list')->all();
        $languages      = $this->Forms->Languages->find('list')->all();
        $this->set(compact('form', 'lexicalEntries', 'languages'));
        return null;
    }

    public function edit(int $id): ?Response
    {
        $form = $this->Forms->get($id);

        if ($this->request->is(['post', 'put'])) {
            $form = $this->Forms->patchEntity($form, $this->request->getData());
            if ($this->Forms->save($form)) {
                $this->Flash->success(__('The form has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The form could not be saved. Please, try again.'));
        }

        $lexicalEntries = $this->Forms->LexicalEntries->find('list')->all();
        $languages      = $this->Forms->Languages->find('list')->all();
        $this->set(compact('form', 'lexicalEntries', 'languages'));
        return null;
    }

    public function delete(int $id): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $form = $this->Forms->get($id);

        if ($this->Forms->delete($form)) {
            $this->Flash->success(__('The form has been deleted.'));
        } else {
            $this->Flash->error(__('The form could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
