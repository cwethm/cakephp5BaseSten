<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;

/**
 * Attachment Entity
 *
 * @property int $id
 * @property int $asset_id
 * @property string $model
 * @property int $foreign_key
 * @property string|null $type
 * @property bool $active
 * @property \Cake\I18n\DateTime|null $trashed
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \DigitalAssetManager\Model\Entity\Asset $asset
 */
class Attachment extends Entity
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
        'model' => true,
        'foreign_key' => true,
        'type' => true,
        'active' => true,
        'trashed' => true,
        'created' => true,
        'modified' => true,
        'asset' => true,
    ];
}
