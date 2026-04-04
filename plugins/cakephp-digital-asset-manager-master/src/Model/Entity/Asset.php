<?php
namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;
use \Josegonzalez\Version\Model\Behavior\Version\VersionTrait;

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
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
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
    use VersionTrait;

    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array
     */
    protected $_accessible = [
        '*' => true,
        'id' => false
    ];
}
