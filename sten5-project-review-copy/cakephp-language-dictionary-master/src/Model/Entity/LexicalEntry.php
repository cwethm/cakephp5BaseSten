<?php
namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;
// CakePHP5-TODO: VersionTrait removed - Josegonzalez/Version not yet migrated
// use JosegonzalezVersionModelBehaviorVersionVersionTrait;

/**
 * LexicalEntry Entity
 *
 * @property int $id
 * @property string|null $slug
 * @property string $entry_type
 * @property string $name
 * @property string|null $translated
 * @property string|null $part_of_speech
 * @property int|null $language_id
 * @property int|null $coverimg
 * @property int|null $coversound
 * @property int|null $tag_count
 * @property \Cake\I18n\FrozenTime|null $trashed
 * @property int|null $user_id
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 *
 * @property \LanguageDictionary\Model\Entity\Language $language
 * @property \LanguageDictionary\Model\Entity\User $user
 * @property \LanguageDictionary\Model\Entity\Form[] $forms
 * @property \LanguageDictionary\Model\Entity\LegacyWord[] $legacy_words
 * @property \LanguageDictionary\Model\Entity\LinguisticDescription[] $linguistic_descriptions
 * @property \LanguageDictionary\Model\Entity\LinguisticLink[] $linguistic_links
 * @property \LanguageDictionary\Model\Entity\Sense[] $senses
 * @property \LanguageDictionary\Model\Entity\Dictionary[] $dictionaries
 * @property \LanguageDictionary\Model\Entity\WordList[] $word_lists
 */
class LexicalEntry extends Entity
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
     * @var array
     */
    protected array $_accessible = [
        'slug' => true,
        'sortorder' => true,
        'entry_type' => true,
        'name' => true,
        'translated' => true,
        'name_locked' => true,
        'translated_locked' => true,
        'part_of_speech' => true,
        'language_id' => true,
        'coverimg' => true,
        'coversound' => true,
        'tag_count' => true,
        'trashed' => true,
        'user_id' => true,
        'created_by' => true,
        'modified_by' => true,
        'created' => true,
        'modified' => true,
        'tagged' => true,
        'tags' => true,
        'comments' => true,
        'language' => true,
        'user' => true,
        'linguistic_descriptions' => true,
        'sample_sentences' => true,
        'default_sentence' => true,
        'images' => true,
        'sounds' => true,
        'canonical_form' => true,
        'translateable_as_form' => true,
        'forms' => true,
        'linguistic_links' => true,
        'sense' => true,
        'dictionaries' => true,
        'assets' => true,
        'attachments' => true,
        'result_order' => true,
        'relevance' => true,
        'unaccented_name' => true,
        'unaccented_translated' => true
    ];
	
    protected array $_virtual = ['result_order', 'relevance','full_word','first_letter','unaccented_translated','unaccented_name'];
    protected function _getFullWord()
    {
        return $this->name . ' - ' . $this->translated;
    }
    protected function _setResult_order($order)
    {
        return $order;
    }
    // protected function _getResultOrder()
    // {
    //     if(!EMPTY($this->result_order))
    //     {
    //     $order = $this->result_order;
    //     }
    //     else
    //     {
    //     $order = 0;
    //     }
    //     return $order;
    // }
    protected function _getUnaccentedTranslated()
    {
        return $this->removeAccents($this->translated);
    }
    protected function _setUnaccentedTranslated($unaccented_translated)
    {
        return $unaccented_translated;
    }
    protected function _getUnaccentedName()
    {
        return $this->removeAccents($this->name);
    }
    protected function _setUnaccentedName($unaccented_name)
    {
        return $unaccented_name;
    }
    protected function _getFirstLetter()
    {
		$combchar = convert_uuencode('̓');
		$thisname = strtolower($this->name);
		if(substr($thisname,1,2)!==convert_uudecode($combchar))
		{
			$retval = substr($thisname,0,1);
		}
		elseif(substr($thisname,1,2)==convert_uudecode($combchar))
		{
			$retval = substr($thisname,0,1).convert_uudecode($combchar);
		}
        return $retval;
    }

    /**
     * Replace accented characters with non accented
     *
     * @param $str
     * @return mixed
    * á|é|g̓|g̓w|í|' + $.keypad.CLOSE, 'k̓|l̓|ll|m̓|n̓|ó|p̓', 'q̓|r̓|s̓|ts̓|t̓', 'ú|w̓|y̓|7|
     */
    
    public function removeAccents($str) 
    {
        $a = [
            'á', 'é', 'g̓', 'g̓w', 'í', 'k̓', 'l̓', 'll', 'm̓', 'n̓', 'ó', 'p̓', 'q̓', 'r̓', 's̓', 'ts̓', 't̓', 'ú', 'u̓', 'w̓', 'y̓', '7', 
            'Á', 'É', 'G̓', 'G̓W', 'Í', 'K̓', 'L̓', 'LL', 'M̓', 'N̓', 'Ó', 'P̓', 'Q̓', 'R̓', 'S̓', 'TS̓', 'T̓', 'Ú', 'U̓', 'W̓', 'Y̓', "'"
          ];
        $b = ['a', 'e', 'g', 'gw', 'i', 'k', 'l', 'll', 'm', 'n', 'o', 'p', 'q', 'r', 's', 'ts', 't', 'u',  'u', 'w', 'y', '7', 
            'A', 'E', 'G', 'GW', 'I', 'K', 'L', 'LL', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'TS', 'T', 'U', 'U', 'W', 'Y', ''
          ];
        return trim(trim(str_replace($a, $b, $str), '.') );
    }
}
