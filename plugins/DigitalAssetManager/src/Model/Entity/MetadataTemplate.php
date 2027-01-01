<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;

/**
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property bool $active
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 */
class MetadataTemplate extends Entity
{
    protected array $_accessible = [
        'name' => true,
        'description' => true,
        'active' => true,
        'created' => true,
        'modified' => true,
    ];
}
