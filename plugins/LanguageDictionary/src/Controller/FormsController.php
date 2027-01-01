<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Http\Response;
use LanguageDictionary\Service\EditorWriteResult;
use LanguageDictionary\Service\FormService;
use LemonTools\Presentation\FragmentResponse;
use LemonTools\Presentation\FragmentSpec;
use Throwable;

/**
 * Forms Controller
 *
 * @property \LanguageDictionary\Model\Table\FormsTable $Forms
 */
class FormsController extends AppController
{
    /**
     * index method.
     */
    public function index(): void
    {
        $query = $this->Forms->find()->contain(['LexicalEntries', 'Languages']);
        $forms = $this->paginate($query);

        $this->set(compact('forms'));
    }

    /**
     * view method.
     */
    public function view(int $id): void
    {
        $form = $this->Forms->get($id, contain: ['LexicalEntries', 'Languages', 'Attachments.Assets']);

        $this->set(compact('form'));
    }

    /**
     * add method.
     */
    public function add(): ?Response
    {
        $form = $this->Forms->newEmptyEntity();

        if ($this->request->is('post')) {
            $form = $this->Forms->patchEntity($form, $this->request->getData());
            if ($this->Forms->save($form)) {
                $this->Flash->success(__('The form has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The form could not be saved. Please, try again.'));
        }

        $lexicalEntries = $this->Forms->LexicalEntries->find('list')->all();
        $languages = $this->Forms->Languages->find('list')->all();
        $this->set(compact('form', 'lexicalEntries', 'languages'));

        return null;
    }

    /**
     * edit method.
     */
    public function edit(int $id): ?Response
    {
        $form = $this->Forms->get($id);

        if ($this->request->is(['post', 'put'])) {
            $form = $this->Forms->patchEntity($form, $this->request->getData());
            if ($this->Forms->save($form)) {
                $this->Flash->success(__('The form has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The form could not be saved. Please, try again.'));
        }

        $lexicalEntries = $this->Forms->LexicalEntries->find('list')->all();
        $languages = $this->Forms->Languages->find('list')->all();
        $this->set(compact('form', 'lexicalEntries', 'languages'));

        return null;
    }

    /**
     * editForEntry method.
     */
    public function editForEntry(int $entryId, int $formId, ?FormService $service = null): ?Response
    {
        $form = $this->Forms->find()
            ->where([
                'Forms.id' => $formId,
                'Forms.lexical_entry_id' => $entryId,
            ])
            ->contain(['LexicalEntries', 'FormRepresentations', 'FormPropertyAssignments', 'FormRelations'])
            ->firstOrFail();
        $formRoles = $this->optionalList('LanguageDictionary.FormRoles');

        if ($this->request->is('patch')) {
            $service ??= new FormService();
            $payload = $this->request->getData();
            $result = $this->buildStaleLockConflictResult($form, $payload)
                ?? $service->update($entryId, $formId, $payload);

            if ($this->prefersFragmentResponse()) {
                return $this->buildFormEditFragmentResponse(
                    $result,
                    $entryId,
                    $formRoles,
                );
            }

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                return $this->redirect('/language-dictionary/lexical-entries/' . $entryId . '/edit#forms');
            }

            $this->Flash->error(__($result->getMessage()));
            $form = $result->getEntity();
        }

        $this->set(compact('form', 'entryId', 'formRoles'));

        return null;
    }

    /**
     * @param array<int|string, string> $formRoles
     */
    private function buildFormEditFragmentResponse(EditorWriteResult $result, int $entryId, array $formRoles): Response
    {
        $entity = $result->getEntity();
        $formId = (int)$entity->get('id');
        $target = '#form-' . $formId . '-editor';
        $html = $this->renderPluginElement('LanguageDictionary.Forms/form_editor_panel', [
            'form' => $entity,
            'entryId' => $entryId,
            'formRoles' => $formRoles,
        ]);

        if ($result->isSuccess()) {
            $payload = new FragmentResponse(
                success: true,
                kind: 'success',
                message: $result->getMessage(),
                resource: $this->buildResource($entity, 'form'),
                fragments: [new FragmentSpec('form-editor', $target, 'replace', $html)],
                state: [
                    'closeModal' => false,
                    'focusTarget' => $target,
                ],
            );

            return $this->composeFragmentResponse($payload, 200);
        }

        $status = $this->resolveFailureStatus($entity);
        $payload = new FragmentResponse(
            success: false,
            kind: $status === 409 ? 'conflict' : 'validation',
            message: $status === 409
                ? 'This record was changed by another editor.'
                : 'Please correct the highlighted fields.',
            resource: $this->buildResource($entity, 'form'),
            fragments: [new FragmentSpec('form-editor', $target, 'replace', $html)],
            state: [
                'closeModal' => false,
                'focusTarget' => $this->resolveFocusTarget(
                    $entity,
                    [
                        'form_role_id' => '#form-role-id',
                        'is_canonical' => '#form-is-canonical',
                        'order_index' => '#form-order-index',
                        'lock_version' => '#form-conflict-summary',
                    ],
                    $target,
                ),
            ],
            errors: $this->extractErrors($entity),
        );

        return $this->composeFragmentResponse($payload, $status);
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
     * delete method.
     */
    public function delete(int $id): ?Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $form = $this->Forms->get($id);

        if ($this->Forms->delete($form)) {
            $this->Flash->success(__('The form has been deleted.'));
        } else {
            $this->Flash->error(__('The form could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
