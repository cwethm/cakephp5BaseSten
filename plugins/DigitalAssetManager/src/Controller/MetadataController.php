<?php
declare(strict_types=1);

namespace DigitalAssetManager\Controller;

use App\Controller\AppController;
use Cake\Core\Configure;
use Cake\Http\Exception\BadRequestException;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\InternalErrorException;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use DigitalAssetManager\Model\Table\MetaInfosTable;
use DigitalAssetManager\Service\MetadataTemplatePayloadValidator;
use InvalidArgumentException;

class MetadataController extends AppController
{
    public function templateBuilder(): void
    {
        $this->request->allowMethod(['get']);

        if (!$this->canManageTemplates()) {
            throw new ForbiddenException('You are not allowed to manage metadata templates.');
        }

        $assetTypesTable = $this->fetchTable('DigitalAssetManager.AssetTypes');
        $assetTypes = $assetTypesTable->find()
            ->select(['id', 'name'])
            ->orderBy(['name' => 'ASC'])
            ->all()
            ->toList();

        $this->set([
            'assetTypes' => $assetTypes,
        ]);
    }

    public function templates(): Response
    {
        $this->request->allowMethod(['get']);

        if (!$this->canManageTemplates()) {
            throw new ForbiddenException('You are not allowed to manage metadata templates.');
        }

        $includeInactive = filter_var(
            $this->request->getQuery('include_inactive', false),
            FILTER_VALIDATE_BOOLEAN,
            FILTER_NULL_ON_FAILURE
        );
        if ($includeInactive === null) {
            throw new BadRequestException('include_inactive must be a boolean-like value');
        }

        $templatesTable = $this->fetchTable('DigitalAssetManager.MetadataTemplates');
        $query = $templatesTable->find()
            ->orderBy(['MetadataTemplates.name' => 'ASC'])
            ->contain([
                'MetadataFields' => function ($query) use ($includeInactive) {
                    if (!$includeInactive) {
                        $query->where(['MetadataFields.active' => true]);
                    }

                    return $query->orderBy(['MetadataFields.sort_order' => 'ASC'])
                        ->contain([
                            'MetadataFieldOptions' => function ($query) use ($includeInactive) {
                                if (!$includeInactive) {
                                    $query->where(['MetadataFieldOptions.active' => true]);
                                }

                                return $query->orderBy(['MetadataFieldOptions.sort_order' => 'ASC']);
                            },
                        ]);
                },
            ]);
        if (!$includeInactive) {
            $query->where(['MetadataTemplates.active' => true]);
        }

        $templates = [];
        foreach ($query->all() as $template) {
            $templates[] = $this->serializeTemplate($template);
        }

        return $this->jsonResponse([
            'templates' => $templates,
            'count' => count($templates),
        ]);
    }

