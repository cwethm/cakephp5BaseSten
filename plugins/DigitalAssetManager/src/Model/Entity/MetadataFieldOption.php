<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;

/**
 * @property int $id
 * @property int $metadata_field_id
 * @property string $value
 * @property string|null $label
 * @property int $sort_order
 * @property bool $active
 */
class MetadataFieldOption extends Entity
{
    protected array $_accessible = [
        'metadata_field_id' => true,
        'value' => true,
        'label' => true,
        'sort_order' => true,
        'active' => true,
    ];
}
