<?php
declare(strict_types=1);

namespace DigitalAssetManager\Controller\Component;

use Cake\Controller\Component;
use Cake\ORM\Locator\LocatorAwareTrait;

class AttachManagerComponent extends Component
{
    use LocatorAwareTrait;

    protected array $_defaultConfig = [
        'attachmentsTable' => 'DigitalAssetManager.Attachments',
    ];

    protected $Attachments;

    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->Attachments = $this->fetchTable($this->getConfig('attachmentsTable'));
    }

    /**
     * Attach an Asset to an Entity
     */
    public function attachAsset(object $entity, int $assetId): bool
    {
        if (empty($entity->id)) {
            return false;
        }

        $attachment = $this->Attachments->newEntity([
            'model' => $entity->getSource(),
            'foreign_key' => $entity->id,
            'asset_id' => $assetId,
            'type' => null,
            'active' => true,
        ]);

        return (bool)$this->Attachments->save($attachment);
    }

    /**
     * Detach an Attachment
     */
    public function detachAttachment(object $attachment): bool
    {
        if (!$attachment) {
            return false;
        }

        return (bool)$this->Attachments->delete($attachment);
    }

    /**
     * Get Attached Assets for an Entity
     */
    public function getAttachedAssets(object $entity)
    {
        if (empty($entity->id)) {
            return [];
        }

        return $this->Attachments->find()
            ->where([
                'model' => $entity->getSource(),
                'foreign_key' => $entity->id,
            ])
            ->contain(['Assets']) // important!
            ->all();
    }
}
