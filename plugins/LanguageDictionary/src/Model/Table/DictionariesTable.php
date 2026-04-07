<?php
namespace LanguageDictionary\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Dictionaries Model
 *
 * @property \LanguageDictionary\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @property \LanguageDictionary\Model\Table\BuwordsTable&\Cake\ORM\Association\HasMany $Buwords
 * @property \LanguageDictionary\Model\Table\SynonymsTable&\Cake\ORM\Association\HasMany $Synonyms
 * @property \LanguageDictionary\Model\Table\WordsTable&\Cake\ORM\Association\HasMany $Words
 * @property \LanguageDictionary\Model\Table\LanguagesTable&\Cake\ORM\Association\BelongsToMany $Languages
 * @property \LanguageDictionary\Model\Table\LexicalEntriesTable&\Cake\ORM\Association\BelongsToMany $LexicalEntries
 *
 * @method \LanguageDictionary\Model\Entity\Dictionary get($primaryKey, $options = [])
 * @method \LanguageDictionary\Model\Entity\Dictionary newEntity($data = null, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Dictionary[] newEntities(array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Dictionary|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\Dictionary saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \LanguageDictionary\Model\Entity\Dictionary patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Dictionary[] patchEntities($entities, array $data, array $options = [])
 * @method \LanguageDictionary\Model\Entity\Dictionary findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class DictionariesTable extends Table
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

        $this->setTable('dictionaries');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Users', [
            'className' => 'Usermgmt.Users',
            'foreignKey' => 'user_id',
        ]);
//        $this->hasMany('Buwords', [
//            'foreignKey' => 'dictionary_id',
//            'className' => 'LanguageDictionary.Buwords',
//        ]);
//        $this->hasMany('Synonyms', [
//            'foreignKey' => 'dictionary_id',
//            'className' => 'LanguageDictionary.Synonyms',
//        ]);
        $this->hasMany('Words', [
            'foreignKey' => 'dictionary_id',
            'className' => 'LanguageDictionary.Words',
        ]);
        $this->belongsToMany('Languages', [
            'foreignKey' => 'dictionary_id',
            'targetForeignKey' => 'language_id',
            'joinTable' => 'dictionaries_languages',
            'className' => 'LanguageDictionary.Languages',
        ]);
        $this->belongsToMany('LexicalEntries', [
            'foreignKey' => 'dictionary_id',
            'targetForeignKey' => 'lexical_entry_id',
            'joinTable' => 'dictionaries_lexical_entries',
            'className' => 'LanguageDictionary.LexicalEntries',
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
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->allowEmptyString('name', false);

        $validator
            ->scalar('description')
            ->requirePresence('description', 'create')
            ->allowEmptyString('description', false);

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
        $rules->add($rules->existsIn(['user_id'], 'Users'));

        return $rules;
    }
}
