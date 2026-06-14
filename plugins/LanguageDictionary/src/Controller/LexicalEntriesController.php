<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;
use Throwable;
use LanguageDictionary\Service\LexicalEntryIdentityService;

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

        $languages = $this->optionalList('LanguageDictionary.Languages');
        $this->set(compact('lexicalEntry', 'languages'));
        return null;
    }

    public function edit(int $id): ?Response
    {
        $lexicalEntry = $this->LexicalEntries->find('forEditor')
            ->where(['LexicalEntries.id' => $id])
            ->firstOrFail();

        $this->setEditorOptions($lexicalEntry);

        return null;
    }

    public function identity(int $entryId, ?LexicalEntryIdentityService $service = null): ?Response
    {
        $this->request->allowMethod(['patch']);

        $service ??= new LexicalEntryIdentityService();
        $result = $service->update($entryId, $this->request->getData());

        if ($result->isSuccess()) {
            $this->Flash->success(__($result->getMessage()));

            return $this->redirect('/language-dictionary/lexical-entries/' . $entryId . '/edit#identity');
        }

        $this->Flash->error(__($result->getMessage()));
        $lexicalEntry = $this->LexicalEntries->find('forEditor')
            ->where(['LexicalEntries.id' => $entryId])
            ->firstOrFail();
        $identityEntity = $result->getEntity();
        foreach ($identityEntity->getErrors() as $field => $errors) {
            $lexicalEntry->setError($field, $errors);
        }
        foreach ($identityEntity->extract([
            'language_id',
            'entry_type_id',
            'part_of_speech_id',
            'workflow_status_id',
            'visibility_status_id',
            'homograph_number',
            'lock_version',
        ]) as $field => $value) {
            $lexicalEntry->set($field, $value);
        }

        $this->setEditorOptions($lexicalEntry);
        $this->render('edit');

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

    private function setEditorOptions(mixed $lexicalEntry): void
    {
        $languages = $this->optionalList('LanguageDictionary.Languages');
        $entryTypes = $this->optionalList('LanguageDictionary.EntryTypes');
        $partsOfSpeech = $this->optionalList('LanguageDictionary.PartsOfSpeech');
        $workflowStatuses = $this->optionalList('LanguageDictionary.WorkflowStatuses');
        $visibilityStatuses = $this->optionalList('LanguageDictionary.VisibilityStatuses');

        $this->set(compact(
            'lexicalEntry',
            'languages',
            'entryTypes',
            'partsOfSpeech',
            'workflowStatuses',
            'visibilityStatuses',
        ));
    }

    protected function optionalList(string $tableAlias): array|object
    {
        try {
            return $this->fetchTable($tableAlias)->find('list')->all();
        } catch (Throwable) {
            return [];
        }
    }
}
