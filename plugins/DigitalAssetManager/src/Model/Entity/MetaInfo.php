<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;

/**
 * MetaInfo Entity
 *
 * @property int $id
 * @property int $asset_id
 * @property string $name     Predicate / key (e.g. 'EXIF:Make', 'width')
 * @property string|null $section  Optional grouping (e.g. 'EXIF', 'IPTC')
 * @property string $value
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \DigitalAssetManager\Model\Entity\Asset $asset
 */
class MetaInfo extends Entity
{
    protected array $_accessible = [
        'asset_id' => true,
        'name'     => true,
        'section'  => true,
        'value'    => true,
        'created'  => true,
        'modified' => true,
        'asset'    => true,
    ];
}
