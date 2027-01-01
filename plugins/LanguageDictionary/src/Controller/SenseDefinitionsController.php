<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;
use LanguageDictionary\Model\Entity\Sense;
use LanguageDictionary\Service\SenseDefinitionService;
use Throwable;

/**
 * SenseDefinitions Controller
 *
 * @property \LanguageDictionary\Model\Table\SenseDefinitionsTable $SenseDefinitions
 */
class SenseDefinitionsController extends AppController
{
    /**
     * addForSense method.
     */
    public function addForSense(int $senseId, ?SenseDefinitionService $service = null): ?Response
    {
        /** @var \LanguageDictionary\Model\Table\SensesTable $sensesTable */
        $sensesTable = $this->fetchTable('LanguageDictionary.Senses');
        /** @var \LanguageDictionary\Model\Entity\Sense $sense */
        $sense = $sensesTable->get($senseId, contain: ['LexicalEntries']);
        $definition = $this->SenseDefinitions->newEmptyEntity();

        if ($this->request->is('post')) {
            $service ??= new SenseDefinitionService();
            $result = $service->create($senseId, $this->request->getData());

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                $lexicalEntryId = (int)$sense->get('lexical_entry_id');

                return $this->redirect('/language-dictionary/lexical-entries/' . $lexicalEntryId . '/senses/' . $senseId . '/edit#definitions');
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

    /**
     * editForSense method.
     */
    public function editForSense(int $senseId, int $definitionId, ?SenseDefinitionService $service = null): ?Response
    {
        /** @var \LanguageDictionary\Model\Entity\SenseDefinition $definition */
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

                $sense = $definition->get('sense');
                $lexicalEntryId = $sense instanceof Sense ? (int)$sense->get('lexical_entry_id') : 0;

                return $this->redirect('/language-dictionary/lexical-entries/' . $lexicalEntryId . '/senses/' . $senseId . '/edit#definitions');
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

    /**
     * deleteForSense method.
     */
    public function deleteForSense(int $senseId, int $definitionId, ?SenseDefinitionService $service = null): ?Response
    {
        $this->request->allowMethod(['post', 'delete']);

        $service ??= new SenseDefinitionService();
        $result = $service->delete($senseId, $definitionId);

        if ($result->isSuccess()) {
            $this->Flash->success(__($result->getMessage()));
        } else {
            $this->Flash->error(__($result->getMessage()));
        }

        $sense = $result->getEntity()->get('sense');
        $lexicalEntryId = $sense instanceof Sense ? (int)$sense->get('lexical_entry_id') : 0;

        return $this->redirect('/language-dictionary/lexical-entries/' . $lexicalEntryId . '/senses/' . $senseId . '/edit#definitions');
    }

    /**
     * optionalList method.
     *
     * @return array<int|string, string>
     */
    private function optionalList(string $tableAlias): array
    {
        try {
            /** @var array<int|string, string> $options */
            $options = $this->fetchTable($tableAlias)->find('list')->toArray();

            return $options;
        } catch (Throwable) {
            return [];
        }
    }
}
