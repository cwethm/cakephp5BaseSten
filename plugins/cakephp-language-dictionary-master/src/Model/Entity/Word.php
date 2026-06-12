<?php
namespace LanguageDictionary\Model\Entity;

use Cake\ORM\Entity;
use Cake\ORM\TableRegistry;

/**
 * Word Entity
 *
 * @property int $id
 * @property int|null $dictionary_id
 * @property bool $published
 * @property string|null $slug
 * @property int|null $tag_count
 * @property bool|null $soft_delete
 * @property string $canonical_form
 * @property string $translateable_as
 * @property string|null $denotes
 * @property string|null $other_form
 * @property string|null $partofspeech
 * @property string|null $category
 * @property string|null $joe
 * @property string|null $old_comments
 * @property string|null $serial_number
 * @property string|null $last_date_edit
 * @property string|null $dictionary_level
 * @property string|null $sample_sentence
 * @property string|null $subject_1
 * @property int|null $coverimg
 * @property int|null $coversound
 * @property string $user_id
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 *
 * @property \LanguageDictionary\Model\Entity\Dictionary $dictionary
 * @property \LanguageDictionary\Model\Entity\User $user
 * @property \LanguageDictionary\Model\Entity\FlexField[] $flex_fields
 * @property \LanguageDictionary\Model\Entity\Synonym[] $synonyms
 * @property \LanguageDictionary\Model\Entity\TeamTaskItem[] $team_task_items
 */
class Word extends Entity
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
        'dictionary_id' => true,
        'published' => true,
        'slug' => true,
        'tag_count' => true,
        'soft_delete' => true,
        'canonical_form' => true,
        'translateable_as' => true,
        'denotes' => true,
        'other_form' => true,
        'partofspeech' => true,
        'category' => true,
        'joe' => true,
        'old_comments' => true,
        'serial_number' => true,
        'last_date_edit' => true,
        'dictionary_level' => true,
        'sample_sentence' => true,
        'subject_1' => true,
        'coverimg' => true,
        'coversound' => true,
        'user_id' => true,
        'created_by' => true,
        'modified_by' => true,
        'created' => true,
        'modified' => true,
        'dictionary' => true,
        'user' => true,
        'flex_fields' => true,
        'synonyms' => true,
        'attachments' => true,
        'team_task_items' => true
    ];
	protected array $_virtual = ['mod_date'];
    protected function _getModDate()
    {
		$ffTable = TableRegistry::getTableLocator()->get('FlexFields');
		$ffields = $ffTable->find()->where(['word_id'=>$this->id,'modified >='=>$this->modified])->first();
		$synTable = TableRegistry::getTableLocator()->get('Synonyms');
		$syns = $synTable->find()->where(['word_id'=>$this->id,'modified >='=>$this->modified])->first();
		$attachTable = TableRegistry::getTableLocator()->get('Attachments');
		$attachments = $attachTable->find()->where(['model'=>'Words','foreign_key'=>$this->id,'type'=>'WordMedia','modified >='=>$this->modified])->first();
		$mod_date = $this->modified;
		if(!EMPTY($ffields->modified))
		{
			$mod_date = $ffields->modified;
		}
		if(!EMPTY($syns->modified) && $syns->modified >= $mod_date)
		{
			$mod_date = $syns->modified;
		}
		if(!EMPTY($attachments->modified) && $attachments->modified >= $mod_date)
		{
			$mod_date = $attachments->modified;
		}
		return $mod_date;
    }
}
