<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;
use LanguageDictionary\Model\Entity\Sense;
use LanguageDictionary\Service\MediaAttachmentService;
use Throwable;

class MediaAttachmentsController extends AppController
{
    /**
     * addForEntry method.
     */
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

    /**
     * addForSense method.
     */
    public function addForSense(int $senseId, ?MediaAttachmentService $service = null): ?Response
    {
        /** @var \LanguageDictionary\Model\Entity\Sense $sense */
        $sense = $this->fetchTable('LanguageDictionary.Senses')->get($senseId, contain: ['LexicalEntries', 'Attachments']);
        $attachment = $this->fetchTable('DigitalAssetManager.Attachments')->newEmptyEntity();

        if ($this->request->is('post')) {
            $service ??= new MediaAttachmentService();
            $result = $service->createForSense($senseId, $this->request->getData());

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                $lexicalEntryId = (int)$sense->get('lexical_entry_id');

                return $this->redirect('/language-dictionary/lexical-entries/' . $lexicalEntryId . '/senses/' . $senseId . '/edit#media');
            }

            $this->Flash->error(__($result->getMessage()));
            $attachment = $result->getEntity();
        }

        $assetOptions = $this->optionalList('DigitalAssetManager.Assets');
        $this->set(compact('sense', 'senseId', 'attachment', 'assetOptions'));

        return null;
    }

    /**
     * addForForm method.
     */
    public function addForForm(int $formId, ?MediaAttachmentService $service = null): ?Response
    {
        $this->request->allowMethod(['post']);
        /** @var \LanguageDictionary\Model\Entity\Form $form */
        $form = $this->fetchTable('LanguageDictionary.Forms')->get($formId);

        $service ??= new MediaAttachmentService();
        $result = $service->createForForm($formId, $this->request->getData());

        if ($result->isSuccess()) {
            $this->Flash->success(__($result->getMessage()));
        } else {
            $this->Flash->error(__($result->getMessage()));
        }

        $lexicalEntryId = (int)$form->get('lexical_entry_id');

        return $this->redirect('/language-dictionary/lexical-entries/' . $lexicalEntryId . '/forms/' . $formId . '/edit#media');
    }

    /**
     * addForExample method.
     */
    public function addForExample(int $exampleId, ?MediaAttachmentService $service = null): ?Response
    {
        $this->request->allowMethod(['post']);
        /** @var \LanguageDictionary\Model\Entity\UsageExample $example */
        $example = $this->fetchTable('LanguageDictionary.UsageExamples')->get($exampleId, contain: ['Senses']);

        $service ??= new MediaAttachmentService();
        $result = $service->createForExample($exampleId, $this->request->getData());

        if ($result->isSuccess()) {
            $this->Flash->success(__($result->getMessage()));
        } else {
            $this->Flash->error(__($result->getMessage()));
        }

        $sense = $example->get('sense');
        $lexicalEntryId = $sense instanceof Sense ? (int)$sense->get('lexical_entry_id') : 0;
        $senseId = (int)$example->get('sense_id');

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
