<?php
namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;

/**
 * DamAssetType Entity
 *
 * @property int $id
 * @property int $sortorder
 * @property string $category
 * @property string $name
 * @property string $model_association
 * @property string $description
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 *
 * @property \DigitalAssetManager\Model\Entity\Dam[] $dams
 */
class DamAssetType extends Entity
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
