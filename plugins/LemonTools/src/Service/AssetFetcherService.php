<?php
namespace LemonTools\Service;

use Cake\Collection\Collection;
use Cake\ORM\Entity;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\TableRegistry;

class AssetFetcherService
{
    use LocatorAwareTrait;

    protected $Assets;

    public function __construct()
    {
        $this->Assets = TableRegistry::getTableLocator()->get('DigitalAssetManager.Assets');
    }


    /**
     * Fetch attached assets for an entity, optionally grouped
     *
     * @param \Cake\ORM\Entity $entity
     * @param string|null $groupBy Field name to group by (optional)
     * @return array
     */
    public function fetch(Entity $entity, ?string $groupBy = null): array
    {
        $attachments = $entity->attachments ?? [];

        $assets = [];

        foreach ($attachments as $attachment) {
            if (!empty($attachment->asset)) {
                $asset = $attachment->asset;
                $asset->attachment_id = $attachment->id; // 👈 Add attachment id manually
                $assets[] = $asset;
            }
        }

        if ($groupBy) {
            return (new Collection($assets))
                ->groupBy($groupBy)
                ->toArray();
        }

        return $assets;
    }
}
