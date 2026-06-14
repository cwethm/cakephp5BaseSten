<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;
use Throwable;
use LanguageDictionary\Service\SenseDefinitionService;

/**
 * SenseDefinitions Controller
 *
 * @property \LanguageDictionary\Model\Table\SenseDefinitionsTable $SenseDefinitions
 */
class SenseDefinitionsController extends AppController
{
    public function addForSense(int $senseId, ?SenseDefinitionService $service = null): ?Response
    {
        $sense = $this->SenseDefinitions->Senses->get($senseId, contain: ['LexicalEntries']);
        $definition = $this->SenseDefinitions->newEmptyEntity();

        if ($this->request->is('post')) {
            $service ??= new SenseDefinitionService();
            $result = $service->create($senseId, $this->request->getData());

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                return $this->redirect('/language-dictionary/lexical-entries/' . $sense->lexical_entry_id . '/senses/' . $senseId . '/edit#definitions');
            }

            $this->Flash->error(__($result->getMessage()));
            $definition = $result->getEntity();
        }

        $definitionTypes = $this->optionalList('LanguageDictionary.DefinitionTypes');
        $languages = $this->optionalList('LanguageDictionary.Languages');
        $workflowStatuses = $this->optionalList('LanguageDictionary.WorkflowStatuses');
        $visibilityStatuses = $this->optionalList('LanguageDictionary.VisibilityStatuses');
        $this->set(compact('sense', 'senseId', 'definition', 'definitionTypes', 'languages', 'workflowStatuses', 'visibilityStatuses'));

        return null;
    }

    public function editForSense(int $senseId, int $definitionId, ?SenseDefinitionService $service = null): ?Response
    {
        $definition = $this->SenseDefinitions->find()
            ->where([
                'SenseDefinitions.id' => $definitionId,
                'SenseDefinitions.sense_id' => $senseId,
            ])
            ->contain(['Senses'])
            ->firstOrFail();

        if ($this->request->is('patch')) {
            $service ??= new SenseDefinitionService();
            $result = $service->update($senseId, $definitionId, $this->request->getData());

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                return $this->redirect('/language-dictionary/lexical-entries/' . $definition->sense->lexical_entry_id . '/senses/' . $senseId . '/edit#definitions');
            }

            $this->Flash->error(__($result->getMessage()));
            $definition = $result->getEntity();
        }

        $definitionTypes = $this->optionalList('LanguageDictionary.DefinitionTypes');
        $languages = $this->optionalList('LanguageDictionary.Languages');
        $workflowStatuses = $this->optionalList('LanguageDictionary.WorkflowStatuses');
        $visibilityStatuses = $this->optionalList('LanguageDictionary.VisibilityStatuses');
        $this->set(compact('definition', 'senseId', 'definitionTypes', 'languages', 'workflowStatuses', 'visibilityStatuses'));

        return null;
    }

    public function deleteForSense(int $senseId, int $definitionId, ?SenseDefinitionService $service = null): Response
    {
        $this->request->allowMethod(['post', 'delete']);

        $service ??= new SenseDefinitionService();
        $result = $service->delete($senseId, $definitionId);

        if ($result->isSuccess()) {
            $this->Flash->success(__($result->getMessage()));
        } else {
            $this->Flash->error(__($result->getMessage()));
        }

        $sense = $result->getEntity()->get('sense') ?? null;
        $lexicalEntryId = (int)($sense?->lexical_entry_id ?? 0);

        return $this->redirect('/language-dictionary/lexical-entries/' . $lexicalEntryId . '/senses/' . $senseId . '/edit#definitions');
    }

    private function optionalList(string $tableAlias): array|object
    {
        try {
            return $this->fetchTable($tableAlias)->find('list')->all();
        } catch (Throwable) {
            return [];
        }
    }
}
