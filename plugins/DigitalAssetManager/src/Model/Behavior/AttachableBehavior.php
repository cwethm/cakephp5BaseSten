<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Behavior;

use Cake\Datasource\EntityInterface;
use Cake\ORM\Behavior;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\Table;
use DigitalAssetManager\Model\Table\AttachmentsTable;
use RuntimeException;

/**
 * Attachable Behavior
 *
 * Adds reusable attachment wiring for polymorphic models.
 */
class AttachableBehavior extends Behavior
{
    use LocatorAwareTrait;

    /**
     * @var array<string, mixed>
     */
    protected array $_defaultConfig = [
        'attachmentsTable' => 'DigitalAssetManager.Attachments',
        'attachmentsAssociation' => 'Attachments',
        'assetsAssociation' => 'AttachedAssets',
        'model' => null,
        'primaryImageRoles' => ['primary_image', 'cover_image', 'image'],
        'primarySoundRoles' => ['primary_sound', 'pronunciation', 'audio'],
        'imageAssetTypeIds' => [6],
        'soundAssetTypeIds' => [4],
    ];

    protected Table $attachmentsTable;

    protected string $canonicalModel;

    /**
     * @var list<string>
     */
    protected array $modelAliases = [];

    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->attachmentsTable = $this->fetchTable((string)$this->getConfig('attachmentsTable'));
        if (!$this->attachmentsTable instanceof AttachmentsTable) {
            throw new RuntimeException('attachmentsTable must resolve to DigitalAssetManager.Attachments');
        }

        $configuredModel = $this->getConfig('model');
        $canonicalModel = is_string($configuredModel)
            ? AttachmentsTable::normalizeAttachmentModel($configuredModel)
            : null;

        if ($canonicalModel === null) {
            $canonicalModel = AttachmentsTable::getCanonicalModelForTableAlias($this->_table->getRegistryAlias())
                ?? AttachmentsTable::getCanonicalModelForTableAlias($this->_table->getAlias());
        }

        if ($canonicalModel === null) {
            throw new RuntimeException(sprintf(
                'AttachableBehavior could not resolve attachment model for table "%s".',
                $this->_table->getRegistryAlias()
            ));
        }

        $this->canonicalModel = $canonicalModel;
        $this->modelAliases = AttachmentsTable::getModelAliases($canonicalModel);

        $attachmentsAssociation = (string)$this->getConfig('attachmentsAssociation');
        if (!$this->_table->hasAssociation($attachmentsAssociation)) {
            $this->_table->hasMany($attachmentsAssociation, [
                'className' => 'DigitalAssetManager.Attachments',
                'foreignKey' => 'foreign_key',
                'conditions' => [
                    sprintf('%s.model IN', $attachmentsAssociation) => $this->modelAliases,
                ],
                'dependent' => true,
                'cascadeCallbacks' => true,
            ]);
        }

