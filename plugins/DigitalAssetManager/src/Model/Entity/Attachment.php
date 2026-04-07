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
 * @property string $type
 * @property bool $active
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \DigitalAssetManager\Model\Entity\Asset $asset
 */
class Attachment extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     * CakePHP5-SECURITY: Explicit whitelist only
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'asset_id' => true,
        'model' => true,
        'foreign_key' => true,
        'type' => true,
        'active' => true,
        'asset' => true,
    ];
}
