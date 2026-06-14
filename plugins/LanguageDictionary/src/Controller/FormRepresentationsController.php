<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;
use Throwable;
use LanguageDictionary\Service\FormRepresentationService;

/**
 * FormRepresentations Controller
 *
 * @property \LanguageDictionary\Model\Table\FormRepresentationsTable $FormRepresentations
 */
class FormRepresentationsController extends AppController
{
    public function editForForm(
        int $formId,
        int $representationId,
        ?FormRepresentationService $service = null,
    ): ?Response {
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

                return $this->redirect([
                    'controller' => 'Forms',
                    'action' => 'editForEntry',
                    $representation->form->lexical_entry_id,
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

    private function optionalList(string $tableAlias): array|object
    {
        try {
            return $this->fetchTable($tableAlias)->find('list')->all();
        } catch (Throwable) {
            return [];
        }
    }
}
