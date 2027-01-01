<?php
declare(strict_types=1);

namespace LanguageDictionary\Controller;

use Cake\Database\Expression\FunctionExpression;
use Cake\Datasource\EntityInterface;
use Cake\Http\Response;
use Cake\Log\Log;
use Cake\ORM\Query\SelectQuery;
use LanguageDictionary\Model\Entity\LexicalEntry;
use LanguageDictionary\Service\LexicalEntryIdentityService;
use LanguageDictionary\Service\PrimaryMediaService;
use RuntimeException;
use Throwable;

/**
 * LexicalEntries Controller
 *
 * @property \LanguageDictionary\Model\Table\LexicalEntriesTable $LexicalEntries
 */
class LexicalEntriesController extends AppController
{
    private const LIST_QUERY_SESSION_KEY = 'LanguageDictionary.LexicalEntries.listQuery';
    private const LIST_PER_PAGE_SESSION_KEY = 'LanguageDictionary.LexicalEntries.listPerPage';

    /**
     * index method.
     */
    public function index(): void
    {
        $search = $this->getRequest()->getQuery('q');
        $search = is_string($search) ? mb_substr(trim($search), 0, 255) : '';

        $languageOptions = $this->fetchTable('LanguageDictionary.Languages')
            ->find('list')
            ->orderBy(['Languages.name' => 'ASC'])
            ->toArray();
        $languageId = $this->getRequest()->getQuery('language_id');
        $languageId = is_string($languageId) && ctype_digit($languageId)
            && isset($languageOptions[(int)$languageId])
            ? (int)$languageId
            : null;

        $query = $this->filteredEntries($search, $languageId)->contain(['Languages']);
        $query->select([
            'list_headword' => $query->func()->coalesce([
                $this->LexicalEntries->canonicalHeadwordQuery(),
                new FunctionExpression('NULLIF', [$query->identifier('LexicalEntries.name'), '']),
                $query->identifier('LexicalEntries.display_headword'),
            ]),
        ])->enableAutoFields();

        $lexicalEntries = $this->paginate($query, [
            'sortableFields' => [
                ...array_diff($this->LexicalEntries->getSchema()->columns(), ['name']),
                'name' => 'list_headword',
            ],
        ]);
        $this->rememberListQuery($search, $languageId, $lexicalEntries->perPage());
        $isFiltered = $search !== '' || $languageId !== null;
        // Only a filtered empty page needs a second query to tell "no matches" from "no records".
        $hasAnyEntries = $lexicalEntries->count() > 0 || (
            $isFiltered
            && !$this->LexicalEntries->find()->select(['LexicalEntries.id'])->limit(1)->all()->isEmpty()
        );

        $this->set(compact('lexicalEntries', 'search', 'languageId', 'languageOptions', 'isFiltered', 'hasAnyEntries'));
    }

    /**
     * view method.
     */
    public function view(int $id): void
    {
        $lexicalEntry = $this->LexicalEntries->get($id, contain: [
            'Languages',
            'Forms.FormRepresentations',
            'Senses',
            'Dictionaries',
            'Attachments.Assets',
        ]);

        $this->set(compact('lexicalEntry') + ['listUrl' => $this->clampedListUrl()]);
    }