    public function templateUpsert(): Response
    {
        $this->request->allowMethod(['post']);

        if (!$this->canManageTemplates()) {
            throw new ForbiddenException('You are not allowed to manage metadata templates.');
        }

        $payload = $this->request->getData();
        if (!is_array($payload)) {
            throw new BadRequestException('Invalid JSON payload');
        }

        $validator = new MetadataTemplatePayloadValidator();
        try {
            $validated = $validator->validateUpsertPayload($payload);
        } catch (InvalidArgumentException $exception) {
            throw new BadRequestException($exception->getMessage());
        }

        $templatesTable = $this->fetchTable('DigitalAssetManager.MetadataTemplates');
        $fieldsTable = $this->fetchTable('DigitalAssetManager.MetadataFields');
        $optionsTable = $this->fetchTable('DigitalAssetManager.MetadataFieldOptions');
        $connection = $templatesTable->getConnection();

        $templateId = $connection->transactional(function () use ($validated, $templatesTable, $fieldsTable, $optionsTable) {
            $templateId = $validated['templateId'];
            if ($templateId !== null) {
                $template = $templatesTable->get($templateId, contain: [
                    'MetadataFields' => ['MetadataFieldOptions'],
                ]);
            } else {
                $template = $templatesTable->newEmptyEntity();
            }

            $template = $templatesTable->patchEntity($template, [
                'name' => $validated['name'],
                'description' => $validated['description'],
                'active' => $validated['active'],
            ]);
            $templatesTable->saveOrFail($template);

            $existingFieldsById = [];
            $existingFields = $template->get('metadata_fields');
            if (is_iterable($existingFields)) {
                foreach ($existingFields as $existingField) {
                    if (method_exists($existingField, 'get')) {
                        $existingFieldId = (int)$existingField->get('id');
                        if ($existingFieldId > 0) {
                            $existingFieldsById[$existingFieldId] = $existingField;
                        }
                    }
                }
            }

            $keptFieldIds = [];
            foreach ($validated['fields'] as $fieldPayload) {
                $fieldId = $fieldPayload['id'];
                if ($fieldId !== null) {
                    if (!array_key_exists($fieldId, $existingFieldsById)) {
                        throw new BadRequestException(sprintf(
                            'Field id %d does not belong to template id %d',
                            $fieldId,
                            (int)$template->get('id')
                        ));
                    }
                    $fieldEntity = $existingFieldsById[$fieldId];
                } else {
                    $fieldEntity = $fieldsTable->newEmptyEntity();
                }

                $fieldEntity = $fieldsTable->patchEntity($fieldEntity, [
                    'metadata_template_id' => (int)$template->get('id'),
                    'name' => $fieldPayload['name'],
                    'label' => $fieldPayload['label'],
                    'field_type' => $fieldPayload['fieldType'],
                    'required' => $fieldPayload['required'],
                    'repeatable' => $fieldPayload['repeatable'],
                    'searchable' => $fieldPayload['searchable'],
                    'sort_order' => $fieldPayload['sortOrder'],
                    'help_text' => $fieldPayload['helpText'],
                    'active' => $fieldPayload['active'],
                ]);
                $fieldsTable->saveOrFail($fieldEntity);

                $savedFieldId = (int)$fieldEntity->get('id');
                $keptFieldIds[$savedFieldId] = true;

                $existingOptionsById = [];
                $existingFieldOptions = $fieldEntity->get('metadata_field_options');
                if (is_iterable($existingFieldOptions)) {
                    foreach ($existingFieldOptions as $existingOption) {
                        if (method_exists($existingOption, 'get')) {
                            $existingOptionId = (int)$existingOption->get('id');
                            if ($existingOptionId > 0) {
                                $existingOptionsById[$existingOptionId] = $existingOption;
                            }
                        }
                    }
                }

                $keptOptionIds = [];
                foreach ($fieldPayload['options'] as $optionPayload) {
                    $optionId = $optionPayload['id'];
                    if ($optionId !== null) {
                        if (!array_key_exists($optionId, $existingOptionsById)) {
                            throw new BadRequestException(sprintf(
                                'Option id %d does not belong to field id %d',
                                $optionId,
                                $savedFieldId
                            ));
                        }
                        $optionEntity = $existingOptionsById[$optionId];
                    } else {
                        $optionEntity = $optionsTable->newEmptyEntity();
                    }

                    $optionEntity = $optionsTable->patchEntity($optionEntity, [
                        'metadata_field_id' => $savedFieldId,
                        'value' => $optionPayload['value'],
                        'label' => $optionPayload['label'],
                        'sort_order' => $optionPayload['sortOrder'],
                        'active' => $optionPayload['active'],
                    ]);
                    $optionsTable->saveOrFail($optionEntity);

                    $savedOptionId = (int)$optionEntity->get('id');
                    $keptOptionIds[$savedOptionId] = true;
                }

                foreach ($existingOptionsById as $existingOptionId => $existingOptionEntity) {
                    if (isset($keptOptionIds[$existingOptionId])) {
                        continue;
                    }
                    if ((bool)$existingOptionEntity->get('active') === false) {
                        continue;
                    }
                    $existingOptionEntity->set('active', false);
                    $optionsTable->saveOrFail($existingOptionEntity);
                }
            }

            foreach ($existingFieldsById as $existingFieldId => $existingFieldEntity) {
                if (isset($keptFieldIds[$existingFieldId])) {
                    continue;
                }
                if ((bool)$existingFieldEntity->get('active') === false) {
                    continue;
                }
                $existingFieldEntity->set('active', false);
                $fieldsTable->saveOrFail($existingFieldEntity);
            }

            return (int)$template->get('id');
        });

        $savedTemplate = $templatesTable->get($templateId, contain: [
            'MetadataFields' => [
                'sort' => ['MetadataFields.sort_order' => 'ASC'],
                'MetadataFieldOptions' => [
                    'sort' => ['MetadataFieldOptions.sort_order' => 'ASC'],
                ],
            ],
        ]);

        return $this->jsonResponse([
            'template' => $this->serializeTemplate($savedTemplate),
        ]);
    }

