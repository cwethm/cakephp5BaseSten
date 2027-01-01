<?php
declare(strict_types=1);

namespace DigitalAssetManager\Controller;

use App\Controller\AppController;
use Cake\Http\Exception\BadRequestException;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\InternalErrorException;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use DigitalAssetManager\Model\Table\MetaInfosTable;

class MetadataController extends AppController
{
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
