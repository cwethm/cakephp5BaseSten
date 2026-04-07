<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;

/**
 * Asset Entity
 *
 * @property int $id
 * @property int|null $parent_id
 * @property int $asset_type_id
 * @property int|null $lft
 * @property int|null $rght
 * @property string $slug
 * @property int $tag_count
 * @property int $sortorder
 * @property string $name
 * @property string|null $description
 * @property int $user_id
 * @property string|null $privacylevel
 * @property int $publicklink
 * @property string|null $checksum
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \DigitalAssetManager\Model\Entity\ParentAsset $parent_asset
 * @property \DigitalAssetManager\Model\Entity\AssetType $asset_type
 * @property \DigitalAssetManager\Model\Entity\User $user
 * @property \DigitalAssetManager\Model\Entity\ChildAsset[] $child_assets
 * @property \DigitalAssetManager\Model\Entity\Attachment[] $attachments
 * @property \DigitalAssetManager\Model\Entity\MetaInfo[] $meta_infos
 * @property \DigitalAssetManager\Model\Entity\Tested-assetMetadata[] $tested_asset_metadata
 * @property \DigitalAssetManager\Model\Entity\Trested-attachment[] $trested_attachments
 * @property \DigitalAssetManager\Model\Entity\Trested-metaInfo[] $trested_meta_infos
 */
class Asset extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'id' => true,
        'parent_id' => true,
        'asset_type_id' => true,
        'lft' => true,
        'rght' => true,
        'slug' => true,
        'tag_count' => true,
        'sortorder' => true,
        'name' => true,
        'description' => true,
        'user_id' => true,
        'privacylevel' => true,
        'publicklink' => true,
        'checksum' => true,
        'created' => true,
        'modified' => true,
        'parent_asset' => true,
        'asset_type' => true,
        'user' => true,
        'child_assets' => true,
        'attachments' => true,
        'meta_infos' => true,
        'tested_asset_metadata' => true,
        'trested_attachments' => true,
        'trested_meta_infos' => true,
    ];
}
