<?php
namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;

/**
 * LegacyWord Entity
 *
 * @property int $id
 * @property int $lexical_entry_id
 * @property string|null $denotes
 * @property string|null $other_form
 * @property string|null $category
 * @property string|null $joe
 * @property string|null $old_comments
 * @property string|null $serial_number
 * @property string|null $last_date_edit
 * @property string|null $dictionary_level
 * @property string|null $sample_sentence
 * @property string|null $subject_1
 * @property string $user_id
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 *
 * @property \LanguageDictionary\Model\Entity\LexicalEntry $lexical_entry
 * @property \LanguageDictionary\Model\Entity\User $user
 */
class LegacyWord extends Entity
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
        'denotes' => true,
        'other_form' => true,
        'category' => true,
        'joe' => true,
        'old_comments' => true,
        'serial_number' => true,
        'last_date_edit' => true,
        'dictionary_level' => true,
        'sample_sentence' => true,
        'subject_1' => true,
        'user_id' => true,
        'created_by' => true,
        'modified_by' => true,
        'created' => true,
        'modified' => true,
        'lexical_entry' => true,
        'user' => true
    ];
}
