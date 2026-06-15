<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;
use Throwable;
use LanguageDictionary\Service\MediaAttachmentService;

class MediaAttachmentsController extends AppController
{
    public function addForEntry(int $entryId, ?MediaAttachmentService $service = null): ?Response
    {
        $entry = $this->fetchTable('LanguageDictionary.LexicalEntries')->get($entryId, contain: ['Attachments']);
        $attachment = $this->fetchTable('DigitalAssetManager.Attachments')->newEmptyEntity();

        if ($this->request->is('post')) {
            $service ??= new MediaAttachmentService();
            $result = $service->createForEntry($entryId, $this->request->getData());

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                return $this->redirect('/language-dictionary/lexical-entries/' . $entryId . '/edit#media');
            }

            $this->Flash->error(__($result->getMessage()));
            $attachment = $result->getEntity();
        }

        $assetOptions = $this->optionalList('DigitalAssetManager.Assets');
        $this->set(compact('entry', 'entryId', 'attachment', 'assetOptions'));

        return null;
    }

    public function addForSense(int $senseId, ?MediaAttachmentService $service = null): ?Response
    {
        $sense = $this->fetchTable('LanguageDictionary.Senses')->get($senseId, contain: ['LexicalEntries', 'Attachments']);
        $attachment = $this->fetchTable('DigitalAssetManager.Attachments')->newEmptyEntity();

        if ($this->request->is('post')) {
            $service ??= new MediaAttachmentService();
            $result = $service->createForSense($senseId, $this->request->getData());

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                return $this->redirect('/language-dictionary/lexical-entries/' . $sense->lexical_entry_id . '/senses/' . $senseId . '/edit#media');
            }

            $this->Flash->error(__($result->getMessage()));
            $attachment = $result->getEntity();
        }

        $assetOptions = $this->optionalList('DigitalAssetManager.Assets');
        $this->set(compact('sense', 'senseId', 'attachment', 'assetOptions'));

        return null;
    }

    public function addForForm(int $formId, ?MediaAttachmentService $service = null): Response
    {
        $this->request->allowMethod(['post']);
        $form = $this->fetchTable('LanguageDictionary.Forms')->get($formId);

        $service ??= new MediaAttachmentService();
        $result = $service->createForForm($formId, $this->request->getData());

        if ($result->isSuccess()) {
            $this->Flash->success(__($result->getMessage()));
        } else {
            $this->Flash->error(__($result->getMessage()));
        }

        return $this->redirect('/language-dictionary/lexical-entries/' . $form->lexical_entry_id . '/forms/' . $formId . '/edit#media');
    }

    public function addForExample(int $exampleId, ?MediaAttachmentService $service = null): Response
    {
        $this->request->allowMethod(['post']);
        $example = $this->fetchTable('LanguageDictionary.UsageExamples')->get($exampleId, contain: ['Senses']);

        $service ??= new MediaAttachmentService();
        $result = $service->createForExample($exampleId, $this->request->getData());

        if ($result->isSuccess()) {
            $this->Flash->success(__($result->getMessage()));
        } else {
            $this->Flash->error(__($result->getMessage()));
        }

        return $this->redirect('/language-dictionary/lexical-entries/' . $example->sense->lexical_entry_id . '/senses/' . $example->sense_id . '/edit#examples');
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