    public function templateAssignmentUpsert(): Response
    {
        $this->request->allowMethod(['post']);

        if (!$this->canManageTemplates()) {
            throw new ForbiddenException('You are not allowed to manage metadata templates.');
        }

        $payload = $this->request->getData();
        if (!is_array($payload)) {
            throw new BadRequestException('Invalid JSON payload');
        }

        $validator = new MetadataTemplatePayloadValidator();
        try {
            $validated = $validator->validateAssignmentPayload($payload);
        } catch (InvalidArgumentException $exception) {
            throw new BadRequestException($exception->getMessage());
        }

        $templatesTable = $this->fetchTable('DigitalAssetManager.MetadataTemplates');
        $template = $templatesTable->find()
            ->select(['id'])
            ->where(['MetadataTemplates.id' => $validated['metadataTemplateId']])
            ->first();
        if ($template === null) {
            throw new NotFoundException('Metadata template not found');
        }

        $assignmentsTable = $this->fetchTable('DigitalAssetManager.MetadataTemplateAssignments');
        if ($validated['assignmentId'] !== null) {
            $assignment = $assignmentsTable->get($validated['assignmentId']);
            if ($validated['assetId'] === null) {
                $validated['assetId'] = $assignment->get('asset_id');
            }
            if ($validated['assetTypeId'] === null) {
                $validated['assetTypeId'] = $assignment->get('asset_type_id');
            }
            if ($validated['userGroupId'] === null) {
                $validated['userGroupId'] = $assignment->get('user_group_id');
            }
        } else {
            $conditions = [
                'metadata_template_id' => $validated['metadataTemplateId'],
            ];
            if ($validated['assetId'] !== null) {
                $conditions['asset_id'] = $validated['assetId'];
            } else {
                $conditions['asset_id IS'] = null;
            }
            if ($validated['assetTypeId'] !== null) {
                $conditions['asset_type_id'] = $validated['assetTypeId'];
            } else {
                $conditions['asset_type_id IS'] = null;
            }
            if ($validated['userGroupId'] !== null) {
                $conditions['user_group_id'] = $validated['userGroupId'];
            } else {
                $conditions['user_group_id IS'] = null;
            }
            $assignment = $assignmentsTable->find()->where($conditions)->first();
            if ($assignment === null) {
                $assignment = $assignmentsTable->newEmptyEntity();
            }
        }

        $assignment = $assignmentsTable->patchEntity($assignment, [
            'metadata_template_id' => $validated['metadataTemplateId'],
            'asset_id' => $validated['assetId'],
            'asset_type_id' => $validated['assetTypeId'],
            'user_group_id' => $validated['userGroupId'],
            'active' => $validated['active'],
        ]);
        $assignmentsTable->saveOrFail($assignment);

        return $this->jsonResponse([
            'assignment' => [
                'id' => (int)$assignment->get('id'),
                'metadata_template_id' => (int)$assignment->get('metadata_template_id'),
                'asset_id' => $assignment->get('asset_id'),
                'asset_type_id' => $assignment->get('asset_type_id'),
                'user_group_id' => $assignment->get('user_group_id'),
                'active' => (bool)$assignment->get('active'),
            ],
        ]);
    }

