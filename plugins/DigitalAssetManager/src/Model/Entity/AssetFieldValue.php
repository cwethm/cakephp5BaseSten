<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;

/**
 * @property int $id
 * @property int $asset_id
 * @property int $metadata_field_id
 * @property string|null $value_text
 * @property float|null $value_number
 * @property string|null $value_date
 * @property bool|null $value_boolean
 * @property int|null $value_contributor_id
 * @property string|null $value_reference_model
 * @property int|null $value_reference_id
 */
class AssetFieldValue extends Entity
{
    protected array $_accessible = [
        'asset_id' => true,
        'metadata_field_id' => true,
        'value_text' => true,
        'value_number' => true,
        'value_date' => true,
        'value_boolean' => true,
        'value_contributor_id' => true,
        'value_reference_model' => true,
        'value_reference_id' => true,
    ];
}
