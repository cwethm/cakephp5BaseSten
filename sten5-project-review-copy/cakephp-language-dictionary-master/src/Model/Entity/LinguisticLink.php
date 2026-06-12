<?php
namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;

/**
 * LinguisticLink Entity
 *
 * @property int $id
 * @property int $lexical_entry_id
 * @property int $fk_id
 * @property string|null $LinkedModel
 * @property int $lemon_attribute_id
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 *
 * @property \LanguageDictionary\Model\Entity\LexicalEntry $lexical_entry
 * @property \LanguageDictionary\Model\Entity\Fk $fk
 * @property \LanguageDictionary\Model\Entity\LemonAttribute $lemon_attribute
 */
class LinguisticLink extends Entity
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
        'lexical_entry_id' => true,
        'fk_id' => true,
        'LinkedModel' => true,
        'lemon_attribute_id' => true,
        'created' => true,
        'modified' => true,
        'lexical_entry' => true,
        'fk' => true,
        'lemon_attribute' => true
    ];
}
