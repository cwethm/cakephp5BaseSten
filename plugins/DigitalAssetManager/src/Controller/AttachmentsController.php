<?php
declare(strict_types=1);

namespace DigitalAssetManager\Controller;

use App\Controller\AppController;
use Cake\Datasource\EntityInterface;
use Cake\Http\Exception\BadRequestException;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\InternalErrorException;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use Cake\ORM\Exception\MissingBehaviorException;
use Cake\ORM\Table;
use DigitalAssetManager\Model\Table\AttachmentsTable;
use DigitalAssetManager\Service\PickerSelectionPayloadBuilder;
use RuntimeException;

/**
 * @property \DigitalAssetManager\Model\Table\AttachmentsTable $Attachments
 */
class AttachmentsController extends AppController
{
    public function attach(): Response
    {
        $this->request->allowMethod(['post']);

        $requestId = (string)($this->request->getData('requestId') ?? '');
        $targetModelInput = (string)($this->request->getData('target_model') ?? '');
        $targetId = (int)($this->request->getData('target_id') ?? 0);
        $role = $this->normalizeRole($this->request->getData('role'));
        $assetIds = $this->normalizeAssetIds($this->request->getData('asset_ids'));

        if ($targetId <= 0) {
            throw new BadRequestException('target_id must be a positive integer');
        }

        $canonicalModel = AttachmentsTable::normalizeAttachmentModel($targetModelInput);
        if ($canonicalModel === null) {
            throw new BadRequestException('target_model is invalid');
        }

        $targetTableAlias = AttachmentsTable::getTargetTableAliasForModel($canonicalModel);
        if ($targetTableAlias === null) {
            throw new InternalErrorException('Could not resolve target table for model.');
        }

        try {
            $targetTable = $this->fetchTable($targetTableAlias);
        } catch (MissingBehaviorException) {
            throw new BadRequestException(sprintf(
                'Target model "%s" is currently unavailable in this environment.',
                $canonicalModel
            ));
        }
        if (!$targetTable instanceof Table) {
            throw new InternalErrorException('Invalid target table resolution.');
        }

        $targetRecord = $targetTable->find()
            ->where([$targetTable->aliasField('id') => $targetId])
            ->first();
        if ($targetRecord === null) {
            throw new NotFoundException('target record was not found');
        }

        if (!$this->canEditRecord($targetRecord)) {
            throw new ForbiddenException('You are not allowed to attach assets to this record.');
        }

        $assetsTable = $this->fetchTable('DigitalAssetManager.Assets');
        $assetEntities = $assetsTable->find()
            ->where(['Assets.id IN' => $assetIds])
            ->all()
            ->indexBy('id')
            ->toArray();
        if (count($assetEntities) !== count($assetIds)) {
            throw new NotFoundException('One or more asset IDs do not exist.');
        }

        if (!$this->isCurrentUserAdmin()) {
            $currentUserId = $this->currentUserId();
            if ($currentUserId === null) {
                throw new ForbiddenException('You are not allowed to attach assets.');
            }
            foreach ($assetIds as $assetId) {
                $asset = $assetEntities[$assetId];
                if ((int)$asset->get('user_id') !== $currentUserId) {
                    throw new ForbiddenException(sprintf(
                        'You are not allowed to attach asset %d.',
                        $assetId
                    ));
                }
            }
        }

        $createdAttachmentIds = [];
        $this->Attachments->getConnection()->transactional(function () use (
            $assetIds,
            $canonicalModel,
            $targetId,
            $role,
            &$createdAttachmentIds
        ): void {
            foreach ($assetIds as $assetId) {
                $conditions = [
                    'asset_id' => $assetId,
                    'model' => $canonicalModel,
                    'foreign_key' => $targetId,
                ];
                if ($role === null) {
                    $conditions['type IS'] = null;
                } else {
                    $conditions['type'] = $role;
                }

                $existing = $this->Attachments->find()->where($conditions)->first();
                if ($existing !== null) {
                    continue;
                }

                $entity = $this->Attachments->newEntity([
                    'asset_id' => $assetId,
                    'model' => $canonicalModel,
                    'foreign_key' => $targetId,
                    'type' => $role,
                    'active' => true,
                ]);
                if ($entity->hasErrors()) {
                    throw new RuntimeException('Attachment validation failed before save.');
                }
                if (!$this->Attachments->save($entity)) {
                    throw new RuntimeException('Attachment save failed.');
                }

                $createdAttachmentIds[] = (int)$entity->get('id');
            }
        });

        $payloadBuilder = new PickerSelectionPayloadBuilder();
        $selectionPayload = $payloadBuilder->build($requestId, $assetIds);

        return $this->jsonResponse([
            'selection' => $selectionPayload,
            'attached_count' => count($assetIds),
            'created_attachment_ids' => $createdAttachmentIds,
            'target_model' => $canonicalModel,
            'target_id' => $targetId,
            'role' => $role,
        ]);
    }

    /**
     * @return list<int>
     */
    protected function normalizeAssetIds(mixed $rawAssetIds): array
    {
        if (!is_array($rawAssetIds)) {
            throw new BadRequestException('asset_ids must be an array of positive integers');
        }

        $normalized = [];
        foreach ($rawAssetIds as $rawAssetId) {
            if (!is_int($rawAssetId) && !(is_string($rawAssetId) && ctype_digit($rawAssetId))) {
                throw new BadRequestException('asset_ids must contain only positive integers');
            }

            $assetId = (int)$rawAssetId;
            if ($assetId <= 0) {
                throw new BadRequestException('asset_ids must contain only positive integers');
            }

            $normalized[$assetId] = $assetId;
        }

        if ($normalized === []) {
            throw new BadRequestException('asset_ids must contain at least one asset id');
        }

        /** @var list<int> */
        return array_values($normalized);
    }

    protected function normalizeRole(mixed $role): ?string
    {
        if ($role === null || $role === '') {
            return null;
        }
        if (!is_string($role)) {
            throw new BadRequestException('role must be a string');
        }

        return $role;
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

    protected function canEditRecord(EntityInterface $record): bool
    {
        if ($this->isCurrentUserAdmin()) {
            return true;
        }

        $currentUserId = $this->currentUserId();
        if ($currentUserId === null) {
            return false;
        }

        $recordOwnerId = $record->get('user_id');
        if (is_int($recordOwnerId)) {
            return $recordOwnerId === $currentUserId;
        }
        if (is_string($recordOwnerId) && ctype_digit($recordOwnerId)) {
            return (int)$recordOwnerId === $currentUserId;
        }

        return false;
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
