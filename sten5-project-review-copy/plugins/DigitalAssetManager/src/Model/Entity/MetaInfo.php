<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;

/**
 * MetaInfo Entity
 *
 * @property int $id
 * @property int $asset_id
 * @property string $name
 * @property string|null $section
 * @property string $value
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \DigitalAssetManager\Model\Entity\Asset $asset
 */
class MetaInfo extends Entity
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
        'asset_id' => true,
        'name' => true,
        'section' => true,
        'value' => true,
        'created' => true,
        'modified' => true,
        'asset' => true,
    ];
}