    public function templateAssignments(): Response
    {
        $this->request->allowMethod(['get']);

        if (!$this->canManageTemplates()) {
            throw new ForbiddenException('You are not allowed to manage metadata templates.');
        }

        $templateIdRaw = $this->request->getQuery('template_id');
        $templateId = null;
        if ($templateIdRaw !== null && $templateIdRaw !== '') {
            if (!is_string($templateIdRaw) && !is_int($templateIdRaw)) {
                throw new BadRequestException('template_id must be a positive integer');
            }
            $templateIdString = (string)$templateIdRaw;
            if (!ctype_digit($templateIdString) || (int)$templateIdString <= 0) {
                throw new BadRequestException('template_id must be a positive integer');
            }
            $templateId = (int)$templateIdString;
        }

        $activeFilter = null;
        if ($this->request->getQuery('active') !== null) {
            $activeFilter = filter_var(
                $this->request->getQuery('active'),
                FILTER_VALIDATE_BOOLEAN,
                FILTER_NULL_ON_FAILURE
            );
            if ($activeFilter === null) {
                throw new BadRequestException('active must be a boolean-like value');
            }
        }

        $assignmentsTable = $this->fetchTable('DigitalAssetManager.MetadataTemplateAssignments');
        $query = $assignmentsTable->find()
            ->contain(['MetadataTemplates' => function ($query) {
                return $query->select(['id', 'name']);
            }])
            ->orderBy(['MetadataTemplateAssignments.id' => 'DESC']);
        if ($templateId !== null) {
            $query->where(['MetadataTemplateAssignments.metadata_template_id' => $templateId]);
        }
        if ($activeFilter !== null) {
            $query->where(['MetadataTemplateAssignments.active' => $activeFilter]);
        }

        $rows = $query->all()->toList();
        $assetTypeIds = [];
        foreach ($rows as $row) {
            $assetTypeId = $row->get('asset_type_id');
            if (is_int($assetTypeId) && $assetTypeId > 0) {
                $assetTypeIds[$assetTypeId] = true;
            }
        }

        $assetTypeNameById = [];
        if ($assetTypeIds !== []) {
            $assetTypesTable = $this->fetchTable('DigitalAssetManager.AssetTypes');
            $assetTypeRows = $assetTypesTable->find()
                ->select(['id', 'name'])
                ->where(['id IN' => array_keys($assetTypeIds)])
                ->all();
            foreach ($assetTypeRows as $assetTypeRow) {
                $assetTypeNameById[(int)$assetTypeRow->get('id')] = (string)$assetTypeRow->get('name');
            }
        }

        $assignments = [];
        foreach ($rows as $row) {
            $assetTypeId = $row->get('asset_type_id');
            $assetTypeIdInt = is_int($assetTypeId) ? $assetTypeId : null;
            $template = $row->get('metadata_template');
            $templateName = '';
            if (is_object($template) && method_exists($template, 'get')) {
                $templateName = (string)$template->get('name');
            }

            $assignments[] = [
                'id' => (int)$row->get('id'),
                'metadata_template_id' => (int)$row->get('metadata_template_id'),
                'metadata_template_name' => $templateName,
                'asset_id' => $row->get('asset_id'),
                'asset_type_id' => $assetTypeIdInt,
                'asset_type_name' => ($assetTypeIdInt !== null && isset($assetTypeNameById[$assetTypeIdInt])) ? $assetTypeNameById[$assetTypeIdInt] : '',
                'user_group_id' => $row->get('user_group_id'),
                'active' => (bool)$row->get('active'),
                'created' => $this->formatTimestamp($row->get('created')),
                'modified' => $this->formatTimestamp($row->get('modified')),
            ];
        }

        return $this->jsonResponse([
            'assignments' => $assignments,
            'count' => count($assignments),
        ]);
    }

