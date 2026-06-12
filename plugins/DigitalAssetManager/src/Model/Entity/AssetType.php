<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;

/**
 * AssetType Entity
 *
 * @property int $id
 * @property string $category  Top-level grouping (e.g. 'media', 'document')
 * @property string $name      Human-readable label (e.g. 'Image', 'Audio')
 * @property string $description
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \DigitalAssetManager\Model\Entity\Asset[] $assets
 */
class AssetType extends Entity
{
    protected array $_accessible = [
        'category'    => true,
        'name'        => true,
        'description' => true,
        'created'     => true,
        'modified'    => true,
        'assets'      => true,
    ];
}