    /**
     * add method.
     */
    public function add(): ?Response
    {
        $lexicalEntry = $this->LexicalEntries->newEmptyEntity();
        $options = $this->editorOptions();
        $fields = [
            'display_headword', 'language_id', 'entry_type_id', 'part_of_speech_id',
            'workflow_status_id', 'visibility_status_id',
        ];
        $schemaReady = array_diff($fields, $this->LexicalEntries->getSchema()->columns()) === [];
        $canAdd = $schemaReady && $options['languages'] !== [] && $options['entryTypes'] !== []
            && $options['workflowStatuses'] !== [] && $options['visibilityStatuses'] !== [];
        $this->set($options + compact('canAdd', 'schemaReady'));

        if ($this->request->is('post')) {
            $lexicalEntry = $this->LexicalEntries->patchEntity($lexicalEntry, $this->request->getData(), [
                'fields' => $fields,
                'accessibleFields' => ['display_headword' => true],
                'associated' => [],
            ]);
            $headword = trim((string)$lexicalEntry->get('display_headword'));
            if ($headword === '') {
                $lexicalEntry->setError('display_headword', ['_required' => __('Please provide a headword.')]);
            } else {
                $lexicalEntry->set('display_headword', $headword);
            }
            if ($canAdd && $headword !== '' && $this->saveWithCanonicalForm($lexicalEntry)) {
                $this->Flash->success(__('The lexical entry has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The lexical entry could not be saved. Please, try again.'));
            $this->set(compact('lexicalEntry'));

            return $this->render()->withStatus(422);
        }

        $this->set(compact('lexicalEntry'));

        return null;
    }

    /**
     * Lemon requires every lexical entry to have exactly one canonical form, so a new entry is
     * saved together with a canonical form and its preferred written representation.
     */
    private function saveWithCanonicalForm(EntityInterface $lexicalEntry): bool
    {
        $forms = $this->fetchTable('LanguageDictionary.Forms');
        $representations = $this->fetchTable('LanguageDictionary.FormRepresentations');
        $form = null;
        $representation = null;

        $removeOrphanedEntry = function () use ($lexicalEntry): void {
            if (!$lexicalEntry->isNew() && $lexicalEntry->get('id') !== null) {
                // A legacy MyISAM entry table (before ConvertLexicalEntriesToInnoDb has run) ignores the
                // rollback, so remove the orphaned entry explicitly. On InnoDB this deletes nothing.
                $this->LexicalEntries->deleteAll(['id' => $lexicalEntry->get('id')]);
                $lexicalEntry->setNew(true);
                $lexicalEntry->unset('id');
            }
        };

        try {
            $saved = $this->LexicalEntries->getConnection()->transactional(
                function () use ($lexicalEntry, $forms, $representations, &$form, &$representation): bool {
                    if (!$this->LexicalEntries->save($lexicalEntry, ['atomic' => false])) {
                        return false;
                    }

                    $headword = (string)$lexicalEntry->get('display_headword');
                    $form = $forms->newEntity([
                        'lexical_entry_id' => $lexicalEntry->get('id'),
                        'language_id' => $lexicalEntry->get('language_id'),
                        'form_type' => 'LexicalForm',
                        'written_representation' => $headword,
                        'is_canonical' => true,
                        'order_index' => 0,
                    ], ['associated' => []]);
                    if (!$forms->save($form, ['atomic' => false])) {
                        return false;
                    }

                    $representation = $representations->newEntity([
                        'form_id' => $form->get('id'),
                        'language_id' => $lexicalEntry->get('language_id'),
                        'value' => $headword,
                        'representation' => $headword,
                        'is_preferred' => true,
                        'order_index' => 0,
                    ], ['associated' => []]);
                    $representation->set('representation_type', 'written');

                    return (bool)$representations->save($representation, ['atomic' => false]);
                },
            );
        } catch (Throwable $exception) {
            try {
                $removeOrphanedEntry();
            } catch (Throwable $cleanupFailure) {
                // Report the save failure, not a secondary failure while cleaning up after it.
                Log::error(sprintf(
                    'Could not remove lexical entry %s after a failed add: %s',
                    (string)$lexicalEntry->get('id'),
                    $cleanupFailure->getMessage(),
                ));
            }

            throw $exception;
        }

        if (!$saved) {
            $removeOrphanedEntry();
        }
        if (!$saved) {
            foreach ([$form, $representation] as $child) {
                foreach ($child?->getErrors() ?? [] as $field => $errors) {
                    $lexicalEntry->setError(
                        in_array($field, ['written_representation', 'value', 'representation'], true)
                            ? 'display_headword'
                            : $field,
                        $errors,
                    );
                }
            }
        }

        return $saved;
    }

    /**
     * edit method.
     */
    public function edit(int $id): ?Response
    {
        $lexicalEntry = $this->LexicalEntries->find('forEditor')
            ->where(['LexicalEntries.id' => $id])
            ->firstOrFail();

        $this->setEditorOptions($lexicalEntry);

        return null;
    }

    /**
     * Stores the list position so the editor can return to the same list page.
     */
    private function rememberListQuery(string $search, ?int $languageId, int $perPage): void
    {
        $listQuery = array_filter(
            ['q' => $search, 'language_id' => $languageId],
            static fn($value): bool => $value !== '' && $value !== null,
        );
        foreach (['page', 'sort', 'direction', 'limit'] as $key) {
            $value = $this->getRequest()->getQuery($key);
            if (is_string($value) && $value !== '' && strlen($value) <= 64) {
                $listQuery[$key] = $value;
            }
        }
        $this->getRequest()->getSession()->write(self::LIST_QUERY_SESSION_KEY, $listQuery);
        $this->getRequest()->getSession()->write(self::LIST_PER_PAGE_SESSION_KEY, $perPage);
    }

    /**
     * @return array<string, mixed>
     */
    private function listUrl(): array
    {
        $listQuery = $this->getRequest()->getSession()->read(self::LIST_QUERY_SESSION_KEY);

        return ['action' => 'index'] + (is_array($listQuery) && $listQuery !== [] ? ['?' => $listQuery] : []);
    }

    /**
     * identity method.
     */
    public function identity(int $entryId, ?LexicalEntryIdentityService $service = null): ?Response
    {
        $this->request->allowMethod(['patch']);

        $service ??= new LexicalEntryIdentityService();
        $result = $service->update($entryId, $this->request->getData());

        if ($result->isSuccess()) {
            $this->Flash->success(__($result->getMessage()));

            return $this->redirect('/language-dictionary/lexical-entries/' . $entryId . '/edit#identity');
        }

        $this->Flash->error(__($result->getMessage()));
        $lexicalEntry = $this->LexicalEntries->find('forEditor')
            ->where(['LexicalEntries.id' => $entryId])
            ->firstOrFail();
        $identityEntity = $result->getEntity();
        foreach ($identityEntity->getErrors() as $field => $errors) {
            $lexicalEntry->setError($field, $errors);
        }
        foreach (
            $identityEntity->extract([
            'language_id',
            'entry_type_id',
            'part_of_speech_id',
            'workflow_status_id',
            'visibility_status_id',
            'homograph_number',
            'lock_version',
            ]) as $field => $value
        ) {
            $lexicalEntry->set($field, $value);
        }

        $this->setEditorOptions($lexicalEntry);
        $this->render('edit');

        return null;
    }

    /**
     * editPrimaryMedia method.
     */
    public function editPrimaryMedia(int $entryId, ?PrimaryMediaService $service = null): ?Response
    {
        $lexicalEntry = $this->LexicalEntries->get($entryId, contain: ['Attachments']);
        if (!$lexicalEntry instanceof LexicalEntry) {
            throw new RuntimeException('Lexical entry type mismatch.');
        }

        if ($this->request->is('patch')) {
            $service ??= new PrimaryMediaService();
            $result = $service->update($entryId, $this->request->getData());

            if ($result->isSuccess()) {
                $this->Flash->success(__($result->getMessage()));

                return $this->redirect('/language-dictionary/lexical-entries/' . $entryId . '/edit#media');
            }

            $this->Flash->error(__($result->getMessage()));
            /** @var \LanguageDictionary\Model\Entity\LexicalEntry $lexicalEntry */
            $lexicalEntry = $result->getEntity();
        }

        $attachmentOptions = $this->buildAttachmentOptions($lexicalEntry);
        $this->set(compact('lexicalEntry', 'entryId', 'attachmentOptions'));

        return null;
    }

    /**
     * delete method.
     */
    public function delete(int $id): ?Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $lexicalEntry = $this->LexicalEntries->get($id);

        if ($this->LexicalEntries->delete($lexicalEntry)) {
            $this->Flash->success(__('The lexical entry has been deleted.'));
        } else {
            $this->Flash->error(__('The lexical entry could not be deleted. Please, try again.'));
        }

        return $this->redirect($this->clampedListUrl());
    }

