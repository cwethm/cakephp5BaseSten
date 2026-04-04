<?php
namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;
use \Josegonzalez\Version\Model\Behavior\Version\VersionTrait;

/**
 * Attachment Entity
 *
 * @property int $id
 * @property int $damattachment
 * @property string $attachmodel
 * @property int $foreign_key
 * @property string $type
 * @property bool $active
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 *
 * @property \DigitalAssetManager\Model\Entity\Dam $dam
 * @property \DigitalAssetManager\Model\Entity\Dam $collection_link
 */
class Attachment extends Entity
{
    use VersionTrait;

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
