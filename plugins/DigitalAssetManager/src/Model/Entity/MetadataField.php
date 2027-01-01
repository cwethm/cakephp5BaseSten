<?php
declare(strict_types=1);

namespace DigitalAssetManager\Model\Entity;

use Cake\ORM\Entity;

/**
 * @property int $id
 * @property int $metadata_template_id
 * @property string $name
 * @property string $label
 * @property string $field_type
 * @property bool $required
 * @property bool $repeatable
 * @property bool $searchable
 * @property int $sort_order
 * @property string|null $help_text
 * @property bool $active
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 */
class MetadataField extends Entity
{
    protected array $_accessible = [
        'metadata_template_id' => true,
        'name' => true,
        'label' => true,
        'field_type' => true,
        'required' => true,
        'repeatable' => true,
        'searchable' => true,
        'sort_order' => true,
        'help_text' => true,
        'active' => true,
        'created' => true,
        'modified' => true,
    ];
}