        $assetsAssociation = (string)$this->getConfig('assetsAssociation');
        if (!$this->_table->hasAssociation($assetsAssociation)) {
            $this->_table->belongsToMany($assetsAssociation, [
                'className' => 'DigitalAssetManager.Assets',
                'joinTable' => 'attachments',
                'foreignKey' => 'foreign_key',
                'targetForeignKey' => 'asset_id',
                'conditions' => [
                    'Attachments.model IN' => $this->modelAliases,
                ],
            ]);
        }
    }

    public function attach(EntityInterface $entity, int $assetId, array $options = []): bool
    {
        $entityId = $this->entityId($entity);
        $role = $this->roleFromOptions($options);
        $active = array_key_exists('active', $options) ? (bool)$options['active'] : true;

        $conditions = [
            'asset_id' => $assetId,
            'model' => $this->canonicalModel,
            'foreign_key' => $entityId,
        ];
        if ($role === null) {
            $conditions['type IS'] = null;
        } else {
            $conditions['type'] = $role;
        }

        $existing = $this->attachmentsTable->find()->where($conditions)->first();
        if ($existing !== null) {
            if ((bool)$existing->get('active') !== $active) {
                $existing->set('active', $active);

                return (bool)$this->attachmentsTable->save($existing);
            }

            return true;
        }

        $attachment = $this->attachmentsTable->newEntity([
            'asset_id' => $assetId,
            'model' => $this->canonicalModel,
            'foreign_key' => $entityId,
            'type' => $role,
            'active' => $active,
        ]);

        return (bool)$this->attachmentsTable->save($attachment);
    }

    public function detach(EntityInterface $entity, int $assetId, ?string $role = null): bool
    {
        $entityId = $this->entityId($entity);

        $conditions = [
            'asset_id' => $assetId,
            'model IN' => $this->modelAliases,
            'foreign_key' => $entityId,
        ];
        if ($role === null) {
            return $this->attachmentsTable->deleteAll($conditions) > 0;
        }
        $conditions['type'] = $role;

        $attachment = $this->attachmentsTable->find()
            ->where($conditions)
            ->first();

        if ($attachment === null) {
            return false;
        }

        return (bool)$this->attachmentsTable->delete($attachment);
    }

    /**
     * @return list<\Cake\Datasource\EntityInterface>
     */
    public function getAttachedAssets(EntityInterface $entity, array $options = []): array
    {
        $entityId = $this->entityId($entity);

        $query = $this->attachmentsTable->find()
            ->where([
                'Attachments.model IN' => $this->modelAliases,
                'Attachments.foreign_key' => $entityId,
            ])
            ->contain(['Assets'])
            ->orderBy([
                'Attachments.type' => 'ASC',
                'Attachments.id' => 'ASC',
            ]);

        if (!empty($options['role']) && is_string($options['role'])) {
            $query->where(['Attachments.type' => $options['role']]);
        }
        if (!empty($options['activeOnly'])) {
            $query->where(['Attachments.active' => true]);
        }

        $assets = [];
        foreach ($query as $attachment) {
            $asset = $attachment->get('asset');
            if ($asset instanceof EntityInterface) {
                $assets[] = $asset;
            }
        }

        return $assets;
    }

    public function getPrimaryImage(EntityInterface $entity): ?EntityInterface
    {
        return $this->resolvePrimaryAsset(
            $entity,
            (array)$this->getConfig('primaryImageRoles'),
            (array)$this->getConfig('imageAssetTypeIds')
        );
    }

    public function getPrimarySound(EntityInterface $entity): ?EntityInterface
    {
        return $this->resolvePrimaryAsset(
            $entity,
            (array)$this->getConfig('primarySoundRoles'),
            (array)$this->getConfig('soundAssetTypeIds')
        );
    }

    public function getCanonicalAttachmentModel(): string
    {
        return $this->canonicalModel;
    }

    /**
     * @return list<string>
     */
    public function getAttachmentModelAliases(): array
    {
        return $this->modelAliases;
    }

    protected function resolvePrimaryAsset(EntityInterface $entity, array $rolePriority, array $assetTypeIds): ?EntityInterface
    {
        $entityId = $this->entityId($entity);

        $attachments = $this->attachmentsTable->find()
            ->where([
                'Attachments.model IN' => $this->modelAliases,
                'Attachments.foreign_key' => $entityId,
                'Attachments.active' => true,
            ])
            ->contain(['Assets'])
            ->orderBy(['Attachments.id' => 'ASC'])
            ->all();

        if ($attachments->isEmpty()) {
            return null;
        }

        foreach ($rolePriority as $role) {
            foreach ($attachments as $attachment) {
                $asset = $attachment->get('asset');
                if (!$asset instanceof EntityInterface) {
                    continue;
                }
                if ((string)$attachment->get('type') !== $role) {
                    continue;
                }
                if ($this->assetMatchesTypeList($asset, $assetTypeIds)) {
                    return $asset;
                }
            }
        }

        foreach ($attachments as $attachment) {
            $asset = $attachment->get('asset');
            if ($asset instanceof EntityInterface && $this->assetMatchesTypeList($asset, $assetTypeIds)) {
                return $asset;
            }
        }

        foreach ($attachments as $attachment) {
            $asset = $attachment->get('asset');
            if ($asset instanceof EntityInterface) {
                return $asset;
            }
        }

        return null;
    }

    protected function assetMatchesTypeList(EntityInterface $asset, array $assetTypeIds): bool
    {
        if ($assetTypeIds === []) {
            return true;
        }
        $assetTypeId = $asset->get('asset_type_id');
        if (!is_int($assetTypeId)) {
            return false;
        }

        return in_array($assetTypeId, $assetTypeIds, true);
    }

    protected function entityId(EntityInterface $entity): int
    {
        $entityId = $entity->get('id');
        if (!is_int($entityId) || $entityId <= 0) {
            throw new RuntimeException('Entity must be persisted before attaching assets.');
        }

        return $entityId;
    }

    protected function roleFromOptions(array $options): ?string
    {
        $role = $options['role'] ?? $options['type'] ?? null;
        if ($role === null || $role === '') {
            return null;
        }
        if (!is_string($role)) {
            throw new RuntimeException('Attachment role must be a string when provided.');
        }

        return $role;
    }
}
