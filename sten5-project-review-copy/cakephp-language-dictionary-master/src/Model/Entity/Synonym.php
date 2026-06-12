<?php
namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;

/**
 * Synonym Entity
 *
 * @property int $id
 * @property string|null $slug
 * @property int|null $dictionary_id
 * @property int|null $language_id
 * @property bool|null $approved
 * @property bool|null $initial_primary
 * @property int $word_id
 * @property string $synonym
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 *
 * @property \LanguageDictionary\Model\Entity\Dictionary $dictionary
 * @property \LanguageDictionary\Model\Entity\Language $language
 * @property \LanguageDictionary\Model\Entity\Word $word
 */
class Synonym extends Entity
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
        'slug' => true,
        'dictionary_id' => true,
        'language_id' => true,
        'approved' => true,
        'initial_primary' => true,
        'word_id' => true,
        'synonym' => true,
        'created_by' => true,
        'modified_by' => true,
        'created' => true,
        'modified' => true,
        'dictionary' => true,
        'language' => true,
        'word' => true
    ];
}
