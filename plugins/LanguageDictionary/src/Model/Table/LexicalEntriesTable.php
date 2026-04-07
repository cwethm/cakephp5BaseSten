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
use Cake\Datasource\ConnectionManager;
use Cake\Collection\Collection;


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
    public $options;
    public $lexical;
    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);  
        $this->setTable('lexical_entries');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id'); 
    	 // CakePHP5-TODO: Slug behavior - install muffin/slug ^4.0 // ->addBehavior('Muffin/Slug.Slug');
		 // CakePHP5-TODO: Tags behavior - install muffin/tags ^4.0 // ->addBehavior('Muffin/Tags.Tag');
		// CakePHP5-TODO: Footprint behavior - install muffin/footprint ^4.0 // ->addBehavior('Muffin/Footprint.Footprint');
		// CakePHP5-TODO: Trash behavior - install muffin/trash ^4.0 // ->addBehavior('Muffin/Trash.Trash');
        $this->addBehavior('Timestamp');
		// CakePHP5-TODO: Comments behavior not yet migrated
//        $this->addBehavior('PlumSearch.Filterable');
//        $this->addFilter('wordq', ['fields'=>['LexicalEntries.name','LexicalEntries.translated'], 'className' => 'Multiple']);
//        $this->addFilter('part_of_speech', ['className' => 'Value']);   
        
		// CakePHP5-TODO: Version behavior not yet migrated // ->addBehavior('Josegonzalez/Version.Version');

		// CakePHP5-TODO: ActivityLogger behavior removed (was: Elastic/ActivityLogger.Logger with scope
		// [LanguageDictionary.LexicalEntries, LexicalEntries.Forms, Senses, Usermgmt.Users,
		//  LinguisticDescriptions, DigitalAssetManager.Assets])

        $this->addBehavior('LanguageDictionary.AttachableCover');
		$VersionListener = new VersionListener();
		EventManager::instance()->on($VersionListener);
		
        $this->belongsTo('Languages', [
            'foreignKey' => 'language_id',
            'className' => 'LanguageDictionary.Languages'
        ]);
        $this->belongsTo('Users', [
            'className' => 'Usermgmt.Users',
            'foreignKey' => 'user_id',
        ]);
        $this->belongsTo('Creator', [
            'foreignKey' => 'created_by',
            'className' => 'Usermgmt.Users'
        ]);
        $this->belongsTo('Modifier', [
            'foreignKey' => 'modified_by',
            'className' => 'Usermgmt.Users'
        ]);
        $this->hasMany('LinguisticDescriptions', [
            'dependent' => true,
            'foreignKey' => 'lexical_entry_id',
            'className' => 'LanguageDictionary.LinguisticDescriptions',
			'conditions' => [
				'LinguisticDescriptions.lemon_attribute_id NOT IN'=>[22]
			],
        ]);
        $this->hasMany('SampleSentences', [
            'foreignKey' => 'lexical_entry_id',
            'className' => 'LanguageDictionary.LinguisticDescriptions',
            'conditions' => [
                'SampleSentences.lemon_attribute_id' => 22
            ],
        ]);
        $this->hasOne('DefaultSentence', [
            'foreignKey' => 'lexical_entry_id',
            'className' => 'LanguageDictionary.LinguisticDescriptions',
            'finder' => 'defaultLd'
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
        $this->hasMany('QueryStringForms', [ 
            'foreignKey' => 'lexical_entry_id',
            'className' => 'LanguageDictionary.Forms',
            'conditions' => ['QueryStringForms.form_type' => 'query_string_form']
        ]);
        $this->hasMany('LemonForms', [
            'foreignKey' => 'lexical_entry_id',
            'className' => 'LanguageDictionary.Forms',
            'conditions' => ['LemonForms.form_type !=' => 'query_string_form']
        ]);
        $this->hasMany('Forms', [
            'foreignKey' => 'lexical_entry_id',
            'className' => 'LanguageDictionary.Forms',
            //'conditions' => ['Forms.form_type !=' => 'query_string_form']
        ]);
        $this->hasMany('LinguisticLinks', [
            'foreignKey' => 'lexical_entry_id',
            'className' => 'LanguageDictionary.LinguisticLinks'
        ]);
        $this->hasMany('Comments', [
            'className' => 'Kareylo/Comments.Comments', 
            'foreignKey' => 'ref_id',
            'conditions' => [
                'Comments.ref' => 'LanguageDictionary.LexicalEntries'
            ],
        ]);  
        $this->hasOne('Sense', [
            'foreignKey' => 'lexical_entry_id',
            'className' => 'LanguageDictionary.Senses'
        ]);
        $this->hasOne('LegacyWord', [
            'foreignKey' => 'lexical_entry_id',
            'className' => 'LanguageDictionary.LegacyWords'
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
        $this->belongsToMany('WordLists', [
            'foreignKey' => 'lexical_entry_id',
            'targetForeignKey' => 'word_list_id',
            'joinTable' => 'lexical_entries_word_lists',
            'className' => 'LanguageDictionary.WordLists'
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
            ->allowEmptyString('id', 'create');

        $validator
            ->scalar('slug')
            ->maxLength('slug', 255)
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
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['language_id'], 'Languages'));
//		$rules->addUpdate($rules->validCount('forms', 1, '>=', 'You must have at least 1 form')); 


        return $rules;
    }
//	// add _joinData to the assets._ids
	public function beforeMarshal(Event $event, ArrayObject $data, ArrayObject $options)
	{
	/** /
	    // if(EMPTY($data['forms']))
	    // {
	        $data['canonical_form']= 
	            [
	                'language_id'=>1, 
    	            'form_type'=>'canonical',
    	            'written_representation'=>$data['name']
    	        ];
            $data['translateable_as']=
    	        [
    	            'language_id'=>2,
    	            'form_type'=>'translateable_as',
    	            'written_representation'=>$data['translated']
    	        ];
	    // }
	    /**/	    
	}
//	/**
//	* make beforeSave
//	* check if this is a newEntity being created
//	* make sense $data['sense'] = ['slug'=> slugFunction($data['name'],$data['translated']),''=>'']
//	* if(entry_type==word){ add $data['canonical_form']=$data['name'] } 
//
	//	
		/** /if(EMPTY($data['sense']))
		{
			$sensestuff = ['lexical_entry_id'=>$data['id'],'slug'=>$data['name'].'-'.$data['id'].'-'.$data['translated'],'entry_name'=>$data['name'].'-'.$data['translated'],'definition'=>$data['translated'],'created'=>DateTime::now(), 'modified'=>Time::now() ];

		}
//	/** /
/** / 
	public function afterSave(CakeventventInterface $event, EntityInterface $entity, ArrayObject $options)
	{
	    // is this needed still?
	    if(EMPTY($entity->sense))
	    {
		$senseTable = $this->getTableLocator()->get('LanguageDictionary.Senses');
		$sensestuff = ['lexical_entry_id'=>$entity->id,'slug'=>$entity->name.'-'.$entity->id.'-'.$entity->translated,'entry_name'=>$entity->name.'-'.$entity->translated,'definition'=>$entity->translated,'created'=>DateTime::now(), 'modified'=>Time::now() ];
		
		$newsense= $senseTable->findOrCreate(['lexical_entry_id'=>$entity->id],
			function ($sentity) use ($sensestuff) {
				// Only called when a new record is created.
				$sentity->slug = TEXT::slug($sensestuff['slug']);
				$sentity->entry_name = $sensestuff['entry_name'];
				$sentity->definition = $sensestuff['definition'];
				$sentity->created = $sensestuff['created'];
				$sentity->modified = $sensestuff['modified'];
			}, ['checkRules' => false, 'validate' => false] ); 
	    }
	}
    /**/
    public function afterSave(CakeventventInterface $event, EntityInterface $entity, ArrayObject $options)
    {
        $formstuff = ['lexical_entry_id'=>$entity->id, 'language_id'=>1, 'form_type'=>'canonical', 'written_representation'=>$entity->name, 'modified'=>DateTime::now()];
        $formTable = $this->getTableLocator()->get('LanguageDictionary.Forms');
        $canonicalUpdate= $formTable->findOrCreate(['lexical_entry_id'=>$entity->id, 'language_id'=>1, 'form_type'=>'canonical'],
                function ($sentity) use ($formstuff) { ;
                    $sentity->modified = $formstuff['modified'];
                }, ['checkRules' => false, 'validate' => false] );
        if ($canonicalUpdate->written_representation!==$entity->name)
        {
            $canonicalUpdate->written_representation = $entity->name;
            if($canonicalUpdate = $formTable->save($canonicalUpdate))
            {
                return true;
            }
        }
        // $this->attachCoverMedia($entity, $options);
    }
//	/**
//	* make beforeSave
//	* check if this is a newEntity being created
//	* make sense $data['sense'] = ['slug'=> slugFunction($data['name'],$data['translated']),''=>'']
//	* if(entry_type==word){ add $data['canonical_form']=$data['name'] }
//	/**/
	public function beforeSave(CakeventventInterface $event, EntityInterface $entity, ArrayObject $options)
	{
//	    // is this needed still?
        $this->attachCoverMedia($entity, $options);
	}
//	
	/** /
	* finder method for autocomplete suggestions
	/**/
	public function findAutoSuggest(SelectQuery $query, array $options)
	{
        $this->options = $options;
        $this->lexical_entry = $this->newEntity();
		if(!EMPTY($options['qstr']))
		{
    		// $search = $this->lexical_entry->removeAccents($options['qstr']);
    		$search = $options['qstr'];
            $this->options['qstr_ai'] = urldecode($options['qstr']);
    		// $this->options['qstr_ai'] = ltrim($options['qstr'], '"');
            // $this->options['qstr_ai'] = rtrim($this->options['qstr'], '"');
            $options['qstr'] = $this->options['qstr_ai'];
		}
		else	
		{
			$search = '';
		}
        if(!EMPTY($options['language_id']) && $options['language_id'] == 2 )
        {
            $this->options['formsfields'] = 'translated';
        }
		elseif(!EMPTY($options['language_id']) && $options['language_id'] == 1 )
		{
			$this->options['formsfields'] = 'name';
		}
		else
		{
			$this->options['formsfields'] = 'both';
		}
		/** / 
		// try to make accent-insensitive query
		$a = ['a̓', 'e̓', 'g̓', 'k̕', 'l̓', 'm̓', 'n̓', 'p̓', 'q̓', 'r̓', 't̓', 'w̓', 'y̓','G̓', 'K̕', 'L̓', 'M̓', 'N̓', 'P̓', 'Q̓', 'R̓', 'T̓', 'W̓', 'Y̓', '\''];
		$b = ['a', 'e', 'g', 'k', 'l', 'm', 'n', 'p', 'q', 'r', 't', 'w', 'y','G', 'K̕', 'L', 'M', 'N', 'P', 'Q', 'R', 'T', 'W', 'Y', '\̓'];
		$search = str_replace($a, $b, $search);
		/**/
		$orwherestring = [];
		if(!EMPTY($options['lang']))
		{
			$fields = $options['lang'];
			if($options['lang']=='LexicalEntries.name')
			{
				$orwherestring = ['LexicalEntries.name REGEXP'=>"(".$search.")+", 'LexicalEntries.name LIKE'=>$search.'%', 'LexicalEntries.name LIKE'=>"%".$search."%"];
				$exactMatchStr = ['LexicalEntries.name' => $options['qstr']];
				$startsMatchStr = ['LexicalEntries.name LIKE' => $search.'%'];
				$captureGroupStr = ['LexicalEntries.name REGEXP'=>"(".$search.")"];
				$likeMatchStr = ['LexicalEntries.name LIKE'=>'%'.$search.'%'];
				$options['language_id'] = 1;
			}
			elseif($options['lang']=='LexicalEntries.translated')
			{
				$orwherestring = ['LexicalEntries.translated REGEXP'=>"(".$search.")+", 'LexicalEntries.translated LIKE'=>$search.'%', 'LexicalEntries.translated LIKE'=>"%".$search."%"];
				$exactMatchStr = ['LexicalEntries.translated' => $options['qstr']];
				$startsMatchStr = ['LexicalEntries.translated LIKE' => $search.'%'];
				$captureGroupStr = ['LexicalEntries.translated REGEXP'=>"(".$search.")"];
				$likeMatchStr = ['LexicalEntries.translated LIKE'=>'%'.$search.'%'];
				$options['language_id'] = 2;
			}
			elseif($options['lang']=='LexicalEntries.name,LexicalEntries.translated')
			{
				$fields = 'LexicalEntries.name,LexicalEntries.translated';
				$orwherestring = ['OR' => ['LexicalEntries.name LIKE'=>$search.'%','LexicalEntries.name LIKE'=>'%'.$search.'%','LexicalEntries.translated LIKE'=>$search.'%','LexicalEntries.translated LIKE'=>'%'.$search.'%']];
				$exactMatchStr = ['OR' => ['LexicalEntries.translated' => $options['qstr'], 'LexicalEntries.name' => $options['qstr']]];
				$startsMatchStr = ['OR' => ['LexicalEntries.translated LIKE'=>$search.'%', 'LexicalEntries.name LIKE'=>$search.'%']];
				$captureGroupStr = ['OR' => ['LexicalEntries.translated REGEXP'=>"(".$search.")+", 'LexicalEntries.name REGEXP'=>"(".$search.")+"]];
				$likeMatchStr = ['OR' => ['LexicalEntries.translated LIKE'=>'%'.$search.'%', 'LexicalEntries.name LIKE'=>'%'.$search.'%']];
				$options['language_id'] = 3;
			}
		}
		else	
		{
				$fields = 'LexicalEntries.name,LexicalEntries.translated';
				$orwherestring = ['OR' => ['LexicalEntries.name REGEXP'=>'^'.$search,'LexicalEntries.name LIKE'=>'%'.$search.'%','LexicalEntries.translated REGEXP'=>'^'.$search,'LexicalEntries.translated LIKE'=>'%'.$search.'%']];
				$exactMatchStr = ['OR' => ['LexicalEntries.translated' => $search, 'LexicalEntries.name' => $search]];
				$startsMatchStr = ['OR' => ['LexicalEntries.translated LIKE' => $search.'%', 'LexicalEntries.name LIKE' => $options['qstr'].'%']];
				$captureGroupStr = ['OR' => ['LexicalEntries.translated REGEXP'=>"(".$search.")+", 'LexicalEntries.name REGEXP'=>"(".$search.")+"]];
				$likeMatchStr = ['OR' => ['LexicalEntries.translated LIKE'=>'%'.$search.'%', 'LexicalEntries.name LIKE'=>'%'.$search.'%']];
		}
		if(strlen($search)>3)
		{
			/** /
			$queryString = 'MATCH('.$fields.') AGAINST (:search IN BOOLEAN MODE)';
			return $query->where($queryString)
				->bind(':search', $search);
			/**/
			//$tempquery = $query->where(['OR'=>$orwherestring]);
		}
		else
		{
			//$tempquery =  $query->where(['OR'=>$orwherestring]);
		}
        $connection = ConnectionManager::get('default');
		
        $emstatement = $connection->prepare("SELECT * FROM forms WHERE written_representation = '".$this->options['qstr_ai']."' AND language_id = ".$options['language_id']);
/**/

            $emstatement->execute();
            $rows = $emstatement->fetchAll('assoc');
            $ids = [];
            foreach ($rows as $row ) {
                // Do work
               $ids[] = $row['lexical_entry_id'];
            }
            if(!EMPTY($ids))
            {
                $emquery = $this->find('withTrashed')
                    ->where(['LexicalEntries.entry_type' =>'word'])
                    ->andWhere(['LexicalEntries.id IN' => $ids])->formatResults(function (\Cake\Collection\CollectionInterface $results) {
	                    return $results->map(function ($row) {
					        if($row['result_order']<=999)
					        {
						        $row['result_order'] = 999;
					        }
		                    return $row;
	                    });
                    }); 
            }
            else
            {
                $emquery = $this->find()
                    ->where(['LexicalEntries.entry_type' =>'23']);
            }
/** /
		$emquery = $this->find('withTrashed')->where($exactMatchStr)->formatResults(function (\Cake\Collection\CollectionInterface $results) {
				return $results->map(function ($row) {
					if($row['result_order']<=999)
					{
						$row['result_order'] = 999;
					}
					return $row;
				});
			});
			/**/
			$smstatement = $connection->prepare("SELECT * FROM forms WHERE written_representation LIKE '".$this->options['qstr_ai']."%' AND language_id = ".$options['language_id']." OR written_representation LIKE '".$this->options['qstr_ai']."' AND language_id = ".$options['language_id']);
		
            $smstatement->execute();
            $rows = $smstatement->fetchAll('assoc');
            $sids = [];
            foreach ($rows as $row ) {
                // Do work
               $sids[] = $row['lexical_entry_id'];
            }
            if(count($sids)>0)
            {
                $smquery = $this->find('withTrashed')
                    ->where(['LexicalEntries.entry_type' =>'word'])
                    ->andWhere(['LexicalEntries.id IN' => $sids])->formatResults(function (\Cake\Collection\CollectionInterface $results) {
	                    return $results->map(function ($row) {
					        if($row['result_order']<=99)
					        {
						        $row['result_order'] = 99;
					        }
		                    return $row;
	                    });
                    }); 
            }
            else
            {
                $smquery = $this->find()
                    ->where(['LexicalEntries.entry_type' =>'23']);
            }
			/** /$smquery = $this->find('withTrashed')->where($startsMatchStr)->formatResults(function (\Cake\Collection\CollectionInterface $results) {
				return $results->map(function ($row) {
					if($row['result_order']<=99)
					{
						$row['result_order'] = 99;
					}
					return $row;
				});
			});
			/**/
//		$cgstatement =  $connection->prepare("SELECT * FROM LexicalEntries WHERE written_representation REGEXP '(".$options['search_ai'].")+' AND language_id = ".$options['language_id']);
		$cgquery = $this->find('withTrashed')->where($captureGroupStr)->formatResults(function (\Cake\Collection\CollectionInterface $results) {
				return $results->map(function ($row) {
					if($row['result_order']<=9)
					{
						$row['result_order'] = 9;
					}
					return $row;
				});
			});
//		$lmstatement =  $connection->prepare("SELECT * FROM LexicalEntries WHERE written_representation LIKE '%".$options['search_ai']."%' AND language_id = ".$options['language_id']);

			$lmstatement = $connection->prepare("SELECT * FROM forms WHERE written_representation LIKE '%".$this->options['qstr_ai']."%' AND language_id = ".$options['language_id']);
		
            $lmstatement->execute();
            $rows = $lmstatement->fetchAll('assoc');
            $lids = [];
            foreach ($rows as $row ) {
                // Do work
               $lids[] = $row['lexical_entry_id'];
            }
            if(count($lids)>0)
            {
                $lmquery = $this->find('withTrashed')
                    ->where(['LexicalEntries.entry_type' =>'word'])
                    ->andWhere(['LexicalEntries.id IN' => $lids])->formatResults(function (\Cake\Collection\CollectionInterface $results) {
	                    return $results->map(function ($row) {
					        if($row['result_order']<=9)
					        {
						        $row['result_order'] = 9;
					        }
		                    return $row;
	                    });
                    }); 
            }
            else
            {
                $lmquery = $this->find()
                    ->where(['LexicalEntries.entry_type' =>'23']);
            }
//		$lmquery = $this->find('withTrashed')->where($likeMatchStr)->formatResults(function (\Cake\Collection\CollectionInterface $results) {
//				return $results->map(function ($row) {
//					if($row['result_order']<=0)
//					{
//						$row['result_order'] = 0;
//					}
//					return $row;
//				});
//			});
//		$query = $lmquery->append($cgquery)->append($smquery)->append($emquery)->indexBy('id');
        $query = $lmquery->append($smquery)->append($emquery)->indexBy('id');
		return $query->sortBy('result_order');
		// return $query;
	}
	
    /**
     * searching by Form.written_expression
     * and by language option 
     */
 public function findSearchWords(SelectQuery $query, array $options)
{
    $columns = [
        'LexicalEntries.id',
        'LexicalEntries.slug',
        'LexicalEntries.entry_type',
        'LexicalEntries.part_of_speech',
        'LexicalEntries.name',
        'LexicalEntries.translated',
        'LexicalEntries.coverimg',
        'LexicalEntries.coversound',
        'LexicalEntries.tag_count',
        'LexicalEntries.trashed',
        'LexicalEntries.user_id',
        'LexicalEntries.created_by',
        'LexicalEntries.modified_by',
        'LexicalEntries.created',
        'LexicalEntries.modified',
    ];

    $this->options = $options;
    $lexical_entry = $this->newEntity();

    // Normalize search term
    if (empty($options['search_ai']) && !empty($options['search_q'])) {
        $this->options['search_ai'] = $lexical_entry->removeAccents($options['search_q']);
    }

    // Set language-specific fields
    if (!empty($options['language_id']) && $options['language_id'] == 1) {
        $this->options['formsfields'] = 'unaccented_name';
        $this->options['formstype'] = ['canonical', 'query_string_form'];
        $this->options['language_ids'] = [1];  // Set language_id as an array
    } elseif (!empty($options['language_id']) && $options['language_id'] == 2) {
        $this->options['formsfields'] = 'unaccented_translated';
        $this->options['formstype'] = ['translateable_as', 'query_string_form'];
        $this->options['language_ids'] = [2];
    } else {
        // Default to language_ids 1, 2, and 3 if not specified
        $this->options['formsfields'] = 'both';
        $this->options['formstype'] = ['translateable_as', 'canonical', 'query_string_form'];
        $this->options['language_ids'] = [1, 2, 3];
    }

    // Ensure language_ids is always set
    if (empty($this->options['language_ids'])) {
        $this->options['language_ids'] = [1, 2, 3];  // Default language_ids
    }

    // Begin query setup
    $query = $query
        ->distinct($columns)
        ->contain(['Users', 'Forms', 'LinguisticDescriptions', 'Sense', 'Sense.CoverImg', 'Sense.CoverSound'])
        ->where(['LexicalEntries.entry_type' => 'word']);

    if (empty($options['deleted_view'])) {
        $query = $query->andWhere(['LexicalEntries.trashed IS' => null]);
    } elseif (!empty($options['deleted_view']) && $options['deleted_view'] == 'onlyTrashed') {
        $query = $query->andWhere(['LexicalEntries.trashed IS NOT' => null]);
    }

    // Handle search logic
    if (!empty($options['search_ai']) && $options['search_ai'] !== '') {
        if (!empty($options['search_type']) && $options['search_type'] !== 'exact') {
            $connection = ConnectionManager::get('default');

            // Step 1: Create a raw SQL query for result ordering
            $sql = "
                SELECT f.lexical_entry_id, 
                       CASE 
                           WHEN f.written_representation = :search_ai THEN 999 
                           WHEN f.written_representation LIKE :starts_with THEN 99 
                           ELSE 9 
                       END AS result_order
                FROM forms f
                WHERE f.language_id IN (:language_ids) 
                  AND (
                      f.written_representation = :search_ai 
                      OR f.written_representation LIKE :starts_with 
                      OR f.written_representation LIKE :contains
                  )
                ORDER BY result_order DESC
            ";

            $statement = $connection->prepare($sql);
            $statement->bindValue('search_ai', $options['search_ai']);
            $statement->bindValue('starts_with', $options['search_ai'] . '%');
            $statement->bindValue('contains', '%' . $options['search_ai'] . '%');
            $statement->bindValue('language_ids', implode(',', $this->options['language_ids']));

            $statement->execute();
            $rows = $statement->fetchAll('assoc');

            $ids = [];
            $relevanceMap = [];
            foreach ($rows as $row) {
                $ids[] = $row['lexical_entry_id'];
                $relevanceMap[$row['lexical_entry_id']] = $row['result_order'];  // Store relevance score
            }

            // Step 2: Modify the query to use fetched `lexical_entry_id`s and return the results
            if (count($ids) > 0) {
                // Modify query based on result_order in SQL
                $query = $query->innerJoinWith('Forms')
                    ->andWhere(['Forms.lexical_entry_id IN' => $ids])
                    ->formatResults(function (\Cake\Collection\CollectionInterface $results) use ($relevanceMap) {
                        return $results->map(function ($row) use ($relevanceMap) {
                            // Assign the relevance score to each result
                            $row['relevance'] = $relevanceMap[$row['id']] ?? 0;
                            return $row;
                        });
                    })
                    ->order(['FIELD(LexicalEntries.id, ' . implode(',', $ids) . ')']);
            } else {
                // If no results, match by exact representation
                $query->innerJoinWith('Forms')
                    ->andWhere(['Forms.written_representation' => $options['search_ai']]);
            }
        } elseif ($options['search_type'] == 'exact') {
            $query->innerJoinWith('Forms')
                ->andWhere(['Forms.written_representation' => $options['search_ai']]);
        }
    }

    return $query;
}


	// The $query argument is a query builder instance.
	// The $options array will contain a number of possible filter options
	// 
	// to find('WordSearch') in our controller action.
	public function findFirstLetters(SelectQuery $query)
	{
		$connection = ConnectionManager::get('default');
		$statement = $connection->prepare(
		"SELECT DISTINCT LEFT(forms.written_representation, 2) AS letters FROM `forms` INNER JOIN `lexical_entries`  ON forms.lexical_entry_id = lexical_entries.id WHERE `written_representation` REGEXP '^.{1}[̓]'  AND `form_type` = 'canonical' AND lexical_entries.trashed IS NULL UNION SELECT DISTINCT LEFT(`written_representation`, 1)  AS letters FROM `forms` INNER JOIN `lexical_entries`  ON forms.lexical_entry_id = lexical_entries.id WHERE `written_representation` REGEXP '^[A-Za-z]' AND `form_type` = 'canonical' AND lexical_entries.trashed IS NULL ORDER BY `letters` ASC"
		);

		$statement->execute();
		$rows = $statement->fetchAll();
		// Read rows through iteration.
		$firstletters = [];
		foreach ($rows as $row => $val) {
			// Do work
			$firstletters[] = $val;
		}
		return $firstletters;
	}
	
    /**
     * Replace accented characters with non accented
     *
     * @param $str
     * @return mixed
    * á|é|g̓|g̓w|í|' + $.keypad.CLOSE, 'k̓|l̓|ll|m̓|n̓|ó|p̓', 'q̓|r̓|s̓|ts̓|t̓', 'ú|w̓|y̓|7|
     */
    
    public function makeAccentInsensitive($str) 
    {
        $a = [
            'á', 'é', 'g̓', 'g̓w', 'í', 'k̓', 'l̓', 'll', 'm̓', 'n̓', 'ó', 'p̓', 'q̓', 'r̓', 's̓', 'ts̓', 't̓', 'ú', 'u̓', 'w̓', 'y̓', 
            'Á', 'É', 'G̓', 'G̓W', 'Í', 'K̓', 'L̓', 'LL', 'M̓', 'N̓', 'Ó', 'P̓', 'Q̓', 'R̓', 'S̓', 'TS̓', 'T̓', 'Ú', 'U̓', 'W̓', 'Y̓'
          ];
        $b = [
            'a', 'e', 'g', 'gw', 'i', 'k', 'l', 'll', 'm', 'n', 'o', 'p', 'q', 'r', 's', 'ts', 't', 'u', 'u',    'w', 'y', 
            'A', 'E', 'G', 'GW', 'I', 'K', 'L', 'LL', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'TS', 'T', 'U', 'U', 'W', 'Y'
          ];
        return str_replace($a, $b, $str);
    }
    

}



