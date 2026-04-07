<?php
namespace LanguageDictionary\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * WordLists Model
 *
 * @property \LanguageDictionary\Model\Table\TeamProjectsTable|\Cake\ORM\Association\BelongsTo $TeamProjects
 * @property \LanguageDictionary\Model\Table\UsersTable|\Cake\ORM\Association\BelongsTo $Users
 * @property \LanguageDictionary\Model\Table\TeamTaskItemsTable|\Cake\ORM\Association\HasMany $TeamTaskItems
 * @property \LanguageDictionary\Model\Table\LexicalEntriesTable|\Cake\ORM\Association\BelongsToMany $LexicalEntries
 *
 * @method \LanguageDictionary\Model\Entity\WordList get($primaryKey, $options = [])
 * @method \LanguageDictionary\Model\Entity\WordList newEntity($data = null, array $options = [])
 * @method \LanguageDictionary\Model\Entity\WordList[] newEntities(array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\WordList|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\WordList saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\WordList patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\WordList[] patchEntities($entities, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\WordList findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class WordListsTable extends Table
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

        $this->setTable('word_lists');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        /** /
        $this->belongsTo('TeamProjects', [
            'foreignKey' => 'team_project_id',
            'className' => 'TeamTasks.TeamProjects'
        ]);
		/**/
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'className' => 'LanguageDictionary.Users'
        ]);
        /** /
		$this->hasMany('TeamTaskItems', [
            'foreignKey' => 'word_list_id',
            'className' => 'TeamTasks.TeamTaskItems'
        ]);
        $this->belongsToMany('LexicalEntries', [
            'through' => 'LexicalEntriesWordLists',
            'className' => 'LanguageDictionary.LexicalEntries'
        ]);
		/**/
        $this->belongsToMany('LexicalEntries', [
            'foreignKey' => 'word_list_id',
            'targetForeignKey' => 'lexical_entry_id',
            'joinTable' => 'lexical_entries_word_lists',
            'className' => 'LanguageDictionary.LexicalEntries'
        ]);
        $this->hasMany('LexicalEntriesWordLists', [
            'foreignKey' => 'word_list_id',
            'className' => 'LanguageDictionary.LexicalEntriesWordLists'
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
            ->scalar('list_type')
            ->maxLength('list_type', 42)
            ->requirePresence('list_type', 'create')
            ->allowEmptyString('list_type', false);

        $validator
            ->scalar('name')
            ->maxLength('name', 79)
            ->requirePresence('name', 'create')
            ->allowEmptyString('name', false);

        $validator
            ->scalar('description')
            ->maxLength('description', 255)
            ->allowEmptyString('description');

        $validator
            ->integer('tag_count')
            ->allowEmptyString('tag_count');

        $validator
            ->dateTime('trashed')
            ->allowEmptyDateTime('trashed');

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
       // $rules->add($rules->existsIn(['team_project_id'], 'TeamProjects'));
        $rules->add($rules->existsIn(['user_id'], 'Users'));

        return $rules;
    }
}