    public function freeFormUpsert(): Response
    {
        $this->request->allowMethod(['post']);

        $assetId = (int)($this->request->getData('asset_id') ?? 0);
        $name = trim((string)($this->request->getData('name') ?? ''));
        $value = (string)($this->request->getData('value') ?? '');
        if ($assetId <= 0) {
            throw new BadRequestException('asset_id must be a positive integer');
        }
        if ($name === '') {
            throw new BadRequestException('name is required');
        }

        $assetsTable = $this->fetchTable('DigitalAssetManager.Assets');
        $asset = $assetsTable->find()->where(['Assets.id' => $assetId])->first();
        if ($asset === null) {
            throw new NotFoundException('Asset not found');
        }

        if (!$this->canManageAsset((int)$asset->get('user_id'))) {
            throw new ForbiddenException('You are not allowed to edit metadata for this asset.');
        }

        $metaInfos = $this->fetchTable('DigitalAssetManager.MetaInfos');
        if (!$metaInfos instanceof MetaInfosTable) {
            throw new InternalErrorException('Invalid MetaInfos table configuration.');
        }

        $saved = $metaInfos->upsertFreeForm($assetId, $name, $value);

        return $this->jsonResponse([
            'meta_info' => $saved,
        ]);
    }

    public function freeFormSearch(): Response
    {
        $this->request->allowMethod(['get']);

        $queryText = trim((string)$this->request->getQuery('q', ''));
        $name = trim((string)$this->request->getQuery('name', ''));
        $limit = (int)$this->request->getQuery('limit', 50);
        $limit = max(1, min(200, $limit));

        $metaInfos = $this->fetchTable('DigitalAssetManager.MetaInfos');
        if (!$metaInfos instanceof MetaInfosTable) {
            throw new InternalErrorException('Invalid MetaInfos table configuration.');
        }

        $query = $metaInfos->find('freeForm')
            ->select(['id', 'asset_id', 'name', 'section', 'value', 'created', 'modified'])
            ->orderBy(['MetaInfos.modified' => 'DESC']);

        if ($queryText !== '') {
            $query->where([
                'OR' => [
                    'MetaInfos.name LIKE' => '%' . $queryText . '%',
                    'MetaInfos.value LIKE' => '%' . $queryText . '%',
                ],
            ]);
        }
        if ($name !== '') {
            $query->where(['MetaInfos.name' => $name]);
        }

        if (!$this->isCurrentUserAdmin()) {
            $currentUserId = $this->currentUserId();
            if ($currentUserId === null) {
                throw new ForbiddenException('You must be logged in to search metadata.');
            }
            $query->matching('Assets', function ($q) use ($currentUserId) {
                return $q->where(['Assets.user_id' => $currentUserId]);
            });
        }

        $rows = $query->limit($limit)->all()->toList();

        return $this->jsonResponse([
            'results' => $rows,
            'count' => count($rows),
        ]);
    }

    public function freeFormFieldNames(): Response
    {
        $this->request->allowMethod(['get']);

        $prefix = trim((string)$this->request->getQuery('prefix', ''));
        $limit = (int)$this->request->getQuery('limit', 25);
        $limit = max(1, min(200, $limit));

        $metaInfos = $this->fetchTable('DigitalAssetManager.MetaInfos');
        if (!$metaInfos instanceof MetaInfosTable) {
            throw new InternalErrorException('Invalid MetaInfos table configuration.');
        }

        $query = $metaInfos->find('freeForm')
            ->select(['name'])
            ->distinct(['name'])
            ->orderBy(['name' => 'ASC']);
        if ($prefix !== '') {
            $query->where(['MetaInfos.name LIKE' => $prefix . '%']);
        }
        if (!$this->isCurrentUserAdmin()) {
            $currentUserId = $this->currentUserId();
            if ($currentUserId === null) {
                throw new ForbiddenException('You must be logged in to list metadata field names.');
            }
            $query->matching('Assets', function ($q) use ($currentUserId) {
                return $q->where(['Assets.user_id' => $currentUserId]);
            });
        }

        $names = [];
        foreach ($query->limit($limit)->all() as $row) {
            $name = $row->get('name');
            if (is_string($name) && $name !== '') {
                $names[] = $name;
            }
        }

        return $this->jsonResponse([
            'field_names' => $names,
            'count' => count($names),
        ]);
    }

