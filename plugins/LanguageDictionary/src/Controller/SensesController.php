<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;
use Throwable;
use LanguageDictionary\Service\SenseService;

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
        $sense = $this->Senses->get($id, contain: ['LexicalEntries']);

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

    public function addForEntry(int $entryId, ?SenseService $service = null): ?Response
    {
        $lexicalEntry = $this->Senses->LexicalEntries->get($entryId);
        $sense = $this->Senses->newEmptyEntity();

        if ($this->request->is('post')) {
            $service ??= new SenseService();
            $result = $service->create($entryId, $this->request->getData());

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                return $this->redirect('/language-dictionary/lexical-entries/' . $entryId . '/edit#senses');
            }

            $this->Flash->error(__($result->getMessage()));
            $sense = $result->getEntity();
        }

        $workflowStatuses = $this->optionalList('LanguageDictionary.WorkflowStatuses');
        $visibilityStatuses = $this->optionalList('LanguageDictionary.VisibilityStatuses');
        $this->set(compact('lexicalEntry', 'entryId', 'sense', 'workflowStatuses', 'visibilityStatuses'));

        return null;
    }

    public function editForEntry(int $entryId, int $senseId, ?SenseService $service = null): ?Response
    {
        $contain = ['LexicalEntries'];
        if ($this->hasPhysicalTable('LanguageDictionary.SenseDefinitions')) {
            $contain[] = 'SenseDefinitions';
        }
        if ($this->hasPhysicalTable('LanguageDictionary.UsageExamples')) {
            $contain[] = 'UsageExamples';
        }
        $contain[] = 'Attachments';
        $contain[] = 'SenseRelations';
        if (
            $this->hasPhysicalTable('LanguageDictionary.ClassificationCategories')
            && $this->hasPhysicalTable('LanguageDictionary.ClassificationCategoriesSenses')
        ) {
            $contain[] = 'ClassificationCategories';
        }

        $sense = $this->Senses->find()
            ->where([
                'Senses.id' => $senseId,
                'Senses.lexical_entry_id' => $entryId,
            ])
            ->contain($contain)
            ->firstOrFail();

        if ($this->request->is('patch')) {
            $service ??= new SenseService();
            $result = $service->update($entryId, $senseId, $this->request->getData());

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                return $this->redirect('/language-dictionary/lexical-entries/' . $entryId . '/edit#senses');
            }

            $this->Flash->error(__($result->getMessage()));
            $sense = $result->getEntity();
        }

        $workflowStatuses = $this->optionalList('LanguageDictionary.WorkflowStatuses');
        $visibilityStatuses = $this->optionalList('LanguageDictionary.VisibilityStatuses');
        $this->set(compact('sense', 'entryId', 'workflowStatuses', 'visibilityStatuses'));

        return null;
    }

    public function deleteForEntry(int $entryId, int $senseId, ?SenseService $service = null): Response
    {
        $this->request->allowMethod(['post', 'delete']);

        $service ??= new SenseService();
        $result = $service->delete($entryId, $senseId);

        if ($result->isSuccess()) {
            $this->Flash->success(__($result->getMessage()));
        } else {
            $this->Flash->error(__($result->getMessage()));
        }

        return $this->redirect('/language-dictionary/lexical-entries/' . $entryId . '/edit#senses');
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

    private function optionalList(string $tableAlias): array|object
    {
        try {
            return $this->fetchTable($tableAlias)->find('list')->all();
        } catch (Throwable) {
            return [];
        }
    }

    private function hasPhysicalTable(string $tableAlias): bool
    {
        try {
            $this->fetchTable($tableAlias)->getSchema();

            return true;
        } catch (Throwable) {
            return false;
        }
    }
}
