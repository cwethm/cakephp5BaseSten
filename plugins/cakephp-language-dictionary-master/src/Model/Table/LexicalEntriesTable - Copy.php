<?php
namespace LanguageDictionary\Model\Table;

use Cake\ORM\Query;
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
use Cake\I18n\Time;


/**
 * LexicalEntries Model
 *
 * @property \LanguageDictionary\Model\Table\LanguagesTable|\Cake\ORM\Association\BelongsTo $Languages
 * @property \LanguageDictionary\Model\Table\FormsTable|\Cake\ORM\Association\HasMany $Forms
 * @property \LanguageDictionary\Model\Table\LinguisticLinksTable|\Cake\ORM\Association\HasMany $LinguisticLinks
 * @property \LanguageDictionary\Model\Table\SensesTable|\Cake\ORM\Association\HasMany $Senses
 * @property \LanguageDictionary\Model\Table\DictionariesTable|\Cake\ORM\Association\BelongsToMany $Dictionaries
 *
 * @method \LanguageDictionary\Model\Entity\LexicalEntry get($primaryKey, $options = [])
 * @method \LanguageDictionary\Model\Entity\LexicalEntry newEntity($data = null, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LexicalEntry[] newEntities(array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LexicalEntry|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\LexicalEntry saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\LexicalEntry patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LexicalEntry[] patchEntities($entities, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LexicalEntry findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class LexicalEntriesTable extends Table
{
    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config)
    {
        parent::initialize($config); 
		$this->_userModel = 'Users'; 

        $this->setTable('lexical_entries');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');
    	 $this->addBehavior('Muffin/Slug.Slug', ['displayField' => ['name']]);
		 $this->addBehavior('Muffin/Tags.Tag');
		$this->addBehavior('Muffin/Footprint.Footprint');
		$this->addBehavior('Muffin/Trash.Trash', [
				'field' => 'trashed'
			]);
		$this->addBehavior('Kareylo/Comments.Commentable', ['modelClass'=>'LanguageDictionary.LexicalEntries']);
 
		$this->addBehavior('Elastic/ActivityLogger.Logger', [
					'scope' => [
						'LanguageDictionary.LexicalEntries',
						'LanguageDictionary.Forms',
						'LanguageDictionary.Senses',
						'Usermgmt.Users', 
						'LanguageDictionary.LinguisticDescriptions',
						'DigitalAssetManager.Assets',
						'TeamTasks.TeamTaskItemsWords',
					],
				]); 
        $this->addBehavior('Timestamp');

        $this->belongsTo('Languages', [
            'foreignKey' => 'language_id',
            'className' => 'LanguageDictionary.Languages'
        ]);
        $this->belongsTo('Users', [
            'className' => 'Usermgmt.Users',
            'foreignKey' => 'user_id',
        ]);
        $this->hasMany('LinguisticDescriptions', [
            'foreignKey' => 'lexical_entry_id',
            'className' => 'LanguageDictionary.LinguisticDescriptions'
        ]);
        $this->hasMany('SampleSentences', [
            'foreignKey' => 'lexical_entry_id',
            'className' => 'LanguageDictionary.LinguisticDescriptions',
            'conditions' => [
                'SampleSentences.lemon_attribute_id' => 22
            ],
        ]);
		/** /
        $this->belongsTo('CoverImg', [
            'className' => 'DigitalAssetManager.Assets', 
            'foreignKey' => 'coverimg',
            'conditions' => [
                'CoverImg.asset_type_id' => 6
            ],
        ]); 
		/**/
		/** /
        $this->belongsTo('CoverSound', [
            'className' => 'DigitalAssetManager.Assets', 
            'foreignKey' => 'coversound',
            'conditions' => [
                'CoverSound.asset_type_id' => 4
            ],
        ]); 
		/**/
		/**/ 
        $this->belongsToMany('Images', [
            'className' => 'DigitalAssetManager.Assets',
            'joinTable' => 'attachments',
            'foreignKey' => 'foreign_key',
            'conditions' => [
                'Images.asset_type_id' => 6
            ],
        ]);
		/**/
		/**/
        $this->belongsToMany('Sounds', [
            'className' => 'DigitalAssetManager.Assets',
            'joinTable' => 'attachments',
            'foreignKey' => 'foreign_key',
            'conditions' => [
                'Sounds.asset_type_id' => 4
            ],
        ]); 
		/**/ 
        $this->hasOne('CanonicalForm', [ 
            'foreignKey' => 'lexical_entry_id',
            'className' => 'LanguageDictionary.Forms',
			'conditions' => ['CanonicalForm.form_type' => 'canonical']
			
        ]);
        $this->hasOne('TranslateableAsForm', [ 
            'foreignKey' => 'lexical_entry_id',
            'className' => 'LanguageDictionary.Forms',
			'conditions' => ['TranslateableAsForm.form_type' => 'translateable_as']
        ]);
        $this->hasMany('Forms', [
            'foreignKey' => 'lexical_entry_id',
            'className' => 'LanguageDictionary.Forms'
        ]);
        $this->hasMany('LinguisticLinks', [
            'foreignKey' => 'lexical_entry_id',
            'className' => 'LanguageDictionary.LinguisticLinks'
        ]);
        $this->hasOne('Sense', [
            'foreignKey' => 'lexical_entry_id',
            'className' => 'LanguageDictionary.Senses'
        ]);
        $this->belongsToMany('Dictionaries', [
            'foreignKey' => 'lexical_entry_id',
            'targetForeignKey' => 'dictionary_id',
            'joinTable' => 'dictionaries_lexical_entries',
            'className' => 'LanguageDictionary.Dictionaries'
        ]);
        $this->belongsToMany('Assets', [
            'className' => 'DigitalAssetManager.Assets',
            'joinTable' => 'attachments',
            'foreignKey' => 'foreign_key',
        ]);
        $this->hasMany('Attachments', [
            'className' => 'DigitalAssetManager.Attachments',
            'foreignKey' => 'foreign_key',
        ]); 
		
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator)
    {
        $validator
            ->integer('id')
            ->allowEmptyString('id', 'create');

        $validator
            ->scalar('slug')
            ->maxLength('slug', 143)
            ->allowEmptyString('slug');

        $validator
            ->scalar('entry_type')
            ->maxLength('entry_type', 37)
            ->requirePresence('entry_type', 'create')
            ->allowEmptyString('entry_type', false);

        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->allowEmptyString('name', false);

        $validator
            ->scalar('translated')
            ->maxLength('translated', 255)
            ->allowEmptyString('translated');

        $validator
            ->scalar('part_of_speech')
            ->maxLength('part_of_speech', 42)
            ->allowEmptyString('part_of_speech');

        $validator
            ->integer('coverimg')
            ->allowEmptyString('coverimg');

        $validator
            ->integer('coversound')
            ->allowEmptyString('coversound');

        $validator
            ->integer('tag_count')
            ->allowEmptyString('tag_count');

        $validator
            ->dateTime('trashed')
            ->allowEmptyDateTime('trashed');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules)
    {
        $rules->add($rules->existsIn(['language_id'], 'Languages'));
		$rules->addUpdate($rules->validCount('forms', 1, '>=', 'You must have at least 1 form')); 


        return $rules;
    }
	
	/**
	* make beforeSave
	* check if this is a newEntity being created
	* make sense $data['sense'] = ['slug'=> slugFunction($data['name'],$data['translated']),''=>'']
	* if(entry_type==word){ add $data['canonical_form']=$data['name'] }
	/**/
	public function afterSave(Event $event, EntityInterface $entity, ArrayObject $options)
	{
			$formTable = TableRegistry::getTableLocator()->get('Forms');
			$castuff = ['written_representation'=>$entity->name, 'created'=>Time::now(), 'modified'=>Time::now()];
			$caform = $formTable->findOrCreate(['lexical_entry_id'=>$entity->id, 'language_id'=>1, 'form_type'=>'canonical'],
				function ($entity) use ($castuff) {
					// Only called when a new record is created.
					$entity->written_representation = $castuff['name'];
					$entity->created = $castuff['created'];
					$entity->modified = $castuff['modified'];
				}); 
			$trastuff = ['written_representation'=>$entity->translated, 'created'=>Time::now(), 'modified'=>Time::now()];
			$traform = $formTable->findOrCreate(['lexical_entry_id'=>$entity->id, 'language_id'=>2, 'form_type'=>'translateable_as'],
				function ($entity) use ($trastuff) {
					// Only called when a new record is created.
					$entity->written_representation = $trastuff['written_representation'];
					$entity->created = $trastuff['created'];
					$entity->modified = $trastuff['modified'];
				}); 
			$senseTable = TableRegistry::getTableLocator()->get('Senses');
			$newsense= $senseTable->findOrCreate(['lexical_entry_id'=>$entity->id]);
			if($newsense->isNew())
			{
				$sensestuff = ['slug'=>$entity->name.'-'.$entity->translated, 'created'=>Time::now(), 'modified'=>Time::now()];
				$newsense = $senseTable->patchEntity($newsense, $sensestuff);
				$senseTable->save($newsense);
			}
			//$entity->forms = $newform;
			//$entity->sense = $newsense;
		if($entity->isDirty('name'))
		{
			//$canonform = $formTable->find('all')->where(['lexical_entry_id'=>$entity->id,'form_type'=>'canonical'])->first();
			if($caform->written_representation !== $entity->name)
			{
				$caform->written_representation = $entity->name;
				$caform->modified = Time::now();
				$formTable->save($caform);
			}
		}
		if($entity->isDirty('translated'))
		{
			//$tranlatedform = $formTable->find('all')->where(['lexical_entry_id'=>$entity->id,'form_type'=>'translateable_as'])->first();
			if($traform->written_representation !== $entity->translated)
			{
				$traform->written_representation = $entity->translated;
				$traform->modified = Time::now();
				$formTable->save($traform);
			}
		}
	}
}	


