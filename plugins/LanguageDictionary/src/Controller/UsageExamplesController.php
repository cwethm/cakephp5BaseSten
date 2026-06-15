<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;
use LanguageDictionary\Model\Entity\Sense;
use LanguageDictionary\Service\UsageExampleService;
use Throwable;

/**
 * @property \LanguageDictionary\Model\Table\UsageExamplesTable $UsageExamples
 */
class UsageExamplesController extends AppController
{
    /**
     * addForSense method.
     */
    public function addForSense(int $senseId, ?UsageExampleService $service = null): ?Response
    {
        /** @var \LanguageDictionary\Model\Table\SensesTable $sensesTable */
        $sensesTable = $this->fetchTable('LanguageDictionary.Senses');
        /** @var \LanguageDictionary\Model\Entity\Sense $sense */
        $sense = $sensesTable->get($senseId, contain: ['LexicalEntries']);
        $example = $this->UsageExamples->newEmptyEntity();

        if ($this->request->is('post')) {
            $service ??= new UsageExampleService();
            $result = $service->create($senseId, $this->request->getData());

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                $lexicalEntryId = (int)$sense->get('lexical_entry_id');

                return $this->redirect('/language-dictionary/lexical-entries/' . $lexicalEntryId . '/senses/' . $senseId . '/edit#examples');
            }

            $this->Flash->error(__($result->getMessage()));
            $example = $result->getEntity();
        }

        $languages = $this->optionalList('LanguageDictionary.Languages');
        $languageVarieties = $this->optionalList('LanguageDictionary.LanguageVarieties');
        $orthographies = $this->optionalList('LanguageDictionary.Orthographies');
        $visibilityStatuses = $this->optionalList('LanguageDictionary.VisibilityStatuses');
        $this->set(compact('sense', 'senseId', 'example', 'languages', 'languageVarieties', 'orthographies', 'visibilityStatuses'));

        return null;
    }

    /**
     * editForSense method.
     */
    public function editForSense(int $senseId, int $exampleId, ?UsageExampleService $service = null): ?Response
    {
        /** @var \LanguageDictionary\Model\Entity\UsageExample $example */
        $example = $this->UsageExamples->find()
            ->where([
                'UsageExamples.id' => $exampleId,
                'UsageExamples.sense_id' => $senseId,
            ])
            ->contain(['Senses'])
            ->firstOrFail();

        if ($this->request->is('patch')) {
            $service ??= new UsageExampleService();
            $result = $service->update($senseId, $exampleId, $this->request->getData());

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                $sense = $example->get('sense');
                $lexicalEntryId = $sense instanceof Sense ? (int)$sense->get('lexical_entry_id') : 0;

                return $this->redirect('/language-dictionary/lexical-entries/' . $lexicalEntryId . '/senses/' . $senseId . '/edit#examples');
            }

            $this->Flash->error(__($result->getMessage()));
            $example = $result->getEntity();
        }

        $languages = $this->optionalList('LanguageDictionary.Languages');
        $languageVarieties = $this->optionalList('LanguageDictionary.LanguageVarieties');
        $orthographies = $this->optionalList('LanguageDictionary.Orthographies');
        $visibilityStatuses = $this->optionalList('LanguageDictionary.VisibilityStatuses');
        $this->set(compact('example', 'senseId', 'languages', 'languageVarieties', 'orthographies', 'visibilityStatuses'));

        return null;
    }

    /**
     * deleteForSense method.
     */
    public function deleteForSense(int $senseId, int $exampleId, ?UsageExampleService $service = null): ?Response
    {
        $this->request->allowMethod(['post', 'delete']);

        $service ??= new UsageExampleService();
        $result = $service->delete($senseId, $exampleId);

        if ($result->isSuccess()) {
            $this->Flash->success(__($result->getMessage()));
        } else {
            $this->Flash->error(__($result->getMessage()));
        }

        $sense = $result->getEntity()->get('sense');
        $lexicalEntryId = $sense instanceof Sense ? (int)$sense->get('lexical_entry_id') : 0;

        return $this->redirect('/language-dictionary/lexical-entries/' . $lexicalEntryId . '/senses/' . $senseId . '/edit#examples');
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
