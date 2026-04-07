<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;

/**
 * Asset Entity
 *
 * @property int $id
 * @property int $parent_id
 * @property int $lft
 * @property int $rght
 * @property string $slug
 * @property int $tag_count
 * @property int $user_id
 * @property string $name
 * @property string $description
 * @property int $asset_type_id
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \DigitalAssetManager\Model\Entity\Asset $parent_asset
 * @property \DigitalAssetManager\Model\Entity\User $user
 * @property \DigitalAssetManager\Model\Entity\AssetType $asset_type
 * @property \DigitalAssetManager\Model\Entity\Asset[] $child_assets
 * @property \DigitalAssetManager\Model\Entity\AssetsCollectedAsset[] $assets_collected_assets
 * @property \DigitalAssetManager\Model\Entity\CollectedAsset[] $collected_assets
 * @property \DigitalAssetManager\Model\Entity\DataBlob[] $data_blobs
 * @property \DigitalAssetManager\Model\Entity\MetaInfo[] $meta_infos
 */
class Asset extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     * CakePHP5-SECURITY: Explicit whitelist only - do NOT use '*' => true
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'name' => true,
        'description' => true,
        'asset_type_id' => true,
        'parent_id' => true,
        'slug' => true,
        'sortorder' => true,
        'privacylevel' => true,
        'publicklink' => true,
        'checksum' => true,
        // associations
        'asset_type' => true,
        'parent_asset' => true,
        'child_assets' => true,
        'meta_infos' => true,
        'data_blobs' => true,
    ];
}
