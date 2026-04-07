<?php
namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;

/**
 * CollectedAsset Entity
 *
 * @property int $id
 * @property int $asset_id
 * @property int $child_asset_id
 * @property string $collection_type
 * @property string $user_id
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 *
 * @property \DigitalAssetManager\Model\Entity\Asset $asset
 * @property \DigitalAssetManager\Model\Entity\Asset $collected_asset
 * @property \DigitalAssetManager\Model\Entity\User $user
 */
class CollectedAsset extends Entity
{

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
        'asset_id' => true,
        'child_asset_id' => true,
        'collection_type' => true,
        'user_id' => true,
        'created' => true,
        'modified' => true,
        'asset' => true,
        'collected_asset' => true,
        'user' => true
    ];
}
