<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;

/**
 * @property int $id
 * @property int|null $asset_id
 * @property int|null $asset_type_id
 * @property int|null $user_group_id
 * @property int $metadata_template_id
 * @property bool $active
 */
class MetadataTemplateAssignment extends Entity
{
    protected array $_accessible = [
        'asset_id' => true,
        'asset_type_id' => true,
        'user_group_id' => true,
        'metadata_template_id' => true,
        'active' => true,
    ];
}