    public function recordingsBySpeakerDate(): Response
    {
        $this->request->allowMethod(['get']);

        $speaker = trim((string)$this->request->getQuery('speaker', ''));
        if ($speaker === '') {
            throw new BadRequestException('speaker is required');
        }
        $dateFrom = $this->normalizeDate($this->request->getQuery('date_from'));
        $dateTo = $this->normalizeDate($this->request->getQuery('date_to'));
        if ($dateFrom !== null && $dateTo !== null && $dateFrom > $dateTo) {
            throw new BadRequestException('date_from cannot be after date_to');
        }

        $metaInfos = $this->fetchTable('DigitalAssetManager.MetaInfos');
        if (!$metaInfos instanceof MetaInfosTable) {
            throw new InternalErrorException('Invalid MetaInfos table configuration.');
        }

        $speakerRows = $metaInfos->find()
            ->where([
                'MetaInfos.section IN' => [MetaInfosTable::SECTION_TEMPLATE, MetaInfosTable::SECTION_FREE_FORM],
                'MetaInfos.name IN' => ['speaker', 'contributor:speaker', 'artist'],
                'MetaInfos.value LIKE' => '%' . $speaker . '%',
            ]);
        if (!$this->isCurrentUserAdmin()) {
            $currentUserId = $this->currentUserId();
            if ($currentUserId === null) {
                throw new ForbiddenException('You must be logged in to run this query.');
            }
            $speakerRows->matching('Assets', function ($q) use ($currentUserId) {
                return $q->where(['Assets.user_id' => $currentUserId]);
            });
        }

        $assetIds = [];
        foreach ($speakerRows->all() as $row) {
            $assetIds[(int)$row->get('asset_id')] = true;
        }
        if ($assetIds === []) {
            return $this->jsonResponse(['asset_ids' => [], 'count' => 0]);
        }

        $dateRows = $metaInfos->find()
            ->where([
                'MetaInfos.asset_id IN' => array_keys($assetIds),
                'MetaInfos.name IN' => ['recording_date', 'date'],
            ])
            ->all();

        $assetDateMap = [];
        foreach ($dateRows as $row) {
            $parsedDate = $this->normalizeDate($row->get('value'));
            if ($parsedDate === null) {
                continue;
            }
            $assetId = (int)$row->get('asset_id');
            if (!isset($assetDateMap[$assetId]) || $parsedDate < $assetDateMap[$assetId]) {
                $assetDateMap[$assetId] = $parsedDate;
            }
        }

        $results = [];
        foreach (array_keys($assetIds) as $assetId) {
            if ($dateFrom === null && $dateTo === null) {
                $results[] = $assetId;
                continue;
            }

            if (!isset($assetDateMap[$assetId])) {
                continue;
            }

            $assetDate = $assetDateMap[$assetId];
            if ($dateFrom !== null && $assetDate < $dateFrom) {
                continue;
            }
            if ($dateTo !== null && $assetDate > $dateTo) {
                continue;
            }
            $results[] = $assetId;
        }
        sort($results);

        return $this->jsonResponse([
            'asset_ids' => $results,
            'count' => count($results),
        ]);
    }

    protected function canManageAsset(int $assetOwnerId): bool
    {
        if ($this->isCurrentUserAdmin()) {
            return true;
        }

        $currentUserId = $this->currentUserId();
        if ($currentUserId === null) {
            return false;
        }

        return $currentUserId === $assetOwnerId;
    }

    protected function canManageTemplates(): bool
    {
        if ($this->isCurrentUserAdmin()) {
            return true;
        }

        $allowedGroupIds = Configure::read('DigitalAssetManager.templateManagerGroupIds', []);
        if (!is_array($allowedGroupIds) || $allowedGroupIds === []) {
            return false;
        }

        $currentGroupId = $this->currentGroupId();
        if ($currentGroupId === null) {
            return false;
        }

        foreach ($allowedGroupIds as $allowedGroupId) {
            if (is_int($allowedGroupId) && $allowedGroupId === $currentGroupId) {
                return true;
            }
            if (is_string($allowedGroupId) && ctype_digit($allowedGroupId) && (int)$allowedGroupId === $currentGroupId) {
                return true;
            }
        }

        return false;
    }

