<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;
use LanguageDictionary\Service\FormPropertyAssignmentService;

/**
 * FormPropertyAssignments Controller
 *
 * @property \LanguageDictionary\Model\Table\FormPropertyAssignmentsTable $FormPropertyAssignments
 */
class FormPropertyAssignmentsController extends AppController
{
    public function addForForm(int $formId, ?FormPropertyAssignmentService $service = null): ?Response
    {
        $form = $this->FormPropertyAssignments->Forms->get($formId, contain: ['FormPropertyAssignments']);
        $assignment = $this->FormPropertyAssignments->newEmptyEntity();

        if ($this->request->is('post')) {
            $service ??= new FormPropertyAssignmentService();
            $result = $service->create($formId, $this->request->getData());

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                return $this->redirect('/language-dictionary/lexical-entries/' . $form->lexical_entry_id . '/forms/' . $formId . '/edit#properties');
            }

            $this->Flash->error(__($result->getMessage()));
            $assignment = $result->getEntity();
        }

        $this->set(compact('form', 'formId', 'assignment'));

        return null;
    }

    public function editForForm(int $formId, int $assignmentId, ?FormPropertyAssignmentService $service = null): ?Response
    {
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

                return $this->redirect('/language-dictionary/lexical-entries/' . $assignment->form->lexical_entry_id . '/forms/' . $formId . '/edit#properties');
            }

            $this->Flash->error(__($result->getMessage()));
            $assignment = $result->getEntity();
        }

        $this->set(compact('assignment', 'formId'));

        return null;
    }

    public function deleteForForm(int $formId, int $assignmentId, ?FormPropertyAssignmentService $service = null): Response
    {
        $this->request->allowMethod(['post', 'delete']);

        $service ??= new FormPropertyAssignmentService();
        $result = $service->delete($formId, $assignmentId);

        if ($result->isSuccess()) {
            $this->Flash->success(__($result->getMessage()));
        } else {
            $this->Flash->error(__($result->getMessage()));
        }

        $lexicalEntryId = (int)($result->getEntity()->get('lexical_entry_id') ?? 0);

        return $this->redirect('/language-dictionary/lexical-entries/' . $lexicalEntryId . '/forms/' . $formId . '/edit#properties');
    }
}
