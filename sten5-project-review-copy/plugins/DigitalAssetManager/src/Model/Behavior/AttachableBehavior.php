<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Behavior;

use ArrayObject;
use Cake\Event\EventInterface;
use Cake\ORM\Behavior;
use Cake\ORM\Locator\LocatorAwareTrait;

class AttachableBehavior extends Behavior
{
    use LocatorAwareTrait;

    protected array $_defaultConfig = [
        'attachmentsTable' => 'DigitalAssetManager.Attachments',
    ];

    protected \Cake\ORM\Table $Attachments;

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->Attachments = $this->fetchTable($this->getConfig('attachmentsTable'));
    }

    /**
     * Attach an asset to the current entity
     */
    public function attach(object $entity, int $assetId, array $options = []): bool
    {
        if (empty($entity->id)) {
            throw new \RuntimeException('Entity must be saved before attaching assets.');
        }

        $attachment = $this->Attachments->newEntity([
            'model' => $this->_table->getRegistryAlias(), // correct plugin.Model format
            'foreign_key' => $entity->id,
            'asset_id' => $assetId,
            'type' => $options['type'] ?? null,
            'active' => $options['active'] ?? true,
        ]);

        return (bool) $this->Attachments->save($attachment);
    }

    /**
     * Detach an asset from the current entity
     */
    public function detach(object $entity, int $assetId): bool
    {
        if (empty($entity->id)) {
            return false;
        }

        $attachment = $this->Attachments->find()
            ->where([
                'model' => $this->_table->getRegistryAlias(),
                'foreign_key' => $entity->id,
                'asset_id' => $assetId,
            ])
            ->first();

        if ($attachment) {
            return (bool) $this->Attachments->delete($attachment);
        }

        return false;
    }

    /**
     * List all attached assets
     */
    public function getAttachedAssets(object $entity)
    {
        if (empty($entity->id)) {
            return [];
        }

        return $this->Attachments->find()
            ->where([
                'model' => $this->_table->getRegistryAlias(),
                'foreign_key' => $entity->id,
            ])
            ->contain(['Assets'])
            ->all();
    }
}
