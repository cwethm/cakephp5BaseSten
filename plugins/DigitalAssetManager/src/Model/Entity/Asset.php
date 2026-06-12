<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;

/**
 * Asset Entity
 *
 * @property int $id
 * @property int $asset_type_id
 * @property int $user_id
 * @property int|null $parent_id
 * @property string $name
 * @property string|null $description
 * @property string|null $slug
 * @property string|null $checksum     SHA-256 of the canonical file content
 * @property int $tag_count
 * @property int $sortorder
 * @property int|null $lft            Tree behavior (left boundary)
 * @property int|null $rght           Tree behavior (right boundary)
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * Columns pending Phase 2 migration (not yet in DB):
 *   - $privacy_level  int  — replaces legacy privacylevel SET type
 *   - $public_link    bool — replaces legacy publicklink typo
 *   - $trashed        datetime — soft-delete
 *
 * @property \DigitalAssetManager\Model\Entity\AssetType $asset_type
 * @property \DigitalAssetManager\Model\Entity\Asset|null $parent_asset
 * @property \DigitalAssetManager\Model\Entity\Asset[] $child_assets
 * @property \DigitalAssetManager\Model\Entity\AssetStorage|null $asset_storage
 * @property \DigitalAssetManager\Model\Entity\MetaInfo[] $meta_infos
 * @property \DigitalAssetManager\Model\Entity\Attachment[] $attachments
 */
class Asset extends Entity
{
    /**
     * Fields that can be mass-assigned. Explicit whitelist only.
     * Do NOT use '*' => true.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'asset_type_id' => true,
        'user_id'       => true,
        'parent_id'     => true,
        'name'          => true,
        'description'   => true,
        'slug'          => true,
        'checksum'      => true,
        'tag_count'     => true,
        'sortorder'     => true,
        'created'       => true,
        'modified'      => true,
        // associations
        'asset_type'    => true,
        'parent_asset'  => true,
        'child_assets'  => true,
        'asset_storage' => true,
        'meta_infos'    => true,
        'attachments'   => true,
    ];
}
