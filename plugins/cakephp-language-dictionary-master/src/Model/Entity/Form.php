<?php
namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;
// CakePHP5-TODO: VersionTrait removed - Josegonzalez/Version not yet migrated
// use JosegonzalezVersionModelBehaviorVersionVersionTrait;

/**
 * Form Entity
 *
 * @property int $id
 * @property int $lexical_entry_id
 * @property int|null $language_id
 * @property string $form_type
 * @property string $written_representation
 * @property string $slug
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 *
 * @property \LanguageDictionary\Model\Entity\LexicalEntry $lexical_entry
 * @property \LanguageDictionary\Model\Entity\Language $language
 * @property \LanguageDictionary\Model\Entity\LinguisticDescription[] $linguistic_descriptions
 */
class Form extends Entity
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
        'lexical_entry_id' => true,
        'language_id' => true,
        'form_type' => true,
        'written_representation' => true,
        'created' => true,
        'modified' => true,
        'lexical_entry' => true,
        'language' => true,
        'linguistic_descriptions' => true,
        'result_order' => true,
        'relevance' => true,
    ];   
     protected array $_virtual = ['result_order'];
    protected function _getResultOrder()
    {
		if(!EMPTY($this->result_order))
		{
			return $this->result_order;
		}
		else
		{
			return 0;
		}
    }
    protected function _getRelevance()
    {
		if(!EMPTY($this->result_order))
		{
			return $this->result_order;
		}
		else
		{
			return 0;
		}
    }
}
