<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;
use Throwable;
use LanguageDictionary\Service\CategoryMembershipService;

class SenseCategoriesController extends AppController
{
    public function editForSense(int $senseId, ?CategoryMembershipService $service = null): ?Response
    {
        $sense = $this->fetchTable('LanguageDictionary.Senses')->find()
            ->where(['Senses.id' => $senseId])
            ->contain(['LexicalEntries', 'ClassificationCategories'])
            ->firstOrFail();

        if ($this->request->is('patch')) {
            $service ??= new CategoryMembershipService();
            $result = $service->update($senseId, $this->request->getData());

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                return $this->redirect('/language-dictionary/lexical-entries/' . $sense->lexical_entry_id . '/senses/' . $senseId . '/edit#categories');
            }

            $this->Flash->error(__($result->getMessage()));
            $sense = $result->getEntity();
        }

        $categories = $this->optionalList('LanguageDictionary.ClassificationCategories');
        $this->set(compact('sense', 'senseId', 'categories'));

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
}
