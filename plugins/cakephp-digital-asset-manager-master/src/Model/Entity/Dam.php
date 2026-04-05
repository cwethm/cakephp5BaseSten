<?php
namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;

/**
 * Dam Entity
 *
 * @property int $id
 * @property int $dam_id
 * @property int $lft
 * @property int $rght
 * @property int $sortorder
 * @property string $name
 * @property int $dam_asset_type_id
 * @property string $description
 * @property int $user_id
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 *
 * @property \DigitalAssetManager\Model\Entity\Dam[] $dams
 * @property \DigitalAssetManager\Model\Entity\DamAssetType $dam_asset_type
 * @property \DigitalAssetManager\Model\Entity\User $user
 */
class Dam extends Entity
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
        '*' => true,
        'id' => false
    ];
}
