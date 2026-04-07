<?php
namespace LanguageDictionary\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * LexicalEntriesWordLists Model
 *
 * @property \LanguageDictionary\Model\Table\LexicalEntriesTable|\Cake\ORM\Association\BelongsTo $LexicalEntries
 * @property \LanguageDictionary\Model\Table\WordListsTable|\Cake\ORM\Association\BelongsTo $WordLists
 *
 * @method \LanguageDictionary\Model\Entity\LexicalEntriesWordList get($primaryKey, $options = [])
 * @method \LanguageDictionary\Model\Entity\LexicalEntriesWordList newEntity($data = null, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LexicalEntriesWordList[] newEntities(array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LexicalEntriesWordList|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\LexicalEntriesWordList saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\LexicalEntriesWordList patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LexicalEntriesWordList[] patchEntities($entities, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\LexicalEntriesWordList findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class LexicalEntriesWordListsTable extends Table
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

        $this->setTable('lexical_entries_word_lists');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
		// CakePHP5-TODO: Utils.Stateable behavior not yet migrated
 
        $this->belongsTo('LexicalEntries', [
            'foreignKey' => 'lexical_entry_id',
            'joinType' => 'INNER',
            'className' => 'LanguageDictionary.LexicalEntries'
        ]);
        $this->belongsTo('WordLists', [
            'foreignKey' => 'word_list_id',
            'joinType' => 'INNER',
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
            ->scalar('state')
            ->maxLength('state', 23)
            ->allowEmptyString('state');

        $validator
            ->scalar('note')
            ->maxLength('note', 255)
            ->allowEmptyString('note');

        $validator
            ->integer('modified_by')
            ->allowEmptyString('modified_by');

        $validator
            ->integer('created_by')
            ->allowEmptyString('created_by');

        $validator
            ->dateTime('trashed')
            ->allowEmptyDateTime('trashed');

        $validator
            ->integer('tag_count')
            ->allowEmptyString('tag_count');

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
        $rules->add($rules->existsIn(['word_list_id'], 'WordLists'));

        return $rules;
    }
	
	/** /
	* finder method for autocomplete suggestions
	/**/
	public function findAutoSuggest(SelectQuery $query, array $options)
	{
		if(!EMPTY($options['qstr']))
		{
			$qstr = $options['qstr'];
		}
		else	
		{
			$qstr = '';
		}
		return $query->where(['LexicalEntries.name LIKE'=>'%'.$qstr.'%']);
	}
}
