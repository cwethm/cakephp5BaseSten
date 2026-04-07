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

/**
 * Words Model
 *
 * @property \LanguageDictionary\Model\Table\DictionariesTable|\Cake\ORM\Association\BelongsTo $Dictionaries
 * @property \LanguageDictionary\Model\Table\UsersTable|\Cake\ORM\Association\BelongsTo $Users
 * @property \LanguageDictionary\Model\Table\FlexFieldsTable|\Cake\ORM\Association\HasMany $FlexFields
 * @property \LanguageDictionary\Model\Table\SynonymsTable|\Cake\ORM\Association\HasMany $Synonyms
 * @property \LanguageDictionary\Model\Table\TeamTaskItemsTable|\Cake\ORM\Association\BelongsToMany $TeamTaskItems
 *
 * @method \LanguageDictionary\Model\Entity\Word get($primaryKey, $options = [])
 * @method \LanguageDictionary\Model\Entity\Word newEntity($data = null, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Word[] newEntities(array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Word|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\Word saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\Word patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Word[] patchEntities($entities, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Word findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class WordsTable extends Table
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

        $this->setTable('words');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Dictionaries', [
            'foreignKey' => 'dictionary_id',
            'className' => 'LanguageDictionary.Dictionaries'
        ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
            'className' => 'Usermgmt.Users'
        ]);
        $this->belongsTo('LexicalEntries', [
            'foreignKey' => 'id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.LexicalEntries'
        ]);
        $this->hasMany('FlexFields', [
            'foreignKey' => 'word_id',
            'className' => 'LanguageDictionary.FlexFields'
        ]);
        $this->hasMany('ExampleSentences', [
            'foreignKey' => 'word_id',
            'className' => 'LanguageDictionary.FlexFields',
            'conditions' => [
                'ExampleSentences.flex_key' => 'Sample Sentence'
            ],
        ]);
        $this->hasMany('FlexTraFields', [
            'foreignKey' => 'word_id',
            'className' => 'LanguageDictionary.FlexFields',
            'conditions' => [
                'FlexTraFields.flex_key NOT IN' => ['alternate spelling','Plural Form','Sample Sentence']
            ],
        ]);
        $this->hasMany('FlexForms', [
            'foreignKey' => 'word_id',
            'className' => 'LanguageDictionary.FlexFields',
            'conditions' => [
                'FlexForms.flex_key IN' => ['alternate spelling','Plural Form']
            ],
        ]);
        $this->hasMany('TertiarySynonyms', [
            'foreignKey' => 'word_id',
            'className' => 'LanguageDictionary.Synonyms',
            'conditions' => ['TertiarySynonyms.initial_primary IS'=>0]
        ]);
        $this->hasOne('CanonicalSynonym', [
            'foreignKey' => 'word_id',
            'className' => 'LanguageDictionary.Synonyms',
            'conditions' => ['CanonicalSynonym.initial_primary'=>1,'CanonicalSynonym.language_id'=>1]
        ]);
        $this->hasOne('TranslateableAsSynonym', [
            'foreignKey' => 'word_id',
            'className' => 'LanguageDictionary.Synonyms',
            'conditions' => ['TranslateableAsSynonym.initial_primary'=>1,'TranslateableAsSynonym.language_id'=>2]
        ]);
        $this->hasMany('Synonyms', [
            'foreignKey' => 'word_id',
            'className' => 'LanguageDictionary.Synonyms'
        ]);
        /** /
		$this->belongsToMany('TeamTaskItems', [
            'foreignKey' => 'word_id',
            'targetForeignKey' => 'team_task_item_id',
            'joinTable' => 'team_task_items_words',
            'className' => 'LanguageDictionary.TeamTaskItems'
        ]);/**/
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
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('id')
            ->allowEmptyString('id', 'create');

        $validator
            ->boolean('published')
            ->allowEmptyString('published', false);

        $validator
            ->scalar('slug')
            ->maxLength('slug', 255)
            ->allowEmptyString('slug');

        $validator
            ->integer('tag_count')
            ->allowEmptyString('tag_count');

        $validator
            ->boolean('soft_delete')
            ->allowEmptyString('soft_delete');

        $validator
            ->scalar('canonical_form')
            ->maxLength('canonical_form', 85)
            ->requirePresence('canonical_form', 'create')
            ->allowEmptyString('canonical_form', false);

        $validator
            ->scalar('translateable_as')
            ->maxLength('translateable_as', 258)
            ->requirePresence('translateable_as', 'create')
            ->allowEmptyString('translateable_as', false);

        $validator
            ->scalar('denotes')
            ->maxLength('denotes', 277)
            ->allowEmptyString('denotes');

        $validator
            ->scalar('other_form')
            ->maxLength('other_form', 35)
            ->allowEmptyString('other_form');

        $validator
            ->scalar('partofspeech')
            ->maxLength('partofspeech', 36)
            ->allowEmptyString('partofspeech');

        $validator
            ->scalar('category')
            ->maxLength('category', 42)
            ->allowEmptyString('category');

        $validator
            ->scalar('joe')
            ->maxLength('joe', 99)
            ->allowEmptyString('joe');

        $validator
            ->scalar('old_comments')
            ->maxLength('old_comments', 1569)
            ->allowEmptyString('old_comments');

        $validator
            ->scalar('serial_number')
            ->maxLength('serial_number', 4)
            ->allowEmptyString('serial_number');

        $validator
            ->scalar('last_date_edit')
            ->maxLength('last_date_edit', 10)
            ->allowEmptyString('last_date_edit');

        $validator
            ->scalar('dictionary_level')
            ->maxLength('dictionary_level', 40)
            ->allowEmptyString('dictionary_level');

        $validator
            ->scalar('sample_sentence')
            ->maxLength('sample_sentence', 120)
            ->allowEmptyString('sample_sentence');

        $validator
            ->scalar('subject_1')
            ->maxLength('subject_1', 131)
            ->allowEmptyString('subject_1');

        $validator
            ->integer('coverimg')
            ->allowEmptyString('coverimg');

        $validator
            ->integer('coversound')
            ->allowEmptyString('coversound');

        $validator
            ->integer('created_by')
            ->allowEmptyString('created_by');

        $validator
            ->integer('modified_by')
            ->allowEmptyString('modified_by');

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
        $rules->add($rules->existsIn(['dictionary_id'], 'Dictionaries'));
        $rules->add($rules->existsIn(['user_id'], 'Users'));

        return $rules;
    }
	
	/**
	* saves a word row into the LexicalEntries/Forms/Senses format
	*  returns success/fail information
	*
	/**/
	public function importEntries($word)
	{
		$entryDictTable = $this->getTableLocator()->get('DictionariesLexicalEntries');
		$entryTable = $this->getTableLocator()->get('LexicalEntries');
		$formTable = $this->getTableLocator()->get('Forms');
		$senseTable = $this->getTableLocator()->get('Senses');
		$attachTable = $this->getTableLocator()->get('DigitalAssetManager.Attachments');
		$assTable = $this->getTableLocator()->get('DigitalAssetManager.Assets');
		$ldTable = $this->getTableLocator()->get('LinguisticDescriptions');
		// string to return msg
		$returnmsg = "";  
		// main data fields for lexical_entries entity
		$entry_data = [
			'id'=>$word->id,
			'slug'=>substr(Text::Slug($word->canonical_form.$word->id.$word->translateable_as),0,142),
			'entry_type'=>'word',
			'name'=>$word->canonical_form,
			'translated'=>$word->translateable_as,
			'part_of_speech'=>$word->partofspeech, 
			'created_by'=>$word->created_by, 
			'modified_by'=>$word->modified_by, 
			'created'=>$word->created, 
			'modified'=>$word->modified,
			]; 
		$sense_data = [
				'lexical_entry_id'=>$word->id,
				'slug'=>substr(Text::Slug($word->canonical_form.$word->id.'_sense'),0,142),
				'coverimg'=>$word->coverimg,
				'coversnd'=>$word->coversound,
				'created'=>DateTime::now(), 
				'modified'=>DateTime::now(),
			  ];
		$forms_data = [
				['lexical_entry_id'=>$word->id, 'language_id'=>1, 'form_type'=>'canonical', 'written_representation'=>$word->canonical_form,'created'=>DateTime::now(),'modified'=>Time::now()],
				['lexical_entry_id'=>$word->id, 'language_id'=>2, 'form_type'=>'translateable_as', 'written_representation'=>$word->translateable_as,'created'=>DateTime::now(),'modified'=>Time::now()]
			 ];
		foreach($word->synonyms as $synonym)
		{
			if($synonym->initial_primary==0)
			{
				$forms_data[] = ['lexical_entry_id'=>$word->id, 'language_id'=>NULL, 'form_type'=>'unknown', 'written_representation'=>$synonym->synonym,'created'=>$synonym->created,'modified'=>$synonym->modified];
			}
		}
			 
		$ff_data = [];
		foreach($word->flex_fields as $ffield)
		{
			if($ffield->flex_key=='Reference'||$ffield->flex_key=='Related Information')
			{
				$ldffdata = ['lexical_entry_id'=>$word->id, 'lemon_attribute_id'=>23, 'value'=>$ffield->flex_value,'created'=>$ffield->created,'modified'=>DateTime::now()];
				$ff_data[] = $ldTable->newEntity($ldffdata );
			}
			if($ffield->flex_key=='Plural Form')
			{
				$forms_data[] =['lexical_entry_id'=>$word->id, 'language_id'=>NULL, 'form_type'=>'plural_form', 'written_representation'=>$ffield->flex_value,'created'=>$ffield->created,'modified'=>DateTime::now()];
			}
			if($ffield->flex_key=='Sample Sentence')
			{
				$sent_data = ['lexical_entry_id'=>$word->id, 'lemon_attribute_id'=>22, 'value'=>$ffield->flex_value,'created'=>$ffield->created,'modified'=>DateTime::now(), 'assets'=>[]];
				$sentence = $ldTable->newEntity($sent_data);
				$sentence = $ldTable->save($sentence);
				if(!EMPTY($ffield->second_value))
				{
					$ass = [ 'asset_id'=>$ffield->second_value,'foreign_key'=>$sentence->id, 'model'=>'LinguisticDescriptions', 'type'=>'LDpropertyAttachments', 'active'=>1,'created'=>DateTime::now(),'modified'=>Time::now() ] ;
					$attachEnt = $attachTable->newEntity($ass);
					$sentence->attachments[] = $attachTable->save($attachEnt);
					//$assent->_joinData = new Entity(['asset_id'=>$ffield->second_value, 'model'=>'LDpropertyAttachments', 'active'=>1,'created'=>DateTime::now(),'modified'=>Time::now() ], ['markNew' => true]); 
				}
				$sentence = $ldTable->save($sentence);
				$ff_data[] = $sentence;
				unset($sentence);
				unset($ass);
			}
		}
		//$asset_data = [];
		foreach($word->attachments as $asset)
		{
			if(EMPTY($word->coverimg) && $word->coverimg!=$asset->asset->id || EMPTY($word->coversound) && $word->coverimg!=$asset->asset->id )
			{
				if($word->modified < $asset->modified)
				{
					$entry_data['modified'] = $asset->modified;
				}
				$asset_data = [ 'asset_id'=>$asset->asset->id,'foreign_key'=>$word->id, 'model'=>'Words', 'type'=>'WordMedia', 'active'=>1,'created'=>$asset->asset->created,'modified'=>$asset->asset->modified ] ;
				$attachEnt = $attachTable->newEntity($asset_data);
				if($attachEnt = $attachTable->save($attachEnt))
				{
					$returnmsg .= "Attachments saved\n";
				}
			}
		}
		if(!EMPTY($word->coverimg))
		{
			$asset_data = [ 'asset_id'=>$word->coverimg,'foreign_key'=>$word->id, 'model'=>'Words', 'type'=>'WordMedia', 'active'=>1,'created'=>DateTime::now(),'modified'=>Time::now() ] ;
			$attachEnt = $attachTable->newEntity($asset_data);
			if($attachEnt = $attachTable->save($attachEnt))
			{
				$returnmsg .= "Attachment saved\n";
			}
		}
		if(!EMPTY($word->coversound))
		{
			$asset_data = [ 'asset_id'=>$word->coversound,'foreign_key'=>$word->id, 'model'=>'Words', 'type'=>'WordMedia', 'active'=>1,'created'=>DateTime::now(),'modified'=>Time::now() ] ;
			$attachEnt = $attachTable->newEntity($asset_data);
			if($attachEnt = $attachTable->save($attachEnt))
			{
				$returnmsg .= "Attachment saved\n";
			}
		}
		// create entities with data
		$newEntry = $entryTable->newEntity($entry_data, []);
		$newForms = $formTable->newEntities($forms_data);
		$newSense = $senseTable->newEntity($sense_data);
		if($newEntry = $entryTable->save($newEntry))
		{
			$formTable->saveMany($newForms);
			$senseTable->save($newSense);
			// add $lexicalEntryDictionary rows
			$dictionaries_lexical_entry = $entryDictTable->findOrCreate(['dictionary_id'=>3,'lexical_entry_id'=>$word->id]);
			$entryDictTable->save($dictionaries_lexical_entry);
			$returnmsg .= $word->id." saved\n";
			 
			 if($ldSaved = $ldTable->saveMany($ff_data))
			 {
				$returnmsg .= "LDs saved\n";
			 }
		} 
		return $returnmsg;
	}
}
