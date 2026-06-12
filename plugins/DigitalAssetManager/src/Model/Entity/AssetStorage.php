<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;
use DigitalAssetManager\Model\Table\AssetStorageTable;

/**
 * AssetStorage Entity — SKELETON (table does not yet exist)
 *
 * Represents the physical storage record for a digital asset. Created in the
 * Phase 2 non-destructive migration.
 *
 * @property int $id
 * @property int $asset_id
 * @property string $adapter   One of AssetStorageTable::ADAPTERS
 * @property string $path      Storage path (relative to adapter root)
 * @property string $filename  Original filename
 * @property string|null $extension
 * @property string|null $mime_type
 * @property int|null $filesize  Bytes
 * @property string|null $hash  SHA-256
 * @property int|null $width    Pixels (images only)
 * @property int|null $height   Pixels (images only)
 * @property int|null $duration Seconds (audio/video only)
 * @property bool $is_primary
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \DigitalAssetManager\Model\Entity\Asset $asset
 */
class AssetStorage extends Entity
{
    protected array $_accessible = [
        'asset_id'  => true,
        'adapter'   => true,
        'path'      => true,
        'filename'  => true,
        'extension' => true,
        'mime_type' => true,
        'filesize'  => true,
        'hash'      => true,
        'width'     => true,
        'height'    => true,
        'duration'  => true,
        'is_primary' => true,
        'created'   => true,
        'modified'  => true,
        'asset'     => true,
    ];
}
