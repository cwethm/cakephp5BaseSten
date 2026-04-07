<?php
namespace LanguageDictionary\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\ORM\TableRegistry;
use Cake\Validation\Validator;
use Cake\Utility\Hash;
use Cake\Utility\Text;
use Cake\Event\Event;
use ArrayObject;
use Cake\Datasource\EntityInterface;
use Cake\Event\EventManager;
use Cake\I18n\DateTime;
// CakePHP5-TODO: VersionTrait removed

/**
 * Senses Model
 *
 * @property \LanguageDictionary\Model\Table\LexicalEntriesTable|\Cake\ORM\Association\BelongsTo $LexicalEntries
 * @property \LanguageDictionary\Model\Table\ClassificationCategoriesTable|\Cake\ORM\Association\BelongsToMany $ClassificationCategories
 *
 * @method \LanguageDictionary\Model\Entity\Sense get($primaryKey, $options = [])
 * @method \LanguageDictionary\Model\Entity\Sense newEntity($data = null, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Sense[] newEntities(array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Sense|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\Sense saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\Sense patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Sense[] patchEntities($entities, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Sense findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class SensesTable extends Table
{
    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('senses');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

    	 // CakePHP5-TODO: Slug behavior - install muffin/slug ^4.0 // ->addBehavior('Muffin/Slug.Slug');
        $this->addBehavior('Timestamp');
		// CakePHP5-TODO: Version behavior not yet migrated // ->addBehavior('Josegonzalez/Version.Version');
//		// CakePHP5-TODO: Trash behavior - install muffin/trash ^4.0 // ->addBehavior('Muffin/Trash.Trash');

        $this->belongsTo('LexicalEntries', [
            'foreignKey' => 'lexical_entry_id',
            'className' => 'LanguageDictionary.LexicalEntries'
        ]);
        $this->belongsTo('CoverImg', [
            'className' => 'DigitalAssetManager.Assets', 
            'foreignKey' => 'coverimg',
            'conditions' => [
                'CoverImg.asset_type_id' => 6
            ],
        ]); 
        $this->belongsTo('CoverSound', [
            'className' => 'DigitalAssetManager.Assets', 
            'foreignKey' => 'coversnd',
            'conditions' => [
                'CoverSound.asset_type_id' => 4
            ],
        ]); 
        $this->belongsToMany('ClassificationCategories', [
            'foreignKey' => 'sense_id',
            'targetForeignKey' => 'classification_category_id',
            'joinTable' => 'classification_categories_senses',
            'className' => 'LanguageDictionary.ClassificationCategories'
        ]);
        $this->belongsToMany('Assets', [
            'className' => 'DigitalAssetManager.Assets',
            'joinTable' => 'attachments',
            'foreignKey' => 'foreign_key',
        ]);
        $this->hasMany('Attachments', [ 
            'foreignKey' => 'foreign_key',
        ]); 
        $this->hasMany('LinguisticDescriptions', [
            'foreignKey' => 'sense_id',
            'className' => 'LanguageDictionary.LinguisticDescriptions'
        ]);
    }


    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('id')
            ->allowEmptyString('id', 'create')
            ->allowEmptyString('id', true);


        $validator
            ->scalar('slug')
            ->maxLength('slug', 255)
            ->allowEmptyString('slug', true);

        $validator
            ->scalar('entry_name')
            ->allowEmptyString('entry_name', true);
			
        $validator
            ->scalar('definition')
            ->allowEmptyString('definition', true);

        $validator
            ->integer('coverimg')
            ->allowEmptyString('coverimg', true);

        $validator
            ->integer('coversnd')
            ->allowEmptyString('coversnd', true);

        $validator
            ->scalar('reference')
            ->maxLength('reference', 255)
            ->allowEmptyString('reference', true);

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['lexical_entry_id'], 'LexicalEntries'));

        return $rules;
    }
	
	
		/**/
	public function afterSave(CakeventventInterface $event, EntityInterface $entity, ArrayObject $options)
	{
		$entryTable = $this->getTableLocator()->get('LexicalEntries');
		$pentry= $entryTable->find('all')->where(['id'=>$entity->lexical_entry_id])->first();
		if($entity->isDirty('coverimg'))
		{
			$pentry->coverimg = $entity->coverimg;
			$entryTable->save($pentry);
		}
		if($entity->isDirty('coversnd'))
		{
			$pentry->coversound = $entity->coversnd;
			$entryTable->save($pentry);
		}
		if($entity->coverimg!==$pentry->coverimg)
		{
			$pentry->coverimg = $entity->coverimg;
			$entryTable->save($pentry);
		}
		if($entity->coversnd!==$pentry->coversound)
		{
			$pentry->coversound = $entity->coversnd;
			$entryTable->save($pentry);
		}
		if(!EMPTY($entity->lexical_entry_id))
		{
			$pentry->modified = DateTime::now();
			$pentry = $entryTable->save($pentry);
		}
		$categoriesTable = $this->getTableLocator()->get('LanguageDictionary.ClassificationCategories');
		$categoriesSensesTable = $this->getTableLocator()->get('LanguageDictionary.ClassificationCategoriesSenses');
		// string to return msg
		$returnmsg = "";  
		if(!EMPTY($entity->classification_categories))
		{
		    foreach($entity->classification_categories as $classCat)
		    {
			    $catPath = $categoriesTable->find('path', ['for'=>$classCat->id]);
			    foreach($catPath as $cNode)
			    {
				    $catNode = ['sense_id'=>$entity->id, 'classification_category_id'=>$cNode->id];
				    $catadd = $categoriesSensesTable->findOrCreate($catNode);
				    $catadd = $categoriesSensesTable->save($catadd);
				    $returnmsg .= $catadd->id." saved\n";
			     
			    }
		    }
		}
		return $returnmsg;
	}
	

}

