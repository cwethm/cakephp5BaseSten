<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;

/**
 * MetaInfo Entity
 *
 * @property int $id
 * @property int $asset_id
 * @property string $section
 * @property string $name
 * @property string $value
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 */
class MetaInfo extends Entity
{
    /**
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'asset_id' => true,
        'section' => true,
        'name' => true,
        'value' => true,
    ];
}
