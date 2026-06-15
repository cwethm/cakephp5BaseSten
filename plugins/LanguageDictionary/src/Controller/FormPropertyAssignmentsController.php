<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;
use LanguageDictionary\Model\Entity\Form;
use LanguageDictionary\Service\FormPropertyAssignmentService;

/**
 * FormPropertyAssignments Controller
 *
 * @property \LanguageDictionary\Model\Table\FormPropertyAssignmentsTable $FormPropertyAssignments
 */
class FormPropertyAssignmentsController extends AppController
{
    /**
     * addForForm method.
     */
    public function addForForm(int $formId, ?FormPropertyAssignmentService $service = null): ?Response
    {
        /** @var \LanguageDictionary\Model\Table\FormsTable $formsTable */
        $formsTable = $this->fetchTable('LanguageDictionary.Forms');
        /** @var \LanguageDictionary\Model\Entity\Form $form */
        $form = $formsTable->get($formId, contain: ['FormPropertyAssignments']);
        $assignment = $this->FormPropertyAssignments->newEmptyEntity();

        if ($this->request->is('post')) {
            $service ??= new FormPropertyAssignmentService();
            $result = $service->create($formId, $this->request->getData());

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                $lexicalEntryId = (int)$form->get('lexical_entry_id');

                return $this->redirect('/language-dictionary/lexical-entries/' . $lexicalEntryId . '/forms/' . $formId . '/edit#properties');
            }

            $this->Flash->error(__($result->getMessage()));
            $assignment = $result->getEntity();
        }

        $this->set(compact('form', 'formId', 'assignment'));

        return null;
    }

    /**
     * editForForm method.
     */
    public function editForForm(int $formId, int $assignmentId, ?FormPropertyAssignmentService $service = null): ?Response
    {
        /** @var \LanguageDictionary\Model\Entity\FormPropertyAssignment $assignment */
        $assignment = $this->FormPropertyAssignments->find()
            ->where([
                'FormPropertyAssignments.id' => $assignmentId,
                'FormPropertyAssignments.form_id' => $formId,
            ])
            ->contain(['Forms'])
            ->firstOrFail();

        if ($this->request->is('patch')) {
            $service ??= new FormPropertyAssignmentService();
            $result = $service->update($formId, $assignmentId, $this->request->getData());

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                $form = $assignment->get('form');
                $lexicalEntryId = $form instanceof Form ? (int)$form->get('lexical_entry_id') : 0;

                return $this->redirect('/language-dictionary/lexical-entries/' . $lexicalEntryId . '/forms/' . $formId . '/edit#properties');
            }

            $this->Flash->error(__($result->getMessage()));
            $assignment = $result->getEntity();
        }

        $this->set(compact('assignment', 'formId'));

        return null;
    }

    /**
     * deleteForForm method.
     */
    public function deleteForForm(int $formId, int $assignmentId, ?FormPropertyAssignmentService $service = null): ?Response
    {
        $this->request->allowMethod(['post', 'delete']);

        $service ??= new FormPropertyAssignmentService();
        $result = $service->delete($formId, $assignmentId);

        if ($result->isSuccess()) {
            $this->Flash->success(__($result->getMessage()));
        } else {
            $this->Flash->error(__($result->getMessage()));
        }

        /** @var \LanguageDictionary\Model\Table\FormsTable $formsTable */
        $formsTable = $this->fetchTable('LanguageDictionary.Forms');
        /** @var \LanguageDictionary\Model\Entity\Form $form */
        $form = $formsTable->get($formId);
        $lexicalEntryId = (int)$form->get('lexical_entry_id');

        return $this->redirect('/language-dictionary/lexical-entries/' . $lexicalEntryId . '/forms/' . $formId . '/edit#properties');
    }
}
