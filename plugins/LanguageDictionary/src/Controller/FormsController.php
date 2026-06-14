<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;
use Throwable;
use LanguageDictionary\Service\FormService;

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
        $form = $this->Forms->get($id, contain: ['LexicalEntries', 'Languages']);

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

    public function editForEntry(int $entryId, int $formId, ?FormService $service = null): ?Response
    {
        $form = $this->Forms->find()
            ->where([
                'Forms.id' => $formId,
                'Forms.lexical_entry_id' => $entryId,
            ])
            ->contain(['LexicalEntries', 'FormRepresentations'])
            ->firstOrFail();

        if ($this->request->is('patch')) {
            $service ??= new FormService();
            $result = $service->update($entryId, $formId, $this->request->getData());

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                return $this->redirect([
                    'controller' => 'LexicalEntries',
                    'action' => 'edit',
                    $entryId,
                    '#' => 'forms',
                ]);
            }

            $this->Flash->error(__($result->getMessage()));
            $form = $result->getEntity();
        }

        $formRoles = $this->optionalList('LanguageDictionary.FormRoles');
        $this->set(compact('form', 'entryId', 'formRoles'));

        return null;
    }

    private function optionalList(string $tableAlias): array|object
    {
        try {
            return $this->fetchTable($tableAlias)->find('list')->all();
        } catch (Throwable) {
            return [];
        }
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
