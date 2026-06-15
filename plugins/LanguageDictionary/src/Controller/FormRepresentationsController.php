<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Datasource\EntityInterface;
use Cake\Http\Response;
use LanguageDictionary\Model\Entity\Form;
use LanguageDictionary\Service\EditorWriteResult;
use LanguageDictionary\Service\FormRepresentationService;
use LemonTools\Presentation\FragmentResponse;
use LemonTools\Presentation\FragmentSpec;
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
        $representationTypes = $this->optionalList('LanguageDictionary.RepresentationTypes');
        $languages = $this->optionalList('LanguageDictionary.Languages');

        if ($this->request->is('patch')) {
            $service ??= new FormRepresentationService();
            $payload = $this->request->getData();
            $result = $this->buildRepresentationValidationResult($representation, $payload)
                ?? $this->buildStaleLockConflictResult($representation, $payload)
                ?? $service->update($formId, $representationId, $payload);

            $form = $representation->get('form');
            $lexicalEntryId = $form instanceof Form ? (int)$form->get('lexical_entry_id') : 0;

            if ($this->prefersFragmentResponse()) {
                return $this->buildRepresentationFragmentResponse(
                    $result,
                    $formId,
                    $representationTypes,
                    $languages,
                );
            }

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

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
        $this->set(compact('representation', 'formId', 'representationTypes', 'languages'));

        return null;
    }

    /**
     * @param array<int|string, string> $representationTypes
     * @param array<int|string, string> $languages
     */
    private function buildRepresentationFragmentResponse(
        EditorWriteResult $result,
        int $formId,
        array $representationTypes,
        array $languages,
    ): Response {
        $entity = $result->getEntity();
        $representationId = (int)$entity->get('id');

        if ($result->isSuccess()) {
            /** @var \LanguageDictionary\Model\Table\FormsTable $formsTable */
            $formsTable = $this->fetchTable('LanguageDictionary.Forms');
            /** @var \LanguageDictionary\Model\Entity\Form $form */
            $form = $formsTable->get($formId, contain: ['FormRepresentations']);
            $html = $this->renderPluginElement('LanguageDictionary.Forms/representations_collection', [
                'form' => $form,
            ]);

            $payload = new FragmentResponse(
                success: true,
                kind: 'success',
                message: $result->getMessage(),
                resource: $this->buildResource($entity, 'form-representation'),
                fragments: [
                    new FragmentSpec(
                        'representation-collection',
                        '#form-' . $formId . '-representations',
                        'replace',
                        $html,
                    ),
                ],
                state: [
                    'closeModal' => true,
                    'focusTarget' => '#representation-' . $representationId,
                ],
            );

            return $this->composeFragmentResponse($payload, 200);
        }

        $status = $this->resolveFailureStatus($entity);
        $html = $this->renderPluginTemplate('FormRepresentations', 'edit_for_form', [
            'representation' => $entity,
            'formId' => $formId,
            'representationTypes' => $representationTypes,
            'languages' => $languages,
        ]);

        $payload = new FragmentResponse(
            success: false,
            kind: $status === 409 ? 'conflict' : 'validation',
            message: $status === 409
                ? 'This record was changed by another editor.'
                : 'Please correct the highlighted fields.',
            resource: $this->buildResource($entity, 'form-representation'),
            fragments: [
                new FragmentSpec(
                    $status === 409 ? 'conflict-form' : 'representation-form',
                    '#representation-modal-body',
                    'replace-inner',
                    $html,
                ),
            ],
            state: [
                'closeModal' => false,
                'focusTarget' => $this->resolveFocusTarget(
                    $entity,
                    [
                        'value' => '#representation-value',
                        'representation_type_id' => '#representation-type-id',
                        'language_id' => '#representation-language-id',
                        'is_preferred' => '#representation-is-preferred',
                        'lock_version' => '#representation-conflict-summary',
                    ],
                    '#representation-modal-body',
                ),
            ],
            errors: $this->extractErrors($entity),
        );

        return $this->composeFragmentResponse($payload, $status);
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function buildRepresentationValidationResult(EntityInterface $representation, array $payload): ?EditorWriteResult
    {
        $value = $payload['value'] ?? null;
        if (!is_string($value) || trim($value) !== '') {
            return null;
        }

        foreach ($payload as $field => $fieldValue) {
            if (is_string($field)) {
                $representation->set($field, $fieldValue);
            }
        }
        $representation->setError('value', ['requiredValue' => 'Please provide a representation value.']);

        return EditorWriteResult::failure($representation, 'The representation could not be saved.');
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
