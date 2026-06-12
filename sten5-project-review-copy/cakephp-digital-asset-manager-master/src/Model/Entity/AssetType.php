<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;

/**
 * AssetType Entity
 *
 * @property int $id
 * @property string $category
 * @property string $name
 * @property string $description
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \DigitalAssetManager\Model\Entity\Asset[] $assets
 */
class AssetType extends Entity
{
    /**
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'category' => true,
        'name' => true,
        'description' => true,
        'assets' => true,
    ];
}