    /**
     * The saved list page may no longer exist once entries are gone, so clamp it to the last page.
     *
     * @return array<string, mixed>
     */
    private function clampedListUrl(): array
    {
        $session = $this->getRequest()->getSession();
        $listQuery = $session->read(self::LIST_QUERY_SESSION_KEY);
        $perPage = (int)$session->read(self::LIST_PER_PAGE_SESSION_KEY);
        if (!is_array($listQuery) || (int)($listQuery['page'] ?? 1) <= 1 || $perPage < 1) {
            return $this->listUrl();
        }

        $search = is_string($listQuery['q'] ?? null) ? $listQuery['q'] : '';
        $languageId = isset($listQuery['language_id']) ? (int)$listQuery['language_id'] : null;
        $lastPage = max(1, (int)ceil($this->filteredEntries($search, $languageId)->count() / $perPage));
        if ((int)$listQuery['page'] > $lastPage) {
            if ($lastPage === 1) {
                unset($listQuery['page']);
            } else {
                $listQuery['page'] = (string)$lastPage;
            }
            $session->write(self::LIST_QUERY_SESSION_KEY, $listQuery);
        }

        return $this->listUrl();
    }

    /**
     * Builds the index search and language filter shared by the list and its clamped return links.
     *
     * @return \Cake\ORM\Query\SelectQuery<\Cake\Datasource\EntityInterface>
     */
    private function filteredEntries(string $search, ?int $languageId): SelectQuery
    {
        $query = $this->LexicalEntries->find();
        if ($search !== '') {
            $pattern = '%' . addcslashes($search, '%_\\') . '%';
            $query->where($query->expr()->or([
                'LexicalEntries.name LIKE' => $pattern,
                'LexicalEntries.display_headword LIKE' => $pattern,
            ])->like($this->LexicalEntries->canonicalHeadwordQuery(), $pattern, 'string'));
        }
        if ($languageId !== null) {
            $query->where(['LexicalEntries.language_id' => $languageId]);
        }

        return $query;
    }

