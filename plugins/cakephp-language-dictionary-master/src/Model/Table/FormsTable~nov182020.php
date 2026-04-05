<?php
namespace LanguageDictionary\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Forms Model
 *
 * @property \LanguageDictionary\Model\Table\LexicalEntriesTable|\Cake\ORM\Association\BelongsTo $LexicalEntries
 * @property \LanguageDictionary\Model\Table\LanguagesTable|\Cake\ORM\Association\BelongsTo $Languages
 * @property \LanguageDictionary\Model\Table\LinguisticDescriptionsTable|\Cake\ORM\Association\HasMany $LinguisticDescriptions
 *
 * @method \LanguageDictionary\Model\Entity\Form get($primaryKey, $options = [])
 * @method \LanguageDictionary\Model\Entity\Form newEntity($data = null, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Form[] newEntities(array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Form|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\Form saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\Form patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Form[] patchEntities($entities, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Form findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FormsTable extends Table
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

        $this->setTable('forms');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
    	 $this->addBehavior('Muffin/Slug.Slug', ['displayField' => ['written_representation', 'unique'=>false]]);

        $this->addBehavior('Timestamp');

        $this->belongsTo('LexicalEntries', [
            'foreignKey' => 'lexical_entry_id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.LexicalEntries',
			'finder' => 'withTrashed'
        ]);
        $this->belongsTo('Languages', [
            'foreignKey' => 'language_id',
            'className' => 'LanguageDictionary.Languages'
        ]);
        $this->hasMany('LinguisticDescriptions', [
            'foreignKey' => 'form_id',
            'className' => 'LanguageDictionary.LinguisticDescriptions'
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
            ->maxLength('slug', 299)
            ->allowEmptyString('slug');

        $validator
            ->scalar('form_type')
            ->maxLength('form_type', 42)
            ->requirePresence('form_type', 'create')
            ->allowEmptyString('form_type', false);

        $validator
            ->scalar('written_representation')
            ->maxLength('written_representation', 255)
            ->requirePresence('written_representation', 'create')
            ->allowEmptyString('written_representation', false);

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
         
		return $rules;
    }
		/**
    /* a find function to check the LexicalEntries.Forms.written_representation 
    /* fields. $options will take a parameter for restricting search 
    /* to one language or multiple(i'm assuming two is the only multiple we'll ever use, but more should be find)
	/* seach_type[all||ends_with||starts_with||exact]
	/* media_options [any||with_media||with_img||with_snd||both||none]
	/* created_after, created_before
	/* modified_after, modified_before
	/* modifier
    /**/
	public function findDictionaryWords(Query $query, array $options)
	{
		if(!EMPTY($options['formtab']))
		{
			$formtab = $options['formtab'];
		}
		else
		{
			$formtab = 'Forms';
		}
		$columns = [$formtab.'.lexical_entry_id','LexicalEntries.id', 'LexicalEntries.name', $formtab.'.written_representation' ]; 
		if(EMPTY($options))
		{
			$options['media_options'] = 'all';
			$options['q'] = '';
			$options['search_options'] = 'full_search';
		}
		if(EMPTY($options['language_id']))
		{
			$options['language_id'] = 1;
		}

		$query = $query
				->contain(['LexicalEntries','LexicalEntries.CanonicalForm','LexicalEntries.TranslateableAsForm','LexicalEntries.Dictionaries','LexicalEntries.WordLists','LexicalEntries.Sense'])
				->distinct($columns)
				->where([$formtab.'.written_representation !='=>NULL,$formtab.'.written_representation !='=>'','LexicalEntries.name !='=>'']);
				
		if(!EMPTY($options['dictionary_id']))
		{
			//$query = $query->where(['LexicalEntries.Dictionaries.id'=>$options['dictionary_id']]);
			$filter = ['Dictionaries.id' => $options['dictionary_id']];
			$query = $query->innerJoinWith('LexicalEntries.Dictionaries', function ($q) use($filter){
				return $q->where($filter);
			});
		}
		if(!EMPTY($options['word_lists_in']['_ids'][0]))
		{
			//$query = $query->where(['LexicalEntries.Dictionaries.id'=>$options['dictionary_id']]);
			$filter = ['WordLists.id IN' => $options['word_lists_in']['_ids']];
			$query = $query->innerJoinWith('LexicalEntries.WordLists', function ($q) use($filter){
				return $q->where($filter);
			});
		}
		if(!EMPTY($options['dictionaries_in']['_ids'][0]))
		{
			//$query = $query->where(['LexicalEntries.Dictionaries.id'=>$options['dictionary_id']]);
			$filter = ['Dictionaries.id IN' => $options['dictionaries_in']['_ids']];
			$query = $query->innerJoinWith('LexicalEntries.Dictionaries', function ($q) use($filter){
				return $q->where($filter);
			});
		}
		if(!EMPTY($options['dictionaries_not_in']['_ids'][0]))
		{
			//$query = $query->where(['LexicalEntries.Dictionaries.id'=>$options['dictionary_id']]);
			$filter = ['Dictionaries.id NOT IN' => $options['dictionaries_not_in']['_ids']];
			$query = $query->innerJoinWith('LexicalEntries.Dictionaries', function ($q) use($filter){
				return $q->where($filter);
			});
		}
		/** /
		// narrow search by language_id
		/**/
		if(!EMPTY($options['language_id']))
		{
			$languageforms = [];
			switch($options['language_id'])
			{
				case 1:
					$languageforms[] = ['canonical'];
					break;
				case 2:
					$languageforms[] = ['translateable_as', 'translateable_alt'];
					break;
				default:
					$languageforms[] = ['canonical', 'translateable_as', 'translateable_alt'];
			}
			$query = $query->innerJoinWith('LexicalEntries')
					->where([$formtab.'.language_id'=>$options['language_id']]);
		}
		/** /
		/* filter results by alphabetical first letter
		/**/
		if(!EMPTY($options['starts_with']))
		{
			$query_string = "^".trim($options['starts_with']);
			$query = $query->innerJoinWith('LexicalEntries') 
				->where([$formtab.'.written_representation REGEXP'=>$query_string]);
		}
		/** /
		// narrow search by string query
		// only if Q is set.
		// if full search, or no search_options set, use LIKE for query
		// for the others, use REGEXP
		/**/
		if(!EMPTY($options['q']))
		{
			$qstr = $options['q'];
			//$qstr = preg_replace('/[a-z]̓/i', '$0[̓]%', $options['q']);
			if(EMPTY($options['search_options']) || $options['search_options'] =='full_search' || $options['search_options'] =='all')
			{
				/** / 
				// try to make accent-insensitive query
				$a = ['g̓', 'k̕', 'l̓', 'm̓', 'n̓', 'p̓', 'q̓', 'r̓', 't̓', 'w̓', 'y̓','G̓', 'K̕', 'L̓', 'M̓', 'N̓', 'P̓', 'Q̓', 'R̓', 'T̓', 'W̓', 'Y̓'];
				$b = ['g', 'k', 'l', 'm', 'n', 'p', 'q', 'r', 't', 'w', 'y','G', 'K̕', 'L', 'M', 'N', 'P', 'Q', 'R', 'T', 'W', 'Y'];
				$qstr = str_replace($a, $b, $qstr);
				/**/
				/** /
				$qstr = preg_replace('/[a-z]/i', '$0[̓]%', $qstr);
				/**/
				$query = $query->innerJoinWith('LexicalEntries') 
					->where(['written_representation LIKE'=>"%".$qstr."%"]);
			}
			elseif (!empty($options['search_options']) && $options['search_options'] =='tag_search' ) 
			{
			$tagsearch = $qstr;
			$query->matching('LexicalEntries.Tags', function ($q) use($tagsearch) {
					return $q->where(['Tags.label' => $tagsearch ])->group(['LexicalEntries.id']);
				});
			} 
			else
			{
				switch($options['search_options'])
				{
					case 'exact':
						$query_string = "^".trim($qstr)."$";
						break;
					case 'ends_with':
						$query_string = trim($qstr)."$";
						break;
					case 'starts_with':
						$query_string = "^".trim($qstr);
						if(strlen($qstr)<=1)
						{
							$query_string .= "[^̓]";
						}
						break;
					case 'contains':
						$query_string = "(".trim($qstr).")";
						break;
				}
				$query = $query->innerJoinWith('LexicalEntries') 
					->where([$formtab.'.written_representation REGEXP'=>$query_string]);
			}
		}
		else
		{
			$query = $query->innerJoinWith('LexicalEntries') 
						->where(["written_representation IS NOT" => NULL]);
		}
		/** /
		// narrow results to specific part_of_speech
		/**/
		if(!EMPTY($options['search_part_of_speech']) && $options['search_part_of_speech']!=='all')
		{
			$query = $query->innerJoinWith('LexicalEntries')
				->where(['LexicalEntries.part_of_speech'=>$options['search_part_of_speech']]);
		}
		/** /
		// narrow results to specific editor
		/**/
		if(!EMPTY($options['modified_by']) && $options['modified_by']!=='all')
		{
			$query = $query->innerJoinWith('LexicalEntries')
				->where(['LexicalEntries.modified_by'=>$options['modified_by']]);
		}
		/**/
		/** /
		// if date options are set
		/**/
		$dateconditions = [];
		if(!EMPTY($options['created_after']))
		{
			$dateconditions[] = ['LexicalEntries.created >='=>$options['created_after']];
		}
		if(!EMPTY($options['created_before']))
		{
			$dateconditions[] = ['LexicalEntries.created <='=>$options['created_before']];
		}
		if(!EMPTY($options['modified_after']))
		{
			$dateconditions[] = ['LexicalEntries.modified >='=>$options['modified_after']];
		}
		if(!EMPTY($options['modified_before']))
		{
			$dateconditions[] = ['LexicalEntries.modified <='=>$options['modified_before']];
		}
		if(count($dateconditions)>0)
		{
			$query = $query->innerJoinWith('LexicalEntries')
				->where($dateconditions);
		}
		
		/** /
		// if media_options is set, and !-- all
		/**/
		if(!EMPTY($options['media_options']) && $options['media_options'] !== 'all')
		{
			$mediaconditions = [];
			switch($options['media_options'])
			{
				case 'mediaonly':
					$mediaconditions[] = ['OR'=>['Sense.coverimg >'=>0, 'Sense.coversnd >'=>0]];
					break;
				case 'nomedia':
					$mediaconditions[] = ['Sense.coverimg IN'=>[NULL,0], 'Sense.coversnd IN'=>[NULL,0]];
					break;
				case 'hasimage':
					$mediaconditions[] = ['Sense.coverimg >'=>0];
					break;
				case 'noimage':
					$mediaconditions[] = ['Sense.coverimg IN'=>[NULL,0]];
					break;
				case 'hasaudio':
					$mediaconditions[] = ['Sense.coversnd >'=>0];
					break;
				case 'noaudio':
					$mediaconditions[] = ['Sense.coversnd IN'=>[NULL,0]];
					break;
			}
			if(count($mediaconditions)>0)
			{
				$query = $query->innerJoinWith('LexicalEntries.Sense')
					->where($mediaconditions);
			}
			
		}
		if(EMPTY($options['deleted_view']))
		{
			$query = $query->innerJoinWith('LexicalEntries', function ($q){
				return $q->where(['trashed IS'=>NULL]);
			});
		}
		elseif(!EMPTY($options['deleted_view'])&&$options['deleted_view']=='onlyTrashed')
		{
			$query = $query->innerJoinWith('LexicalEntries', function ($q){
				return $q->where(['trashed IS NOT'=>NULL]);
			});
		}
		return $query->group(['LexicalEntries.id']);
	}
}
