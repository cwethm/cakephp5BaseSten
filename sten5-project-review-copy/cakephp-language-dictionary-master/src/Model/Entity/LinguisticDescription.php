<?php
namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;
// CakePHP5-TODO: VersionTrait removed - Josegonzalez/Version not yet migrated
// use JosegonzalezVersionModelBehaviorVersionVersionTrait;

/**
 * LinguisticDescription Entity
 *
 * @property int $id
 * @property int $form_id
 * @property int $lemon_attribute_id
 * @property string|null $value
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 *
 * @property \LanguageDictionary\Model\Entity\Form $form
 * @property \LanguageDictionary\Model\Entity\LemonAttribute $lemon_attribute
 */
class LinguisticDescription extends Entity
{
	// CakePHP5-TODO: use VersionTrait; // removed - needs josegonzalez/version ^5.0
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
        'form_id' => true,
        'lexical_entry_id' => true,
        'lemon_attribute_id' => true,
        'value' => true,
        'created' => true,
        'modified' => true,
        'form' => true,
        'lemon_attribute' => true,
		'assets' => true,
        'ld_properties' => true,
    ];
}
