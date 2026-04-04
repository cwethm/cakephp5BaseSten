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

        $this->addBehavior('Timestamp');

        $this->belongsTo('LexicalEntries', [
            'foreignKey' => 'lexical_entry_id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.LexicalEntries'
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
        $rules->add($rules->existsIn(['lexical_entry_id'], 'LexicalEntries')); 
		$rules->add(function ($entity, $options) use($rules) 
		{
			if ($entity->form_type == 'canonical') 
			{
				$rule = $rules->isUnique(
					['lexical_entry_id', 'form_type'],
					'only one canonical form can be made for a single lexical entry.'
				);
				return $rule($entity, $options);
			}
			return false;
		}, 'entryCanonize');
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
		$columns = ['Forms.lexical_entry_id','LexicalEntries.id', 'LexicalEntries.name', 'Forms.written_representation']; 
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
				->contain(['LexicalEntries','LexicalEntries.CanonicalForm','LexicalEntries.TranslateableAsForm'])
				->distinct($columns)
				->where(['Forms.written_representation !='=>NULL,'Forms.written_representation !='=>'','LexicalEntries.name !='=>'']);
		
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
					->where(['Forms.language_id'=>$options['language_id']]);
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
			if(EMPTY($options['search_options']) || $options['search_options'] =='full_search')
			{
				$query = $query->innerJoinWith('LexicalEntries') 
					->where(['written_representation LIKE'=>"%".$qstr."%"]);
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
						break;
					case 'contains':
						$query_string = "(".trim($qstr).")";
						break;
				}
				$query = $query->innerJoinWith('LexicalEntries') 
					->where(['Forms.written_representation REGEXP'=>$query_string]);
			}
		}
		else
		{
			$query->innerJoinWith('LexicalEntries') 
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
					$mediaconditions[] = ['coverimg'=>[NULL,0], 'Sense.coversnd IN'=>[NULL,0]];
					break;
				case 'hasimage':
					$mediaconditions[] = ['coverimg >'=>0];
					break;
				case 'noimage':
					$mediaconditions[] = ['coverimg'=>[NULL,0]];
					break;
				case 'hasaudio':
					$mediaconditions[] = ['coversnd >'=>0];
					break;
				case 'noaudio':
					$mediaconditions[] = ['coversnd'=>[NULL,0]];
					break;
			}
			if(count($mediaconditions)>0)
			{
				$query = $query->innerJoinWith('LexicalEntries')
					->where($mediaconditions);
			}
			
		}
		return $query->group(['LexicalEntries.id']);
	}
}
