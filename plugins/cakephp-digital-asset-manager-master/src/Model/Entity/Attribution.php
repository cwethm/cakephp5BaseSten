<?php
namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;

/**
 * Attribution Entity
 *
 * @property int $id
 * @property int $asset_id
 * @property int $contributor_id
 * @property string $type
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 *
 * @property \DigitalAssetManager\Model\Entity\Asset $asset
 * @property \DigitalAssetManager\Model\Entity\Contributor $contributor
 */
class Attribution extends Entity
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
        'contributor_id' => true,
        'type' => true,
        'created' => true,
        'modified' => true,
        'asset' => true,
        'contributor' => true
    ];
}
