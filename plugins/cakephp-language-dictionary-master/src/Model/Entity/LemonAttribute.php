<?php
namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;

/**
 * LemonAttribute Entity
 *
 * @property int $id
 * @property string $lemon_class
 * @property string $module
 * @property string $model_class
 * @property string $name
 * @property string $type
 * @property string|null $entry_type
 * @property string $notes
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 *
 * @property \LanguageDictionary\Model\Entity\LemonValueSet[] $lemon_value_sets
 * @property \LanguageDictionary\Model\Entity\LinguisticDescription[] $linguistic_descriptions
 * @property \LanguageDictionary\Model\Entity\LinguisticLink[] $linguistic_links
 */
class LemonAttribute extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array
     */
    protected array $_accessible = [
        'lemon_class' => true,
        'module' => true,
        'model_class' => true,
        'name' => true,
        'type' => true,
        'entry_type' => true,
        'notes' => true,
        'created' => true,
        'modified' => true,
        'lemon_value_sets' => true,
        'linguistic_descriptions' => true,
        'ld_properties' => true,
        'linguistic_links' => true,
        'cardinality_min' => true,
        'cardinality_max' => true
    ];
}
