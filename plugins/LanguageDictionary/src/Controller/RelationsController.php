<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;
use LanguageDictionary\Service\RelationshipService;

class RelationsController extends AppController
{
    public function addForEntry(int $entryId, ?RelationshipService $service = null): ?Response
    {
        $entry = $this->fetchTable('LanguageDictionary.LexicalEntries')->get($entryId, contain: ['LexicalEntryRelations']);
        $relation = $this->fetchTable('LanguageDictionary.LexicalEntryRelations')->newEmptyEntity();

        if ($this->request->is('post')) {
            $service ??= new RelationshipService();
            $result = $service->createForEntry($entryId, $this->request->getData());

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                return $this->redirect('/language-dictionary/lexical-entries/' . $entryId . '/edit#relationships');
            }

            $this->Flash->error(__($result->getMessage()));
            $relation = $result->getEntity();
        }

        $targetOptions = $this->fetchTable('LanguageDictionary.LexicalEntries')
            ->find('list', keyField: 'id', valueField: 'display_headword')
            ->where(['LexicalEntries.id !=' => $entryId])
            ->all();
        $this->set(compact('entry', 'entryId', 'relation', 'targetOptions'));

        return null;
    }

    public function addForForm(int $formId, ?RelationshipService $service = null): ?Response
    {
        $form = $this->fetchTable('LanguageDictionary.Forms')->get($formId, contain: ['FormRelations']);
        $relation = $this->fetchTable('LanguageDictionary.FormRelations')->newEmptyEntity();

        if ($this->request->is('post')) {
            $service ??= new RelationshipService();
            $result = $service->createForForm($formId, $this->request->getData());

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                return $this->redirect('/language-dictionary/lexical-entries/' . $form->lexical_entry_id . '/forms/' . $formId . '/edit#relationships');
            }

            $this->Flash->error(__($result->getMessage()));
            $relation = $result->getEntity();
        }

        $targetOptions = $this->fetchTable('LanguageDictionary.Forms')
            ->find('list', keyField: 'id', valueField: 'written_representation')
            ->where(['Forms.id !=' => $formId])
            ->all();
        $this->set(compact('form', 'formId', 'relation', 'targetOptions'));

        return null;
    }

    public function addForSense(int $senseId, ?RelationshipService $service = null): ?Response
    {
        $sense = $this->fetchTable('LanguageDictionary.Senses')->get($senseId, contain: ['LexicalEntries', 'SenseRelations']);
        $relation = $this->fetchTable('LanguageDictionary.SenseRelations')->newEmptyEntity();

        if ($this->request->is('post')) {
            $service ??= new RelationshipService();
            $result = $service->createForSense($senseId, $this->request->getData());

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                return $this->redirect('/language-dictionary/lexical-entries/' . $sense->lexical_entry_id . '/senses/' . $senseId . '/edit#relationships');
            }

            $this->Flash->error(__($result->getMessage()));
            $relation = $result->getEntity();
        }

        $targetOptions = $this->fetchTable('LanguageDictionary.Senses')
            ->find('list', keyField: 'id', valueField: 'editorial_label')
            ->where(['Senses.id !=' => $senseId])
            ->all();
        $this->set(compact('sense', 'senseId', 'relation', 'targetOptions'));

        return null;
    }
}