    /**
     * setEditorOptions method.
     */
    private function setEditorOptions(mixed $lexicalEntry): void
    {
        $this->set($this->editorOptions() + compact('lexicalEntry') + ['listUrl' => $this->clampedListUrl()]);
    }

    /**
     * @return array<string, array<int|string, string>>
     */
    private function editorOptions(): array
    {
        $languages = $this->optionalList('LanguageDictionary.Languages');
        $entryTypes = $this->optionalList('LanguageDictionary.EntryTypes');
        $partsOfSpeech = $this->optionalList('LanguageDictionary.PartsOfSpeech');
        $workflowStatuses = $this->optionalList('LanguageDictionary.WorkflowStatuses');
        $visibilityStatuses = $this->optionalList('LanguageDictionary.VisibilityStatuses');

        return compact(
            'languages',
            'entryTypes',
            'partsOfSpeech',
            'workflowStatuses',
            'visibilityStatuses',
        );
    }

    /**
     * optionalList method.
     *
     * @return array<int|string, string>
     */
    protected function optionalList(string $tableAlias): array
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
     * @param \LanguageDictionary\Model\Entity\LexicalEntry $lexicalEntry
     * @return array<int, string>
     */
    private function buildAttachmentOptions(LexicalEntry $lexicalEntry): array
    {
        $options = [];
        foreach ((array)($lexicalEntry->attachments ?? []) as $attachment) {
            $id = $attachment->id ?? null;
            if (!is_numeric($id)) {
                continue;
            }

            $type = (string)($attachment->type ?? __('attachment'));
            $assetId = $attachment->asset_id ?? __('unknown');
            $options[(int)$id] = sprintf('#%d %s (asset %s)', (int)$id, $type, (string)$assetId);
        }

        return $options;
    }
}