    protected function currentUserId(): ?int
    {
        if (!isset($this->UserAuth) || !method_exists($this->UserAuth, 'getUserId')) {
            return null;
        }

        $userId = $this->UserAuth->getUserId();
        if (is_int($userId)) {
            return $userId;
        }
        if (is_string($userId) && ctype_digit($userId)) {
            return (int)$userId;
        }

        return null;
    }

    protected function isCurrentUserAdmin(): bool
    {
        if (!isset($this->UserAuth) || !method_exists($this->UserAuth, 'isAdmin')) {
            return false;
        }

        return (bool)$this->UserAuth->isAdmin();
    }

    protected function currentGroupId(): ?int
    {
        if (!isset($this->UserAuth) || !method_exists($this->UserAuth, 'getGroupId')) {
            return null;
        }

        $groupId = $this->UserAuth->getGroupId();
        if (is_int($groupId)) {
            return $groupId;
        }
        if (is_string($groupId) && ctype_digit($groupId)) {
            return (int)$groupId;
        }

        return null;
    }

    protected function normalizeDate(mixed $value): ?string
    {
        if (!is_string($value) || trim($value) === '') {
            return null;
        }

        $timestamp = strtotime($value);
        if ($timestamp === false) {
            return null;
        }

        return gmdate('Y-m-d', $timestamp);
    }

    protected function formatTimestamp(mixed $value): string
    {
        if (is_object($value) && method_exists($value, 'format')) {
            return (string)$value->format(DATE_ATOM);
        }

        if (is_string($value)) {
            return $value;
        }

        return '';
    }

    /**
     * @return array{
     *   id:int,
     *   name:string,
     *   description:string,
     *   active:bool,
     *   fields:list<array{
     *     id:int,
     *     name:string,
     *     label:string,
     *     field_type:string,
     *     required:bool,
     *     repeatable:bool,
     *     searchable:bool,
     *     sort_order:int,
     *     help_text:string,
     *     active:bool,
     *     options:list<array{
     *       id:int,
     *       value:string,
     *       label:string,
     *       sort_order:int,
     *       active:bool
     *     }>
     *   }>
     * }
     */
    protected function serializeTemplate(object $template): array
    {
        $fieldsPayload = [];
        $fields = method_exists($template, 'get') ? $template->get('metadata_fields') : null;
        if (is_iterable($fields)) {
            foreach ($fields as $field) {
                if (!is_object($field) || !method_exists($field, 'get')) {
                    continue;
                }

                $optionsPayload = [];
                $options = $field->get('metadata_field_options');
                if (is_iterable($options)) {
                    foreach ($options as $option) {
                        if (!is_object($option) || !method_exists($option, 'get')) {
                            continue;
                        }
                        $optionsPayload[] = [
                            'id' => (int)$option->get('id'),
                            'value' => (string)$option->get('value'),
                            'label' => (string)($option->get('label') ?? ''),
                            'sort_order' => (int)$option->get('sort_order'),
                            'active' => (bool)$option->get('active'),
                        ];
                    }
                }

                $fieldsPayload[] = [
                    'id' => (int)$field->get('id'),
                    'name' => (string)$field->get('name'),
                    'label' => (string)$field->get('label'),
                    'field_type' => (string)$field->get('field_type'),
                    'required' => (bool)$field->get('required'),
                    'repeatable' => (bool)$field->get('repeatable'),
                    'searchable' => (bool)$field->get('searchable'),
                    'sort_order' => (int)$field->get('sort_order'),
                    'help_text' => (string)($field->get('help_text') ?? ''),
                    'active' => (bool)$field->get('active'),
                    'options' => $optionsPayload,
                ];
            }
        }

        return [
            'id' => (int)$template->get('id'),
            'name' => (string)$template->get('name'),
            'description' => (string)($template->get('description') ?? ''),
            'active' => (bool)$template->get('active'),
            'fields' => $fieldsPayload,
        ];
    }

    /**
     * @param array<string, mixed> $payload
     */
    protected function jsonResponse(array $payload): Response
    {
        $json = json_encode($payload);
        if ($json === false) {
            throw new InternalErrorException('Failed to encode JSON response.');
        }

        return $this->response
            ->withType('application/json')
            ->withStringBody($json);
    }
}
