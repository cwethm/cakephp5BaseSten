<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;
use LanguageDictionary\Model\Entity\Form;
use LanguageDictionary\Service\FormRepresentationService;
use Throwable;

/**
 * FormRepresentations Controller
 *
 * @property \LanguageDictionary\Model\Table\FormRepresentationsTable $FormRepresentations
 */
class FormRepresentationsController extends AppController
{
    /**
     * editForForm method.
     */
    public function editForForm(
        int $formId,
        int $representationId,
        ?FormRepresentationService $service = null,
    ): ?Response {
        /** @var \LanguageDictionary\Model\Entity\FormRepresentation $representation */
        $representation = $this->FormRepresentations->find()
            ->where([
                'FormRepresentations.id' => $representationId,
                'FormRepresentations.form_id' => $formId,
            ])
            ->contain(['Forms'])
            ->firstOrFail();

        if ($this->request->is('patch')) {
            $service ??= new FormRepresentationService();
            $result = $service->update($formId, $representationId, $this->request->getData());

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                $form = $representation->get('form');
                $lexicalEntryId = $form instanceof Form ? (int)$form->get('lexical_entry_id') : 0;

                return $this->redirect([
                    'controller' => 'Forms',
                    'action' => 'editForEntry',
                    $lexicalEntryId,
                    $formId,
                    '#' => 'representations',
                ]);
            }

            $this->Flash->error(__($result->getMessage()));
            $representation = $result->getEntity();
        }

        $representationTypes = $this->optionalList('LanguageDictionary.RepresentationTypes');
        $languages = $this->optionalList('LanguageDictionary.Languages');
        $this->set(compact('representation', 'formId', 'representationTypes', 'languages'));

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
