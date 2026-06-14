<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;
use Throwable;
use LanguageDictionary\Service\UsageExampleService;

/**
 * @property \LanguageDictionary\Model\Table\UsageExamplesTable $UsageExamples
 */
class UsageExamplesController extends AppController
{
    public function addForSense(int $senseId, ?UsageExampleService $service = null): ?Response
    {
        $sense = $this->UsageExamples->Senses->get($senseId, contain: ['LexicalEntries']);
        $example = $this->UsageExamples->newEmptyEntity();

        if ($this->request->is('post')) {
            $service ??= new UsageExampleService();
            $result = $service->create($senseId, $this->request->getData());

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                return $this->redirect('/language-dictionary/lexical-entries/' . $sense->lexical_entry_id . '/senses/' . $senseId . '/edit#examples');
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

    public function editForSense(int $senseId, int $exampleId, ?UsageExampleService $service = null): ?Response
    {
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

                return $this->redirect('/language-dictionary/lexical-entries/' . $example->sense->lexical_entry_id . '/senses/' . $senseId . '/edit#examples');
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

    public function deleteForSense(int $senseId, int $exampleId, ?UsageExampleService $service = null): Response
    {
        $this->request->allowMethod(['post', 'delete']);

        $service ??= new UsageExampleService();
        $result = $service->delete($senseId, $exampleId);

        if ($result->isSuccess()) {
            $this->Flash->success(__($result->getMessage()));
        } else {
            $this->Flash->error(__($result->getMessage()));
        }

        $sense = $result->getEntity()->get('sense') ?? null;
        $lexicalEntryId = (int)($sense?->lexical_entry_id ?? 0);

        return $this->redirect('/language-dictionary/lexical-entries/' . $lexicalEntryId . '/senses/' . $senseId . '/edit#examples');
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
