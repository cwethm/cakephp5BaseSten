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
    private const REDISPLAY_FIELDS = [
        'representation_type_id',
        'language_id',
        'language_variety_id',
        'orthography_id',
        'value',
        'is_preferred',
        'order_index',
        'lock_version',
    ];

    public function addForForm(int $formId, ?FormRepresentationService $service = null): ?Response
    {
        $this->request->allowMethod(['get', 'post']);

        $forms = $this->fetchTable('LanguageDictionary.Forms');
        $form = $forms->find()->where(['Forms.id' => $formId])->first();
        if ($form === null) {
            return $this->unavailableResponse();
        }

        $backUrl = '/language-dictionary/lexical-entries/' . (int)$form->get('lexical_entry_id')
            . '/forms/' . $formId . '/edit#representations';
        $representation = $this->FormRepresentations->newEmptyEntity();
        $value = (string)$form->get('written_representation');
        $failed = false;

        if ($this->request->is('post')) {
            $submitted = $this->request->getData('value');
            $service ??= new FormRepresentationService();
            $result = $service->create($formId, $submitted);
            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                return $this->redirect($backUrl);
            }

            $this->Flash->error(__($result->getMessage()));
            $representation = $result->getEntity();
            $value = is_string($submitted) ? $submitted : '';
            $failed = true;
        }

        $this->set(compact('representation', 'formId', 'value', 'backUrl'));

        return $failed ? $this->render()->withStatus(422) : null;
    }

    /**
     * editForForm method.
     */
    public function editForForm(
        int $formId,
        int $representationId,
        ?FormRepresentationService $service = null,
    ): ?Response {
        /** @var \LanguageDictionary\Model\Entity\FormRepresentation|null $representation */
        $representation = $this->FormRepresentations->find()
            ->where([
                'FormRepresentations.id' => $representationId,
                'FormRepresentations.form_id' => $formId,
            ])
            ->contain(['Forms'])
            ->first();
        if ($representation === null) {
            return $this->unavailableResponse();
        }
        $representationTypes = $this->optionalList('LanguageDictionary.RepresentationTypes');
        $languages = $this->optionalList('LanguageDictionary.Languages');

        $service ??= new FormRepresentationService();
        if ($this->request->is('patch')) {
            $writeId = $this->request->getHeaderLine('X-Sten-Write-Id');
            if ($writeId !== '' && preg_match(FormRepresentationService::WRITE_ID_PATTERN, $writeId) !== 1) {
                return $this->failureEnvelope(400, 'bad_request', __('Invalid write identifier.'));
            }
            $payload = $this->request->getData();
            $result = $this->buildRepresentationValidationResult($representation, $payload)
                ?? $service->update($formId, $representationId, $payload, $writeId !== '' ? $writeId : null);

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
            if ($form instanceof Form) {
                $representation->set('form', $form);
            }
            $plainFailureStatus = array_key_exists('required', $representation->getError('lock_version'))
                ? 422
                : $this->resolveFailureStatus($representation);
            $plainConflict = $plainFailureStatus === 409;
            $plainFallbackDraft = true;
            $currentRepresentation = null;
            $reapplyRepresentation = null;
            $plainDraftValue = null;
            if ($plainConflict) {
                $currentRepresentation = $this->FormRepresentations->find()
                    ->where([
                        'FormRepresentations.id' => $representationId,
                        'FormRepresentations.form_id' => $formId,
                    ])
                    ->first();
                if ($currentRepresentation !== null) {
                    $plainDraftValue = $payload['value'] ?? null;
                    $currentLanguageId = $this->toNullableInt($currentRepresentation->get('language_id'));
                    $currentVarietyId = $this->toNullableInt($currentRepresentation->get('language_variety_id'));
                    $currentLanguageVarieties = $this->languageVarietyList($currentLanguageId);
                    $currentOrthographies = $this->orthographyList($currentLanguageId, $currentVarietyId);
                    $reapplyRepresentation = clone $currentRepresentation;
                    foreach (
                        [
                            'representation_type_id',
                            'language_id',
                            'language_variety_id',
                            'orthography_id',
                            'value',
                            'is_preferred',
                        ] as $field
                    ) {
                        if (array_key_exists($field, $payload)) {
                            $reapplyRepresentation->set($field, $payload[$field]);
                        }
                    }
                    $reapplyRepresentation->set(
                        'lock_version',
                        (int)$currentRepresentation->get('lock_version'),
                    );
                }
            }
        }
        $plainFailureStatus ??= null;
        $plainConflict ??= false;
        $plainFallbackDraft ??= false;
        $currentRepresentation ??= null;
        $reapplyRepresentation ??= null;
        $plainDraftValue ??= null;
        $currentLanguageVarieties ??= [];
        $currentOrthographies ??= [];
        $languageId = $this->toNullableInt($representation->get('language_id'));
        $languageVarietyId = $this->toNullableInt($representation->get('language_variety_id'));
        $languageVarieties = $this->languageVarietyList($languageId);
        $orthographies = $this->orthographyList($languageId, $languageVarietyId);
        $this->set(compact(
            'representation',
            'formId',
            'representationTypes',
            'languages',
            'languageVarieties',
            'orthographies',
            'plainConflict',
            'plainFallbackDraft',
            'currentRepresentation',
            'reapplyRepresentation',
            'plainDraftValue',
            'currentLanguageVarieties',
            'currentOrthographies',
        ));
        $writeOutcome = $this->request->is('get') ? $this->requestedWriteOutcome($service, $representation) : null;
        $this->set('writeOutcome', $writeOutcome);

        // Modal loads render only the contextual form, never the page layout.
        if ($this->prefersFragmentResponse()) {
            $this->viewBuilder()->disableAutoLayout();
        }

        return $plainFailureStatus !== null ? $this->render()->withStatus($plainFailureStatus) : null;
    }

    /**
     * M6 outcome check for `?write_id=&version=` on the authorized editor read; malformed input is ignored.
     *
     * @return array{outcome: string, resultingVersion: int|null}|null
     */
    private function requestedWriteOutcome(FormRepresentationService $service, EntityInterface $representation): ?array
    {
        $writeId = $this->request->getQuery('write_id');
        $version = $this->request->getQuery('version');
        if (
            !is_string($writeId) || preg_match(FormRepresentationService::WRITE_ID_PATTERN, $writeId) !== 1
            || !is_string($version) || !ctype_digit($version)
        ) {
            return null;
        }

        return $service->writeOutcome(
            (int)$representation->get('id'),
            $writeId,
            (int)$version,
            (int)$representation->get('lock_version'),
        );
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

        // A missing version is a malformed submission, not another editor's change.
        $status = array_key_exists('required', $entity->getError('lock_version'))
            ? 422
            : $this->resolveFailureStatus($entity);
        $languageId = $this->toNullableInt($entity->get('language_id'));
        $languageVarietyId = $this->toNullableInt($entity->get('language_variety_id'));
        $languageVarieties = $this->languageVarietyList($languageId);
        $orthographies = $this->orthographyList($languageId, $languageVarietyId);
        $html = $this->renderPluginTemplate('FormRepresentations', 'edit_for_form', [
            'representation' => $entity,
            'formId' => $formId,
            'representationTypes' => $representationTypes,
            'languages' => $languages,
            'languageVarieties' => $languageVarieties,
            'orthographies' => $orthographies,
            'conflictRecovery' => $status === 409,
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
        // Blank includes Unicode spaces such as NBSP, which trim() keeps.
        if (!is_string($value) || preg_match('/\A[\s\p{Z}]*\z/u', $value) !== 1) {
            return null;
        }

        foreach (self::REDISPLAY_FIELDS as $field) {
            if (array_key_exists($field, $payload)) {
                $representation->set($field, $payload[$field]);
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

    /**
     * @return array<int|string, string>
     */
    private function languageVarietyList(?int $languageId): array
    {
        if ($languageId === null) {
            return [];
        }

        try {
            /** @var array<int|string, string> $options */
            $options = $this->fetchTable('LanguageDictionary.LanguageVarieties')
                ->find('selectable', ['language_id' => $languageId])
                ->find('list')
                ->toArray();

            return $options;
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * @return array<int|string, string>
     */
    private function orthographyList(?int $languageId, ?int $languageVarietyId): array
    {
        if ($languageId === null) {
            return [];
        }

        try {
            /** @var array<int|string, string> $options */
            $options = $this->fetchTable('LanguageDictionary.Orthographies')
                ->find('forLanguageVariety', [
                    'language_id' => $languageId,
                    'language_variety_id' => $languageVarietyId,
                ])
                ->find('active')
                ->find('list')
                ->toArray();

            return $options;
        } catch (Throwable) {
            return [];
        }
    }

    private function toNullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '' || !is_numeric($value)) {
            return null;
        }

        return (int)$value;
    }
}
