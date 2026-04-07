<?php
namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;

/**
 * DataBlob Entity
 *
 * @property int $id
 * @property int $asset_id
 * @property string|resource $blob_contents
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \DigitalAssetManager\Model\Entity\Asset $asset
 */
class DataBlob extends Entity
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
        // CakePHP5-SECURITY: Mass assignment whitelisted - review and add specific fields
        // Original: '*' => true (removed for security)
                'id' => false
    ];
}
