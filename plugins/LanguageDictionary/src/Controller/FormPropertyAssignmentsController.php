<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Datasource\EntityInterface;
use Cake\Http\Response;
use LanguageDictionary\Model\Entity\Form;
use LanguageDictionary\Service\EditorWriteResult;
use LanguageDictionary\Service\FormPropertyAssignmentService;
use LemonTools\Presentation\FragmentResponse;
use LemonTools\Presentation\FragmentSpec;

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
            $lexicalEntryId = (int)$form->get('lexical_entry_id');
            $fallbackUrl = '/language-dictionary/lexical-entries/' . $lexicalEntryId . '/forms/' . $formId . '/edit#properties';

            if ($this->prefersFragmentResponse()) {
                return $this->buildPropertyAddFragmentResponse($result, $form, $formId);
            }

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                return $this->redirect($fallbackUrl);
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
            $payload = $this->request->getData();
            $result = $this->buildStaleLockConflictResult($assignment, $payload)
                ?? $service->update($formId, $assignmentId, $payload);
            $form = $assignment->get('form');
            $lexicalEntryId = $form instanceof Form ? (int)$form->get('lexical_entry_id') : 0;
            $fallbackUrl = '/language-dictionary/lexical-entries/' . $lexicalEntryId . '/forms/' . $formId . '/edit#properties';

            if ($this->prefersFragmentResponse()) {
                return $this->buildPropertyEditFragmentResponse($result, $formId);
            }

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                return $this->redirect($fallbackUrl);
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
        $fallbackUrl = '/language-dictionary/lexical-entries/' . $lexicalEntryId . '/forms/' . $formId . '/edit#properties';

        if ($this->prefersFragmentResponse()) {
            return $this->buildPropertyDeleteFragmentResponse($result, $formId);
        }

        return $this->redirect($fallbackUrl);
    }

    /**
     * buildPropertyAddFragmentResponse method.
     */
    private function buildPropertyAddFragmentResponse(EditorWriteResult $result, Form $form, int $formId): Response
    {
        $entity = $result->getEntity();

        if ($result->isSuccess()) {
            return $this->buildPropertyCollectionSuccessResponse($entity, $formId, $result->getMessage());
        }

        $status = $this->resolveFailureStatus($entity);
        $html = $this->renderPluginTemplate('FormPropertyAssignments', 'add_for_form', [
            'form' => $form,
            'formId' => $formId,
            'assignment' => $entity,
        ]);

        $payload = new FragmentResponse(
            success: false,
            kind: $status === 409 ? 'conflict' : 'validation',
            message: $status === 409
                ? 'This record was changed by another editor.'
                : 'Please correct the highlighted fields.',
            resource: $this->buildResource($entity, 'form-property-assignment'),
            fragments: [
                new FragmentSpec(
                    $status === 409 ? 'conflict-form' : 'form-property-form',
                    '#form-property-modal-body',
                    'replace-inner',
                    $html,
                ),
            ],
            state: [
                'closeModal' => false,
                'focusTarget' => $this->resolveFocusTarget(
                    $entity,
                    [
                        'property_uri' => '#form-property-uri',
                        'value_uri' => '#form-property-value-uri',
                        'literal_value' => '#form-property-literal-value',
                        'lock_version' => '#form-property-conflict-summary',
                    ],
                    '#form-property-modal-body',
                ),
            ],
            errors: $this->extractErrors($entity),
        );

        return $this->composeFragmentResponse($payload, $status);
    }

    /**
     * buildPropertyEditFragmentResponse method.
     */
    private function buildPropertyEditFragmentResponse(EditorWriteResult $result, int $formId): Response
    {
        $entity = $result->getEntity();

        if ($result->isSuccess()) {
            return $this->buildPropertyCollectionSuccessResponse($entity, $formId, $result->getMessage());
        }

        $status = $this->resolveFailureStatus($entity);
        $html = $this->renderPluginTemplate('FormPropertyAssignments', 'edit_for_form', [
            'assignment' => $entity,
            'formId' => $formId,
        ]);

        $payload = new FragmentResponse(
            success: false,
            kind: $status === 409 ? 'conflict' : 'validation',
            message: $status === 409
                ? 'This record was changed by another editor.'
                : 'Please correct the highlighted fields.',
            resource: $this->buildResource($entity, 'form-property-assignment'),
            fragments: [
                new FragmentSpec(
                    $status === 409 ? 'conflict-form' : 'form-property-form',
                    '#form-property-modal-body',
                    'replace-inner',
                    $html,
                ),
            ],
            state: [
                'closeModal' => false,
                'focusTarget' => $this->resolveFocusTarget(
                    $entity,
                    [
                        'property_uri' => '#form-property-uri',
                        'value_uri' => '#form-property-value-uri',
                        'literal_value' => '#form-property-literal-value',
                        'lock_version' => '#form-property-conflict-summary',
                    ],
                    '#form-property-modal-body',
                ),
            ],
            errors: $this->extractErrors($entity),
            warnings: $this->extractSemanticWarnings($entity),
        );

        return $this->composeFragmentResponse($payload, $status);
    }

    /**
     * buildPropertyDeleteFragmentResponse method.
     */
    private function buildPropertyDeleteFragmentResponse(EditorWriteResult $result, int $formId): Response
    {
        $entity = $result->getEntity();

        if ($result->isSuccess()) {
            return $this->buildPropertyCollectionSuccessResponse($entity, $formId, $result->getMessage());
        }

        $payload = new FragmentResponse(
            success: false,
            kind: 'validation',
            message: $result->getMessage() !== '' ? $result->getMessage() : 'Please correct the highlighted fields.',
            resource: $this->buildResource($entity, 'form-property-assignment'),
            state: [
                'closeModal' => false,
                'focusTarget' => '#form-' . $formId . '-properties',
            ],
            errors: $this->extractErrors($entity),
        );

        return $this->composeFragmentResponse($payload, 422);
    }

    /**
     * buildPropertyCollectionSuccessResponse method.
     */
    private function buildPropertyCollectionSuccessResponse(EntityInterface $entity, int $formId, string $message): Response
    {
        /** @var \LanguageDictionary\Model\Table\FormsTable $formsTable */
        $formsTable = $this->fetchTable('LanguageDictionary.Forms');
        /** @var \LanguageDictionary\Model\Entity\Form $form */
        $form = $formsTable->get($formId, contain: ['FormPropertyAssignments']);
        $html = $this->renderPluginElement('LanguageDictionary.Forms/properties_collection', [
            'form' => $form,
        ]);

        $assignmentId = $entity->get('id');
        $payload = new FragmentResponse(
            success: true,
            kind: 'success',
            message: $message,
            resource: $this->buildResource($entity, 'form-property-assignment'),
            fragments: [
                new FragmentSpec(
                    'property-collection',
                    '#form-' . $formId . '-properties',
                    'replace',
                    $html,
                ),
            ],
            state: [
                'closeModal' => true,
                'focusTarget' => is_numeric($assignmentId)
                    ? '#property-assignment-' . (int)$assignmentId
                    : '#form-' . $formId . '-properties',
            ],
        );

        return $this->composeFragmentResponse($payload, 200);
    }

    /**
     * @return list<array<string, string|null>>
     */
    private function extractSemanticWarnings(EntityInterface $entity): array
    {
        $warnings = $entity->get('warnings');
        if (!is_array($warnings)) {
            return [];
        }

        $normalized = [];
        foreach ($warnings as $warning) {
            if (!is_array($warning)) {
                continue;
            }
            $normalized[] = [
                'code' => isset($warning['code']) && is_string($warning['code']) ? $warning['code'] : null,
                'path' => isset($warning['path']) && is_string($warning['path']) ? $warning['path'] : null,
                'message' => isset($warning['message']) && is_string($warning['message']) ? $warning['message'] : null,
            ];
        }

        return $normalized;
    }
}
