<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;
use LanguageDictionary\Service\CategoryMembershipService;
use Throwable;

class SenseCategoriesController extends AppController
{
    /**
     * editForSense method.
     */
    public function editForSense(int $senseId, ?CategoryMembershipService $service = null): ?Response
    {
        /** @var \LanguageDictionary\Model\Entity\Sense $sense */
        $sense = $this->fetchTable('LanguageDictionary.Senses')->find()
            ->where(['Senses.id' => $senseId])
            ->contain(['LexicalEntries', 'ClassificationCategories'])
            ->firstOrFail();

        if ($this->request->is('patch')) {
            $service ??= new CategoryMembershipService();
            $result = $service->update($senseId, $this->request->getData());

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                $lexicalEntryId = (int)$sense->get('lexical_entry_id');

                return $this->redirect('/language-dictionary/lexical-entries/' . $lexicalEntryId . '/senses/' . $senseId . '/edit#categories');
            }

            $this->Flash->error(__($result->getMessage()));
            $sense = $result->getEntity();
        }

        $categories = $this->optionalList('LanguageDictionary.ClassificationCategories');
        $this->set(compact('sense', 'senseId', 'categories'));

        return null;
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
